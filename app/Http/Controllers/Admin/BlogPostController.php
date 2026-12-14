<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'read_time' => 'required|integer|min:1',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        $slug = Str::slug($request->title);
        $count = BlogPost::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }
        $imagePath = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blog', 'public');
            $imagePath = '/storage/' . $path;
        }

        BlogPost::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'read_time' => $request->read_time,
            'image' => $imagePath,
            'is_featured' => $request->has('is_featured'),
            'is_published' => $request->has('is_published'),
            'published_at' => $request->published_at ?: now(),
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Статья добавлена');
    }

    public function edit(BlogPost $blog)
    {
        return view('admin.blog.edit', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'read_time' => 'required|integer|min:1',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image',
        ], [
            'image.image' => 'Файл должен быть изображением.',
        ]);

        $slug = $blog->slug;
        if ($blog->title !== $request->title) {
            $slug = Str::slug($request->title);
            $count = BlogPost::where('slug', 'like', "{$slug}%")->where('id', '!=', $blog->id)->count();
            if ($count > 0) {
                $slug = "{$slug}-" . ($count + 1);
            }
        }

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blog', 'public');
            $imagePath = '/storage/' . $path;
        }

        $blog->update([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'read_time' => $request->read_time,
            'image' => $imagePath,
            'is_featured' => $request->has('is_featured'),
            'is_published' => $request->has('is_published'),
            'published_at' => $request->published_at ?: $blog->published_at,
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Статья обновлена');
    }

    public function toggle(BlogPost $blog)
    {
        $blog->update(['is_published' => !$blog->is_published]);
        return back()->with('success', 'Статус публикации изменён');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Статья удалена');
    }
}
