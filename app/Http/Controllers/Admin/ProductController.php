<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $catFilter = (int)$request->query('cat');

        $query = Product::query()->with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($catFilter) {
            $query->where('category_id', $catFilter);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
        $categories = Category::with('parent')->where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'catFilter'));
    }

    public function create()
    {
        $categories = Category::with('parent')->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_old' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'badge' => 'nullable|string|max:50',
            'volume_ml' => 'nullable|integer|min:0',
            'weight_g' => 'nullable|integer|min:0',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        $slug = Str::slug($request->name);
        // Ensure unique slug
        $count = Product::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }
        $data = $request->all();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        }

        Product::create(array_merge($data, [
            'slug' => $slug,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.products.index')->with('success', 'Товар добавлен');
    }

    public function edit(Product $product)
    {
        $categories = Category::with('parent')->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_old' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'badge' => 'nullable|string|max:50',
            'volume_ml' => 'nullable|integer|min:0',
            'weight_g' => 'nullable|integer|min:0',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        $slug = $product->slug;
        if ($product->name !== $request->name) {
            $slug = Str::slug($request->name);
            $count = Product::where('slug', 'like', "{$slug}%")->where('id', '!=', $product->id)->count();
            if ($count > 0) {
                $slug = "{$slug}-" . ($count + 1);
            }
        }

        $data = $request->all();
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        } else {
            $data['image'] = $product->image;
        }

        $product->update(array_merge($data, [
            'slug' => $slug,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Статус товара изменён');
    }

    public function destroy(Product $product)
    {
        $hasOrders = \App\Models\OrderItem::where('product_id', $product->id)->exists();
        if ($hasOrders) {
            $product->update(['is_active' => false]);
            return redirect()->route('admin.products.index')
                ->with('success', 'Товар присутствует в заказах и был деактивирован (скрыт с витрины)');
        }

        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Товар удалён');
    }
}
