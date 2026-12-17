<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeroBanner;
use App\Models\Product;
use App\Models\GiftSet;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        HeroBanner::ensureDefaultsSeeded();
        $heroBanners = HeroBanner::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredProducts = Product::available()
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->where('is_featured', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        if ($categories->isEmpty()) {
            $categories = Category::where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->limit(3)
                ->get();
        }

        $testimonials = Review::where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        if ($testimonials->isEmpty()) {
            $testimonials = collect([
                (object)[
                    'author_name' => 'Анна К.',
                    'author_city' => 'Минск',
                    'rating' => 5,
                    'text' => 'Сыворотка с гиалуроном — просто чудо! Кожа увлажнена весь день. Уже третий флакон покупаю.'
                ],
                (object)[
                    'author_name' => 'Мария Л.',
                    'author_city' => 'Гродно',
                    'rating' => 5,
                    'text' => 'Ночной крем «Бархатная роза» — лучшее, что я пробовала. Утром кожа как шёлк!'
                ],
                (object)[
                    'author_name' => 'Светлана В.',
                    'author_city' => 'Брест',
                    'rating' => 5,
                    'text' => 'Заказываю KADIS уже 2 года. Качество стабильное, доставка быстрая.'
                ],
            ]);
        }

        $currentUser = Auth::user();

        return view('home', compact(
            'heroBanners',
            'featuredProducts',
            'categories',
            'testimonials',
            'currentUser'
        ));
    }

    public function catalogPage(\Illuminate\Http\Request $request)
    {
        $query = Product::available()->where('price', '>', 0);
        $filterTitle = 'Каталог товаров';
        $activeFilters = [];

        // 1. Filter by Category
        $activeCategory = null;
        if ($request->has('category')) {
            $catSlug = $request->query('category');
            $activeCategory = Category::where('slug', $catSlug)->first();
            if ($activeCategory) {
                $filterTitle = $activeCategory->name;
                
                // Get all descendant category IDs (recursive)
                $categoryIds = [$activeCategory->id];
                $subCategories = Category::where('parent_id', $activeCategory->id)->pluck('id')->toArray();
                if (!empty($subCategories)) {
                    $categoryIds = array_merge($categoryIds, $subCategories);
                    $subSubCategories = Category::whereIn('parent_id', $subCategories)->pluck('id')->toArray();
                    if (!empty($subSubCategories)) {
                        $categoryIds = array_merge($categoryIds, $subSubCategories);
                    }
                }

                $query->whereIn('category_id', $categoryIds);
                $activeFilters[] = [
                    'key' => 'category',
                    'label' => $activeCategory->name,
                    'value' => $catSlug
                ];
            }
        }

        // 2. Filter by Brands (Checkbox Array or Single brand query parameter)
        $activeBrands = $request->query('brands', []);
        if (!is_array($activeBrands)) {
            $activeBrands = array_filter(explode(',', $activeBrands));
        }
        $singleBrand = $request->query('brand');
        if ($singleBrand && !in_array($singleBrand, $activeBrands)) {
            $activeBrands[] = $singleBrand;
        }
        $activeBrands = array_values(array_unique(array_filter(array_map(
            fn ($b) => html_entity_decode((string)$b, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            $activeBrands
        ))));

        if (!empty($activeBrands)) {
            $dbBrands = [];
            foreach ($activeBrands as $b) {
                $dbBrands[] = $b;
                $dbBrands[] = htmlspecialchars($b, ENT_QUOTES, 'UTF-8');
                $dbBrands[] = htmlspecialchars($b, ENT_COMPAT, 'UTF-8');
            }
            $query->whereIn('brand', array_unique($dbBrands));
            if (count($activeBrands) === 1) {
                $filterTitle = 'Бренд: ' . $activeBrands[0];
            } else {
                $filterTitle = 'Выбранные бренды';
            }
            foreach ($activeBrands as $b) {
                $activeFilters[] = [
                    'key' => 'brands',
                    'label' => $b,
                    'value' => $b
                ];
            }
        }

        // 3. Filter by Price Range
        $priceMin = $request->query('price_min');
        $priceMax = $request->query('price_max');
        if ($priceMin !== null && $priceMin !== '' && is_numeric($priceMin)) {
            $priceMinVal = max(0.0, (float)$priceMin);
            $priceMin = $priceMinVal > 0 ? (string)$priceMinVal : '';
            if ($priceMinVal > 0) {
                $query->where('price', '>=', $priceMinVal);
                $activeFilters[] = [
                    'key' => 'price_min',
                    'label' => 'от ' . number_format($priceMinVal, 0, ',', ' ') . ' р.',
                    'value' => $priceMinVal
                ];
            }
        } else {
            $priceMin = null;
        }
        if ($priceMax !== null && $priceMax !== '' && is_numeric($priceMax)) {
            $priceMaxVal = max(0.0, (float)$priceMax);
            $priceMax = $priceMaxVal > 0 ? (string)$priceMaxVal : '';
            if ($priceMaxVal > 0) {
                $query->where('price', '<=', $priceMaxVal);
                $activeFilters[] = [
                    'key' => 'price_max',
                    'label' => 'до ' . number_format($priceMaxVal, 0, ',', ' ') . ' р.',
                    'value' => $priceMaxVal
                ];
            }
        } else {
            $priceMax = null;
        }

        // 4. Filter by In-Stock Only
        $inStockOnly = $request->query('in_stock');
        if ($inStockOnly) {
            $query->where('stock', '>', 0);
            $activeFilters[] = [
                'key' => 'in_stock',
                'label' => 'В наличии',
                'value' => 1
            ];
        }

        // 5. Filter by Badge (Хиты / Скидки)
        $activeBadge = $request->query('badge');
        if ($activeBadge) {
            if ($activeBadge === 'Скидка') {
                $query->whereNotNull('price_old');
                $filterTitle = 'Товары со скидкой';
                $activeFilters[] = [
                    'key' => 'badge',
                    'label' => 'Акция',
                    'value' => 'Скидка'
                ];
            } elseif ($activeBadge === 'Хит') {
                $query->where(function ($q) {
                    $q->where('badge', 'Хит')
                      ->orWhere('is_featured', true)
                      ->orWhere('rating', '>=', 4.8);
                });
                $filterTitle = 'Хиты продаж';
                $activeFilters[] = [
                    'key' => 'badge',
                    'label' => 'Хит',
                    'value' => 'Хит'
                ];
            } else {
                $query->where('badge', $activeBadge);
                $filterTitle = $activeBadge;
                $activeFilters[] = [
                    'key' => 'badge',
                    'label' => $activeBadge,
                    'value' => $activeBadge
                ];
            }
        }

        // Map badge to category to display SEO description if activeCategory is null
        if (!$activeCategory && $activeBadge) {
            if ($activeBadge === 'Хит') {
                $activeCategory = Category::where('slug', 'xity-prodazh')->first();
            } elseif ($activeBadge === 'Скидка') {
                $activeCategory = Category::where('slug', 'aktsii')->first();
            } elseif ($activeBadge === 'Новинка' || $activeBadge === 'New') {
                $activeCategory = Category::where('slug', 'novinki')->first();
            }
        }

        // 6. Search
        $search = $request->query('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
            $filterTitle = 'Поиск: "' . $search . '"';
            $activeFilters[] = [
                'key' => 'search',
                'label' => 'Поиск: ' . $search,
                'value' => $search
            ];
        }

        // 7. Sorting
        $sort = $request->query('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Paginate products
        $products = $query->paginate(21)->withQueryString();

        // Get all categories for filter sidebar
        $filterCategories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        // Get all unique brands for filter sidebar (only in-stock active products)
        $filterBrands = Product::available()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand')
            ->map(fn ($b) => html_entity_decode((string)$b, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
            ->unique()
            ->values()
            ->toArray();
        natcasesort($filterBrands);
        $filterBrands = array_values($filterBrands);

        $currentUser = Auth::user();

        return view('catalog', compact(
            'products', 
            'filterCategories', 
            'filterBrands', 
            'filterTitle',
            'activeCategory',
            'activeBrands',
            'activeBadge',
            'priceMin',
            'priceMax',
            'inStockOnly',
            'activeFilters',
            'sort',
            'search',
            'currentUser'
        ));
    }

    public function productDetails($id)
    {
        $product = Product::where('id', $id)
            ->where('is_active', true)
            ->with(['reviews' => function($query) {
                $query->where('is_approved', true)->orderBy('created_at', 'desc');
            }])
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Товар не найден'], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    public function productPage($id)
    {
        $product = Product::where('id', $id)
            ->where('is_active', true)
            ->with(['reviews' => function($query) {
                $query->where('is_approved', true)->orderBy('created_at', 'desc');
            }])
            ->first();

        if (!$product) {
            abort(404, 'Товар не найден');
        }

        // Related products in the same category (only in-stock active products)
        $relatedProducts = Product::available()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('product', compact('product', 'relatedProducts'));
    }

    public function loginPage()
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }
        return view('login');
    }

    public function profilePage()
    {
        $user = Auth::user();
        $orders = $user->orders()->with(['items.product', 'items.giftSet'])->latest()->paginate(3);
        return view('profile', compact('user', 'orders'));
    }

    public function checkoutPage()
    {
        $currentUser = Auth::user();
        return view('checkout', compact('currentUser'));
    }

    public function aboutPage()
    {
        return view('about');
    }

    public function contactsPage()
    {
        return view('contacts');
    }

    public function deliveryPage()
    {
        return view('delivery');
    }

    public function returnsPage()
    {
        return view('returns');
    }

    public function certificatesPage()
    {
        return view('certificates');
    }

    public function handleFallbackRedirect(\Illuminate\Http\Request $request)
    {
        $path = trim($request->getPathInfo(), '/');
        $segments = explode('/', $path);
        $slug = end($segments);

        $redirect = \Illuminate\Support\Facades\DB::table('legacy_redirects')->where('source_slug', $slug)->first();

        if ($redirect) {
            if ($redirect->target_type === 'product') {
                return redirect()->route('product.show', $redirect->target_id)->setStatusCode(301);
            } elseif ($redirect->target_type === 'category') {
                $category = Category::find($redirect->target_id);
                if ($category) {
                    return redirect()->route('catalog', ['category' => $category->slug])->setStatusCode(301);
                }
            } elseif ($redirect->target_type === 'information') {
                $routeMap = [
                    4 => 'about',
                    6 => 'delivery',
                ];
                $targetRoute = $routeMap[$redirect->target_id] ?? null;
                if ($targetRoute) {
                    return redirect()->route($targetRoute)->setStatusCode(301);
                }
            }
        }

        abort(404);
    }
}
