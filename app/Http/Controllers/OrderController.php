<?php

namespace App\Http\Controllers;

use App\Models\GiftSet;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\LoyaltyTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function place(Request $request)
    {
        $phoneRule = ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{7,20}$/'];

        $rules = [
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => $phoneRule,
            'payment_method' => 'required|in:card,cash,erip',
            'delivery_method' => 'required|in:courier,pickup,belpost,europost',
            'comment' => 'nullable|string',
        ];

        if ($request->delivery_method === 'courier') {
            $rules['city'] = 'required|string|max:100';
            $rules['address'] = 'required|string|max:255';
        } elseif ($request->delivery_method === 'belpost') {
            $rules['bp_surname'] = 'required|string|max:50';
            $rules['bp_firstname'] = 'required|string|max:50';
            $rules['bp_patronymic'] = 'required|string|max:50';
            $rules['bp_region'] = 'required|string|max:100';
            $rules['bp_city'] = 'required|string|max:100';
            $rules['bp_index'] = 'required|string|max:10';
            $rules['bp_street'] = 'required|string|max:100';
            $rules['bp_house'] = 'required|string|max:20';
            $rules['bp_apt'] = 'nullable|string|max:20';
            $rules['bp_phone'] = $phoneRule;
        } elseif ($request->delivery_method === 'europost') {
            $rules['ep_surname'] = 'required|string|max:50';
            $rules['ep_firstname'] = 'required|string|max:50';
            $rules['ep_phone'] = $phoneRule;
            $rules['ep_department'] = 'required|string|max:255';
        }

        $request->validate($rules);

        // Enforce payment method restrictions for postal deliveries (Belpost / Europost)
        if (in_array($request->delivery_method, ['belpost', 'europost'])) {
            if ($request->payment_method === 'card') {
                return response()->json(['error' => 'Для Белпочты и Европочты оплата возможна только через ЕРИП или наложенным платежом.'], 422);
            }
        }

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return response()->json(['error' => 'Корзина пуста'], 400);
        }

        $orderNumber = 'KDS-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        // Process fields mapping based on delivery method
        $customerName = $request->customer_name;
        $customerPhone = $request->customer_phone;
        $city = $request->city;
        $address = $request->address;
        $zip = $request->zip;

        if ($request->delivery_method === 'belpost') {
            $customerName = trim("{$request->bp_surname} {$request->bp_firstname} {$request->bp_patronymic}");
            $customerPhone = $request->bp_phone;
            $city = $request->bp_city;
            $zip = $request->bp_index;
            $address = "Область: {$request->bp_region}, ул. {$request->bp_street}, д. {$request->bp_house}" . ($request->bp_apt ? ", кв. {$request->bp_apt}" : " (частный дом)");
        } elseif ($request->delivery_method === 'europost') {
            $customerName = trim("{$request->ep_surname} {$request->ep_firstname}");
            $customerPhone = $request->ep_phone;
            $city = 'Европочта';
            $zip = '';
            $address = "Отделение: {$request->ep_department}";
        } elseif ($request->delivery_method === 'pickup') {
            $address = "ул. Лобанка, 81";
            $city = 'Минск';
            $zip = '';
        }

        try {
            DB::beginTransaction();

            // Resolve fresh prices, availability, and lock inventory rows inside the transaction
            $subtotal = 0;
            $promoEligibleSubtotal = 0;
            $resolvedItems = [];
            $stockWarnings = [];

            foreach ($cart as $item) {
                $qty = max(1, (int)($item['qty'] ?? 1));
                $type = $item['type'] ?? 'product';
                $lockedProduct = null;
                $unitPrice = (float)($item['price'] ?? 0);
                $priceOld = !empty($item['price_old']) ? (float)$item['price_old'] : null;
                $itemName = $item['name'] ?? '';
                $brand = $item['brand'] ?? 'Kadis Gift';

                if ($type === 'product') {
                    $lockedProduct = Product::where('id', $item['product_id'])->lockForUpdate()->first();
                    if (!$lockedProduct || !$lockedProduct->is_active) {
                        throw new \DomainException("Товар «{$itemName}» больше недоступен для заказа");
                    }
                    if ($lockedProduct->stock < $qty) {
                        throw new \DomainException("Недостаточно товара «{$lockedProduct->name}» на складе");
                    }
                    $unitPrice = (float)$lockedProduct->price;
                    $priceOld = (float)$lockedProduct->price_old ?: null;
                    $itemName = $lockedProduct->name;
                    $brand = $lockedProduct->brand ?: 'KADIS';
                } elseif ($type === 'gift_set') {
                    $giftSet = GiftSet::where('id', $item['gift_set_id'])->lockForUpdate()->first();
                    if (!$giftSet || !$giftSet->is_active) {
                        throw new \DomainException("Набор «{$itemName}» больше недоступен для заказа");
                    }
                    $unitPrice = (float)$giftSet->price;
                    $priceOld = (float)$giftSet->price_old ?: null;
                    $itemName = $giftSet->name;
                    $brand = 'Kadis Sets';
                } elseif ($type === 'gift_card') {
                    if (!in_array($unitPrice, [50.0, 100.0, 150.0, 200.0, 300.0], true)) {
                        throw new \DomainException('Некорректный номинал подарочного сертификата');
                    }
                    if (!empty($item['message'])) {
                        $itemName .= " — Пожелание: " . $item['message'];
                    }
                }

                $itemTotal = round($unitPrice * $qty, 2);
                $subtotal += $itemTotal;

                $isDiscounted = $priceOld !== null && $priceOld > $unitPrice;
                if (!$isDiscounted) {
                    $promoEligibleSubtotal += $itemTotal;
                }

                $resolvedItems[] = [
                    'type' => $type,
                    'product' => $lockedProduct,
                    'product_id' => $type === 'product' ? $item['product_id'] : null,
                    'gift_set_id' => $type === 'gift_set' ? $item['gift_set_id'] : null,
                    'name' => $itemName,
                    'brand' => $brand,
                    'price' => $unitPrice,
                    'qty' => $qty,
                    'total' => $itemTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $promoEligibleSubtotal = round($promoEligibleSubtotal, 2);

            $freeThreshold = (float)\App\Models\Setting::getValue('free_shipping_threshold', 100.00);
            $courierCost = (float)\App\Models\Setting::getValue('shipping_courier', 7.00);
            $belpostCost = (float)\App\Models\Setting::getValue('shipping_belpost', 6.00);
            $europostCost = (float)\App\Models\Setting::getValue('shipping_europost', 5.00);

            $deliveryMethod = $request->delivery_method ?? 'pickup';
            if ($deliveryMethod === 'pickup' || $subtotal >= $freeThreshold) {
                $shipping = 0.00;
            } elseif ($deliveryMethod === 'courier') {
                $shipping = $courierCost;
            } elseif ($deliveryMethod === 'belpost') {
                $shipping = $belpostCost;
            } elseif ($deliveryMethod === 'europost') {
                $shipping = $europostCost;
            } else {
                $shipping = $courierCost;
            }

            $totals = [
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => round($subtotal + $shipping, 2),
            ];

            // Retrieve, lock, and recalculate promo code discount atomically
            $promo = Session::get('promo');
            $discount = 0;
            if ($promo) {
                $dbPromo = PromoCode::where('code', $promo['code'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if ($dbPromo && $dbPromo->isValidForOrder($promoEligibleSubtotal)) {
                    $discount = $dbPromo->calculateDiscount($promoEligibleSubtotal);
                    $dbPromo->increment('used_count');
                } else {
                    Session::forget('promo');
                    $promo = null;
                }
            }

            $authUser = Auth::user();
            $user = $authUser ? User::where('id', $authUser->id)->lockForUpdate()->first() : null;

            // Calculate points spent (max 50% of subtotal after promo code)
            $pointsSpent = 0;
            if ($user && Session::get('use_points', false)) {
                $subtotalAfterPromo = max(0.0, $subtotal - $discount);
                $maxPointsSpendable = (int)floor($subtotalAfterPromo * 0.5);
                $pointsSpent = min($user->loyalty_points, $maxPointsSpendable);
            }

            $total = max(0.0, round($totals['total'] - $discount - $pointsSpent, 2));

            // Create Order (immediately completed status)
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user ? $user->id : null,
                'status' => 'delivered',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'delivery_method' => $request->delivery_method,
                'customer_name' => $customerName,
                'customer_email' => $request->customer_email,
                'customer_phone' => $customerPhone,
                'city' => $city,
                'address' => $address,
                'zip' => $zip,
                'subtotal' => $totals['subtotal'],
                'shipping' => $totals['shipping'],
                'discount' => $discount,
                'total' => $total,
                'promo_code' => $promo ? $promo['code'] : null,
                'points_spent' => $pointsSpent,
                'points_earned' => 0, // Will be updated below
                'comment' => $request->comment,
            ]);

            // Save items and update stock
            foreach ($resolvedItems as $resolved) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $resolved['product_id'],
                    'gift_set_id' => $resolved['gift_set_id'],
                    'name' => $resolved['name'],
                    'brand' => $resolved['brand'],
                    'price' => $resolved['price'],
                    'qty' => $resolved['qty'],
                    'total' => $resolved['total'],
                ]);

                if ($resolved['type'] === 'product' && $resolved['product']) {
                    $product = $resolved['product'];
                    $product->decrement('stock', $resolved['qty']);

                    $product->refresh();
                    if ($product->stock === 0) {
                        $stockWarnings[] = "Это был последний товар на складе! «" . $product->name . "» закончился.";
                    } elseif ($product->stock < 5) {
                        $stockWarnings[] = "Мало на складе! «" . $product->name . "» (осталось: " . $product->stock . " шт.)";
                    }
                }
            }

            // Add loyalty points
            if ($user) {
                // 1. Deduct points spent
                if ($pointsSpent > 0) {
                    $user->decrement('loyalty_points', $pointsSpent);

                    LoyaltyTransaction::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'type' => 'spend',
                        'points' => -$pointsSpent,
                        'description' => 'Списание бонусов за заказ ' . $orderNumber,
                    ]);
                }

                // 2. Earn points (if no promo code was applied)
                $pointsEarned = 0;
                if (!$promo) {
                    $pointsEarned = (int)round($subtotal * 0.03);
                    if ($pointsEarned > 0) {
                        $user->increment('loyalty_points', $pointsEarned);

                        LoyaltyTransaction::create([
                            'user_id' => $user->id,
                            'order_id' => $order->id,
                            'type' => 'earn',
                            'points' => $pointsEarned,
                            'description' => 'Начислено за заказ ' . $orderNumber,
                        ]);
                    }
                }

                $order->update([
                    'points_earned' => $pointsEarned
                ]);

                $user->updateLoyaltyStatus();
            }

            DB::commit();

            // Clear session cart
            Session::forget('cart');
            Session::forget('promo');
            Session::forget('use_points');

            // Dispatch Telegram & Customer Email notifications after HTTP response
            $orderId = $order->id;
            $customerEmail = $order->customer_email;
            dispatch(function () use ($orderId, $stockWarnings, $customerEmail) {
                $freshOrder = Order::with('items')->find($orderId);
                if (!$freshOrder) {
                    return;
                }

                try {
                    app(\App\Services\TelegramService::class)->sendOrderNotification($freshOrder, $stockWarnings);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Error sending order Telegram notification: ' . $e->getMessage());
                }

                if ($customerEmail) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($customerEmail)->send(new \App\Mail\OrderPlacedMail($freshOrder));
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error('Error sending order confirmation email: ' . $e->getMessage());
                    }
                }
            })->afterResponse();

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'order_id' => $order->id,
                'total' => $total,
                'message' => 'Заказ успешно оформлен! Номер заказа: ' . $orderNumber,
            ]);

        } catch (\DomainException $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Order placement failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            return response()->json(['error' => 'Ошибка при оформлении заказа. Попробуйте ещё раз.'], 500);
        }
    }

    public function status(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'email' => 'required|email',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->where('customer_email', $request->email)
            ->with('items')
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Заказ не найден'], 404);
        }

        $itemsString = $order->items->pluck('name')->implode(', ');

        return response()->json([
            'success' => true,
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'total' => (float)$order->total,
                'delivery_method' => $order->delivery_method,
                'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : null,
                'items' => $itemsString
            ]
        ]);
    }

    public function history()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Необходима авторизация'], 401);
        }

        $orders = Order::where('user_id', $user->id)
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->get();

        $formattedOrders = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'total' => (float)$order->total,
                'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : null,
                'items_count' => $order->items_count
            ];
        });

        return response()->json([
            'success' => true,
            'orders' => $formattedOrders
        ]);
    }
}
