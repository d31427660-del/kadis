@extends('layouts.admin')

@section('title', 'KADIS — Бренды')
@section('page_title', 'Бренды каталога')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск бренда..." value="{{ $search }}" style="max-width:300px;">
    <button type="submit" class="btn btn-primary">Найти</button>
    @if ($search)
      <a href="{{ route('admin.brands.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
  <div style="display:flex; align-items:center; gap:12px;">
    <span style="font-size:12px; color:var(--mid);">Всего брендов: <strong>{{ $brands->count() }}</strong></span>
    <a href="{{ route('admin.products.index') }}" class="btn">← К товарам</a>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Бренд</th>
          <th>Всего товаров</th>
          <th>Активных</th>
          <th>Переименовать / объединить</th>
        </tr>
      </thead>
      <tbody>
        @forelse($brands as $b)
        <tr>
          <td class="td-name">{{ $b->display_brand }}</td>
          <td>{{ $b->total_products }}</td>
          <td>{{ $b->active_products }}</td>
          <td>
            <form method="POST" action="{{ route('admin.brands.rename') }}" style="display:flex; gap:8px; align-items:center; max-width:360px;">
              @csrf
              <input type="hidden" name="old_brand" value="{{ $b->raw_brand }}">
              <input type="text" name="new_brand" value="{{ $b->display_brand }}" class="form-control" style="padding:5px 8px; font-size:12px;" required>
              <button type="submit" class="btn btn-sm">Сохранить</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center; padding:2rem; color:#7A5A62;">Бренды не найдены</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
