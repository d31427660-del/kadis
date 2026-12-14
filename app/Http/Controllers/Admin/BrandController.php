<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->query('search', ''));

        $rows = Product::query()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->select(
                'brand',
                DB::raw('COUNT(*) as total_products'),
                DB::raw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_products')
            )
            ->groupBy('brand')
            ->get()
            ->map(function ($row) {
                $raw = $row->getRawOriginal('brand');
                return (object)[
                    'raw_brand' => $raw,
                    'display_brand' => html_entity_decode((string)$raw, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    'total_products' => (int)$row->total_products,
                    'active_products' => (int)$row->active_products,
                ];
            });

        if ($search !== '') {
            $lower = mb_strtolower($search);
            $rows = $rows->filter(fn ($r) => str_contains(mb_strtolower($r->display_brand), $lower));
        }

        $brands = $rows->sortBy('display_brand', SORT_NATURAL | SORT_FLAG_CASE)->values();

        return view('admin.brands.index', compact('brands', 'search'));
    }

    public function rename(Request $request)
    {
        $request->validate([
            'old_brand' => 'required|string|max:150',
            'new_brand' => 'required|string|max:100',
        ]);

        $newBrand = trim($request->new_brand);
        $updated = Product::where('brand', $request->old_brand)->update(['brand' => $newBrand]);

        return back()->with('success', "Бренд обновлён для {$updated} товаров");
    }
}
