<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroBannerController extends Controller
{
    public function index()
    {
        HeroBanner::ensureDefaultsSeeded();
        $banners = HeroBanner::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:500',
            'button_text' => 'required|string|max:60',
            'button_url' => 'required|string|max:255',
            'note' => 'nullable|string|max:200',
            'sort_order' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.required' => 'Загрузите изображение для баннера.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $path = $request->file('image')->store('banners', 'public');
        @chmod(storage_path('app/public/' . $path), 0644);

        HeroBanner::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'],
            'button_url' => $validated['button_url'],
            'note' => $validated['note'] ?? null,
            'image' => '/storage/' . $path,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Баннер добавлен');
    }

    public function edit(HeroBanner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, HeroBanner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:500',
            'button_text' => 'required|string|max:60',
            'button_url' => 'required|string|max:255',
            'note' => 'nullable|string|max:200',
            'sort_order' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
        ]);

        $data = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'],
            'button_url' => $validated['button_url'],
            'note' => $validated['note'] ?? null,
            'sort_order' => $validated['sort_order'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($banner->image && str_starts_with($banner->image, '/storage/')) {
                Storage::disk('public')->delete(ltrim(substr($banner->image, strlen('/storage/')), '/'));
            }
            $path = $request->file('image')->store('banners', 'public');
            @chmod(storage_path('app/public/' . $path), 0644);
            $data['image'] = '/storage/' . $path;
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Баннер обновлён');
    }

    public function toggle(HeroBanner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        return back()->with('success', 'Статус баннера изменён');
    }

    public function destroy(HeroBanner $banner)
    {
        if ($banner->image && str_starts_with($banner->image, '/storage/')) {
            Storage::disk('public')->delete(ltrim(substr($banner->image, strlen('/storage/')), '/'));
        }
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Баннер удалён');
    }
}
