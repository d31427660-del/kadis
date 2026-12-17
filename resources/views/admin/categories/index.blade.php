@extends('layouts.admin')

@section('title', 'KADIS — Категории')
@section('page_title', 'Категории каталога')

@section('content')
<div class="admin-split-grid">

  <!-- Quick Add Category Form -->
  <div class="card">
    <div class="card-title">Добавить категорию</div>
    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label class="form-label">Название *</label>
        <input type="text" name="name" class="form-control" placeholder="Например: Лицо" required>
      </div>
      <div class="form-group">
        <label class="form-label">Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="form-group">
        <label class="form-label">Родительская категория</label>
        <select name="parent_id" class="form-control">
          <option value="">-- Нет (Корневая) --</option>
          @foreach ($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Порядок сортировки *</label>
        <input type="number" name="sort_order" class="form-control" value="0" min="0" required>
      </div>
      <div class="form-group">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Описание категории..."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">SEO Meta Title</label>
        <input type="text" name="meta_title" class="form-control" placeholder="Заголовок для поисковиков">
      </div>
      <div class="form-group">
        <label class="form-label">SEO Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="2" placeholder="Описание для сниппета в Google/Яндекс"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">SEO-текст внизу каталога</label>
        <textarea name="seo_text" class="form-control" rows="2" placeholder="Текст для нижней части страницы категории..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Создать категорию</button>
    </form>
  </div>

  <!-- Categories Table -->
  <div class="card">
    <div class="card-title">Список категорий</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Порядок</th>
            <th>Название</th>
            <th>Родительская категория</th>
            <th>Slug</th>
            <th>Активна</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($categories as $cat)
          <tr>
            <td>{{ $cat->sort_order }}</td>
            <td style="display:flex; align-items:center; gap:0.5rem;">
              @if ($cat->image)
                <img src="{{ $cat->image }}" alt="" onerror="this.style.display='none'" style="width:30px; height:30px; border-radius:3px; object-fit:cover; border:0.5px solid rgba(168,130,62,0.2); flex-shrink:0;">
              @else
                <div style="width:30px; height:30px; border-radius:3px; background:#FAF5EF; border:0.5px solid rgba(168,130,62,0.1); display:flex; align-items:center; justify-content:center; font-size:0.65rem; color:var(--text-muted);">—</div>
              @endif
              <strong>{{ $cat->name }}</strong>
            </td>
            <td>{{ $cat->parent ? $cat->parent->name : '—' }}</td>
            <td>{{ $cat->slug }}</td>
            <td>
              <span class="badge" style="background:{{ $cat->is_active ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $cat->is_active ? '#155724' : '#721C24' }}">
                {{ $cat->is_active ? 'Да' : 'Нет' }}
              </span>
            </td>
            <td>
              <div style="display:flex; gap:.4rem; flex-wrap:nowrap;">
                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-secondary btn-sm">Ред.</a>
                <form method="POST" action="{{ route('admin.categories.toggle', $cat->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-secondary btn-sm">{{ $cat->is_active ? 'Деактивировать' : 'Активировать' }}</button>
                </form>
                @if(($cat->products_count ?? 0) === 0 && ($cat->children_count ?? 0) === 0)
                  <form method="POST" action="{{ route('admin.categories.delete', $cat->id) }}" style="display:inline;" onsubmit="return confirm('Удалить пустую категорию «{{ $cat->name }}»?')">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
          @if ($categories->isEmpty())
          <tr><td colspan="5" style="text-align:center; color:#7A5A62; padding:2rem;">Категорий нет</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
