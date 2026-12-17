<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ {{ $order->order_number }} — KADIS</title>
</head>
<body style="margin:0; padding:0; background:#F7F6F3; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color:#1E1E1C;">
    <div style="max-width:600px; margin:30px auto; background:#FFFFFF; border:1px solid #EAE7E1; border-radius:6px; overflow:hidden;">
        <div style="background:#16171B; padding:24px 30px; text-align:center;">
            <div style="font-family:Georgia, serif; font-size:26px; letter-spacing:6px; color:#FFFFFF;">KAD<span style="color:#C4A97D;">I</span>S</div>
            <div style="font-size:11px; letter-spacing:2px; text-transform:uppercase; color:rgba(255,255,255,0.6); margin-top:4px;">Премиальная косметика</div>
        </div>

        <div style="padding:30px;">
            <h1 style="font-size:20px; font-weight:600; margin:0 0 10px; color:#16171B;">Спасибо за заказ, {{ $order->customer_name }}!</h1>
            <p style="font-size:14px; line-height:1.6; color:#555; margin:0 0 20px;">
                Ваш заказ <strong>{{ $order->order_number }}</strong> успешно оформлен и передан в работу. Наш менеджер свяжется с вами в ближайшее время и при необходимости отправит реквизиты для оплаты.
            </p>

            <div style="background:#FAF9F6; border:1px solid #EAE7E1; border-radius:4px; padding:16px; margin-bottom:22px; font-size:13px; line-height:1.7;">
                <div><strong>Номер заказа:</strong> {{ $order->order_number }}</div>
                <div><strong>Статус:</strong> {{ $order->status_label }}</div>
                <div><strong>Способ доставки:</strong>
                    @if($order->delivery_method === 'pickup') Самовывоз (г. Минск, ул. Лобанка, 81)
                    @elseif($order->delivery_method === 'courier') Курьер ({{ $order->city }}, {{ $order->address }})
                    @elseif($order->delivery_method === 'belpost') Белпочта ({{ $order->city }}, {{ $order->address }})
                    @elseif($order->delivery_method === 'europost') Европочта ({{ $order->address }})
                    @else {{ $order->delivery_method }}
                    @endif
                </div>
                <div><strong>Способ оплаты:</strong>
                    @if($order->payment_method === 'card') Картой при получении
                    @elseif($order->payment_method === 'cash') Наличными / наложенным платежом
                    @elseif($order->payment_method === 'erip') ЕРИП
                    @else {{ $order->payment_method }}
                    @endif
                </div>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:20px;">
                <thead>
                    <tr style="border-bottom:1px solid #EAE7E1; text-align:left; color:#777; font-size:11px; text-transform:uppercase;">
                        <th style="padding:8px 0;">Товар</th>
                        <th style="padding:8px 10px; text-align:center;">Кол-во</th>
                        <th style="padding:8px 0; text-align:right;">Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr style="border-bottom:1px solid #F3F1EC;">
                            <td style="padding:10px 0;">
                                <div style="font-weight:500; color:#16171B;">{{ $item->name }}</div>
                                @if($item->brand)
                                    <div style="font-size:11px; color:#888;">{{ $item->brand }}</div>
                                @endif
                            </td>
                            <td style="padding:10px; text-align:center;">{{ $item->qty }}</td>
                            <td style="padding:10px 0; text-align:right; white-space:nowrap;">{{ number_format($item->total, 2, ',', ' ') }} р.</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="text-align:right; font-size:13px; line-height:1.8; color:#555;">
                <div>Подытог: <strong>{{ number_format($order->subtotal, 2, ',', ' ') }} р.</strong></div>
                @if($order->discount > 0)
                    <div style="color:#27AE60;">Скидка ({{ $order->promo_code }}): <strong>−{{ number_format($order->discount, 2, ',', ' ') }} р.</strong></div>
                @endif
                @if($order->points_spent > 0)
                    <div style="color:#27AE60;">Оплата бонусами: <strong>−{{ number_format($order->points_spent, 2, ',', ' ') }} р.</strong></div>
                @endif
                <div>Доставка: <strong>{{ number_format($order->shipping, 2, ',', ' ') }} р.</strong></div>
                <div style="font-size:17px; color:#16171B; margin-top:6px; padding-top:8px; border-top:1px solid #EAE7E1;">
                    Итого к оплате: <strong>{{ number_format($order->total, 2, ',', ' ') }} р.</strong>
                </div>
            </div>
        </div>

        <div style="background:#FAF9F6; padding:18px 30px; border-top:1px solid #EAE7E1; font-size:12px; color:#777; text-align:center; line-height:1.6;">
            Интернет-магазин KADIS · г. Минск, ул. Лобанка, 81<br>
            Телефон: +375 (29) 643-44-94 · <a href="{{ url('/') }}" style="color:#9A7D4A; text-decoration:none;">kadis.by</a>
        </div>
    </div>
</body>
</html>
