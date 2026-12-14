@extends('layouts.admin')

@section('title', 'KADIS — Заказы')
@section('page_title', 'Заказы')

@section('content')
<div class="admin-filter-bar">
  <form method="GET" class="admin-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Поиск по номеру, имени, тел..." value="{{ $search }}" style="max-width:240px;">
    <select name="status" class="form-control" style="width:165px;">
      <option value="">Все статусы</option>
      @foreach(\App\Models\Order::STATUS_LABELS as $code => $label)
        <option value="{{ $code }}" @if($statusFilter === $code) selected @endif>{{ $label }}</option>
      @endforeach
    </select>
    <select name="delivery_method" class="form-control" style="width:155px;">
      <option value="">Все доставки</option>
      <option value="pickup" @if(($deliveryFilter ?? '') === 'pickup') selected @endif>Самовывоз</option>
      <option value="courier" @if(($deliveryFilter ?? '') === 'courier') selected @endif>Курьер</option>
      <option value="belpost" @if(($deliveryFilter ?? '') === 'belpost') selected @endif>Белпочта</option>
      <option value="europost" @if(($deliveryFilter ?? '') === 'europost') selected @endif>Европочта</option>
    </select>
    <select name="payment_method" class="form-control" style="width:140px;">
      <option value="">Вся оплата</option>
      <option value="card" @if(($paymentFilter ?? '') === 'card') selected @endif>Карта</option>
      <option value="cash" @if(($paymentFilter ?? '') === 'cash') selected @endif>Наличные</option>
      <option value="erip" @if(($paymentFilter ?? '') === 'erip') selected @endif>ЕРИП</option>
    </select>
    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom ?? '' }}" title="Дата с" style="width:145px;">
    <input type="date" name="date_to" class="form-control" value="{{ $dateTo ?? '' }}" title="Дата по" style="width:145px;">
    <select name="sort" class="form-control" style="width:165px;">
      <option value="newest" @if(($sort ?? 'newest') === 'newest') selected @endif>Сначала новые</option>
      <option value="oldest" @if(($sort ?? '') === 'oldest') selected @endif>Сначала старые</option>
      <option value="total_desc" @if(($sort ?? '') === 'total_desc') selected @endif>Сумма по убыванию</option>
      <option value="total_asc" @if(($sort ?? '') === 'total_asc') selected @endif>Сумма по возрастанию</option>
    </select>
    <button type="submit" class="btn btn-primary">Фильтр</button>
    @if ($search || $statusFilter || ($deliveryFilter ?? '') || ($paymentFilter ?? '') || ($dateFrom ?? '') || ($dateTo ?? ''))
      <a href="{{ route('admin.orders.index') }}" class="btn">Сбросить</a>
    @endif
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Заказ #</th>
          <th>Покупатель</th>
          <th>Контакты</th>
          <th>Товаров</th>
          <th>Сумма</th>
          <th>Статус заказа</th>
          <th>Дата</th>
          <th style="text-align:right;">Действия</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($orders as $order)
        <tr>
          <td style="white-space:nowrap;"><strong>{{ $order->order_number }}</strong></td>
          <td>
            {{ $order->customer_name }}
            @if ($order->user_id)
              <span style="font-size:.65rem; color:var(--gold); border:1.5px solid var(--gold); padding:1px 3px; font-weight:600; margin-left:.3rem;">CLUB</span>
            @endif
          </td>
          <td>
            <div style="font-size:.8rem; white-space:nowrap;">{{ $order->customer_phone }}</div>
            <div style="font-size:.7rem; color:#7A5A62;">{{ $order->customer_email }}</div>
          </td>
          <td>{{ $order->items_count }}</td>
          <td class="td-price">{{ number_format($order->total, 2, ',', ' ') }} р.</td>
          <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
          <td style="white-space:nowrap;">{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : '' }}</td>
          <td style="text-align:right; white-space:nowrap;">
            <a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-secondary btn-sm">Детали</a>
            <a href="{{ route('admin.orders.print', $order->order_number) }}" target="_blank" class="btn btn-secondary btn-sm" title="Печать накладной">🖨️</a>
          </td>
        </tr>
        @endforeach
        @if ($orders->isEmpty())
        <tr><td colspan="8" style="text-align:center; color:#7A5A62; padding:2rem;">Заказов не найдено</td></tr>
        @endif
      </tbody>
    </table>
  </div>

  @if ($orders->hasPages())
    <div style="margin-top:1.5rem; display:flex; justify-content:center; align-items:center; gap:10px;">
      @if ($orders->onFirstPage())
        <span class="btn" style="opacity:.45; cursor:not-allowed;">« Назад</span>
      @else
        <a href="{{ $orders->previousPageUrl() }}" class="btn">« Назад</a>
      @endif
      <span style="font-size:12px; color:var(--mid);">Страница {{ $orders->currentPage() }} из {{ $orders->lastPage() }}</span>
      @if ($orders->hasMorePages())
        <a href="{{ $orders->nextPageUrl() }}" class="btn">Вперёд »</a>
      @else
        <span class="btn" style="opacity:.45; cursor:not-allowed;">Вперёд »</span>
      @endif
    </div>
  @endif
</div>
@endsection
