<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SitemapController;

// Import Admin Controllers
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\PromoCodeController as AdminPromoCodeController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\HeroBannerController as AdminHeroBannerController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;

// ==========================================
// CUSTOMER & VISITOR WEB ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [HomeController::class, 'catalogPage'])->name('catalog');
Route::get('/login', [HomeController::class, 'loginPage'])->name('login');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::get('/password/reset', fn () => redirect()->route('password.request'));
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('throttle:5,1');
Route::get('/profile', [HomeController::class, 'profilePage'])->name('profile')->middleware('auth');
Route::get('/checkout', [HomeController::class, 'checkoutPage'])->name('checkout');

// Static Informational Pages
Route::get('/about', [HomeController::class, 'aboutPage'])->name('about');
Route::get('/contacts', [HomeController::class, 'contactsPage'])->name('contacts');
Route::get('/delivery', [HomeController::class, 'deliveryPage'])->name('delivery');
Route::get('/returns', [HomeController::class, 'returnsPage'])->name('returns');
Route::get('/certificates', [HomeController::class, 'certificatesPage'])->name('certificates');

// XML Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

// Product Web & API Routes
Route::get('/product/{id}', [HomeController::class, 'productPage'])->name('product.show');
Route::get('/api/products/{id}', [HomeController::class, 'productDetails']);

// Cart API Routes
Route::get('/api/cart', [CartController::class, 'get']);
Route::post('/api/cart/add', [CartController::class, 'add']);
Route::post('/api/cart/update', [CartController::class, 'update']);
Route::post('/api/cart/remove', [CartController::class, 'remove']);
Route::post('/api/cart/clear', [CartController::class, 'clear']);
Route::post('/api/cart/promo', [CartController::class, 'promo'])->middleware('throttle:15,1');
Route::post('/api/cart/promo/remove', [CartController::class, 'removePromo']);
Route::post('/api/cart/points', [CartController::class, 'applyPoints'])->middleware('auth');
Route::post('/api/cart/points/remove', [CartController::class, 'removePoints'])->middleware('auth');

// Auth API Routes
Route::post('/api/auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/api/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/api/auth/logout', [AuthController::class, 'logout'])->middleware('auth')->name('api.auth.logout');
Route::get('/api/auth/me', [AuthController::class, 'me']);
Route::post('/api/auth/profile', [AuthController::class, 'updateProfile'])->middleware('auth');
Route::post('/api/auth/password', [AuthController::class, 'changePassword'])->middleware('auth');

// Google OAuth Routes
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Quiz API Route
Route::post('/api/quiz/result', [QuizController::class, 'result']);

// Order API Routes
Route::post('/api/order/place', [OrderController::class, 'place'])->middleware('throttle:20,1');
Route::get('/api/order/status', [OrderController::class, 'status'])->middleware('throttle:30,1');
Route::get('/api/order/history', [OrderController::class, 'history'])->middleware('auth');

// Reviews API Routes
Route::get('/api/reviews', [ReviewController::class, 'list']);
Route::get('/api/reviews/products', [ReviewController::class, 'products']);
Route::post('/api/reviews/add', [ReviewController::class, 'add'])->middleware('throttle:10,1');

// Wishlist API Routes
Route::get('/api/wishlist', [WishlistController::class, 'index']);
Route::get('/api/wishlist/ids', [WishlistController::class, 'ids']);
Route::post('/api/wishlist/toggle', [WishlistController::class, 'toggle']);

// Newsletter API Route
Route::post('/api/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:10,1');

// ==========================================
// ADMIN DASHBOARD ROUTES
// ==========================================

// Admin Guest Routes
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post')->middleware('throttle:10,1');
});

// Admin Auth Protected Routes
Route::middleware('auth:admin')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    // Dashboard
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard.alias');

    // Products CRUD
    Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/admin/products/{product}/edit', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::patch('/admin/products/{product}/quick-update', [AdminProductController::class, 'quickUpdate'])->name('admin.products.quick_update');
    Route::post('/admin/products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('admin.products.toggle');
    Route::post('/admin/products/{product}/delete', [AdminProductController::class, 'destroy'])->name('admin.products.delete');

    // Categories CRUD
    Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/admin/categories/{category}/edit', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::post('/admin/categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])->name('admin.categories.toggle');
    Route::post('/admin/categories/{category}/delete', [AdminCategoryController::class, 'destroy'])->name('admin.categories.delete');

    // Brands Management
    Route::get('/admin/brands', [AdminBrandController::class, 'index'])->name('admin.brands.index');
    Route::post('/admin/brands/rename', [AdminBrandController::class, 'rename'])->name('admin.brands.rename');

    // Orders Management
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}/print', [AdminOrderController::class, 'print'])->name('admin.orders.print');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/orders/{order}/update', [AdminOrderController::class, 'update'])->name('admin.orders.update');

    // Homepage blocks management
    Route::get('/admin/featured-products', [AdminDashboardController::class, 'featuredProducts'])->name('admin.featured-products.index');
    Route::post('/admin/featured-products/{product}/toggle', [AdminDashboardController::class, 'toggleFeaturedProduct'])->name('admin.featured-products.toggle');
    Route::get('/admin/featured-categories', [AdminDashboardController::class, 'featuredCategories'])->name('admin.featured-categories.index');
    Route::post('/admin/featured-categories/{category}/update', [AdminDashboardController::class, 'updateFeaturedCategory'])->name('admin.featured-categories.update');

    // Users Management
    Route::get('/admin/users', [AdminDashboardController::class, 'users'])->name('admin.users.index');
    Route::get('/admin/users/{user}', [AdminDashboardController::class, 'showUser'])->name('admin.users.show');
    Route::post('/admin/users/{user}/update', [AdminDashboardController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{user}/delete', [AdminDashboardController::class, 'destroyUser'])->name('admin.users.delete');

    // Reviews Moderation
    Route::get('/admin/reviews', [AdminReviewController::class, 'index'])->name('admin.reviews.index');
    Route::post('/admin/reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::post('/admin/reviews/{review}/unapprove', [AdminReviewController::class, 'unapprove'])->name('admin.reviews.unapprove');
    Route::post('/admin/reviews/{review}/delete', [AdminReviewController::class, 'destroy'])->name('admin.reviews.delete');

    // Hero Banners CRUD
    Route::get('/admin/banners', [AdminHeroBannerController::class, 'index'])->name('admin.banners.index');
    Route::post('/admin/banners', [AdminHeroBannerController::class, 'store'])->name('admin.banners.store');
    Route::get('/admin/banners/{banner}/edit', [AdminHeroBannerController::class, 'edit'])->name('admin.banners.edit');
    Route::post('/admin/banners/{banner}/edit', [AdminHeroBannerController::class, 'update'])->name('admin.banners.update');
    Route::post('/admin/banners/{banner}/toggle', [AdminHeroBannerController::class, 'toggle'])->name('admin.banners.toggle');
    Route::post('/admin/banners/{banner}/delete', [AdminHeroBannerController::class, 'destroy'])->name('admin.banners.delete');

    // Promo Codes CRUD
    Route::get('/admin/promo-codes', [AdminPromoCodeController::class, 'index'])->name('admin.promo_codes.index');
    Route::post('/admin/promo-codes', [AdminPromoCodeController::class, 'store'])->name('admin.promo_codes.store');
    Route::get('/admin/promo-codes/{promoCode}/edit', [AdminPromoCodeController::class, 'edit'])->name('admin.promo_codes.edit');
    Route::post('/admin/promo-codes/{promoCode}/edit', [AdminPromoCodeController::class, 'update'])->name('admin.promo_codes.update');
    Route::post('/admin/promo-codes/{promoCode}/toggle', [AdminPromoCodeController::class, 'toggle'])->name('admin.promo_codes.toggle');
    Route::post('/admin/promo-codes/{promoCode}/delete', [AdminPromoCodeController::class, 'destroy'])->name('admin.promo_codes.delete');

    // Newsletter Subscribers
    Route::get('/admin/newsletter', [AdminSubscriberController::class, 'index'])->name('admin.newsletter.index');
    Route::post('/admin/newsletter/{subscriber}/toggle', [AdminSubscriberController::class, 'toggle'])->name('admin.newsletter.toggle');
    Route::post('/admin/newsletter/{subscriber}/delete', [AdminSubscriberController::class, 'destroy'])->name('admin.newsletter.delete');

    // Store Settings & Admin Profile
    Route::get('/admin/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
    Route::post('/admin/settings/test-telegram', [AdminSettingsController::class, 'testTelegram'])->name('admin.settings.test_telegram');

    Route::get('/admin/profile', [AdminAuthController::class, 'profile'])->name('admin.profile');
    Route::post('/admin/profile', [AdminAuthController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/admin/profile/password', [AdminAuthController::class, 'updatePassword'])->name('admin.profile.password');
});

// Safe fallback for serving public storage files when server symlink has 403/broken permissions
Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    if ($baseDir === false) {
        abort(404);
    }

    $realPath = realpath($baseDir . DIRECTORY_SEPARATOR . ltrim($path, '/\\'));
    if (
        $realPath === false ||
        !str_starts_with($realPath, $baseDir . DIRECTORY_SEPARATOR) ||
        !is_file($realPath)
    ) {
        abort(404);
    }

    return response()->file($realPath, [
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->where('path', '.*');

// Fallback Route for Legacy 301 Redirects
Route::fallback([HomeController::class, 'handleFallbackRedirect']);

