@extends('layouts.admin')

@section('title', 'KADIS — Клиент ' . $user->name)
@section('page_title', 'Карточка клиента: ' . $user->name)

@section('content')
<div style="margin-bottom:1.5rem;">
  <a href="{{ route('admin.users.index') }}" class="btn">← К списку пользователей</a>
</div>

<div class="admin-2col-grid">
  <div>
    <div class="card">
      <div class="card-title">Заказы клиента ({{ $orders->count() }})</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Заказ #</th>
              <th>Товаров</th>
              <th>Сумма</th>
              <th>Статус</th>
              <th>Дата</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse($orders as $order)
              <tr>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->items_count }}</td>
                <td class="td-price">{{ number_format($order->total, 2, ',', ' ') }} р.</td>
                <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                <td style="white-space:nowrap;">{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : '—' }}</td>
                <td style="text-align:right;"><a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-sm">Детали</a></td>
              </tr>
            @empty
              <tr><td colspan="6" style="text-align:center; color:#7A5A62; padding:1.5rem;">Заказов нет</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-title">История бонусов KADIS CLUB</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Дата</th>
              <th>Тип</th>
              <th>Описание</th>
              <th>Баллы</th>
            </tr>
          </thead>
          <tbody>
            @forelse($transactions as $tx)
              <tr>
                <td style="white-space:nowrap;">{{ $tx->created_at ? $tx->created_at->format('d.m.Y H:i') : '—' }}</td>
                <td>{{ $tx->type }}</td>
                <td>{{ $tx->description }}</td>
                <td style="font-weight:600; color:{{ $tx->points >= 0 ? '#27ae60' : '#e74c3c' }}; white-space:nowrap;">
                  {{ $tx->points >= 0 ? '+' : '' }}{{ $tx->points }} б.
                </td>
              </tr>
            @empty
              <tr><td colspan="4" style="text-align:center; color:#7A5A62; padding:1.5rem;">Транзакций пока нет</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-title">Управление профилем и KADIS CLUB</div>
      <div style="font-size:12px; color:var(--mid); margin-bottom:16px; line-height:1.7;">
        <div><strong>ID:</strong> KDS-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
        <div><strong>Email:</strong> {{ $user->email }}</div>
        <div><strong>Телефон:</strong> {{ $user->phone ?: '—' }}</div>
        <div><strong>Регистрация:</strong> {{ $user->created_at ? $user->created_at->format('d.m.Y H:i') : '—' }}</div>
      </div>

      <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Бонусные баллы</label>
          <input type="number" name="loyalty_points" class="form-control" min="0" value="{{ old('loyalty_points', $user->loyalty_points) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Уровень клуба</label>
          <select name="loyalty_tier" class="form-control">
            @foreach(['bronze' => 'Bronze', 'silver' => 'Silver', 'gold' => 'Gold', 'platinum' => 'Platinum'] as $tierVal => $tierLabel)
              <option value="{{ $tierVal }}" @if(old('loyalty_tier', $user->loyalty_tier) === $tierVal) selected @endif>{{ $tierLabel }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Причина корректировки баллов</label>
          <input type="text" name="points_note" class="form-control" placeholder="Например: Бонус за отзыв">
        </div>
        <div class="form-group">
          <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" @if($user->is_active) checked @endif style="accent-color:var(--gold);">
            <span>Аккаунт активен (не заблокирован)</span>
          </label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Сохранить</button>
      </form>
    </div>
  </div>
</div>
@endsection
