<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KADIS — Премиальная косметика')</title>
    <meta name="description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('image/catalog/Logo/logo_cycle_1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('image/catalog/Logo/logo_cycle_1.png') }}">
    
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:title" content="@yield('title', 'KADIS — Премиальная косметика')">
    <meta property="og:description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta property="og:image" content="@yield('og_image', asset('image/catalog/Logo/logo_cycle_1.png'))">
    <meta property="og:site_name" content="KADIS">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'KADIS — Премиальная косметика')">
    <meta property="twitter:description" content="@yield('meta_description', 'Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.')">
    <meta property="twitter:image" content="@yield('og_image', asset('image/catalog/Logo/logo_cycle_1.png'))">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- TWO-TIER STICKY EDITORIAL HEADER -->
<header class="site-header" id="mainNav">
    <!-- Top Utility Row -->
    <div class="header-top-row">
        <button class="nav-burger" id="navBurger" onclick="toggleMobileMenu()" aria-label="Меню">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="header-contacts">
            <a href="tel:{{ preg_replace('/[^+\d]/', '', $siteSettings['store_phone'] ?? '+375296434494') }}" class="header-phone">{{ $siteSettings['store_phone'] ?? '+375 (29) 643-44-94' }}</a>
            <span class="header-location">{{ $siteSettings['store_address'] ?? 'Минск, ул. Лобанка, 81' }}</span>
        </div>

        <a href="{{ route('home') }}" class="nav-logo">KAD<span>I</span>S</a>

        <div class="nav-actions">
            <button type="button" class="header-icon-btn" aria-label="Поиск" onclick="toggleHeaderSearch()">
                <svg class="nav-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>

            <button type="button" class="header-icon-btn" aria-label="Избранное" onclick="openWishlist()">
                <svg class="nav-icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                <span id="nav-wishlist-count" class="header-badge accent">0</span>
            </button>

            @auth
                <a href="{{ route('profile') }}" class="header-user-pill" aria-label="Личный кабинет">
                    <svg class="nav-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/></svg>
                    <span class="nav-user-name">{{ Auth::user()->name }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="header-icon-btn" aria-label="Войти">
                    <svg class="nav-icon nav-icon-user" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/></svg>
                </a>
            @endauth

            <button type="button" class="header-icon-btn" onclick="toggleCart()" aria-label="Корзина">
                <svg class="nav-icon" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span class="nav-cart-count header-badge">0</span>
            </button>
        </div>
    </div>

    <!-- Expandable Search Bar -->
    <div class="header-search-dropdown" id="headerSearchDropdown">
        <form action="{{ route('catalog') }}" method="GET" class="header-search-dropdown-form">
            <input type="text" name="search" id="headerSearchInput" placeholder="Поиск по каталогу (название, бренд, артикул)..." value="{{ request('search') }}" class="header-search-dropdown-input">
            <button type="submit" class="btn-primary">Найти</button>
            <button type="button" class="header-icon-btn" style="width:40px; height:40px;" onclick="toggleHeaderSearch()" aria-label="Закрыть поиск">✕</button>
        </form>
    </div>

    <!-- Bottom Centered Navigation Row -->
    <div class="header-nav-row">
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ Route::is('home') ? 'active' : '' }}">Главная</a></li>
            
            <!-- CATALOG NAV ITEM WITH DROPDOWN -->
            <li class="nav-dropdown-wrapper">
                <a href="{{ route('catalog') }}" class="nav-dropdown-trigger {{ Route::is('catalog') && !request('badge') && !request('brand') ? 'active' : '' }}">Каталог</a>
                <div class="megamenu-dropdown" id="catalogDropdown">
                    <div class="megamenu-grid">
                        <!-- Left: Parent Categories list -->
                        <div class="megamenu-left">
                            @foreach ($menuCategories as $catIdx => $parentCat)
                                <div class="megamenu-tab-trigger @if($catIdx === 0) active @endif" data-target="catTab-{{ $parentCat->id }}">
                                    {{ $parentCat->name }}
                                </div>
                            @endforeach
                            <div style="border-top: 1px solid var(--hairline); margin-top: 0.85rem; padding-top: 0.85rem;">
                                <a href="{{ route('catalog') }}?badge=Скидка" class="megamenu-tab-trigger" style="display:block;">Скидки</a>
                                <a href="{{ route('catalog') }}?badge=Хит" class="megamenu-tab-trigger" style="display:block;">Хит продаж</a>
                            </div>
                        </div>
                        <!-- Right: Subcategories panels -->
                        <div class="megamenu-right">
                            @foreach ($menuCategories as $catIdx => $parentCat)
                                <div class="megamenu-tab-content @if($catIdx === 0) active @endif" id="catTab-{{ $parentCat->id }}">
                                    <h3 class="megamenu-panel-heading">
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
                                            <div style="grid-column: 1 / -1; padding: 0.5rem 0; text-align: left;">
                                                <p style="font-size: 0.84rem; color: var(--ink-muted); margin-bottom: 1.15rem;">
                                                    Ознакомьтесь со всеми предложениями раздела «{{ $parentCat->name }}».
                                                </p>
                                                <a href="{{ str_contains(mb_strtolower($parentCat->name), 'сертификат') ? route('certificates') : route('catalog') . '?category=' . $parentCat->slug }}" class="btn-primary">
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
                <a href="{{ route('catalog') }}" onclick="event.preventDefault();" class="nav-dropdown-trigger {{ request('brand') ? 'active' : '' }}">Бренды</a>
                <div class="megamenu-dropdown" id="brandsDropdown">
                    <div class="megamenu-grid" style="grid-template-columns: 240px 1fr; min-height: unset;">
                        <!-- Left: Featured Brands -->
                        <div class="megamenu-left" style="text-align: left;">
                            <h4 style="font-size:0.68rem; font-weight:600; letter-spacing:0.14em; text-transform:uppercase; color:var(--ink); margin-bottom:0.85rem; padding: 0.25rem 1.6rem 0;">Новые бренды</h4>
                            @php
                                $newBrandsCount = 0;
                            @endphp
                            @foreach ($menuBrands as $letter => $brands)
                                @foreach ($brands as $brand)
                                    @if ($newBrandsCount < 8)
                                        <a href="{{ route('catalog') }}?brand={{ urlencode($brand) }}" class="megamenu-brand-link">
                                            {{ $brand }}
                                        </a>
                                        @php $newBrandsCount++; @endphp
                                    @endif
                                @endforeach
                            @endforeach
                        </div>

                        <!-- Right: Brand Alphabet Index Grid -->
                        <div class="megamenu-right" style="text-align: left;">
                            <h4 class="megamenu-panel-heading">Бренды A-Z, А-Я</h4>
                            
                            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(135px, 1fr)); gap:1.25rem;">
                                @foreach ($menuBrands as $letter => $brands)
                                    <div>
                                        <div style="font-size:0.76rem; font-weight:600; color:var(--accent); margin-bottom:0.45rem; border-bottom:1px solid var(--hairline); padding-bottom:0.2rem;">{{ $letter }}</div>
                                        <div style="display:flex; flex-direction:column; gap:0.3rem;">
                                            @foreach ($brands as $brand)
                                                <a href="{{ route('catalog') }}?brand={{ urlencode($brand) }}" style="font-size:0.76rem; color:var(--ink-muted); text-decoration:none; transition:color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink-muted)'">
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

            <li><a href="{{ route('catalog') }}?badge=Хит" class="{{ request('badge') === 'Хит' ? 'active' : '' }}">Хиты продаж</a></li>
            <li><a href="{{ route('catalog') }}?badge=Скидка" class="{{ request('badge') === 'Скидка' ? 'active' : '' }}">Скидки</a></li>
            <li><a href="{{ route('certificates') }}" class="{{ Route::is('certificates') ? 'active' : '' }}">Сертификаты</a></li>
            <li><a href="{{ route('delivery') }}" class="{{ Route::is('delivery') ? 'active' : '' }}">Оплата и доставка</a></li>
            <li><a href="{{ route('contacts') }}" class="{{ Route::is('contacts') ? 'active' : '' }}">Контакты</a></li>
        </ul>
    </div>
</header>

<!-- MOBILE MENU DRAWER -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-overlay" onclick="toggleMobileMenu()"></div>
    <div class="mobile-menu-panel">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.4rem;">
            <a href="{{ route('home') }}" class="nav-logo" style="font-size: 1.45rem; padding-left:0;" onclick="toggleMobileMenu()">KAD<span>I</span>S</a>
            <button class="mobile-close" onclick="toggleMobileMenu()" aria-label="Закрыть меню">✕</button>
        </div>

        <form action="{{ route('catalog') }}" method="GET" style="display: flex; margin-bottom: 1.25rem; position: relative;">
            <input type="text" name="search" placeholder="Поиск товаров..." class="auth-form-control" style="padding-right: 2.4rem;">
            <button type="submit" style="position: absolute; right: 11px; top: 50%; transform: translateY(-50%); background: none; border: none; padding: 0; cursor: pointer; color: var(--ink); display: flex; align-items: center;">
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
        </form>

        <ul class="mobile-nav-links">
            <li><a href="{{ route('home') }}" onclick="toggleMobileMenu()">Главная</a></li>
            <li><a href="{{ route('catalog') }}" onclick="toggleMobileMenu()">Каталог</a></li>
            <li><a href="{{ route('catalog') }}?badge=Хит" onclick="toggleMobileMenu()">Хиты продаж</a></li>
            <li><a href="{{ route('catalog') }}?badge=Скидка" onclick="toggleMobileMenu()">Скидки</a></li>
            <li><a href="{{ route('certificates') }}" onclick="toggleMobileMenu()">Сертификаты</a></li>
            <li><a href="{{ route('delivery') }}" onclick="toggleMobileMenu()">Оплата и доставка</a></li>
            <li><a href="{{ route('about') }}" onclick="toggleMobileMenu()">О нас</a></li>
            <li><a href="{{ route('contacts') }}" onclick="toggleMobileMenu()">Контакты</a></li>
        </ul>

        <div class="mobile-menu-footer">
            <div class="mobile-contacts" style="margin-bottom: 1.25rem;">
                <div><a href="tel:+375296434494" style="color:var(--ink); font-weight:500; text-decoration:none;">+375 (29) 643-44-94</a></div>
                <div>Минск, ул. Лобанка, 81</div>
                <div>kadiscosmetics@gmail.com</div>
            </div>
            @auth
                <a href="{{ route('profile') }}" class="btn-primary" style="width:100%;">Личный кабинет</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary" style="width:100%;">Войти / Регистрация</a>
            @endauth
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="site-container">
        <div class="footer-top">
            <!-- Logo & Socials -->
            <div>
                <div class="footer-logo">KAD<span>I</span>S</div>
                <div class="footer-email-row">
                    <svg viewBox="0 0 24 24" class="footer-mail-icon"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <a href="mailto:{{ $siteSettings['store_email'] ?? 'kadiscosmetics@gmail.com' }}" class="footer-email-text">{{ $siteSettings['store_email'] ?? 'kadiscosmetics@gmail.com' }}</a>
                </div>
                <div class="footer-socials">
                    <a href="{{ $siteSettings['store_facebook'] ?: 'https://facebook.com' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="footer-social-round fb">f</a>
                    <a href="{{ $siteSettings['store_instagram'] ?: 'https://www.instagram.com/kadis_by/' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="footer-social-round ig">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                </div>
            </div>

            <!-- Column 1: Информация -->
            <div>
                <div class="footer-col-title">Информация</div>
                <ul class="footer-links">
                    <li><a href="{{ route('contacts') }}">Контакты</a></li>
                    <li><a href="{{ route('about') }}">О нас</a></li>
                    <li><a href="{{ route('delivery') }}">Оплата и доставка</a></li>
                    <li><a href="{{ route('returns') }}">Обмен и возврат товаров</a></li>
                    <li><a href="{{ Route::is('home') ? '#loyalty' : route('home') . '#loyalty' }}">Клуб лояльности</a></li>
                </ul>
            </div>

            <!-- Column 2: Популярные категории -->
            <div>
                <div class="footer-col-title">Популярные категории</div>
                <ul class="footer-links">
                    <li><a href="{{ route('catalog') }}?category=korejskie-patchi">Патчи для глаз</a></li>
                    <li><a href="{{ route('catalog') }}?category=dlja-volos_">Уход за волосами</a></li>
                    <li><a href="{{ route('catalog') }}?category=korejskij-krem-dlya-lica">Крем для лица</a></li>
                    <li><a href="{{ route('catalog') }}?category=dlja-ruk">Крем для рук</a></li>
                </ul>
            </div>

            <!-- Column 3: Дополнительно -->
            <div>
                <div class="footer-col-title">Дополнительно</div>
                <ul class="footer-links">
                    <li><a href="{{ route('catalog') }}">Каталог товаров</a></li>
                    <li><a href="{{ route('certificates') }}">Подарочные сертификаты</a></li>
                    <li><a href="{{ route('catalog') }}?badge=Хит">Бестселлеры</a></li>
                    <li><a href="{{ route('catalog') }}?badge=Скидка">Акции и скидки</a></li>
                </ul>
            </div>

            <!-- Column 4: Личный Кабинет -->
            <div>
                <div class="footer-col-title">Личный Кабинет</div>
                <ul class="footer-links">
                    <li><a href="{{ Auth::check() ? route('profile') : route('login') }}">Личный Кабинет</a></li>
                    <li><a href="{{ Auth::check() ? route('profile') : route('login') }}">История заказов</a></li>
                    <li><a href="#" onclick="event.preventDefault(); openWishlist();">Избранное</a></li>
                    <li><a href="#" onclick="event.preventDefault(); openNewsletterModal();">Подписка на рассылку</a></li>
                </ul>
            </div>
        </div>

        <!-- Working hours & Legal info -->
        <div class="footer-middle">
            <!-- Left: Work Hours -->
            <div class="footer-hours">
                <p class="footer-mid-heading">Режим работы магазина</p>
                <p>понедельник — воскресенье</p>
                <p class="footer-time">09<sup>00</sup> — 23<sup>00</sup></p>
                <p>Доставка по Минску</p>
                <p class="footer-time">18<sup>00</sup> — 23<sup>00</sup></p>
                <div class="footer-247">
                    <span>Обработка заказов на сайте:</span>
                    <span class="footer-247-badge">24/7</span>
                </div>
            </div>

            <!-- Right: Legal info -->
            <div class="footer-legal-col">
                <p class="footer-mid-heading" style="margin-bottom: 0.35rem;">ИП Гаращук Е.Ф.</p>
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
        <div class="footer-copyright">
            © 2013–{{ date('Y') }} Kadis — интернет-магазин косметики
        </div>
    </div>
</footer>

<!-- CART SIDEBAR -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
        <h3 class="cart-title">Ваша корзина</h3>
        <button class="cart-close" onclick="toggleCart()" aria-label="Закрыть">✕</button>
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
        <div class="cart-total-row" id="cartDiscountRow" style="display:none; color:var(--success);">
            <span>Скидка:</span>
            <span id="cartDiscount">0,00 р.</span>
        </div>
        <div class="cart-total-main">
            <span class="cart-total-label">Итого:</span>
            <span class="cart-total-price" id="cartTotal">0,00 р.</span>
        </div>
        <a href="{{ route('checkout') }}" class="cart-checkout-btn" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">Оформить заказ →</a>
    </div>
</div>

<!-- WISHLIST SIDEBAR -->
<div class="cart-overlay" id="wishlistOverlay" onclick="toggleWishlist()"></div>
<div class="cart-sidebar" id="wishlistSidebar">
    <div class="cart-header">
        <h3 class="cart-title">Ваше избранное</h3>
        <button class="cart-close" onclick="toggleWishlist()" aria-label="Закрыть">✕</button>
    </div>
    <div class="cart-body" id="wishlistBody">
        <!-- Rendered dynamically -->
    </div>
</div>

<!-- ADD REVIEW MODAL -->
<div class="popup-overlay" id="reviewModal" onclick="if(event.target === this) closeReviewModal();">
    <div class="popup-box" style="max-width:500px;">
        <button class="popup-close" onclick="closeReviewModal()">✕</button>
        <div style="padding:2.25rem;">
            <h2 style="font-size:1.35rem; font-weight:500; color:var(--ink); margin-bottom:1.4rem;">Оставить отзыв</h2>
            <form id="reviewForm" onsubmit="handleReviewSubmit(event)">
                @csrf
                <input type="hidden" name="rating" id="reviewRatingInput" value="5">
                
                <div class="auth-form-group">
                    <label class="auth-form-label">Выберите товар *</label>
                    <input type="text" id="reviewProductSearch" oninput="onReviewProductSearch(this.value)" placeholder="Начните вводить название или бренд..." class="auth-form-control" style="margin-bottom:0.5rem;">
                    <select name="product_id" id="reviewProductSelect" required class="auth-form-control" style="cursor:pointer;">
                        <option value="">Загрузка товаров...</option>
                    </select>
                </div>

                <div class="review-modal-row" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1.15rem;">
                    <div>
                        <label class="auth-form-label">Ваше имя *</label>
                        <input type="text" name="author_name" required class="auth-form-control" placeholder="Иван" value="{{ Auth::user()->name ?? '' }}">
                    </div>
                    <div>
                        <label class="auth-form-label">Ваш город</label>
                        <input type="text" name="author_city" class="auth-form-control" placeholder="Минск" value="{{ Auth::user()->city ?? '' }}">
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="auth-form-label">Ваша оценка *</label>
                    <div class="star-rating-selector" style="display:flex; gap:0.45rem; font-size:1.65rem; color:#D5D2CA; cursor:pointer;">
                        <span data-star="1" onclick="setReviewRating(1)">★</span>
                        <span data-star="2" onclick="setReviewRating(2)">★</span>
                        <span data-star="3" onclick="setReviewRating(3)">★</span>
                        <span data-star="4" onclick="setReviewRating(4)">★</span>
                        <span data-star="5" onclick="setReviewRating(5)">★</span>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="auth-form-label">Текст отзыва * (минимум 10 символов)</label>
                    <textarea name="text" required class="auth-form-control" style="resize:vertical; min-height:100px;" placeholder="Ваши впечатления о продукте..."></textarea>
                </div>

                <div id="review-error" style="color:var(--danger); font-size:.78rem; margin-top:0.75rem; display:none; margin-bottom:0.85rem;"></div>
                <button type="submit" class="auth-form-btn">Отправить отзыв</button>
            </form>
        </div>
    </div>
</div>

<!-- QUICK VIEW MODAL -->
<div class="popup-overlay" id="quickViewModal" onclick="if(event.target === this) closeQuickView();">
    <div class="popup-box" style="max-width:820px; display:grid; grid-template-columns: 1fr 1.15fr;">
        <button class="popup-close" onclick="closeQuickView()">✕</button>
        
        <!-- Left Visual Side -->
        <div id="qvVisual" style="background:var(--bg-media); display:flex; align-items:center; justify-content:center; padding:2.5rem; position:relative; min-height:380px;">
            <div id="qvBadge" class="product-badge" style="position:absolute; top:1rem; left:1rem; display:none;"></div>
            <svg id="qvVisualSvg" viewBox="0 0 160 220" fill="none" style="width:65%; max-width:200px; height:auto;">
                <rect x="44" y="34" width="72" height="152" rx="8" fill="#EAE7E0" stroke="#251216" stroke-width="1.2"/>
                <rect x="58" y="20" width="44" height="14" rx="3" fill="#251216"/>
                <rect x="56" y="84" width="48" height="64" rx="2" fill="#FFFFFF"/>
                <text x="80" y="120" font-family="Montserrat,sans-serif" font-size="8" fill="#141413" text-anchor="middle" letter-spacing="2">KADIS</text>
            </svg>
        </div>

        <!-- Right Content Side -->
        <div style="padding:2.25rem; display:flex; flex-direction:column; justify-content:space-between; max-height:600px; overflow-y:auto; background:#fff;">
            <div>
                <p id="qvBrand" style="font-size:0.68rem; font-weight:500; letter-spacing:0.16em; text-transform:uppercase; color:var(--accent); margin-bottom:0.4rem;">KADIS</p>
                <h2 id="qvName" style="font-size:1.3rem; font-weight:500; color:var(--ink); line-height:1.3; margin-bottom:0.85rem;">Название товара</h2>
                
                <div style="display:flex; align-items:baseline; gap:0.85rem; margin-bottom:1.25rem;">
                    <span id="qvPrice" style="font-size:1.35rem; font-weight:600; color:var(--ink);">0.00 р.</span>
                    <span id="qvPriceOld" style="font-size:0.9rem; text-decoration:line-through; color:var(--ink-faint); display:none;">0.00 р.</span>
                    <span id="qvStars" style="color:var(--accent); font-size:0.85rem; margin-left:auto;">★★★★★</span>
                </div>

                <!-- Specs -->
                <div style="display:flex; gap:1.25rem; font-size:0.75rem; color:var(--ink-muted); margin-bottom:1.25rem; border-top:1px solid var(--hairline); border-bottom:1px solid var(--hairline); padding:0.65rem 0;">
                    <span id="qvVolume">Объем: --</span>
                    <span id="qvWeight">Вес: --</span>
                    <span id="qvStock" style="margin-left:auto; color:var(--success); font-weight:500;">В наличии: --</span>
                </div>

                <!-- Tabs -->
                <div style="display:flex; gap:1.25rem; margin-bottom:1rem; border-bottom:1px solid var(--hairline);">
                    <button class="qv-tab active" id="tabQv-desc" onclick="switchQvTab('desc')">Описание</button>
                    <button class="qv-tab" id="tabQv-ing" onclick="switchQvTab('ing')">Состав</button>
                    <button class="qv-tab" id="tabQv-rev" onclick="switchQvTab('rev')">Отзывы (<span id="qvReviewCount">0</span>)</button>
                </div>

                <div id="qvTab_desc" class="qv-tab-content active" style="font-size:0.82rem; line-height:1.65; color:var(--ink-soft); min-height:95px;">
                    Описание товара...
                </div>
                <div id="qvTab_ing" class="qv-tab-content" style="font-size:0.8rem; line-height:1.65; color:var(--ink-muted); min-height:95px; display:none;">
                    Состав товара...
                </div>
                <div id="qvTab_rev" class="qv-tab-content" style="font-size:0.82rem; line-height:1.6; color:var(--ink-muted); min-height:95px; display:none;">
                    <div id="qvReviewsList" style="display:flex; flex-direction:column; gap:0.8rem; max-height:180px; overflow-y:auto;"></div>
                </div>
            </div>

            <div style="margin-top:1.75rem;">
                <button id="qvAddToCartBtn" class="auth-form-btn">Добавить в корзину →</button>
            </div>
        </div>
    </div>
</div>

<!-- NEWSLETTER MODAL -->
<div class="popup-overlay" id="newsletterModal" onclick="if(event.target === this) closeNewsletterModal();">
    <div class="popup-box" style="max-width:440px;">
        <button class="popup-close" onclick="closeNewsletterModal()">✕</button>
        <div style="padding:2.25rem; text-align:left;">
            <h2 style="font-size:1.3rem; font-weight:500; color:var(--ink); margin-bottom:0.55rem;">Подписка на рассылку</h2>
            <p style="font-size:0.82rem; color:var(--ink-muted); line-height:1.6; margin-bottom:1.35rem;">
                Получите промокод <strong>NEWCLIENT10</strong> на скидку 10% и узнавайте первыми о закрытых акциях KADIS.
            </p>
            <form onsubmit="submitNewsletter(event)">
                <div class="auth-form-group">
                    <label class="auth-form-label" for="newsletterEmail">Ваш Email *</label>
                    <input type="email" id="newsletterEmail" required placeholder="name@example.com" class="auth-form-control">
                </div>
                <button type="submit" class="auth-form-btn">Подписаться</button>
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
<div class="back-top" id="backToTop" onclick="scrollToTop()" aria-label="Наверх">
    <svg viewBox="0 0 24 24"><path d="M18 15l-6-6-6 6"/></svg>
</div>

<style>
.star-rating-selector span { transition: color 0.15s; color: #D5D2CA; }
.star-rating-selector span.active { color: var(--accent) !important; }
.qv-tab { background:none; border:none; padding:0.55rem 0; font-family:var(--sans); font-size:0.72rem; font-weight:500; letter-spacing:0.1em; text-transform:uppercase; cursor:pointer; color:var(--ink-muted); border-bottom:2px solid transparent; transition:all .2s; }
.qv-tab.active { color: var(--ink) !important; border-bottom-color: var(--accent) !important; }
@media (max-width: 768px) {
    #quickViewModal .popup-box { grid-template-columns: 1fr !important; }
    #qvVisual { min-height: 220px !important; padding: 1.5rem !important; }
}
</style>

</body>
</html>
