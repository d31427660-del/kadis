<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\LoyaltyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status');
        $deliveryFilter = $request->query('delivery_method');
        $paymentFilter = $request->query('payment_method');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $sort = $request->query('sort', 'newest');

        $query = Order::query()->withCount('items');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        if ($deliveryFilter) {
            $query->where('delivery_method', $deliveryFilter);
        }

        if ($paymentFilter) {
            $query->where('payment_method', $paymentFilter);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        match ($sort) {
            'oldest' => $query->orderBy('created_at', 'asc'),
            'total_desc' => $query->orderBy('total', 'desc'),
            'total_asc' => $query->orderBy('total', 'asc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $orders = $query->paginate(25)->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'search',
            'statusFilter',
            'deliveryFilter',
            'paymentFilter',
            'dateFrom',
            'dateTo',
            'sort'
        ));
    }

    public function print($orderIdentifier)
    {
        $order = Order::where('order_number', $orderIdentifier)
            ->orWhere('id', $orderIdentifier)
            ->with('items')
            ->firstOrFail();
        return view('admin.orders.print', compact('order'));
    }

    public function show($orderIdentifier)
    {
        $order = Order::where('order_number', $orderIdentifier)
            ->orWhere('id', $orderIdentifier)
            ->with('items')
            ->firstOrFail();
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $orderIdentifier)
    {
        $order = $orderIdentifier instanceof Order ? $orderIdentifier : Order::where('id', $orderIdentifier)->orWhere('order_number', $orderIdentifier)->firstOrFail();

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
            'admin_note' => 'nullable|string',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if (!$order->canTransitionTo($newStatus)) {
            $fromLabel = Order::STATUS_LABELS[$oldStatus] ?? $oldStatus;
            $toLabel = Order::STATUS_LABELS[$newStatus] ?? $newStatus;
            $hint = $oldStatus === 'delivered' && $newStatus === 'cancelled'
                ? ' Для доставленного заказа используйте статус «Возврат средств».'
                : '';
            return back()->withErrors([
                'status' => "Недопустимый переход статуса заказа: «{$fromLabel}» → «{$toLabel}».{$hint}",
            ]);
        }

        $wasCancelled = in_array($oldStatus, ['cancelled', 'refunded'], true);
        $isCancelledNow = in_array($newStatus, ['cancelled', 'refunded'], true);

        DB::transaction(function () use ($order, $request, $wasCancelled, $isCancelledNow, $oldStatus) {
            $order->update([
                'status' => $request->status,
                'admin_note' => $request->admin_note,
            ]);

            // Adjust inventory stock levels
            if ($isCancelledNow && !$wasCancelled) {
                // Restore stock to inventory
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->increment('stock', $item->qty);
                        }
                    }
                }

                // Refund spent points & deduct earned points
                if ($order->user) {
                    $user = $order->user;
                    if ($order->points_spent > 0) {
                        $user->increment('loyalty_points', $order->points_spent);
                        LoyaltyTransaction::create([
                            'user_id' => $user->id,
                            'order_id' => $order->id,
                            'type' => 'earn',
                            'points' => $order->points_spent,
                            'description' => 'Возврат бонусов за отмененный заказ ' . $order->order_number,
                        ]);
                    }
                    if ($order->points_earned > 0) {
                        $user->decrement('loyalty_points', $order->points_earned);
                        LoyaltyTransaction::create([
                            'user_id' => $user->id,
                            'order_id' => $order->id,
                            'type' => 'expire',
                            'points' => -$order->points_earned,
                            'description' => 'Списание начисленных бонусов за отмененный заказ ' . $order->order_number,
                        ]);
                    }
                    $user->updateLoyaltyStatus();
                }

            } elseif (!$isCancelledNow && $wasCancelled) {
                // Re-deduct stock from inventory
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->decrement('stock', $item->qty);
                        }
                    }
                }

                // Re-deduct spent points & re-earn points
                if ($order->user) {
                    $user = $order->user;
                    if ($order->points_spent > 0) {
                        $user->decrement('loyalty_points', $order->points_spent);
                        LoyaltyTransaction::create([
                            'user_id' => $user->id,
                            'order_id' => $order->id,
                            'type' => 'spend',
                            'points' => -$order->points_spent,
                            'description' => 'Повторное списание бонусов за восстановленный заказ ' . $order->order_number,
                        ]);
                    }
                    if ($order->points_earned > 0) {
                        $user->increment('loyalty_points', $order->points_earned);
                        LoyaltyTransaction::create([
                            'user_id' => $user->id,
                            'order_id' => $order->id,
                            'type' => 'earn',
                            'points' => $order->points_earned,
                            'description' => 'Повторное начисление бонусов за восстановленный заказ ' . $order->order_number,
                        ]);
                    }
                    $user->updateLoyaltyStatus();
                }
            }

            // Recalculate user loyalty status if order status changed
            if ($order->user && $oldStatus !== $request->status) {
                $order->user->updateLoyaltyStatus();
            }
        });

        return back()->with('success', 'Заказ обновлён');
    }
}
