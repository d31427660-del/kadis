@extends('layouts.admin')

@section('title', 'KADIS — Товары')
@section('page_title', 'Товары')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск..." value="{{ $search }}" style="max-width:260px;">
    <select name="cat" class="form-control" style="width:210px;">
      <option value="">Все категории</option>
      @foreach ($categories as $cat)
        <option value="{{ $cat->id }}" @if($catFilter == $cat->id) selected @endif>{{ $cat->parent ? $cat->parent->name . ' / ' : '' }}{{ $cat->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Найти</button>
    @if ($search || $catFilter)
      <a href="{{ route('admin.products.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Добавить товар</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Название</th>
          <th>Категория</th>
          <th>Цена</th>
          <th>Склад</th>
          <th>Статус</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td>
            <div class="td-name">{{ $p->name }}</div>
            <div style="font-size:.7rem; color:#7A5A62;">{{ $p->brand }} @if($p->sku) · {{ $p->sku }} @endif</div>
          </td>
          <td>{{ $p->category ? $p->category->name : '—' }}</td>
          <td class="td-price">
            {{ number_format($p->price, 2, ',', ' ') }} р.
            @if ($p->price_old)
              <br><span style="font-size:.7rem; text-decoration:line-through; color:#7A5A62;">{{ number_format($p->price_old, 2, ',', ' ') }} р.</span>
            @endif
          </td>
          <td>
            <span @if($p->stock < 5) style="color:#e74c3c; font-weight:600;" @endif>{{ $p->stock }}</span>
          </td>
          <td>
            <span class="badge" style="background:{{ $p->is_active ? '#D4EDDA' : '#F8D7DA' }}; color:{{ $p->is_active ? '#155724' : '#721C24' }}">
              {{ $p->is_active ? 'Активен' : 'Скрыт' }}
            </span>
            @if ($p->is_featured)
              <span class="badge" style="background:#FFF3CD; color:#856404; margin-left:.3rem;">Главная</span>
            @endif
          </td>
          <td>
            <div style="display:flex; gap:.4rem;">
              <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-secondary btn-sm">Ред.</a>
              <form method="POST" action="{{ route('admin.products.toggle', $p->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">{{ $p->is_active ? 'Скрыть' : 'Показать' }}</button>
              </form>
              <form method="POST" action="{{ route('admin.products.delete', $p->id) }}" style="display:inline;" onsubmit="return confirm('Удалить этот товар? (Если товар участвовал в заказах, он будет скрыт с витрины)')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
        @if ($products->isEmpty())
        <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Товаров не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>

  @if ($products->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px; flex-wrap:wrap;">
      @if ($products->onFirstPage())
        <span class="btn" style="opacity:.45; cursor:not-allowed;">« Назад</span>
      @else
        <a href="{{ $products->previousPageUrl() }}" class="btn">« Назад</a>
      @endif
      <span style="font-size:12px; color:var(--mid);">Страница {{ $products->currentPage() }} из {{ $products->lastPage() }} (всего: {{ $products->total() }})</span>
      @if ($products->hasMorePages())
        <a href="{{ $products->nextPageUrl() }}" class="btn">Вперёд »</a>
      @else
        <span class="btn" style="opacity:.45; cursor:not-allowed;">Вперёд »</span>
      @endif
    </div>
  @endif
</div>
@endsection
