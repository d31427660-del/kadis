@extends('layouts.admin')

@section('title', 'KADIS — Товары')
@section('page_title', 'Товары')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск по названию, SKU, бренду..." value="{{ $search }}" style="max-width:240px;">
    <select name="cat" class="form-control" style="width:190px;">
      <option value="">Все категории</option>
      @foreach ($categories as $cat)
        <option value="{{ $cat->id }}" @if($catFilter == $cat->id) selected @endif>{{ $cat->parent ? $cat->parent->name . ' / ' : '' }}{{ $cat->name }}</option>
      @endforeach
    </select>
    <select name="brand" class="form-control" style="width:165px;">
      <option value="">Все бренды</option>
      @foreach ($brands as $b)
        <option value="{{ $b }}" @if(($brandFilter ?? '') === $b) selected @endif>{{ $b }}</option>
      @endforeach
    </select>
    <select name="stock_filter" class="form-control" style="width:175px;">
      <option value="">Все товары</option>
      <option value="low" @if(($stockFilter ?? '') === 'low') selected @endif>Мало на складе (1–4)</option>
      <option value="out" @if(($stockFilter ?? '') === 'out') selected @endif>Нет в наличии (0)</option>
      <option value="active" @if(($stockFilter ?? '') === 'active') selected @endif>Только активные</option>
      <option value="hidden" @if(($stockFilter ?? '') === 'hidden') selected @endif>Скрытые</option>
      <option value="featured" @if(($stockFilter ?? '') === 'featured') selected @endif>Бестселлеры (на главной)</option>
    </select>
    <button type="submit" class="btn btn-primary">Найти</button>
    @if ($search || $catFilter || ($brandFilter ?? '') || ($stockFilter ?? ''))
      <a href="{{ route('admin.products.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
  <div style="display:flex; gap:8px; flex-wrap:wrap;">
    <a href="{{ route('admin.brands.index') }}" class="btn">🏷️ Бренды</a>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Добавить товар</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Название</th>
          <th>Категория</th>
          <th>Цена / Старая цена (р.)</th>
          <th>Склад (шт.)</th>
          <th>Статус</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $p)
        <tr id="prod-row-{{ $p->id }}">
          <td>{{ $p->id }}</td>
          <td>
            <div class="td-name">{{ $p->name }}</div>
            <div style="font-size:.7rem; color:#7A5A62;">{{ $p->brand }} @if($p->sku) · {{ $p->sku }} @endif</div>
          </td>
          <td>{{ $p->category ? $p->category->name : '—' }}</td>
          <td>
            <div style="display:flex; gap:6px; align-items:center; flex-wrap:nowrap;">
              <input type="number" step="0.01" min="0" value="{{ $p->price }}" class="form-control quick-price" data-id="{{ $p->id }}" style="width:82px; padding:5px 7px; font-size:12px;" title="Текущая цена">
              <input type="number" step="0.01" min="0" value="{{ $p->price_old }}" placeholder="Старая" class="form-control quick-price-old" data-id="{{ $p->id }}" style="width:76px; padding:5px 7px; font-size:11px; color:var(--mid);" title="Старая цена">
            </div>
          </td>
          <td>
            <div style="display:flex; gap:6px; align-items:center; flex-wrap:nowrap;">
              <input type="number" min="0" value="{{ $p->stock }}" class="form-control quick-stock" data-id="{{ $p->id }}" style="width:66px; padding:5px 7px; font-size:12px; {{ $p->stock < 5 ? 'border-color:#e74c3c; color:#e74c3c; font-weight:600;' : '' }}" title="Остаток на складе">
              <button type="button" onclick="quickSaveProduct({{ $p->id }}, this)" class="btn btn-sm" title="Сохранить цену и остаток" style="white-space:nowrap;">💾</button>
            </div>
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
            <div style="display:flex; gap:.35rem; flex-wrap:nowrap;">
              <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-secondary btn-sm">Ред.</a>
              <form method="POST" action="{{ route('admin.featured-products.toggle', $p->id) }}" style="display:inline;" title="{{ $p->is_featured ? 'Убрать из бестселлеров' : 'Добавить в бестселлеры на главной' }}">
                @csrf
                <button type="submit" class="btn btn-sm" style="{{ $p->is_featured ? 'background:#FFF3CD; border-color:#e0b84c; color:#856404;' : '' }}">{{ $p->is_featured ? '★' : '☆' }}</button>
              </form>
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

<script>
async function quickSaveProduct(id, btn) {
  const row = document.getElementById('prod-row-' + id);
  const priceEl = row.querySelector('.quick-price');
  const priceOldEl = row.querySelector('.quick-price-old');
  const stockEl = row.querySelector('.quick-stock');

  const orig = btn.textContent;
  btn.disabled = true;
  btn.textContent = '⏳';

  try {
    const res = await fetch(`/admin/products/${id}/quick-update`, {
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        price: priceEl.value,
        price_old: priceOldEl.value === '' ? null : priceOldEl.value,
        stock: stockEl.value
      })
    });
    const data = await res.json();
    if (!res.ok || !data.success) {
      const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Ошибка сохранения');
      alert(msg);
    } else {
      btn.textContent = '✓';
      row.style.background = '#eafaf1';
      stockEl.style.borderColor = data.stock < 5 ? '#e74c3c' : '';
      stockEl.style.color = data.stock < 5 ? '#e74c3c' : '';
      stockEl.style.fontWeight = data.stock < 5 ? '600' : '';
      setTimeout(() => {
        row.style.background = '';
        btn.textContent = orig;
      }, 1100);
    }
  } catch (e) {
    alert('Ошибка сети при сохранении.');
    btn.textContent = orig;
  } finally {
    btn.disabled = false;
  }
}
</script>
@endsection
