@extends('layouts.app')

@section('title', 'KADIS — О нас')
@section('meta_description', 'О компании KADIS. Узнайте больше о нашей миссии, ценностях и принципах выбора лучшей премиальной косметики для вашей красоты и здоровья.')

@section('content')
<div class="page-shell">
    <div style="max-width: 960px; margin: 0 auto; padding: 0 var(--container-px); text-align: left;">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">О нас</span>
        </div>

        <div class="editorial-card">
            <h1 style="font-size: clamp(1.7rem, 2.8vw, 2.2rem); font-weight: 500; color: var(--ink); margin: 0 0 1.75rem; line-height: 1.2; border-bottom: 1px solid var(--hairline); padding-bottom: 1.25rem;">
                История <em style="font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--accent);">KADIS</em>
            </h1>

            <div style="font-family: var(--serif); font-size: 1.45rem; line-height: 1.6; color: var(--ink); font-style: italic; margin-bottom: 1.75rem; padding-left: 1.25rem; border-left: 2px solid var(--accent);">
                «Привет! Меня зовут Екатерина, и это наш семейный интернет-магазин американской и корейской косметики. Я очень хочу помочь вам с выбором действительно работающего ухода.»
            </div>

            <div style="font-size: 0.9rem; color: var(--ink-soft); line-height: 1.8; margin-bottom: 2.75rem;">
                Мы ценим доверие каждого клиента и скрупулезно подходим к нашему ассортименту. Ниже приведены ключевые принципы, на которых строится вся работа KADIS.
            </div>

            <!-- Principles Grid -->
            <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
                @php
                    $principles = [
                        ['01', 'Проверенная косметика', 'Мы продаем только ту косметику, которую попробовали лично и на которую получили положительные отзывы от постоянных клиентов. Вы можете быть абсолютно уверены в действенности любого из представленных брендов.'],
                        ['02', 'Удобная доставка', 'Доставка должна быть простой и оперативной. По городу Минску мы привезем заказ бесплатно в удобное для вас время при сумме от 100 рублей. По всей Беларуси отправим посылку Белпочтой или Европочтой бесплатно также при заказе от 100 рублей.'],
                        ['03', 'Приятные скидки', 'Пользуйтесь нашими промокодами: получите скидку 2% на весь заказ при сумме от 150 рублей, а если ваш заказ превышает 250 рублей, ваша скидка составит 3%.'],
                        ['04', 'Любой способ расчета', 'Наличный, безналичный расчет, оплата картами рассрочки («Карта покупок») и ЕРИП. ЕРИП — отличный и удобный вариант для оплаты подарков вашим близким.'],
                        ['05', 'Индивидуальный подбор', 'Мы с радостью поможем вам подобрать уходовые средства и составить индивидуальную программу бьюти-рутины в соответствии с вашим возрастом, типом кожи и ее текущими потребностями.'],
                        ['06', 'Сертификаты соответствия', 'Мы работаем исключительно с официальными дистрибьюторами. Вся продукция сертифицирована, и мы можем вложить копии документов соответствия в ваш заказ по запросу.'],
                    ];
                @endphp
                @foreach($principles as [$num, $title, $desc])
                    <div style="display: flex; gap: 1.4rem; align-items: start; padding-bottom: 1.75rem; border-bottom: 1px solid var(--hairline);">
                        <div style="font-size: 1.6rem; font-weight: 500; color: var(--accent); line-height: 1.1; flex-shrink: 0; min-width: 38px;">{{ $num }}</div>
                        <div>
                            <h3 style="font-size: 0.92rem; font-weight: 600; color: var(--ink); margin: 0 0 0.45rem; text-transform: uppercase; letter-spacing: 0.06em;">{{ $title }}</h3>
                            <p style="font-size: 0.86rem; color: var(--ink-muted); line-height: 1.7; margin: 0;">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 2.5rem; text-align: center;">
                <p style="font-size: 1.25rem; font-weight: 500; color: var(--ink); margin-bottom: 0.5rem;">Спасибо, что вы с нами!</p>
                <p style="font-size: 0.84rem; color: var(--ink-muted); margin: 0;">
                    Остались вопросы? Пишите нам в Instagram
                    <a href="https://www.instagram.com/kadis_by/" target="_blank" style="color: var(--accent); font-weight: 600; text-decoration: none;">@kadis_by</a>
                    или звоните
                    <a href="tel:+375296434494" style="color: var(--ink); font-weight: 600; text-decoration: none;">+375 (29) 643-44-94</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
