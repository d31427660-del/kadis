@extends('layouts.admin')

@section('title', 'KADIS — Заказ #' . $order->order_number)
@section('page_title', 'Детали заказа #' . $order->order_number)

@section('content')
<div style="margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
  <a href="{{ route('admin.orders.index') }}" class="btn">← К списку заказов</a>
  <a href="{{ route('admin.orders.print', $order->order_number) }}" target="_blank" class="btn">🖨️ Печать накладной</a>
</div>

<div class="admin-2col-grid">

  <!-- Order Items & Details -->
  <div>
    <!-- Customer Details Card -->
    <div class="card">
      <div class="card-title">Данные покупателя</div>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size:.85rem; line-height:1.6;">
        <div>
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Имя получателя</p>
          <p><strong>{{ $order->customer_name }}</strong></p>
        </div>
        <div>
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Телефон</p>
          <p><strong>{{ $order->customer_phone }}</strong></p>
        </div>
        <div>
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Email</p>
          <p>{{ $order->customer_email }}</p>
        </div>
        <div>
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Дата оформления</p>
          <p>{{ $order->created_at ? $order->created_at->format('d.m.Y H:i:s') : '' }}</p>
        </div>
        <div style="grid-column: 1/-1; border-top: .5px solid var(--border); padding-top: 1rem; margin-top: .5rem;">
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Способ доставки / Адрес</p>
          <p><strong>
            @if($order->delivery_method === 'courier')
              Доставка курьером
            @elseif($order->delivery_method === 'belpost' || $order->delivery_method === 'post')
              Белпочта
            @elseif($order->delivery_method === 'europost')
              Европочта
            @elseif($order->delivery_method === 'pickup')
              Самовывоз
            @else
              {{ $order->delivery_method }}
            @endif
          </strong> @if($order->city || $order->address) — {{ $order->city }} {{ $order->address }} @endif</p>
        </div>
        <div>
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Способ оплаты</p>
          <p>
            @if($order->payment_method === 'card')
              @if($order->delivery_method === 'pickup')
                Картой при самовывозе
              @else
                Картой курьеру (при получении)
              @endif
            @elseif($order->payment_method === 'cash')
              При получении
            @elseif($order->payment_method === 'erip')
              ЕРИП
            @else
              {{ $order->payment_method }}
            @endif
          </p>
        </div>
        <div style="grid-column: 1/-1; border-top: .5px solid var(--border); padding-top: 1rem;">
          <p style="color:#7A5A62; font-size:.7rem; text-transform:uppercase; letter-spacing:.5px;">Комментарий покупателя</p>
          <p style="font-style:italic;">{{ $order->comment ?? 'Нет комментария' }}</p>
        </div>
      </div>
    </div>

    <!-- Items Grid Card -->
    <div class="card">
      <div class="card-title">Состав заказа</div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Товар</th>
              <th>Цена</th>
              <th>Кол-во</th>
              <th>Итого</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
            <tr>
              <td>
                <div class="td-name">{{ $item->name }}</div>
                <div style="font-size:.7rem; color:#7A5A62;">
                  @if($item->product_id) Товар ID: {{ $item->product_id }} @else Набор ID: {{ $item->gift_set_id }} @endif
                </div>
              </td>
              <td class="td-price">{{ number_format($item->price, 2, ',', ' ') }} р.</td>
              <td>{{ $item->qty }}</td>
              <td class="td-price" style="font-weight:600;">{{ number_format($item->price * $item->qty, 2, ',', ' ') }} р.</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="margin-top: 1.5rem; display: flex; flex-direction: column; align-items: flex-end; font-size: .85rem; line-height: 1.8;">
        <div>Сумма: <strong>{{ number_format($order->subtotal, 2, ',', ' ') }} р.</strong></div>
        @if ($order->discount > 0)
          <div style="color: #27ae60;">Скидка (промокод {{ $order->promo_code }}): <strong>−{{ number_format($order->discount, 2, ',', ' ') }} р.</strong></div>
        @endif
        @if ($order->points_spent > 0)
          <div style="color: #27ae60;">Оплачено бонусами: <strong>−{{ number_format($order->points_spent, 2, ',', ' ') }} р.</strong></div>
        @endif
        <div>Доставка: <strong>{{ number_format($order->shipping, 2, ',', ' ') }} р.</strong></div>
        @if ($order->points_earned > 0)
          <div style="color: #2980b9;">Начислено бонусов за заказ: <strong>+{{ $order->points_earned }} б.</strong></div>
        @endif
        <div style="font-size: 1.2rem; margin-top: .5rem; border-top: 1px solid var(--border); padding-top: .5rem; color: var(--dark);">Итого: <strong class="td-price" style="font-size: 1.3rem;">{{ number_format($order->total, 2, ',', ' ') }} р.</strong></div>
      </div>
    </div>
  </div>

  <!-- Status / Management panel -->
  <div>
    <div class="card">
      <div class="card-title">Статус заказа</div>
      
      <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
        @csrf
        
        <div class="form-group">
          <label class="form-label">Статус заказа</label>
          <select name="status" class="form-control">
            @foreach(\App\Models\Order::STATUS_LABELS as $statusCode => $statusLabel)
              <option value="{{ $statusCode }}"
                @if($order->status === $statusCode) selected @endif
                @if(!$order->canTransitionTo($statusCode)) disabled @endif>
                {{ $statusLabel }}@if(!$order->canTransitionTo($statusCode)) (недоступно)@endif
              </option>
            @endforeach
          </select>
          @if($order->status === 'delivered')
            <div style="font-size:11px; color:var(--mid); margin-top:6px;">
              Заказ завершён. При возврате товара выберите статус «Возврат» — остатки и бонусы будут пересчитаны автоматически.
            </div>
          @elseif($order->status === 'refunded')
            <div style="font-size:11px; color:var(--red); margin-top:6px;">
              По заказу оформлен возврат. Повторный перевод в «Завершён» заблокирован.
            </div>
          @endif
        </div>

        <div class="form-group">
          <label class="form-label">Заметки администратора</label>
          <textarea name="admin_note" class="form-control" rows="4" placeholder="Например: Перезвонить клиенту после 18:00...">{{ old('admin_note', $order->admin_note) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Сохранить статус</button>
      </form>
    </div>
    
    @if ($order->user_id)
    <div class="card" style="border-color: var(--gold-light);">
      <div class="card-title" style="color:var(--gold);">Зарегистрированный клиент</div>
      <p style="font-size:.8rem; margin-bottom:.5rem;">Учетная запись: <strong>{{ $order->user->name }}</strong></p>
      <p style="font-size:.8rem;">Бонусные баллы: <strong>{{ $order->user->loyalty_points }}</strong></p>
    </div>
    @endif
  </div>

</div>
@endsection
