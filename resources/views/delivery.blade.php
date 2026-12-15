@extends('layouts.app')

@section('title', 'KADIS — Оплата и доставка')
@section('meta_description', 'Условия оплаты и доставки заказов в интернет-магазине премиальной косметики KADIS. Варианты курьерской доставки по Минску, отправка Белпочтой и Европочтой.')

@section('content')
<main style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div style="max-width: 1000px; margin: 0 auto; padding: 0 1.5rem; text-align: left;">
        
        <!-- Breadcrumbs -->
        <div style="display: flex; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Оплата и доставка</span>
        </div>

        <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 12px; padding: 4rem 3.5rem; box-shadow: 0 10px 45px rgba(30,15,18,0.02); overflow: hidden;">
            
            <h1 style="font-family: var(--serif); font-size: 2.6rem; font-weight: 300; color: var(--burgundy); margin: 0 0 3rem; line-height: 1.15; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 1.5rem;">
                Оплата и доставка
            </h1>

            <div style="display: grid; grid-template-columns: 1fr; gap: 4rem; font-family: var(--sans);">
                
                <!-- Section: Delivery -->
                <div>
                    <h2 style="font-family: var(--serif); font-size: 1.8rem; font-weight: 300; color: var(--burgundy); margin: 0 0 1.5rem; display: flex; align-items: center; gap: 0.8rem;">
                        <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: none; stroke: var(--champagne); stroke-width: 1.5;"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        Способы доставки
                    </h2>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <!-- Minsk -->
                        <div style="background: var(--ivory); padding: 2rem; border-radius: 8px; border: 0.5px solid rgba(168,130,62,0.12);">
                            <h3 style="font-size: 0.95rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">По Минску</h3>
                            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0 0 1rem;">
                                Доставка курьером по Минску и в пределах 5 км от МКАД.
                            </p>
                            <ul style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.7; padding-left: 1.2rem; margin: 0;">
                                <li>Сумма заказа <strong>от 100 р.</strong> — <strong style="color: #3D6B2E;">БЕСПЛАТНО</strong></li>
                                <li>Сумма заказа <strong>до 100 р.</strong> — <strong>7 р.</strong></li>
                                <li>При оформлении <strong>до 18:00</strong> — доставка в этот же день (с 18:00 до 23:00).</li>
                            </ul>
                        </div>

                        <!-- Belarus -->
                        <div style="background: var(--ivory); padding: 2rem; border-radius: 8px; border: 0.5px solid rgba(168,130,62,0.12);">
                            <h3 style="font-size: 0.95rem; font-weight: 600; color: var(--burgundy); margin: 0 0 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">По Беларуси</h3>
                            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin: 0 0 1rem;">
                                Отправка почтовыми службами Белпочта и Европочта.
                            </p>
                            <ul style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.7; padding-left: 1.2rem; margin: 0;">
                                <li>Сумма заказа <strong>от 100 р.</strong> — <strong style="color: #3D6B2E;">БЕСПЛАТНО</strong></li>
                                <li>Белпочта (до 100 р.) — <strong>6 р.</strong> (включается в стоимость)</li>
                                <li>Европочта (до 100 р.) — <strong>5 р.</strong> (включается в стоимость)</li>
                                <li>Срок доставки в отделения составляет <strong>2-4 дня</strong>. При заказе до 18:00 отправка в тот же день.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Self-pickup -->
                    <div style="background: rgba(201,160,106,0.06); padding: 2rem; border-radius: 8px; border: 0.5px dashed var(--champagne); margin-top: 1.5rem; display: flex; align-items: start; gap: 1.5rem;">
                        <div style="font-family: var(--serif); font-size: 1.8rem; color: var(--champagne); line-height: 1; font-weight: bold; padding-top: 2px;">i</div>
                        <div style="font-size: 0.85rem; line-height: 1.6; color: var(--text-muted);">
                            <strong>Самовывоз (г. Минск, ул. Лобанка 81):</strong> БЕСПЛАТНО при любой сумме заказа. Пожалуйста, предварительно согласуйте время вашего визита с менеджером.
                        </div>
                    </div>
                </div>

                <!-- Section: Payment -->
                <div>
                    <h2 style="font-family: var(--serif); font-size: 1.8rem; font-weight: 300; color: var(--burgundy); margin: 0 0 1.5rem; display: flex; align-items: center; gap: 0.8rem;">
                        <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: none; stroke: var(--champagne); stroke-width: 1.5;"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Способы оплаты
                    </h2>

                    <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem; font-size: 0.88rem; color: var(--text-muted); line-height: 1.6;">
                        
                        <div style="border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 1.2rem;">
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.25rem;">1. Наличными курьеру</strong>
                            Оплата производится наличными в белорусских рублях при получении заказа. Покупателю выдается кассовый чек.
                        </div>

                        <div style="border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 1.2rem;">
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.25rem;">2. Банковской картой при получении</strong>
                            Принимаются карты Visa, MasterCard, Maestro, Белкарт через терминал курьера.
                        </div>

                        <div style="border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 1.2rem;">
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.25rem;">3. Карты рассрочки</strong>
                            Вы можете оплатить заказ картой рассрочки <strong>«Карта покупок»</strong> Белгазпромбанка (рассрочка на 2 месяца) или воспользоваться картой <strong>«Кашалот»</strong> Белгазпромбанка для получения кэшбэка 2%.
                        </div>

                        <div style="border-bottom: 0.5px solid rgba(168,130,62,0.1); padding-bottom: 1.2rem;">
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.25rem;">4. Оплата через систему ЕРИП (E-POS)</strong>
                            Возможна быстрая оплата в вашем мобильном банкинге:
                            <ol style="font-size: 0.8rem; margin: 0.5rem 0 0; padding-left: 1.2rem; display: flex; flex-direction: column; gap: 0.3rem;">
                                <li>Выберите в меню ЕРИП: <strong>Сервис E-POS</strong> → <strong>E-POS - оплата товаров и услуг</strong>.</li>
                                <li>Введите код платежа, предоставленный нашим менеджером при подтверждении заказа.</li>
                                <li>Проверьте данные получателя и подтвердите платеж.</li>
                            </ol>
                        </div>

                        <div>
                            <strong style="color: var(--burgundy); display: block; margin-bottom: 0.25rem;">5. Наложенный платеж</strong>
                            Оплата при получении посылки в отделении Белпочты или Европочты. 
                            <p style="font-size: 0.78rem; margin-top: 0.4rem; font-style: italic;">
                                Обратите внимание: Европочта взимает комиссию в размере 1.5% от суммы за перевод наложенного платежа. Чтобы избежать этой комиссии, вы можете оплатить покупку до отправки через систему ЕРИП (E-POS).
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</main>
@endsection
