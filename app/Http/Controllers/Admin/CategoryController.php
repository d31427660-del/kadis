<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        $slug = Str::slug($request->name);

        $data = [
            'parent_id' => $request->parent_id ?: null,
            'name' => $request->name,
            'slug' => $slug,
            'sort_order' => $request->sort_order,
            'description' => $request->description,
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
        $categories = Category::where('id', '!=', $category->id)->orderBy('sort_order')->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'parent_id' => 'nullable|exists:categories,id',
            'sort_order' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        if ($request->parent_id == $category->id) {
            return back()->withErrors(['parent_id' => 'Категория не может быть своим собственным родителем.']);
        }

        $data = [
            'parent_id' => $request->parent_id ?: null,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'sort_order' => $request->sort_order,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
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
}
