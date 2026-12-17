@extends('layouts.admin')

@section('title', 'KADIS — Редактировать категорию')
@section('page_title', 'Редактировать категорию')

@section('content')
<div class="card" style="max-width:500px;">
  <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label class="form-label">Изображение категории</label>
      @if ($category->image)
        <div style="margin-bottom:0.8rem;">
          <img src="{{ $category->image }}" alt="Текущее изображение" style="max-height:100px; border-radius:4px; border:1.5px solid rgba(168,130,62,0.2);">
        </div>
      @endif
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-group">
      <label class="form-label">Название *</label>
      <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Родительская категория</label>
      <select name="parent_id" class="form-control">
        <option value="">-- Нет (Корневая) --</option>
        @foreach ($categories as $c)
          <option value="{{ $c->id }}" @if(old('parent_id', $category->parent_id) == $c->id) selected @endif>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label class="form-label">Порядок сортировки *</label>
      <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order) }}" min="0" required>
    </div>

    <div class="form-group">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">SEO Meta Title</label>
      <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $category->meta_title) }}">
    </div>

    <div class="form-group">
      <label class="form-label">SEO Meta Description</label>
      <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $category->meta_description) }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">SEO-текст внизу каталога</label>
      <textarea name="seo_text" class="form-control" rows="3">{{ old('seo_text', $category->seo_text) }}</textarea>
    </div>

    <div class="form-group">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" @if($category->is_active) checked @endif style="accent-color:var(--gold);">
        <span>Активна</span>
      </label>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      <a href="{{ route('admin.categories.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
