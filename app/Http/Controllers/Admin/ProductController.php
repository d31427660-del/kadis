<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $catFilter = (int)$request->query('cat');
        $brandFilter = trim((string)$request->query('brand', ''));
        $stockFilter = (string)$request->query('stock_filter', '');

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

        if ($brandFilter !== '') {
            $query->where('brand', $brandFilter);
        }

        match ($stockFilter) {
            'out' => $query->where('stock', '<=', 0),
            'low' => $query->where('stock', '>', 0)->where('stock', '<', 5),
            'active' => $query->where('is_active', true),
            'hidden' => $query->where('is_active', false),
            'featured' => $query->where('is_featured', true),
            default => null,
        };

        $products = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
        $categories = Category::with('parent')->where('is_active', true)->orderBy('sort_order')->get();
        $brands = Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('admin.products.index', compact(
            'products',
            'categories',
            'brands',
            'search',
            'catFilter',
            'brandFilter',
            'stockFilter'
        ));
    }

    public function create()
    {
        $categories = Category::with('parent')->where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $slug = $this->generateUniqueSlug($validated['name']);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $validated['image'] = '/storage/' . $path;
        }

        Product::create(array_merge($validated, [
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
        $validated = $request->validate([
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $slug = $product->slug;
        if ($product->name !== $validated['name']) {
            $slug = $this->generateUniqueSlug($validated['name'], $product->id);
        }

        unset($validated['image']);
        if ($request->hasFile('image')) {
            $this->deleteStoredImage($product->image);
            $path = $request->file('image')->store('products', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $validated['image'] = '/storage/' . $path;
        }

        $product->update(array_merge($validated, [
            'slug' => $slug,
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active'),
        ]));

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён');
    }

    public function quickUpdate(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'price_old' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
        ], [
            'price.required' => 'Укажите цену.',
            'price_old.gt' => 'Старая цена должна быть строго больше текущей.',
            'stock.required' => 'Укажите остаток.',
        ]);

        $product->update([
            'price' => $validated['price'],
            'price_old' => $validated['price_old'] ?: null,
            'stock' => $validated['stock'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Сохранено',
            'price' => (float)$product->price,
            'price_old' => $product->price_old ? (float)$product->price_old : null,
            'stock' => (int)$product->stock,
        ]);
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

        $this->deleteStoredImage($product->image);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Товар удалён');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $counter = 2;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function deleteStoredImage(?string $imageUrl): void
    {
        if ($imageUrl && str_starts_with($imageUrl, '/storage/')) {
            $relative = ltrim(substr($imageUrl, strlen('/storage/')), '/');
            Storage::disk('public')->delete($relative);
        }
    }
}
