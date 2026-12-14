<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\GiftSet;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getCart()
    {
        $cart = Session::get('cart', []);
        \Log::info('Cart GET [Session ID: ' . Session::getId() . ']: ' . json_encode($cart));
        return $cart;
    }

    private function saveCart($cart)
    {
        Session::put('cart', $cart);
        \Log::info('Cart SAVE [Session ID: ' . Session::getId() . ']: ' . json_encode($cart));
        Session::save();
    }

    private function calcCartTotals($cart)
    {
        $subtotal = 0;
        $promoEligibleSubtotal = 0;
        $count = 0;
        foreach ($cart as $item) {
            $itemTotal = $item['price'] * $item['qty'];
            $subtotal += $itemTotal;
            $count += $item['qty'];

            // Check if the item is discounted (already has price_old > price)
            $isDiscounted = !empty($item['price_old']) && $item['price_old'] > $item['price'];
            if (!$isDiscounted) {
                $promoEligibleSubtotal += $itemTotal;
            }
        }

        // Free shipping for orders >= 100 BYN, otherwise 7 BYN (standard courier)
        $shipping = $subtotal >= 100 || $count == 0 ? 0 : 7.00;
        
        return [
            'subtotal' => round($subtotal, 2),
            'promo_eligible_subtotal' => round($promoEligibleSubtotal, 2),
            'count' => $count,
            'shipping' => $shipping,
            'total' => round($subtotal + $shipping, 2),
        ];
    }

    public function get(Request $request)
    {
        $cart = $this->getCart();
        $totals = $this->calcCartTotals($cart);
        
        // If promo is applied, recalculate discount
        $promo = Session::get('promo');

        $discount = 0;
        if ($promo) {
            $discount = $promo['discount'];
            // Re-verify minimum order on promo eligible items
            if ($totals['promo_eligible_subtotal'] < $promo['min_order']) {
                Session::forget('promo');
                $promo = null;
                $discount = 0;
            } else {
                // recalculate on promo eligible items
                if ($promo['type'] === 'percent') {
                    $discount = round($totals['promo_eligible_subtotal'] * ($promo['value'] / 100), 2);
                } else {
                    $discount = min($promo['value'], $totals['promo_eligible_subtotal']);
                }
                $promo['discount'] = $discount;
                Session::put('promo', $promo);
            }
        }

        $user = Auth::user();
        $userPoints = $user ? $user->loyalty_points : 0;
        $subtotalAfterPromo = max(0.0, $totals['subtotal'] - $discount);
        $maxPointsSpendable = $user ? (int)floor($subtotalAfterPromo * 0.5) : 0;
        
        $pointsApplied = 0;
        if ($user && Session::get('use_points', false)) {
            $pointsApplied = min($userPoints, $maxPointsSpendable);
        }

        $totalWithPromoAndPoints = round($totals['total'] - $discount - $pointsApplied, 2);

        return response()->json([
            'success' => true,
            'items' => array_values($cart),
            'totals' => array_merge($totals, [
                'discount' => $discount,
                'total_promo' => $totalWithPromoAndPoints,
                'promo' => $promo,
                'user_points' => $userPoints,
                'max_points_spendable' => $maxPointsSpendable,
                'points_applied' => $pointsApplied,
                'use_points' => Session::get('use_points', false),
            ])
        ]);
    }

    public function add(Request $request)
    {
        if ($request->has('qty')) {
            $rawQty = $request->input('qty');
            if (!is_numeric($rawQty) || (int)$rawQty < 1 || (int)$rawQty > 99) {
                return response()->json(['error' => 'Количество товара должно быть от 1 до 99'], 422);
            }
        }

        $productId = (int)$request->input('product_id', 0);
        $giftSetId = (int)$request->input('gift_set_id', 0);
        $qty = (int)$request->input('qty', 1);

        $cart = $this->getCart();

        if ($productId) {
            $product = Product::where('id', $productId)->where('is_active', true)->first();
            if (!$product) {
                return response()->json(['error' => 'Товар не найден'], 404);
            }
            if ($product->stock < $qty) {
                return response()->json(['error' => 'Недостаточно товара на складе'], 400);
            }

            $key = 'p_' . $productId;
            if (isset($cart[$key])) {
                $newQty = $cart[$key]['qty'] + $qty;
                if ($newQty > $product->stock) {
                    $newQty = $product->stock;
                }
                $cart[$key]['qty'] = $newQty;
            } else {
                $cart[$key] = [
                    'key' => $key,
                    'type' => 'product',
                    'product_id' => $productId,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'price' => (float)$product->price,
                    'price_old' => (float)$product->price_old ?: null,
                    'image' => $product->image,
                    'qty' => $qty,
                ];
            }
            $this->saveCart($cart);

        } elseif ($giftSetId) {
            $gift = GiftSet::where('id', $giftSetId)->where('is_active', true)->first();
            if (!$gift) {
                return response()->json(['error' => 'Набор не найден'], 404);
            }

            $key = 'g_' . $giftSetId;
            if (isset($cart[$key])) {
                $cart[$key]['qty'] += $qty;
            } else {
                $cart[$key] = [
                    'key' => $key,
                    'type' => 'gift_set',
                    'gift_set_id' => $giftSetId,
                    'name' => $gift->name,
                    'brand' => 'Kadis Sets',
                    'price' => (float)$gift->price,
                    'price_old' => (float)$gift->price_old ?: null,
                    'image' => $gift->image,
                    'qty' => $qty,
                ];
            }
            $this->saveCart($cart);
        } elseif ($request->input('type') === 'gift_card') {
            $value = (float)$request->input('value', 100);
            $format = $request->input('format', 'pdf');
            $recipient = trim($request->input('recipient', ''));
            $message = trim($request->input('message', ''));

            if (!in_array($value, [50, 100, 150, 200, 300])) {
                return response()->json(['error' => 'Некорректный номинал сертификата'], 400);
            }

            if (!in_array($format, ['pdf', 'physical'])) {
                return response()->json(['error' => 'Некорректный формат сертификата'], 400);
            }

            $formatText = $format === 'pdf' ? 'Электронный (PDF)' : 'Физическая карта';
            $name = "Подарочный сертификат {$value} руб. ({$formatText})";
            if ($recipient) {
                $name .= " — Кому: {$recipient}";
            }

            // Make sure the cart key is unique so multiple different gift certificates can coexist
            $key = 'c_gift_card_' . md5($value . $format . $recipient . $message . microtime(true));

            $cart[$key] = [
                'key' => $key,
                'type' => 'gift_card',
                'name' => $name,
                'brand' => 'Kadis Gift',
                'price' => $value,
                'image' => null, // fallback image (SVG in JS) will render
                'qty' => $qty,
                'recipient' => $recipient,
                'message' => $message,
                'format' => $format
            ];
            $this->saveCart($cart);
        } else {
            return response()->json(['error' => 'Укажите product_id, gift_set_id или выберите подарочный сертификат'], 400);
        }

        return $this->get($request);
    }

    public function update(Request $request)
    {
        $key = $request->input('key');
        $qty = (int)$request->input('qty', 0);
        $cart = $this->getCart();

        if (!isset($cart[$key])) {
            return response()->json(['error' => 'Товар не найден в корзине'], 404);
        }

        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            if ($cart[$key]['type'] === 'product') {
                $product = Product::find($cart[$key]['product_id']);
                if ($product && $qty > $product->stock) {
                    $qty = $product->stock;
                }
            }
            $cart[$key]['qty'] = $qty;
        }

        $this->saveCart($cart);
        return $this->get($request);
    }

    public function remove(Request $request)
    {
        $key = $request->input('key');
        $cart = $this->getCart();

        if (isset($cart[$key])) {
            unset($cart[$key]);
            $this->saveCart($cart);
        }

        return $this->get($request);
    }

    public function clear(Request $request)
    {
        $this->saveCart([]);
        Session::forget('promo');
        return $this->get($request);
    }

    public function promo(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        if (!$code) {
            return response()->json(['error' => 'Введите промокод'], 400);
        }

        $promo = PromoCode::where('code', $code)
            ->where('is_active', true)
            ->first();

        $cart = $this->getCart();
        $totals = $this->calcCartTotals($cart);

        // A promo code cannot be applied if there are no promo-eligible items in the cart
        if ($totals['promo_eligible_subtotal'] <= 0) {
            return response()->json(['error' => 'Промокод нельзя применить к товарам со скидкой'], 400);
        }

        if (!$promo || !$promo->isValidForOrder($totals['promo_eligible_subtotal'])) {
            if ($promo && ($promo->expires_at && $promo->expires_at->isPast())) {
                return response()->json(['error' => 'Промокод истёк'], 400);
            }
            if ($promo && ($promo->max_uses !== null && $promo->used_count >= $promo->max_uses)) {
                return response()->json(['error' => 'Промокод больше недействителен'], 400);
            }
            if ($promo && $totals['promo_eligible_subtotal'] < $promo->min_order) {
                return response()->json(['error' => 'Минимальная сумма товаров без скидки для этого промокода: ' . number_format($promo->min_order, 2, ',', ' ') . ' р.'], 400);
            }
            return response()->json(['error' => 'Промокод недействителен'], 400);
        }

        $discount = $promo->calculateDiscount($totals['promo_eligible_subtotal']);

        Session::put('promo', [
            'code' => $code,
            'discount' => $discount,
            'type' => $promo->discount_type,
            'value' => $promo->discount_value,
            'min_order' => $promo->min_order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Промокод применён — скидка ' . number_format($discount, 2, ',', ' ') . ' р.',
            'discount' => $discount,
            'total' => round($totals['total'] - $discount, 2),
        ]);
    }

    public function removePromo(Request $request)
    {
        Session::forget('promo');
        return $this->get($request);
    }

    public function applyPoints(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Необходима авторизация'], 401);
        }

        if ($user->loyalty_points <= 0) {
            return response()->json(['error' => 'У вас нет бонусных баллов для списания'], 400);
        }

        Session::put('use_points', true);
        Session::save();

        return response()->json([
            'success' => true,
            'message' => 'Бонусные баллы применены',
        ]);
    }

    public function removePoints(Request $request)
    {
        Session::forget('use_points');
        Session::save();

        return response()->json([
            'success' => true,
            'message' => 'Списание бонусных баллов отменено',
        ]);
    }
}
