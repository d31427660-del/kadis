<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            \URL::forceScheme('https');
        }

        view()->composer('layouts.app', function ($view) {
            // 1. Categories Hierarchy
            $menuCategories = \App\Models\Category::whereNull('parent_id')
                ->where('is_active', true)
                ->with(['children' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order')
                      ->with(['children' => function ($q2) {
                          $q2->where('is_active', true)->orderBy('sort_order');
                      }]);
                }])
                ->orderBy('sort_order')
                ->get();

            // 2. Brands alphabetically grouped
            $rawBrands = \App\Models\Product::where('is_active', true)
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->select('brand')
                ->distinct()
                ->pluck('brand')
                ->map(fn ($b) => trim(html_entity_decode((string)$b, ENT_QUOTES | ENT_HTML5, 'UTF-8')))
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            usort($rawBrands, 'strcasecmp');

            $menuBrands = [];
            foreach ($rawBrands as $brand) {
                $firstLetter = mb_strtoupper(mb_substr(trim($brand), 0, 1));
                if ($firstLetter !== '') {
                    $menuBrands[$firstLetter][] = $brand;
                }
            }

            // 3. Product count per category
            $categoryCounts = \Illuminate\Support\Facades\DB::table('products')
                ->where('is_active', true)
                ->groupBy('category_id')
                ->select('category_id', \DB::raw('count(*) as count'))
                ->pluck('count', 'category_id')
                ->toArray();

            $view->with(compact('menuCategories', 'menuBrands', 'categoryCounts'));
        });
    }
}
