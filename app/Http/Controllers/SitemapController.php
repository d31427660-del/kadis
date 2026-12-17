<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [];

        // 1. Static Pages
        $staticRoutes = ['home', 'catalog', 'about', 'contacts', 'delivery', 'returns', 'certificates'];
        foreach ($staticRoutes as $route) {
            $urls[] = [
                'loc' => route($route),
                'priority' => ($route === 'home') ? '1.0' : '0.8',
                'changefreq' => 'daily',
            ];
        }

        // 2. Categories
        $categories = Category::where('is_active', true)->get();
        foreach ($categories as $cat) {
            $urls[] = [
                'loc' => route('catalog') . '?category=' . urlencode($cat->slug),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $cat->updated_at ? $cat->updated_at->format('Y-m-d') : date('Y-m-d'),
            ];
        }

        // 3. Products (only in-stock active products)
        $products = Product::available()->get();
        foreach ($products as $prod) {
            $urls[] = [
                'loc' => route('product.show', $prod->id),
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'lastmod' => $prod->updated_at ? $prod->updated_at->format('Y-m-d') : date('Y-m-d'),
            ];
        }

        // Build XML content
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($url['loc']) . '</loc>';
            $xml .= '<lastmod>' . ($url['lastmod'] ?? date('Y-m-d')) . '</lastmod>';
            $xml .= '<changefreq>' . htmlspecialchars($url['changefreq']) . '</changefreq>';
            $xml .= '<priority>' . htmlspecialchars($url['priority']) . '</priority>';
            $xml .= '</url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }
}
