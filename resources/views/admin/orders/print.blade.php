<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Накладная #{{ $order->order_number }} — KADIS</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #16171b; margin: 32px; font-size: 13px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #16171b; padding-bottom: 14px; margin-bottom: 20px; }
        .brand { font-size: 24px; letter-spacing: 4px; font-weight: 600; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
        .box { border: 1px solid #ddd; padding: 12px 14px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        th { background: #f6f6f6; font-size: 11px; text-transform: uppercase; }
        .right { text-align: right; white-space: nowrap; }
        .totals { max-width: 300px; margin-left: auto; }
        .totals div { display: flex; justify-content: space-between; padding: 4px 0; }
        .totals .grand { font-size: 16px; font-weight: 700; border-top: 2px solid #16171b; padding-top: 8px; margin-top: 6px; }
        @media print { .no-print { display: none; } body { margin: 12px; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #16171b; color: #fff; border: none; cursor: pointer;">🖨️ Печатать</button>
    </div>

    <div class="header">
        <div>
            <div class="brand">KADIS</div>
            <div style="font-size: 11px; color: #666; margin-top: 4px;">ИП Гаращук Е.Ф. • УНП 193303163 • г. Минск, ул. Лобанка, 81</div>
        </div>
        <div style="text-align: right;">
            <strong>Заказ #{{ $order->order_number }}</strong><br>
            <span>Дата: {{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : '—' }}</span><br>
            <span>Статус: {{ $order->status_label }}</span>
        </div>
    </div>

    <div class="meta">
        <div class="box">
            <strong>Покупатель</strong><br>
            {{ $order->customer_name }}<br>
            Тел.: {{ $order->customer_phone }}<br>
            Email: {{ $order->customer_email }}
        </div>
        <div class="box">
            <strong>Доставка и оплата</strong><br>
            Способ: {{ $order->delivery_method }}<br>
            Адрес: {{ trim(($order->city ? $order->city . ', ' : '') . ($order->address ?? 'Самовывоз')) }}<br>
            Оплата: {{ $order->payment_method }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Товар</th>
                <th class="right">Цена</th>
                <th class="right">Кол-во</th>
                <th class="right">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $idx => $item)
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td class="right">{{ number_format($item->price, 2, ',', ' ') }} р.</td>
                <td class="right">{{ $item->qty }}</td>
                <td class="right">{{ number_format($item->price * $item->qty, 2, ',', ' ') }} р.</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div><span>Подытог:</span><span>{{ number_format($order->subtotal, 2, ',', ' ') }} р.</span></div>
        @if($order->discount > 0)
            <div><span>Скидка:</span><span>−{{ number_format($order->discount, 2, ',', ' ') }} р.</span></div>
        @endif
        @if($order->points_spent > 0)
            <div><span>Бонусы:</span><span>−{{ number_format($order->points_spent, 2, ',', ' ') }} р.</span></div>
        @endif
        <div><span>Доставка:</span><span>{{ number_format($order->shipping, 2, ',', ' ') }} р.</span></div>
        <div class="grand"><span>Итого к оплате:</span><span>{{ number_format($order->total, 2, ',', ' ') }} р.</span></div>
    </div>
</body>
</html>
