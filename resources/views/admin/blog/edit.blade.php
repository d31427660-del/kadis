@extends('layouts.admin')

@section('title', 'KADIS — Редактировать статью')
@section('page_title', 'Редактировать статью')

@section('content')
<div class="card">
  <form method="POST" action="{{ route('admin.blog.update', $post->id) }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group" style="margin-bottom:1.5rem;">
      <label class="form-label">Изображение статьи</label>
      @if ($post->image)
        <div style="margin-bottom:0.8rem;">
          <img src="{{ $post->image }}" alt="Текущее изображение" style="max-height:100px; border-radius:4px; border:1.5px solid rgba(168,130,62,0.2);">
        </div>
      @endif
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Заголовок статьи *</label>
        <input type="text" name="title" class="form-control" placeholder="Например: Секреты ухода за кожей зимой" value="{{ old('title', $post->title) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Категория</label>
        <input type="text" name="category" class="form-control" placeholder="Например: Уход, Тренды, Советы" value="{{ old('category', $post->category) }}">
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Время чтения (мин.) *</label>
        <input type="number" name="read_time" class="form-control" min="1" value="{{ old('read_time', $post->read_time) }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Дата публикации</label>
        <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
      </div>
    </div>

    <div class="form-group" style="display:flex; gap:1.5rem; align-items:center; margin-bottom:1.5rem;">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_published" value="1" @if($post->is_published) checked @endif style="accent-color:var(--gold);">
        <span>Опубликовано</span>
      </label>
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
        <input type="checkbox" name="is_featured" value="1" @if($post->is_featured) checked @endif style="accent-color:var(--gold);">
        <span>Закрепить на главной</span>
      </label>
    </div>

    <div class="form-group">
      <label class="form-label">Краткий анонс (excerpt)</label>
      <textarea name="excerpt" class="form-control" rows="2" placeholder="Краткое описание для карточки превью">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>

    <div class="form-group">
      <label class="form-label">Текст статьи (HTML поддерживается)</label>
      <textarea name="content" class="form-control" rows="12" placeholder="Полный текст статьи...">{{ old('content', $post->content) }}</textarea>
    </div>

    <div style="margin-top:2rem; display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      <a href="{{ route('admin.blog.index') }}" class="btn">Отмена</a>
    </div>
  </form>
</div>
@endsection
