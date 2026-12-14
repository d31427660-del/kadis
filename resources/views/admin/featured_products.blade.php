@extends('layouts.admin')

@section('title', 'KADIS — Управление бестселлерами')
@section('page_title', 'Бестселлеры на главной')

@section('content')
<div style="display:flex; gap:1rem; margin-bottom:1.5rem; align-items:center; justify-content: space-between;">
  <form method="GET" style="display:flex; gap:.8rem; flex:1; align-items: center;">
    <input type="text" name="search" class="form-control" placeholder="Поиск товара..." value="{{ $search }}" style="max-width:300px; margin-bottom: 0;">
    <button type="submit" class="btn btn-primary">Найти</button>
    @if ($search)
      <a href="{{ route('admin.featured-products.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
</div>

<div class="card">
  <div class="card-title">Список товаров и управление их отображением в секции «Бестселлеры»</div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Товар</th>
          <th>Категория</th>
          <th>Цена</th>
          <th>Статус</th>
          <th>Действие</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td>
            <div style="display:flex; align-items:center; gap:10px;">
              @if ($p->image)
                <img src="{{ $p->image }}" style="width:36px; height:36px; object-fit:cover; border-radius:4px; border:1px solid var(--border);">
              @else
                <div style="width:36px; height:36px; background:#eee; border-radius:4px; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:10px;">no img</div>
              @endif
              <div>
                <div class="td-name">{{ $p->name }}</div>
                <div style="font-size:.7rem; color:#7A5A62;">{{ $p->brand }} · {{ $p->sku }}</div>
              </div>
            </div>
          </td>
          <td>{{ $p->category->name ?? 'Без категории' }}</td>
          <td class="td-price">{{ number_format($p->price, 2, ',', ' ') }} р.</td>
          <td>
            @if ($p->is_featured)
              <span class="badge" style="background:#FFF3CD; color:#856404; font-weight:600;">★ Бестселлер</span>
            @else
              <span class="badge" style="background:#f4f4f4; color:#666;">Обычный</span>
            @endif
          </td>
          <td>
            <form method="POST" action="{{ route('admin.featured-products.toggle', $p->id) }}">
              @csrf
              @if ($p->is_featured)
                <button type="submit" class="btn btn-danger btn-sm" style="width:160px;">Убрать с главной</button>
              @else
                <button type="submit" class="btn btn-primary btn-sm" style="width:160px; background:var(--gold); border-color:var(--gold);">Добавить на главную</button>
              @endif
            </form>
          </td>
        </tr>
        @endforeach
        @if ($products->isEmpty())
          <tr><td colspan="6" style="text-align:center; padding:2rem; color:#7a5a62;">Товаров не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>
  
  @if ($products->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px;">
      {{-- Previous Page Link --}}
      @if ($products->onFirstPage())
        <span style="padding:8px 16px; background:#f4f4f4; color:#aaa; border-radius:4px; border:1px solid #ddd; cursor:not-allowed; font-size:12px; font-weight:600;">« Назад</span>
      @else
        <a href="{{ $products->previousPageUrl() }}" style="padding:8px 16px; background:#fff; color:var(--dark); border-radius:4px; border:1px solid var(--border); text-decoration:none; font-size:12px; font-weight:600; transition:all 0.2s;" onmouseover="this.style.background='var(--gold)'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='var(--dark)';">« Назад</a>
      @endif

      {{-- Page Info --}}
      <span style="font-size:13px; color:var(--mid); font-family:var(--font);">
        Страница {{ $products->currentPage() }} из {{ $products->lastPage() }}
      </span>

      {{-- Next Page Link --}}
      @if ($products->hasMorePages())
        <a href="{{ $products->nextPageUrl() }}" style="padding:8px 16px; background:#fff; color:var(--dark); border-radius:4px; border:1px solid var(--border); text-decoration:none; font-size:12px; font-weight:600; transition:all 0.2s;" onmouseover="this.style.background='var(--gold)'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='var(--dark)';">Вперед »</a>
      @else
        <span style="padding:8px 16px; background:#f4f4f4; color:#aaa; border-radius:4px; border:1px solid #ddd; cursor:not-allowed; font-size:12px; font-weight:600;">Вперед »</span>
      @endif
    </div>
  @endif
</div>
@endsection
