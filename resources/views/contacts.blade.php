@extends('layouts.app')

@section('title', 'KADIS — Контакты')
@section('meta_description', 'Контакты интернет-магазина косметики KADIS. Адрес, телефон, email, режим работы и карта проезда. Свяжитесь с нами по любым вопросам.')

@section('content')
<div style="padding-top: 150px; padding-bottom: 6rem; background: #FAF9F6; min-height: 100vh;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; text-align: left;">
        
        <!-- Breadcrumbs -->
        <div style="display: flex; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Контакты</span>
        </div>

        <div class="contacts-card">
            
            <h1 style="font-family: var(--serif); font-size: 2.6rem; font-weight: 300; color: var(--burgundy); margin: 0 0 3rem; line-height: 1.15; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 1.5rem;">
                Контакты
            </h1>

            <div class="contacts-grid">
                
                <!-- Left: Contact Details -->
                <div style="font-family: var(--sans);">
                    
                    <!-- Phone & Messengers -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--champagne); margin-bottom: 1rem; font-weight: 600;">Связаться с нами</h3>
                        <div style="display: flex; flex-direction: column; gap: 0.6rem;">
                            <a href="tel:+375296434494" style="font-size: 1.4rem; font-family: var(--serif); color: var(--burgundy); text-decoration: none; font-weight: 400; transition: color 0.2s;" onmouseover="this.style.color='var(--rose-dark)'" onmouseout="this.style.color='var(--burgundy)'">
                                +375 (29) 643-44-94
                            </a>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0; font-weight: 500;">
                                Viber / Telegram / WhatsApp
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--champagne); margin-bottom: 0.8rem; font-weight: 600;">Электронная почта</h3>
                        <a href="mailto:kadiscosmetics@gmail.com" style="font-size: 0.95rem; color: var(--burgundy); text-decoration: none; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--rose-dark)'" onmouseout="this.style.color='var(--burgundy)'">
                            kadiscosmetics@gmail.com
                        </a>
                    </div>

                    <!-- Socials -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--champagne); margin-bottom: 0.8rem; font-weight: 600;">Мы в Instagram</h3>
                        <a href="https://www.instagram.com/kadis_by/" target="_blank" style="font-size: 0.95rem; color: var(--burgundy); text-decoration: none; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--rose-dark)'" onmouseout="this.style.color='var(--burgundy)'">
                            @kadis_by
                        </a>
                    </div>

                    <!-- Legal details -->
                    <div style="background: var(--ivory); border-radius: 8px; border: 0.5px solid rgba(168,130,62,0.15); padding: 2rem; font-size: 0.78rem; line-height: 1.7; color: var(--text-muted);">
                        <h4 style="font-size: 0.85rem; font-weight: 600; color: var(--burgundy); margin: 0 0 1rem; text-transform: uppercase; letter-spacing: 0.05em;">Юридическая информация</h4>
                        <p style="margin: 0 0 0.4rem;"><strong>ИП Гаращук Е.Ф.</strong></p>
                        <p style="margin: 0 0 0.4rem;">УНП 193303163</p>
                        <p style="margin: 0 0 0.4rem;">Свидетельство о Гос. регистрации № 193303163 выдано 28.08.2019 Мингорисполкомом.</p>
                        <p style="margin: 0 0 0.4rem;">Регистрационный номер в торговом реестре 460799 от 19.09.2019.</p>
                        <p style="margin: 0;">Адрес: Республика Беларусь, г. Минск, ул. Лобанка, д. 81, кв. 137.</p>
                    </div>

                </div>

                <!-- Right: Map Frame -->
                <div>
                    <h3 style="font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--champagne); margin-bottom: 1.2rem; font-family: var(--sans); font-weight: 600;">Зона доставки курьером</h3>
                    <div style="border: 0.5px solid rgba(168,130,62,0.2); border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.03); position: relative; height: 420px; background: #f0f0f0;">
                        <!-- Embed Yandex Map Widget -->
                        <iframe src="https://yandex.ru/map-widget/v1/-/CCQ4ROaIcB" allowfullscreen="true" style="border: none; width: 100%; height: 100%;"></iframe>
                    </div>
                    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; align-items: start; font-size: 0.76rem; color: var(--text-muted); font-family: var(--sans); line-height: 1.4;">
                        <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: var(--rose-dark); stroke-width: 2; flex-shrink: 0; margin-top: 2px;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                        <span>На карте отображена ориентировочная граница зоны оперативной курьерской доставки по г. Минску.</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
