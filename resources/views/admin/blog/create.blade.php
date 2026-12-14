@extends('layouts.admin')

@section('title', 'KADIS — Написать статью')
@section('page_title', 'Написать статью')

@section('content')
<div class="card">
  <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group" style="margin-bottom:1.5rem;">
      <label class="form-label">Изображение статьи</label>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Заголовок статьи *</label>
        <input type="text" name="title" class="form-control" placeholder="Например: Секреты ухода за кожей зимой" value="{{ old('title') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Категория</label>
        <input type="text" name="category" class="form-control" placeholder="Например: Уход, Тренды, Советы" value="{{ old('category') }}">
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Время чтения (мин.) *</label>
        <input type="number" name="read_time" class="form-control" min="1" value="{{ old('read_time', 5) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Дата публикации (оставьте пустым для немедленной публикации)</label>
        <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at') }}">
      </div>
    </div>

    <div class="form-group" style="display:flex; gap:1.5rem; align-items:center; margin-bottom:1.5rem;">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_published" value="1" checked style="accent-color:var(--gold);">
        <span>Опубликовать сразу</span>
      </label>
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_featured" value="1" style="accent-color:var(--gold);">
        <span>Закрепить на главной</span>
      </label>
    </div>

    <div class="form-group">
      <label class="form-label">Краткий анонс (excerpt)</label>
      <textarea name="excerpt" class="form-control" rows="2" placeholder="Краткое описание для карточки превью">{{ old('excerpt') }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">Текст статьи (HTML поддерживается)</label>
      <textarea name="content" class="form-control" rows="12" placeholder="Полный текст статьи...">{{ old('content') }}</textarea>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Опубликовать</button>
      <a href="{{ route('admin.blog.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
