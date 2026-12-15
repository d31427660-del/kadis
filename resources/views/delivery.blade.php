@extends('layouts.app')

@section('title', 'KADIS — Оплата и доставка')
@section('meta_description', 'Условия оплаты и доставки заказов в интернет-магазине премиальной косметики KADIS. Варианты курьерской доставки по Минску, отправка Белпочтой и Европочтой.')

@section('content')
<div class="page-shell">
    <div style="max-width: 1020px; margin: 0 auto; padding: 0 var(--container-px); text-align: left;">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">Оплата и доставка</span>
        </div>

        <div class="editorial-card">
            <h1 style="font-size: clamp(1.7rem, 2.8vw, 2.2rem); font-weight: 500; color: var(--ink); margin: 0 0 2.5rem; line-height: 1.2; border-bottom: 1px solid var(--hairline); padding-bottom: 1.25rem;">
                Оплата и доставка
            </h1>

            <div style="display: grid; grid-template-columns: 1fr; gap: 3.25rem;">
                <!-- Section: Delivery -->
                <div>
                    <h2 style="font-size: 1.35rem; font-weight: 500; color: var(--ink); margin: 0 0 1.4rem; display: flex; align-items: center; gap: 0.7rem;">
                        <svg viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: var(--accent); stroke-width: 1.6;"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        Способы доставки
                    </h2>
                    
                    <div class="checkout-form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div style="background: var(--bg-subtle); padding: 1.75rem; border-radius: 6px; border: 1px solid var(--hairline);">
                            <h3 style="font-size: 0.88rem; font-weight: 600; color: var(--ink); margin: 0 0 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;">По Минску</h3>
                            <p style="font-size: 0.84rem; color: var(--ink-soft); line-height: 1.65; margin: 0 0 0.85rem;">
                                Доставка курьером по Минску и в пределах 5 км от МКАД.
                            </p>
                            <ul style="font-size: 0.82rem; color: var(--ink-muted); line-height: 1.75; padding-left: 1.15rem; margin: 0;">
                                <li>Сумма заказа <strong>от 100 р.</strong> — <strong style="color: var(--success);">БЕСПЛАТНО</strong></li>
                                <li>Сумма заказа <strong>до 100 р.</strong> — <strong>7 р.</strong></li>
                                <li>При оформлении <strong>до 18:00</strong> — доставка в этот же день (с 18:00 до 23:00).</li>
                            </ul>
                        </div>

                        <div style="background: var(--bg-subtle); padding: 1.75rem; border-radius: 6px; border: 1px solid var(--hairline);">
                            <h3 style="font-size: 0.88rem; font-weight: 600; color: var(--ink); margin: 0 0 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;">По Беларуси</h3>
                            <p style="font-size: 0.84rem; color: var(--ink-soft); line-height: 1.65; margin: 0 0 0.85rem;">
                                Отправка почтовыми службами Белпочта и Европочта.
                            </p>
                            <ul style="font-size: 0.82rem; color: var(--ink-muted); line-height: 1.75; padding-left: 1.15rem; margin: 0;">
                                <li>Сумма заказа <strong>от 100 р.</strong> — <strong style="color: var(--success);">БЕСПЛАТНО</strong></li>
                                <li>Белпочта (до 100 р.) — <strong>6 р.</strong> (включается в стоимость)</li>
                                <li>Европочта (до 100 р.) — <strong>5 р.</strong> (включается в стоимость)</li>
                                <li>Срок доставки в отделения составляет <strong>2-4 дня</strong>. При заказе до 18:00 отправка в тот же день.</li>
                            </ul>
                        </div>
                    </div>

                    <div style="background: rgba(37,18,22,0.04); padding: 1.5rem 1.75rem; border-radius: 6px; border: 1px solid rgba(37,18,22,0.22); margin-top: 1.35rem; display: flex; align-items: start; gap: 1.15rem;">
                        <div style="font-family: var(--serif); font-size: 1.6rem; color: var(--accent); line-height: 1; font-weight: 600;">i</div>
                        <div style="font-size: 0.84rem; line-height: 1.65; color: var(--ink-soft);">
                            <strong>Самовывоз (г. Минск, ул. Лобанка 81):</strong> БЕСПЛАТНО при любой сумме заказа. Пожалуйста, предварительно согласуйте время вашего визита с менеджером.
                        </div>
                    </div>
                </div>

                <!-- Section: Payment -->
                <div>
                    <h2 style="font-size: 1.35rem; font-weight: 500; color: var(--ink); margin: 0 0 1.4rem; display: flex; align-items: center; gap: 0.7rem;">
                        <svg viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: var(--accent); stroke-width: 1.6;"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Способы оплаты
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr; gap: 1.35rem; font-size: 0.86rem; color: var(--ink-muted); line-height: 1.7;">
                        <div style="border-bottom: 1px solid var(--hairline); padding-bottom: 1.15rem;">
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.25rem;">1. Наличными курьеру</strong>
                            Оплата производится наличными в белорусских рублях при получении заказа. Покупателю выдается кассовый чек.
                        </div>

                        <div style="border-bottom: 1px solid var(--hairline); padding-bottom: 1.15rem;">
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.25rem;">2. Банковской картой при получении</strong>
                            Принимаются карты Visa, MasterCard, Maestro, Белкарт через терминал курьера.
                        </div>

                        <div style="border-bottom: 1px solid var(--hairline); padding-bottom: 1.15rem;">
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.25rem;">3. Карты рассрочки</strong>
                            Вы можете оплатить заказ картой рассрочки <strong>«Карта покупок»</strong> Белгазпромбанка (рассрочка на 2 месяца) или воспользоваться картой <strong>«Кашалот»</strong> Белгазпромбанка для получения кэшбэка 2%.
                        </div>

                        <div style="border-bottom: 1px solid var(--hairline); padding-bottom: 1.15rem;">
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.25rem;">4. Оплата через систему ЕРИП (E-POS)</strong>
                            Возможна быстрая оплата в вашем мобильном банкинге:
                            <ol style="font-size: 0.82rem; margin: 0.5rem 0 0; padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.3rem;">
                                <li>Выберите в меню ЕРИП: <strong>Сервис E-POS</strong> → <strong>E-POS - оплата товаров и услуг</strong>.</li>
                                <li>Введите код платежа, предоставленный нашим менеджером при подтверждении заказа.</li>
                                <li>Проверьте данные получателя и подтвердите платеж.</li>
                            </ol>
                        </div>

                        <div>
                            <strong style="color: var(--ink); display: block; margin-bottom: 0.25rem;">5. Наложенный платеж</strong>
                            Оплата при получении посылки в отделении Белпочты или Европочты.
                            <p style="font-size: 0.8rem; margin-top: 0.4rem; font-style: italic;">
                                Обратите внимание: Европочта взимает комиссию в размере 1.5% от суммы за перевод наложенного платежа. Чтобы избежать этой комиссии, вы можете оплатить покупку до отправки через систему ЕРИП (E-POS).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
