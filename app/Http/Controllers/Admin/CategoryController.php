<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string)$request->query('search', ''));

        $query = Category::with('parent')
            ->withCount(['products', 'children'])
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->paginate(25)->withQueryString();
        $parentOptions = Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']);

        return view('admin.categories.index', compact('categories', 'parentOptions', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'seo_text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $data = [
            'parent_id' => $validated['parent_id'] ?: null,
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name']),
            'sort_order' => $validated['sort_order'],
            'description' => $validated['description'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'seo_text' => $validated['seo_text'] ?? null,
            'is_active' => true,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Категория добавлена');
    }

    public function edit(Category $category)
    {
        $excludedIds = array_merge([$category->id], $this->getDescendantIds($category));
        $categories = Category::whereNotIn('id', $excludedIds)->orderBy('sort_order')->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'seo_text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $newParentId = $validated['parent_id'] ? (int)$validated['parent_id'] : null;
        if ($newParentId !== null) {
            $forbidden = array_merge([$category->id], $this->getDescendantIds($category));
            if (in_array($newParentId, $forbidden, true)) {
                return back()->withErrors(['parent_id' => 'Нельзя выбрать саму категорию или её дочернюю категорию в качестве родительской.']);
            }
        }

        $slug = $category->slug;
        if ($category->name !== $validated['name']) {
            $slug = $this->generateUniqueSlug($validated['name'], $category->id);
        }

        $data = [
            'parent_id' => $newParentId,
            'name' => $validated['name'],
            'slug' => $slug,
            'sort_order' => $validated['sort_order'],
            'description' => $validated['description'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'seo_text' => $validated['seo_text'] ?? null,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($category->image && str_starts_with($category->image, '/storage/')) {
                Storage::disk('public')->delete(ltrim(substr($category->image, strlen('/storage/')), '/'));
            }
            $path = $request->file('image')->store('categories', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Категория обновлена');
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('success', 'Статус категории изменён');
    }

    public function destroy(Category $category)
    {
        if (Product::where('category_id', $category->id)->exists()) {
            return back()->withErrors(['delete' => 'Нельзя удалить категорию, в которой есть товары. Переместите товары в другую категорию или деактивируйте её.']);
        }

        if ($category->children()->exists()) {
            return back()->withErrors(['delete' => 'Нельзя удалить категорию, у которой есть дочерние подкатегории.']);
        }

        if ($category->image && str_starts_with($category->image, '/storage/')) {
            Storage::disk('public')->delete(ltrim(substr($category->image, strlen('/storage/')), '/'));
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Категория удалена');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (
            Category::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function getDescendantIds(Category $category): array
    {
        $ids = [];
        $queue = [$category->id];

        while (!empty($queue)) {
            $children = Category::whereIn('parent_id', $queue)->pluck('id')->toArray();
            $children = array_diff($children, $ids);
            if (empty($children)) {
                break;
            }
            $ids = array_merge($ids, $children);
            $queue = $children;
        }

        return $ids;
    }
}
