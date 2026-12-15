<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KADIS — Премиальная косметика')</title>
    <meta name="description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:title" content="@yield('title', 'KADIS — Премиальная косметика')">
    <meta property="og:description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta property="og:image" content="@yield('og_image', asset('image/logo.png'))">
    <meta property="og:site_name" content="KADIS">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'KADIS — Премиальная косметика')">
    <meta property="twitter:description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta property="twitter:image" content="@yield('og_image', asset('image/logo.png'))">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="scroll-progress-bar" id="scrollProgressBar" aria-hidden="true"></div>
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAVIGATION -->
<nav id="mainNav">
    <a href="{{ route('home') }}" class="nav-logo">KAD<span>I</span>S</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Главная</a></li>
        
        <!-- CATALOG NAV ITEM WITH DROPDOWN -->
        <li class="nav-dropdown-wrapper">
            <a href="#" onclick="event.preventDefault();" class="nav-dropdown-trigger">Каталог</a>
            <div class="megamenu-dropdown" id="catalogDropdown">
                <div class="megamenu-grid">
                    <!-- Left: Parent Categories list -->
                    <div class="megamenu-left">
                        @foreach ($menuCategories as $catIdx => $parentCat)
                            <div class="megamenu-tab-trigger @if($catIdx === 0) active @endif" data-target="catTab-{{ $parentCat->id }}">
                                {{ $parentCat->name }}
                            </div>
                        @endforeach
                        <div style="border-top: 0.5px solid rgba(168,130,62,0.15); margin-top: 1rem; padding-top: 1rem;">
                            <a href="{{ route('catalog') }}?badge=Скидка" class="megamenu-tab-trigger" style="text-decoration:none; display:block;">Скидки</a>
                            <a href="{{ route('catalog') }}?badge=Хит" class="megamenu-tab-trigger" style="text-decoration:none; display:block;">Хит продаж</a>
                        </div>
                    </div>
                    <!-- Right: Subcategories panels -->
                    <div class="megamenu-right">
                        @foreach ($menuCategories as $catIdx => $parentCat)
                            <div class="megamenu-tab-content @if($catIdx === 0) active @endif" id="catTab-{{ $parentCat->id }}">
                                <h3 style="font-family:var(--serif); font-size:1.2rem; font-weight:300; color:var(--burgundy); margin-bottom:1.5rem; border-bottom:0.5px solid rgba(168,130,62,0.15); padding-bottom:0.5rem; text-align: left;">
                                    {{ $parentCat->name }}
                                </h3>
                                <div class="megamenu-cols">
                                    @forelse ($parentCat->children as $subCat)
                                        <div class="megamenu-col" style="text-align: left;">
                                            <a href="{{ route('catalog') }}?category={{ $subCat->slug }}" class="megamenu-col-title">{{ $subCat->name }}</a>
                                            <ul class="megamenu-col-links">
                                                @foreach ($subCat->children as $childCat)
                                                    @php
                                                        $count = $categoryCounts[$childCat->id] ?? 0;
                                                    @endphp
                                                    <li>
                                                        <a href="{{ route('catalog') }}?category={{ $childCat->slug }}">
                                                            {{ $childCat->name }} <span class="megamenu-count">({{ $count }})</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @empty
                                        <div style="grid-column: 1 / -1; padding: 1rem 0;">
                                            <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 1rem;">
                                                Ознакомьтесь со всеми предложениями раздела «{{ $parentCat->name }}».
                                            </p>
                                            <a href="{{ str_contains(mb_strtolower($parentCat->name), 'сертификат') ? route('certificates') : route('catalog') . '?category=' . $parentCat->slug }}" class="btn-primary" style="display: inline-flex; padding: 0.7rem 1.4rem;">
                                                Перейти в раздел →
                                            </a>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </li>

        <!-- BRANDS NAV ITEM WITH DROPDOWN -->
        <li class="nav-dropdown-wrapper">
            <a href="#" onclick="event.preventDefault();" class="nav-dropdown-trigger">Бренды</a>
            <div class="megamenu-dropdown" id="brandsDropdown" style="width: 90vw; max-width: 1200px; left: 50%; transform: translateX(-50%);">
                <div class="megamenu-grid" style="grid-template-columns: 1.1fr 4.5fr; min-height: unset;">
                    <!-- Left: New/Featured Brands -->
                    <div class="megamenu-left" style="background:#FAF5EF; text-align: left;">
                        <h4 style="font-family:var(--serif); font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--burgundy); margin-bottom:1rem; padding: 0.5rem 1.5rem 0;">Новые бренды</h4>
                        @php
                            $newBrandsCount = 0;
                        @endphp
                        @foreach ($menuBrands as $letter => $brands)
                            @foreach ($brands as $brand)
                                @if ($newBrandsCount < 8)
                                    <a href="{{ route('catalog') }}?brand={{ urlencode($brand) }}" class="megamenu-brand-link" style="display:block; padding: 0.4rem 1.5rem; font-size:0.76rem; color:var(--text-muted); text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">
                                        {{ $brand }}
                                    </a>
                                    @php $newBrandsCount++; @endphp
                                @endif
                            @endforeach
                        @endforeach
                    </div>

                    <!-- Right: Brand Alphabet Index Grid -->
                    <div class="megamenu-right" style="padding: 2rem; text-align: left;">
                        <h4 style="font-family:var(--serif); font-size:0.9rem; font-weight:300; color:var(--burgundy); margin-bottom:1rem; border-bottom:0.5px solid rgba(168,130,62,0.15); padding-bottom:0.4rem;">Бренды A-Z, А-Я</h4>
                        
                        <div style="display:grid; grid-template-columns: repeat(6, 1fr); gap:1.2rem; padding-right:0.5rem;">
                            @foreach ($menuBrands as $letter => $brands)
                                <div>
                                    <div style="font-family:var(--serif); font-size:0.8rem; font-weight:bold; color:var(--burgundy); margin-bottom:0.4rem; border-bottom:0.5px solid rgba(168,130,62,0.1); padding-bottom:0.1rem;">{{ $letter }}</div>
                                    <div style="display:flex; flex-direction:column; gap:0.25rem;">
                                        @foreach ($brands as $brand)
                                            <a href="{{ route('catalog') }}?brand={{ urlencode($brand) }}" style="font-size:0.74rem; color:var(--text-muted); text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">
                                                {{ $brand }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </li>

        <li><a href="{{ route('catalog') }}?badge=Хит">Хиты продаж</a></li>
        <li><a href="{{ route('catalog') }}?badge=Скидка">Скидки</a></li>
        <li><a href="{{ route('certificates') }}">Сертификаты</a></li>
        <li><a href="{{ route('contacts') }}">Контакты</a></li>
    </ul>
    <div class="nav-actions">
        <form action="{{ route('catalog') }}" method="GET" style="display: flex; align-items: center; position: relative;">
            <input type="text" name="search" placeholder="Поиск..." value="{{ request('search') }}" style="border: 0.5px solid rgba(168,130,62,0.25); background: #FAF9F6; font-size: 0.72rem; padding: 0.35rem 2rem 0.35rem 0.7rem; border-radius: 20px; outline: none; font-family: var(--sans); width: 100px; transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); color: var(--burgundy);" onfocus="this.style.width='160px'; this.style.borderColor='var(--burgundy)'; this.style.background='#fff';" onblur="if(!this.value) { this.style.width='100px'; this.style.borderColor='rgba(168,130,62,0.25)'; this.style.background='#FAF9F6'; }">
            <button type="submit" style="position: absolute; right: 8px; background: none; border: none; padding: 0; cursor: pointer; color: var(--burgundy); display: flex; align-items: center;">
                <svg viewBox="0 0 24 24" style="width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 2.2;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
        </form>
        @auth
            <a href="{{ route('profile') }}" class="nav-user-link" style="font-size:.7rem; letter-spacing:.08em; color:var(--burgundy); font-weight:500; text-transform:uppercase; cursor:pointer; display:flex; align-items:center; gap:5px; transition:color 0.2s; text-decoration:none;" onmouseover="this.style.color='var(--champagne)'" onmouseout="this.style.color='var(--burgundy)'">
                <svg viewBox="0 0 24 24" style="width:14px; height:14px; stroke:currentColor; fill:none; stroke-width:1.8; vertical-align:middle;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span class="nav-user-name">{{ Auth::user()->name }}</span>
            </a>
        @else
            <a href="{{ route('login') }}" style="display: flex; align-items: center; justify-content: center; height: 20px;" aria-label="Войти">
                <svg class="nav-icon nav-icon-user" style="cursor:pointer;" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
        @endauth
        <button type="button" aria-label="Избранное" style="position:relative; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; background:none; border:none; padding:4px; line-height:1;" onclick="openWishlist()">
            <svg class="nav-icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <span id="nav-wishlist-count" style="position:absolute; top:-2px; right:-4px; background:var(--burgundy); color:#fff; font-size:0.55rem; font-weight:bold; border-radius:50%; width:15px; height:15px; display:none; align-items:center; justify-content:center; border:0.5px solid #fff; font-family:var(--sans); pointer-events:none;">0</span>
        </button>
        <button class="nav-cart-btn" onclick="toggleCart()">Корзина <span class="nav-cart-count"></span></button>
        <button class="nav-burger" id="navBurger" onclick="toggleMobileMenu()" aria-label="Меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<!-- MOBILE MENU DRAWER -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-overlay" onclick="toggleMobileMenu()"></div>
    <div class="mobile-menu-panel">
        <button class="mobile-close" onclick="toggleMobileMenu()" aria-label="Закрыть меню">✕</button>
        <a href="{{ route('home') }}" class="nav-logo" style="margin-bottom: 1.5rem; font-size: 1.6rem; display: block;" onclick="toggleMobileMenu()">KAD<span>I</span>S</a>
        <form action="{{ route('catalog') }}" method="GET" style="display: flex; margin-bottom: 1.5rem; position: relative;">
            <input type="text" name="search" placeholder="Поиск товаров..." style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); background: #FAF9F6; font-size: 0.8rem; padding: 0.6rem 2.2rem 0.6rem 0.8rem; border-radius: 4px; outline: none; font-family: var(--sans); color: var(--burgundy);">
            <button type="submit" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; padding: 0; cursor: pointer; color: var(--burgundy); display: flex; align-items: center;">
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
        </form>
        <ul class="mobile-nav-links">
            <li><a href="{{ route('home') }}" onclick="toggleMobileMenu()">Главная</a></li>
            <li><a href="{{ route('catalog') }}" onclick="toggleMobileMenu()">Каталог</a></li>
            <li><a href="{{ route('catalog') }}?badge=Хит" onclick="toggleMobileMenu()">Хиты продаж</a></li>
            <li><a href="{{ route('catalog') }}?badge=Скидка" onclick="toggleMobileMenu()">Скидки</a></li>
            <li><a href="{{ route('certificates') }}" onclick="toggleMobileMenu()">Сертификаты</a></li>
            <li><a href="{{ route('delivery') }}" onclick="toggleMobileMenu()">Оплата и доставка</a></li>
            <li><a href="{{ route('contacts') }}" onclick="toggleMobileMenu()">Контакты</a></li>
        </ul>
        <div class="mobile-menu-footer">
            <div class="mobile-contacts" style="margin-bottom: 1.5rem;">
                <div>Минск, ул. Лобанка, 81</div>
                <div>kadiscosmetics@gmail.com</div>
            </div>
            @auth
                <a href="{{ route('profile') }}" class="btn-primary" style="display: block; text-align: center; text-decoration: none; padding: 0.8rem; border-radius: 4px;">Личный кабинет</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary" style="display: block; text-align: center; text-decoration: none; padding: 0.8rem; border-radius: 4px;">Войти / Регистрация</a>
            @endauth
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer>
    <div class="footer-top">
        <!-- Logo & Socials -->
        <div>
            <div class="footer-logo" style="margin-bottom: 1.2rem;">KAD<span>I</span>S</div>
            <div class="footer-contact-item" style="margin-bottom: 1.2rem;">
                <svg class="footer-contact-icon" viewBox="0 0 24 24" style="stroke: rgba(247,237,216,0.6);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <div class="footer-contact-text" style="color: rgba(247,237,216,0.7); font-size: 0.8rem;">kadiscosmetics@gmail.com</div>
            </div>
            <div style="display: flex; gap: 0.8rem;">
                <!-- Facebook Round Button -->
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" style="width: 32px; height: 32px; border-radius: 50%; background: #3b5998; display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; font-size: 14px; font-weight: bold; transition: transform .2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">f</a>
                <!-- Instagram Round Button -->
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; transition: transform .2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </a>
            </div>
        </div>

        <!-- Column 1: Информация -->
        <div>
            <div class="footer-col-title" style="font-size: 0.72rem; letter-spacing: 0.15em; color: var(--cream); margin-bottom: 1.2rem; font-weight: 500;">Информация</div>
            <ul class="footer-links" style="display: flex; flex-direction: column; gap: 0.6rem; list-style: none;">
                <li><a href="{{ route('contacts') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Контакты</a></li>
                <li><a href="{{ route('about') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">О нас</a></li>
                <li><a href="{{ route('delivery') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Оплата и доставка</a></li>
                <li><a href="{{ route('returns') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Обмен и возврат товаров</a></li>
                <li><a href="{{ Route::is('home') ? '#loyalty' : route('home') . '#loyalty' }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Клуб лояльности</a></li>
            </ul>
        </div>

        <!-- Column 2: Популярные категории -->
        <div>
            <div class="footer-col-title" style="font-size: 0.72rem; letter-spacing: 0.15em; color: var(--cream); margin-bottom: 1.2rem; font-weight: 500;">Популярные категории</div>
            <ul class="footer-links" style="display: flex; flex-direction: column; gap: 0.6rem; list-style: none;">
                <li><a href="{{ route('catalog') }}?category=korejskie-patchi" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Патчи для глаз</a></li>
                <li><a href="{{ route('catalog') }}?category=dlja-volos_" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Уход за волосами</a></li>
                <li><a href="{{ route('catalog') }}?category=korejskij-krem-dlya-lica" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Крем для лица</a></li>
                <li><a href="{{ route('catalog') }}?category=dlja-ruk" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Крем для рук</a></li>
            </ul>
        </div>

        <!-- Column 3: Дополнительно -->
        <div>
            <div class="footer-col-title" style="font-size: 0.72rem; letter-spacing: 0.15em; color: var(--cream); margin-bottom: 1.2rem; font-weight: 500;">Дополнительно</div>
            <ul class="footer-links" style="display: flex; flex-direction: column; gap: 0.6rem; list-style: none;">
                <li><a href="{{ route('catalog') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Каталог товаров</a></li>
                <li><a href="{{ route('certificates') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Подарочные сертификаты</a></li>
                <li><a href="{{ route('catalog') }}?badge=Хит" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Бестселлеры</a></li>
                <li><a href="{{ route('catalog') }}?badge=Скидка" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Акции и скидки</a></li>
            </ul>
        </div>

        <!-- Column 4: Личный Кабинет -->
        <div>
            <div class="footer-col-title" style="font-size: 0.72rem; letter-spacing: 0.15em; color: var(--cream); margin-bottom: 1.2rem; font-weight: 500;">Личный Кабинет</div>
            <ul class="footer-links" style="display: flex; flex-direction: column; gap: 0.6rem; list-style: none;">
                <li><a href="{{ Auth::check() ? route('profile') : route('login') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Личный Кабинет</a></li>
                <li><a href="{{ Auth::check() ? route('profile') : route('login') }}" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">История заказов</a></li>
                <li><a href="#" onclick="event.preventDefault(); openWishlist();" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Избранное</a></li>
                <li><a href="#" onclick="event.preventDefault(); openNewsletterModal();" style="color: rgba(247,237,216,0.55); font-size: 0.8rem; text-decoration: none; transition: color .2s;">Подписка на рассылку</a></li>
            </ul>
        </div>
    </div>

    <!-- Working hours & Legal text -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; padding: 2.5rem 0 1.5rem; color: rgba(247,237,216,0.5); font-size: 0.75rem; line-height: 1.6;">
        <!-- Left: Work Hours -->
        <div style="display: flex; flex-direction: column; gap: 0.4rem; align-items: center; text-align: center;">
            <p style="font-weight: bold; color: var(--cream); font-size: 0.8rem;">Режим работы магазина</p>
            <p>понедельник — воскресенье</p>
            <p style="font-size: 1.15rem; font-weight: bold; color: var(--cream); margin: 0.2rem 0;">09<sup>00</sup> — 23<sup>00</sup></p>
            <p>Доставка по Минску</p>
            <p style="font-size: 1.15rem; font-weight: bold; color: var(--cream); margin: 0.2rem 0;">18<sup>00</sup> — 23<sup>00</sup></p>
            
            <div style="display: inline-flex; align-items: center; gap: 0.8rem; margin-top: 0.5rem; justify-content: center;">
                <span>Обработка заказов на сайте:</span>
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 1px solid #5cb85c; border-radius: 50%; color: #5cb85c; font-weight: bold; font-size: 10px; box-shadow: 0 0 6px rgba(92,184,92,0.3);">24/7</span>
            </div>
        </div>

        <!-- Right: Legal info -->
        <div style="display: flex; flex-direction: column; gap: 0.3rem;">
            <p style="font-weight: bold; color: var(--cream); font-size: 0.8rem; margin-bottom: 0.2rem;">ИП Гаращук Е.Ф.</p>
            <p>Свидетельство о Гос. регистрации № 193303163</p>
            <p>выдано 28.08.2019 Мингорисполкомом</p>
            <p>УНП 193303163</p>
            <p>Регистрационный номер в Торговом реестре: 460799</p>
            <p>от 19.09.2019</p>
            <p>ул.Лобанка д.81 кв.137</p>
            <p>г. Минск, Республика Беларусь</p>
        </div>
    </div>

    <!-- Copyright -->
    <div style="text-align: center; padding-top: 1rem; border-top: 0.5px solid rgba(247,237,216,0.1); font-size: 0.7rem; color: rgba(247,237,216,0.3);">
        © 2013–{{ date('Y') }} Kadis — интернет-магазин косметики
    </div>
</footer>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h3 class="cart-title">Ваша корзина</h3>
        <button class="cart-close" onclick="toggleCart()">✕</button>
    </div>
    <div class="cart-body" id="cartBody">
        <!-- Rendered dynamically -->
    </div>
    <div class="cart-footer" id="cartFooter">

        <div class="cart-total-row" style="display: none;">
            <span>Сумма:</span>
            <span id="cartSubtotal">0,00 р.</span>
        </div>
        <div class="cart-total-row" style="display: none;">
            <span>Доставка:</span>
            <span id="cartShipping">0,00 р.</span>
        </div>
        <div class="cart-total-row" id="cartDiscountRow" style="display:none; color:#3D6B2E;">
            <span>Скидка:</span>
            <span id="cartDiscount">0,00 р.</span>
        </div>
        <div class="cart-total-main">
            <span class="cart-total-label">Итого:</span>
            <span class="cart-total-price" id="cartTotal">0,00 р.</span>
        </div>
        <a href="{{ route('checkout') }}" class="cart-checkout-btn" style="display: block; text-align: center; text-decoration: none; line-height: 48px; font-weight: 500; font-family: var(--sans);">Оформить заказ →</a>
    </div>
</div>

<!-- WISHLIST SIDEBAR -->
<div class="cart-overlay" id="wishlistOverlay" onclick="toggleWishlist()"></div>
<div class="cart-sidebar" id="wishlistSidebar">
    <div class="cart-header">
        <h3 class="cart-title">Ваше избранное</h3>
        <button class="cart-close" onclick="toggleWishlist()">✕</button>
    </div>
    <div class="cart-body" id="wishlistBody">
        <!-- Rendered dynamically -->
    </div>
</div>



<!-- ADD REVIEW MODAL -->
<div class="popup-overlay" id="reviewModal">
    <div class="popup-box" style="max-width:500px; grid-template-columns:1fr; padding:0;">
        <button class="popup-close" onclick="closeReviewModal()">✕</button>
        <div style="padding:2.5rem;">
            <h2 style="font-family:var(--serif); font-size:1.8rem; font-weight:300; color:var(--burgundy); margin-bottom:1.5rem;">Оставить отзыв</h2>
            <form id="reviewForm" onsubmit="handleReviewSubmit(event)">
                @csrf
                <input type="hidden" name="rating" id="reviewRatingInput" value="5">
                
                <div class="auth-form-group" style="margin-bottom:1.2rem;">
                    <label class="auth-form-label">Выберите товар *</label>
                    <input type="text" id="reviewProductSearch" oninput="onReviewProductSearch(this.value)" placeholder="Начните вводить название или бренд..." class="auth-form-control" style="margin-bottom:0.5rem; background-color:#fff;">
                    <select name="product_id" id="reviewProductSelect" required class="auth-form-control" style="cursor:pointer; background-color:#fff;">
                        <option value="">Загрузка товаров...</option>
                    </select>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1.2rem;">
                    <div>
                        <label class="auth-form-label">Ваше имя *</label>
                        <input type="text" name="author_name" required class="auth-form-control" placeholder="Иван" value="{{ Auth::user()->name ?? '' }}">
                    </div>
                    <div>
                        <label class="auth-form-label">Ваш город</label>
                        <input type="text" name="author_city" class="auth-form-control" placeholder="Минск" value="{{ Auth::user()->city ?? '' }}">
                    </div>
                </div>

                <div class="auth-form-group" style="margin-bottom:1.5rem;">
                    <label class="auth-form-label" style="margin-bottom:0.5rem; display:block;">Ваша оценка *</label>
                    <div class="star-rating-selector" style="display:flex; gap:0.5rem; font-size:1.8rem; color:#d4c4a8; cursor:pointer;">
                        <span data-star="1" onclick="setReviewRating(1)" style="transition: color 0.15s;">★</span>
                        <span data-star="2" onclick="setReviewRating(2)" style="transition: color 0.15s;">★</span>
                        <span data-star="3" onclick="setReviewRating(3)" style="transition: color 0.15s;">★</span>
                        <span data-star="4" onclick="setReviewRating(4)" style="transition: color 0.15s;">★</span>
                        <span data-star="5" onclick="setReviewRating(5)" style="transition: color 0.15s;">★</span>
                    </div>
                </div>

                <div class="auth-form-group" style="margin-bottom:1.5rem;">
                    <label class="auth-form-label">Текст отзыва * (минимум 10 символов)</label>
                    <textarea name="text" required class="auth-form-control" style="resize:vertical; min-height:100px;" placeholder="Ваши впечатления о продукте..."></textarea>
                </div>

                <div id="review-error" style="color:#8B4356; font-size:.78rem; margin-top:1rem; display:none; margin-bottom:1rem;"></div>
                <button type="submit" class="auth-form-btn" style="width:100%; padding:1rem; font-size:.75rem;">Отправить отзыв</button>
            </form>
        </div>
    </div>
</div>

<!-- QUICK VIEW MODAL -->
<div class="popup-overlay" id="quickViewModal">
    <div class="popup-box" style="max-width:800px; padding:0; border-radius:12px; overflow:hidden; grid-template-columns: 1fr 1.2fr; gap:0; display:grid;">
        <button class="popup-close" onclick="closeQuickView()" style="z-index:10; background:rgba(255,255,255,0.8); border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center; top:1.2rem; right:1.2rem;">✕</button>
        
        <!-- Left Visual Side -->
        <div id="qvVisual" style="background:#F7EDD822; display:flex; align-items:center; justify-content:center; padding:3rem; position:relative; min-height:400px; border-right:0.5px solid rgba(168,130,62,0.15);">
            <div id="qvBadge" class="product-badge" style="top:1.5rem; left:1.5rem; display:none;"></div>
            <svg id="qvVisualSvg" viewBox="0 0 160 220" fill="none" style="width:70%; max-width:240px; height:auto;">
                <rect x="40" y="30" width="80" height="160" rx="14" fill="#E8C4C4" stroke="#C07A8A" stroke-width="0.8"/>
                <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
                <rect x="60" y="80" width="40" height="80" rx="3" fill="rgba(139,67,86,0.2)"/>
                <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="8" fill="#8B4356" text-anchor="middle" letter-spacing="1">KADIS</text>
            </svg>
        </div>

        <!-- Right Content Side -->
        <div style="padding:2.5rem; display:flex; flex-direction:column; justify-content:space-between; max-height:600px; overflow-y:auto; background:#fff;">
            <div>
                <p id="qvBrand" style="font-family:var(--sans); font-size:0.7rem; letter-spacing:0.2em; text-transform:uppercase; color:var(--text-muted); margin-bottom:0.4rem;">KADIS</p>
                <h2 id="qvName" style="font-family:var(--serif); font-size:1.8rem; font-weight:300; color:var(--burgundy); line-height:1.2; margin-bottom:0.8rem;">Название товара</h2>
                
                <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem;">
                    <span id="qvPrice" style="font-family:var(--serif); font-size:1.4rem; font-weight:500; color:var(--burgundy);">0.00 р.</span>
                    <span id="qvPriceOld" style="font-family:var(--sans); font-size:0.9rem; text-decoration:line-through; color:var(--text-muted); display:none;">0.00 р.</span>
                    <span id="qvStars" style="color:var(--champagne); font-size:0.95rem; margin-left:auto;">★★★★★</span>
                </div>

                <!-- Specs (Volume / Weight / Stock) -->
                <div style="display:flex; gap:1.5rem; font-size:0.75rem; color:var(--text-muted); margin-bottom:1.5rem; border-top:0.5px solid rgba(168,130,62,0.15); border-bottom:0.5px solid rgba(168,130,62,0.15); padding:0.6rem 0;">
                    <span id="qvVolume">Объем: --</span>
                    <span id="qvWeight">Вес: --</span>
                    <span id="qvStock" style="margin-left:auto; color:#3D6B2E; font-weight:500;">В наличии: --</span>
                </div>

                <!-- Tabs (Description / Ingredients / Reviews) -->
                <div style="display:flex; gap:1.2rem; margin-bottom:1rem; border-bottom:0.5px solid rgba(168,130,62,0.15);">
                    <button class="qv-tab active" id="tabQv-desc" onclick="switchQvTab('desc')">Описание</button>
                    <button class="qv-tab" id="tabQv-ing" onclick="switchQvTab('ing')">Состав</button>
                    <button class="qv-tab" id="tabQv-rev" onclick="switchQvTab('rev')">Отзывы (<span id="qvReviewCount">0</span>)</button>
                </div>

                <!-- Tab Contents -->
                <div id="qvTab_desc" class="qv-tab-content active" style="font-size:0.82rem; line-height:1.6; color:var(--text-muted); min-height:100px;">
                    Описание товара...
                </div>
                <div id="qvTab_ing" class="qv-tab-content" style="font-size:0.82rem; line-height:1.6; color:var(--text-muted); min-height:100px; display:none; font-style:italic;">
                    Состав товара...
                </div>
                <div id="qvTab_rev" class="qv-tab-content" style="font-size:0.82rem; line-height:1.6; color:var(--text-muted); min-height:100px; display:none;">
                    <div id="qvReviewsList" style="display:flex; flex-direction:column; gap:0.8rem; max-height:180px; overflow-y:auto; padding-right:0.4rem;">
                        <!-- Rendered dynamically -->
                    </div>
                </div>
            </div>

            <!-- Footer Action -->
            <div style="margin-top:2rem; display:flex; gap:1rem;">
                <button id="qvAddToCartBtn" class="auth-form-btn" style="width:100%; padding:1rem; font-size:0.75rem;">Добавить в корзину →</button>
            </div>
        </div>
    </div>
</div>



<!-- NEWSLETTER MODAL -->
<div class="popup-overlay" id="newsletterModal" onclick="if(event.target === this) closeNewsletterModal();">
    <div class="popup-box" style="max-width:440px; grid-template-columns:1fr; padding:0;">
        <button class="popup-close" onclick="closeNewsletterModal()">✕</button>
        <div style="padding:2.5rem; text-align:left;">
            <h2 style="font-family:var(--serif); font-size:1.7rem; font-weight:300; color:var(--burgundy); margin-bottom:0.6rem;">Подписка на рассылку</h2>
            <p style="font-size:0.82rem; color:var(--text-muted); line-height:1.5; margin-bottom:1.4rem;">
                Получите промокод <strong>NEWCLIENT10</strong> на скидку 10% и узнавайте первыми о закрытых акциях KADIS.
            </p>
            <form onsubmit="submitNewsletter(event)">
                <div class="auth-form-group" style="margin-bottom:1.2rem;">
                    <label class="auth-form-label" for="newsletterEmail">Ваш Email *</label>
                    <input type="email" id="newsletterEmail" required placeholder="name@example.com" class="auth-form-control" style="background:#fff;">
                </div>
                <button type="submit" class="auth-form-btn newsletter-btn" style="width:100%; padding:0.9rem; font-size:0.75rem;">Подписаться</button>
            </form>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast">Товар добавлен в корзину</div>

<!-- COOKIE BANNER -->
<div class="cookie-banner" id="cookieBanner">
    <div class="cookie-text">Мы используем файлы cookie, чтобы обеспечить вам наилучшее качество работы на сайте. <a href="{{ route('about') }}">Подробнее</a></div>
    <div class="cookie-actions">
        <button class="cookie-accept" onclick="acceptCookies()">Принять</button>
        <button class="cookie-decline" onclick="declineCookies()">Отклонить</button>
    </div>
</div>


<!-- BACK TO TOP -->
<div class="back-top" id="backToTop" onclick="scrollToTop()">
    <svg viewBox="0 0 24 24"><path d="M18 15l-6-6-6 6"/></svg>
</div>

<!-- Auth & Review modal styles -->
<style>
.auth-tab { flex:1; background:none; border:none; padding:.8rem; font-family:var(--sans); font-size:.7rem; letter-spacing:.15em; text-transform:uppercase; cursor:pointer; color:var(--text-muted); border-bottom:2px solid transparent; transition:all .2s; }
.auth-tab.active { color: var(--burgundy) !important; border-bottom-color: var(--champagne) !important; }
.star-rating-selector span { transition: color 0.15s; color: #d4c4a8; }
.star-rating-selector span.active { color: var(--champagne) !important; }
.qv-tab { background:none; border:none; padding:0.5rem 0; font-family:var(--sans); font-size:0.72rem; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; color:var(--text-muted); border-bottom:2px solid transparent; transition:all .2s; }
.qv-tab.active { color: var(--burgundy) !important; border-bottom-color: var(--champagne) !important; }
.wishlist-toggle-btn:hover { transform: scale(1.15); background: #fff !important; }
.wishlist-toggle-btn.in-wishlist svg { fill: var(--burgundy) !important; stroke: var(--burgundy) !important; }

/* MEGAMENU STYLES */
.nav-dropdown-wrapper {
    position: static;
}
.megamenu-dropdown {
    position: absolute;
    top: 100%;
    left: 5%;
    right: 5%;
    background: #fff;
    border: 1px solid rgba(168,130,62,0.15);
    border-radius: 8px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(15px);
    transition: all 0.25s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    pointer-events: none;
}
.megamenu-dropdown::before {
    content: '';
    position: absolute;
    top: -30px;
    left: 0;
    right: 0;
    height: 30px;
    background: transparent;
}
.nav-dropdown-wrapper:hover .megamenu-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    pointer-events: auto;
}
.megamenu-grid {
    display: grid;
    grid-template-columns: 1fr 3.2fr;
    min-height: 400px;
    overflow: hidden;
    border-radius: 8px;
}
.megamenu-left {
    background: #FAF9F6;
    border-right: 0.5px solid rgba(168,130,62,0.15);
    padding: 1.5rem 0;
    display: flex;
    flex-direction: column;
}
.megamenu-tab-trigger {
    padding: 0.7rem 1.8rem;
    font-family: var(--sans);
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.2s;
    text-align: left;
    border-left: 3px solid transparent;
    text-decoration: none;
}
.megamenu-tab-trigger:hover, .megamenu-tab-trigger.active {
    color: var(--burgundy);
    background: #fff;
    font-weight: 600;
    border-left-color: var(--champagne);
}
.megamenu-right {
    padding: 2rem 2.5rem;
    background: #fff;
}
.megamenu-tab-content {
    display: none;
}
.megamenu-tab-content.active {
    display: block;
}
.megamenu-cols {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
    padding-right: 0.5rem;
}
.megamenu-col-title {
    font-family: var(--serif);
    font-size: 0.8rem;
    font-weight: bold;
    color: var(--burgundy);
    text-decoration: none;
    display: block;
    margin-bottom: 0.6rem;
    border-bottom: 0.5px solid rgba(168,130,62,0.1);
    padding-bottom: 0.2rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.megamenu-col-title:hover {
    color: var(--champagne);
}
.megamenu-col-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
}
.megamenu-col-links a {
    font-size: 0.75rem;
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}
.megamenu-col-links a:hover {
    color: var(--burgundy);
}
.megamenu-count {
    color: #A8823E;
    font-size: 0.68rem;
    opacity: 0.6;
    margin-left: 4px;
    font-family: var(--sans);
}
.megamenu-brand-link:hover {
    background: rgba(168,130,62,0.05);
    padding-left: 1.8rem !important;
}
</style>

</body>
</html>
