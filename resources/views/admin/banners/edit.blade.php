@extends('layouts.admin')

@section('title', 'KADIS — Редактировать баннер')
@section('page_title', 'Редактировать баннер')

@section('content')
<div class="card" style="max-width:640px;">
  <form method="POST" action="{{ route('admin.banners.update', $banner->id) }}" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label class="form-label">Текущее изображение</label>
      <div style="margin-bottom:0.8rem;">
        <img src="{{ str_starts_with($banner->image, '/') || str_starts_with($banner->image, 'http') ? $banner->image : asset($banner->image) }}" alt="{{ $banner->title }}" style="max-height:140px; border-radius:4px; border:1px solid var(--border);">
      </div>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-group">
      <label class="form-label">Заголовок *</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Подзаголовок</label>
      <textarea name="subtitle" class="form-control" rows="3">{{ old('subtitle', $banner->subtitle) }}</textarea>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Текст кнопки *</label>
        <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $banner->button_text) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Порядок *</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}" min="0" required>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Ссылка кнопки *</label>
      <input type="text" name="button_url" class="form-control" value="{{ old('button_url', $banner->button_url) }}" required>
    </div>

    <div class="form-group">
      <label class="form-label">Мелкая подпись под кнопкой</label>
      <input type="text" name="note" class="form-control" value="{{ old('note', $banner->note) }}">
    </div>

    <div class="form-group">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" @if($banner->is_active) checked @endif style="accent-color:var(--gold);">
        <span>Показывать в слайдере</span>
      </label>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      <a href="{{ route('admin.banners.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
