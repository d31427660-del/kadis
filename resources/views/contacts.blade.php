@extends('layouts.app')

@section('title', 'KADIS — Контакты')
@section('meta_description', 'Контакты интернет-магазина косметики KADIS. Адрес, телефон, email, режим работы и карта проезда. Свяжитесь с нами по любым вопросам.')

@section('content')
<div class="page-shell">
    <div class="site-container" style="text-align: left;">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">Контакты</span>
        </div>

        <div class="editorial-card">
            <h1 style="font-size: clamp(1.7rem, 2.8vw, 2.2rem); font-weight: 500; color: var(--ink); margin: 0 0 2.5rem; line-height: 1.2; border-bottom: 1px solid var(--hairline); padding-bottom: 1.25rem;">
                Контакты
            </h1>

            <div class="contacts-grid">
                <!-- Left: Contact Details -->
                <div>
                    <div style="margin-bottom: 2rem;">
                        <h3 style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin-bottom: 0.65rem; font-weight: 600;">Связаться с нами</h3>
                        <a href="tel:+375296434494" style="display: block; font-size: 1.35rem; font-weight: 500; color: var(--ink); text-decoration: none; margin-bottom: 0.35rem; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
                            +375 (29) 643-44-94
                        </a>
                        <p style="font-size: 0.8rem; color: var(--ink-muted); margin: 0;">
                            Viber / Telegram / WhatsApp
                        </p>
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <h3 style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin-bottom: 0.65rem; font-weight: 600;">Электронная почта</h3>
                        <a href="mailto:kadiscosmetics@gmail.com" style="font-size: 0.95rem; color: var(--ink); text-decoration: none; font-weight: 500; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
                            kadiscosmetics@gmail.com
                        </a>
                    </div>

                    <div style="margin-bottom: 2.25rem;">
                        <h3 style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin-bottom: 0.65rem; font-weight: 600;">Мы в Instagram</h3>
                        <a href="https://www.instagram.com/kadis_by/" target="_blank" style="font-size: 0.95rem; color: var(--ink); text-decoration: none; font-weight: 500; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink)'">
                            @kadis_by
                        </a>
                    </div>

                    <!-- Legal details -->
                    <div style="background: var(--bg-subtle); border-radius: 6px; border: 1px solid var(--hairline); padding: 1.65rem; font-size: 0.8rem; line-height: 1.75; color: var(--ink-muted);">
                        <h4 style="font-size: 0.78rem; font-weight: 600; color: var(--ink); margin: 0 0 0.85rem; text-transform: uppercase; letter-spacing: 0.08em;">Юридическая информация</h4>
                        <p style="margin: 0 0 0.35rem; color: var(--ink);"><strong>ИП Гаращук Е.Ф.</strong></p>
                        <p style="margin: 0 0 0.35rem;">УНП 193303163</p>
                        <p style="margin: 0 0 0.35rem;">Свидетельство о Гос. регистрации № 193303163 выдано 28.08.2019 Мингорисполкомом.</p>
                        <p style="margin: 0 0 0.35rem;">Регистрационный номер в торговом реестре 460799 от 19.09.2019.</p>
                        <p style="margin: 0;">Адрес: Республика Беларусь, г. Минск, ул. Лобанка, д. 81, кв. 137.</p>
                    </div>
                </div>

                <!-- Right: Map Frame -->
                <div>
                    <h3 style="font-size: 0.7rem; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin-bottom: 1rem; font-weight: 600;">Зона доставки курьером</h3>
                    <div style="border: 1px solid var(--hairline); border-radius: 8px; overflow: hidden; height: 420px; background: var(--bg-media);">
                        <iframe src="https://yandex.ru/map-widget/v1/-/CCQ4ROaIcB" allowfullscreen="true" style="border: none; width: 100%; height: 100%;"></iframe>
                    </div>
                    <div style="margin-top: 0.85rem; display: flex; gap: 0.5rem; align-items: start; font-size: 0.78rem; color: var(--ink-muted); line-height: 1.5;">
                        <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: var(--accent); stroke-width: 1.8; flex-shrink: 0; margin-top: 2px;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                        <span>На карте отображена ориентировочная граница зоны оперативной курьерской доставки по г. Минску.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
