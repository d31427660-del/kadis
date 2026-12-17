<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = in_array((int)$request->query('period', 14), [7, 30, 90], true)
            ? (int)$request->query('period', 14)
            : 14;
        $periodStart = now()->subDays($period - 1)->startOfDay();
        $todayStart = today()->startOfDay();
        $monthStart = now()->startOfMonth();

        $paidOrConfirmedScope = function ($q) {
            $q->where(function ($sub) {
                $sub->whereNotIn('status', ['pending', 'cancelled', 'refunded'])
                    ->orWhere('payment_status', 'paid');
            });
        };

        $cacheTtl = app()->environment('testing') ? 0 : 60;
        $cached = Cache::remember("admin_dashboard_v3_{$period}", $cacheTtl, function () use ($period, $periodStart, $todayStart, $monthStart, $paidOrConfirmedScope) {
            $paidCond = "(status NOT IN ('pending','cancelled','refunded') OR payment_status = 'paid')";

            $orderAgg = DB::table('orders')->selectRaw("
                COUNT(*) as orders_total,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as orders_today,
                SUM(CASE WHEN status = 'refunded' THEN 1 ELSE 0 END) as refunded,
                COALESCE(SUM(CASE WHEN created_at >= ? AND {$paidCond} THEN total ELSE 0 END), 0) as revenue_today,
                COALESCE(SUM(CASE WHEN created_at >= ? AND {$paidCond} THEN total ELSE 0 END), 0) as revenue_month,
                COALESCE(SUM(CASE WHEN created_at >= ? AND {$paidCond} THEN total ELSE 0 END), 0) as revenue_period,
                COALESCE(AVG(CASE WHEN created_at >= ? AND {$paidCond} THEN total ELSE NULL END), 0) as avg_check
            ", [$todayStart, $todayStart, $monthStart, $periodStart, $periodStart])->first();

            $userAgg = DB::table('users')->selectRaw('COUNT(*) as users_total, COALESCE(SUM(loyalty_points), 0) as loyalty_points')->first();

            $prodAgg = DB::table('products')->selectRaw("
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as products_active,
                SUM(CASE WHEN is_active = 1 AND stock > 0 AND stock < 5 THEN 1 ELSE 0 END) as low_stock,
                SUM(CASE WHEN is_active = 1 AND stock <= 0 THEN 1 ELSE 0 END) as out_of_stock
            ")->first();

            $stats = [
                'orders_today' => (int)($orderAgg->orders_today ?? 0),
                'orders_total' => (int)($orderAgg->orders_total ?? 0),
                'revenue_today' => (float)($orderAgg->revenue_today ?? 0),
                'revenue_month' => (float)($orderAgg->revenue_month ?? 0),
                'revenue_period' => (float)($orderAgg->revenue_period ?? 0),
                'avg_check' => (float)($orderAgg->avg_check ?? 0),
                'refunded' => (int)($orderAgg->refunded ?? 0),
                'users_total' => (int)($userAgg->users_total ?? 0),
                'loyalty_points' => (int)($userAgg->loyalty_points ?? 0),
                'products' => (int)($prodAgg->products_active ?? 0),
                'low_stock' => (int)($prodAgg->low_stock ?? 0),
                'out_of_stock' => (int)($prodAgg->out_of_stock ?? 0),
            ];

            $topProducts = DB::table('order_items')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->select('products.name', 'products.brand', DB::raw('SUM(order_items.qty) as sold'), DB::raw('SUM(order_items.total) as revenue'))
                ->where(function ($q) {
                    $q->whereNotIn('orders.status', ['pending', 'cancelled', 'refunded'])
                      ->orWhere('orders.payment_status', 'paid');
                })
                ->groupBy('order_items.product_id', 'products.name', 'products.brand')
                ->orderBy('sold', 'desc')
                ->limit(5)
                ->get()
                ->map(fn ($row) => [
                    'name' => (string)$row->name,
                    'brand' => (string)$row->brand,
                    'sold' => (int)$row->sold,
                    'revenue' => (float)$row->revenue,
                ])
                ->all();

            $salesData = Order::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(total) as revenue'),
                    DB::raw('COUNT(id) as count')
                )
                ->where('created_at', '>=', $periodStart)
                ->tap($paidOrConfirmedScope)
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date', 'asc')
                ->get()
                ->keyBy('date');

            $chartLabels = [];
            $chartRevenue = [];
            $chartOrders = [];

            for ($i = $period - 1; $i >= 0; $i--) {
                $dateStr = now()->subDays($i)->format('Y-m-d');
                $chartLabels[] = now()->subDays($i)->format('d.m');
                if (isset($salesData[$dateStr])) {
                    $chartRevenue[] = (float)$salesData[$dateStr]->revenue;
                    $chartOrders[] = (int)$salesData[$dateStr]->count;
                } else {
                    $chartRevenue[] = 0.0;
                    $chartOrders[] = 0;
                }
            }

            $categorySales = DB::table('order_items')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->select('categories.name', DB::raw('SUM(order_items.total) as total'))
                ->where(function ($q) {
                    $q->whereNotIn('orders.status', ['pending', 'cancelled', 'refunded'])
                      ->orWhere('orders.payment_status', 'paid');
                })
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('total', 'desc')
                ->limit(4)
                ->get();

            $catLabels = [];
            $catValues = [];
            foreach ($categorySales as $cs) {
                $catLabels[] = $cs->name;
                $catValues[] = round((float)$cs->total, 2);
            }

            return compact('stats', 'topProducts', 'chartLabels', 'chartRevenue', 'chartOrders', 'catLabels', 'catValues');
        });

        $stats = $cached['stats'];
        $topProducts = $cached['topProducts'];
        $chartLabels = $cached['chartLabels'];
        $chartRevenue = $cached['chartRevenue'];
        $chartOrders = $cached['chartOrders'];
        $catLabels = $cached['catLabels'];
        $catValues = $cached['catValues'];

        // Fresh operational lists (not cached so new orders appear immediately)
        $recentOrders = Order::withCount('items')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $lowStockProducts = Product::where('stock', '<', 5)
            ->where('is_active', true)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        $ordersToday = Order::with('items')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        $ordersBefore18Count = $ordersToday->filter(function ($order) {
            return $order->created_at && $order->created_at->format('H:i') <= '18:00';
        })->count();

        $ordersAfter18Count = $ordersToday->count() - $ordersBefore18Count;

        $ordersTodayJson = $ordersToday->map(function ($order) {
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'created_at_formatted' => $order->created_at ? $order->created_at->format('d.m.Y H:i') : '—',
                'time_formatted' => $order->created_at ? $order->created_at->format('H:i') : '',
                'customer_name' => $order->customer_name,
                'customer_phone' => $order->customer_phone,
                'customer_email' => $order->customer_email,
                'delivery_method' => $order->delivery_method,
                'city' => $order->city,
                'address' => $order->address,
                'zip' => $order->zip,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status,
                'subtotal' => (float)$order->subtotal,
                'shipping' => (float)$order->shipping,
                'discount' => (float)$order->discount,
                'total' => (float)$order->total,
                'comment' => $order->comment,
                'admin_note' => $order->admin_note,
                'items' => $order->items->map(fn ($it) => [
                    'name' => $it->name,
                    'brand' => $it->brand,
                    'price' => (float)$it->price,
                    'qty' => (int)$it->qty,
                    'total' => (float)$it->total,
                ])->values(),
            ];
        })->values();

        return view('admin.dashboard', compact(
            'period',
            'stats',
            'recentOrders',
            'ordersToday',
            'ordersTodayJson',
            'ordersBefore18Count',
            'ordersAfter18Count',
            'topProducts',
            'lowStockProducts',
            'chartLabels',
            'chartRevenue',
            'chartOrders',
            'catLabels',
            'catValues'
        ));
    }

    public function featuredProducts(Request $request)
    {
        $search = $request->query('search');
        $query = Product::query()->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('is_featured', 'desc')->orderBy('name', 'asc')->paginate(20)->withQueryString();
        
        return view('admin.featured_products', compact('products', 'search'));
    }

    public function toggleFeaturedProduct(Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);
        return back()->with('success', 'Статус товара в бестселлерах обновлён');
    }

    public function featuredCategories()
    {
        // Active root categories (exclude hidden/demo categories)
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
        return view('admin.featured_categories', compact('categories'));
    }

    public function updateFeaturedCategory(Request $request, Category $category)
    {
        $request->validate([
            'homepage_tag' => 'nullable|string|max:80',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $isFeaturedNow = $request->has('is_featured');

        if ($isFeaturedNow) {
            // Count other featured root categories
            $featuredCount = Category::whereNull('parent_id')
                ->where('is_featured', true)
                ->where('id', '!=', $category->id)
                ->count();

            if ($featuredCount >= 3) {
                return back()->withErrors(['is_featured' => 'Вы не можете выбрать более 3 категорий для показа на главной. Пожалуйста, сначала снимите галочку с другой категории.']);
            }
        }

        $data = [
            'homepage_tag' => $request->homepage_tag,
            'is_featured' => $isFeaturedNow,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        }

        $category->update($data);

        return back()->with('success', 'Настройки категории на главной обновлены');
    }

    public function users(Request $request)
    {
        $search = $request->query('search');
        $query = User::query()
            ->withCount('orders')
            ->withSum(['orders as orders_sum_total' => function ($query) {
                $query->whereNotIn('status', ['cancelled', 'refunded']);
            }], 'total');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('orders_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', compact('users', 'search'));
    }

    public function showUser(User $user)
    {
        $orders = $user->orders()->withCount('items')->latest()->get();
        $transactions = $user->loyaltyTransactions()->latest()->limit(30)->get();
        return view('admin.users_show', compact('user', 'orders', 'transactions'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'loyalty_points' => 'required|integer|min:0',
            'loyalty_tier' => 'required|in:bronze,silver,gold,platinum',
            'points_note' => 'nullable|string|max:255',
        ]);

        $oldPoints = (int)$user->loyalty_points;
        $newPoints = (int)$request->loyalty_points;
        $diff = $newPoints - $oldPoints;

        $user->update([
            'loyalty_points' => $newPoints,
            'loyalty_tier' => $request->loyalty_tier,
            'is_active' => $request->has('is_active'),
        ]);

        if ($diff !== 0) {
            \App\Models\LoyaltyTransaction::create([
                'user_id' => $user->id,
                'order_id' => null,
                'type' => $diff > 0 ? 'earn' : 'expire',
                'points' => $diff,
                'description' => $request->points_note ?: 'Корректировка баланса администратором',
            ]);
        }

        return back()->with('success', 'Данные пользователя обновлены');
    }

    public function destroyUser(User $user)
    {
        if ($user->orders()->exists()) {
            $user->update(['is_active' => false]);
            return redirect()->route('admin.users.index')
                ->with('success', 'У пользователя есть заказы — аккаунт заблокирован вместо удаления.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён');
    }
}
