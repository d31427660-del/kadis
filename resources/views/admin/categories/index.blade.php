@extends('layouts.admin')

@section('title', 'KADIS — Категории')
@section('page_title', 'Категории каталога')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск по названию или slug..." value="{{ $search ?? '' }}" style="max-width:280px;">
    <button type="submit" class="btn btn-primary">Найти</button>
    @if (!empty($search))
      <a href="{{ route('admin.categories.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
  <button type="button" class="btn btn-primary" onclick="const el=document.getElementById('addCategoryPanel'); el.open = !el.open;">+ Добавить категорию</button>
</div>

<details id="addCategoryPanel" class="card" style="margin-bottom:1.25rem;" @if($errors->any()) open @endif>
  <summary style="cursor:pointer; font-size:14px; font-weight:500; color:var(--dark); list-style:none;">➕ Новая категория</summary>
  <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" style="margin-top:16px;">
    @csrf
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Название *</label>
        <input type="text" name="name" class="form-control" placeholder="Например: Лицо" required>
      </div>
      <div class="form-group">
        <label class="form-label">Родительская категория</label>
        <select name="parent_id" class="form-control">
          <option value="">-- Нет (Корневая) --</option>
          @foreach ($parentOptions as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="form-group">
        <label class="form-label">Порядок сортировки *</label>
        <input type="number" name="sort_order" class="form-control" value="0" min="0" required>
      </div>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">SEO Meta Title</label>
        <input type="text" name="meta_title" class="form-control" placeholder="Заголовок для поисковиков">
      </div>
      <div class="form-group">
        <label class="form-label">Описание</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Описание категории..."></textarea>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Создать категорию</button>
  </form>
</details>

<div class="card">
  <div class="card-title">Список категорий ({{ $categories->total() }})</div>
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
          <td>
            <div style="display:flex; align-items:center; gap:0.5rem;">
              @if ($cat->image)
                <img src="{{ $cat->image }}" alt="" loading="lazy" decoding="async" onerror="this.style.display='none'" style="width:28px; height:28px; border-radius:3px; object-fit:cover; border:1px solid var(--border); flex-shrink:0;">
              @endif
              <strong>{{ $cat->name }}</strong>
            </div>
          </td>
          <td>{{ $cat->parent ? $cat->parent->name : '—' }}</td>
          <td style="font-size:11px; color:var(--light);">{{ $cat->slug }}</td>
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
                <button type="submit" class="btn btn-secondary btn-sm">{{ $cat->is_active ? 'Скрыть' : 'Показать' }}</button>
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
        <tr><td colspan="6" style="text-align:center; color:#7A5A62; padding:2rem;">Категорий не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>

  @if ($categories->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px; flex-wrap:wrap;">
      @if ($categories->onFirstPage())
        <span class="btn" style="opacity:.45; cursor:not-allowed;">« Назад</span>
      @else
        <a href="{{ $categories->previousPageUrl() }}" class="btn">« Назад</a>
      @endif
      <span style="font-size:12px; color:var(--mid);">Страница {{ $categories->currentPage() }} из {{ $categories->lastPage() }} (всего: {{ $categories->total() }})</span>
      @if ($categories->hasMorePages())
        <a href="{{ $categories->nextPageUrl() }}" class="btn">Вперёд »</a>
      @else
        <span class="btn" style="opacity:.45; cursor:not-allowed;">Вперёд »</span>
      @endif
    </div>
  @endif
</div>
@endsection
