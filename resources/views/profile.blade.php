@extends('layouts.app')

@section('title', 'KADIS — Личный кабинет | KADIS CLUB')
@section('meta_description', 'Личный кабинет участника программы привилегий KADIS CLUB. История заказов, баланс бонусных баллов, персональные данные и эксклюзивные привилегии.')

@section('content')
<div class="prestige-profile-page">
    <div class="prestige-container">
        
        <!-- BREADCRUMBS -->
        <div class="prestige-breadcrumbs">
            <a href="{{ route('home') }}">Главная</a>
            <span class="sep">/</span>
            <span class="current">Личный кабинет</span>
            <span class="sep">/</span>
            <span class="badge-club">KADIS CLUB</span>
        </div>

        @php
            $hour = (int)date('H');
            $greeting = 'Здравствуйте';
            if ($hour >= 5 && $hour < 12) {
                $greeting = 'Доброе утро';
            } elseif ($hour >= 12 && $hour < 18) {
                $greeting = 'Добрый день';
            } elseif ($hour >= 18 && $hour < 23) {
                $greeting = 'Добрый вечер';
            } else {
                $greeting = 'Доброй ночи';
            }

            $totalSaved = abs($user->loyaltyTransactions()->where('type', 'spend')->sum('points'));
            $totalSpent = (float)($user->total_spent ?? $user->orders()->whereNotIn('status', ['cancelled', 'refunded'])->sum('total'));
            $ordersCount = $user->orders()->count();
            
            // Check for active in-transit / processing order
            $activeOrder = $user->orders()->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped'])->latest()->first();
            $latestOrder = $user->orders()->latest()->first();
        @endphp

        <!-- HERO WELCOME BANNER -->
        <header class="prestige-welcome-header">
            <div class="prestige-welcome-text">
                <div class="prestige-welcome-tag">
                    Клуб персональных привилегий KADIS
                </div>
                <h1 class="prestige-welcome-title">
                    {{ $greeting }}, <span class="name-accent">{{ $user->name }}</span>
                </h1>
                <p class="prestige-welcome-sub">
                    Добро пожаловать в персональное пространство KADIS CLUB. Накапливайте 3% бонусами за каждую покупку и оплачивайте ими до 50% чека.
                </p>
            </div>
            
            <div class="prestige-quick-club-chip">
                <div class="chip-icon">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </div>
                <div class="chip-details">
                    <span class="chip-label">Клубный аккаунт</span>
                    <span class="chip-val">KDS-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </header>

        <!-- MAIN LAYOUT GRID -->
        <div class="prestige-layout-grid">
            
            <!-- LEFT ASIDE: VIP NAVIGATOR -->
            <aside class="prestige-sidebar">
                
                <!-- Member Mini Profile Card -->
                <div class="prestige-member-pill">
                    <div class="member-avatar">
                        <span>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div class="member-info">
                        <div class="member-name" title="{{ $user->name }}">{{ $user->name }}</div>
                        <div class="member-role">Участник KADIS CLUB</div>
                        <div class="member-points">{{ number_format($user->loyalty_points, 0, ',', ' ') }} бонусов</div>
                    </div>
                </div>

                <!-- Navigation Tabs Menu -->
                <div class="prestige-nav-menu">
                    <button type="button" onclick="switchProfileTab('dashboard')" id="pTabBtn-dashboard" class="prestige-nav-item active">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        </span>
                        <span class="nav-title">Обзор кабинета</span>
                    </button>

                    <button type="button" onclick="switchProfileTab('orders')" id="pTabBtn-orders" class="prestige-nav-item">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
                        </span>
                        <span class="nav-title">История заказов</span>
                        @if($ordersCount > 0)
                            <span class="nav-badge">{{ $ordersCount }}</span>
                        @endif
                    </button>

                    <button type="button" onclick="switchProfileTab('bonuses')" id="pTabBtn-bonuses" class="prestige-nav-item">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        </span>
                        <span class="nav-title">Бонусы и привилегии</span>
                        <span class="nav-badge gold">{{ number_format($user->loyalty_points, 0, ',', ' ') }}</span>
                    </button>

                    <button type="button" onclick="switchProfileTab('info')" id="pTabBtn-info" class="prestige-nav-item">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></svg>
                        </span>
                        <span class="nav-title">Личные данные</span>
                    </button>

                    <button type="button" onclick="switchProfileTab('security')" id="pTabBtn-security" class="prestige-nav-item">
                        <span class="nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <span class="nav-title">Безопасность</span>
                    </button>

                    <!-- Logout Form -->
                    <form action="{{ route('api.auth.logout') }}" method="POST" class="prestige-logout-form">
                        @csrf
                        <button type="submit" class="prestige-nav-logout">
                            <span class="nav-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                            </span>
                            <span class="nav-title">Выйти из аккаунта</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- RIGHT COLUMN: CONTENT PANELS -->
            <section class="prestige-content-area">

                <!-- ═══════════════════════════════════════════════════════
                     TAB 1: DASHBOARD (OVERVIEW)
                     ═══════════════════════════════════════════════════════ -->
                <div id="pTabArea-dashboard" class="prestige-tab-panel" style="display: block;">
                    
                    <!-- ACTIVE ORDER LIVE TRACKER (if pending/processing/shipped) -->
                    @if($activeOrder)
                        <div class="prestige-active-order-banner">
                            <div class="tracker-header">
                                <div class="tracker-title-wrap">
                                    <span class="live-dot"></span>
                                    <span class="tracker-headline">Активный заказ {{ $activeOrder->order_number }}</span>
                                    <span class="tracker-date">от {{ $activeOrder->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                <div class="tracker-total">
                                    {{ number_format($activeOrder->total, 2, ',', ' ') }} BYN
                                </div>
                            </div>

                            @php
                                $statusSteps = [
                                    'pending' => 1,
                                    'confirmed' => 2,
                                    'processing' => 3,
                                    'shipped' => 4,
                                    'delivered' => 5,
                                ];
                                $curStep = $statusSteps[$activeOrder->status] ?? 1;
                            @endphp

                            <!-- Step Progress Bar -->
                            <div class="tracker-steps">
                                <div class="step-item @if($curStep >= 1) completed @endif">
                                    <div class="step-dot">1</div>
                                    <span class="step-label">Оформлен</span>
                                </div>
                                <div class="step-line @if($curStep >= 2) completed @endif"></div>
                                <div class="step-item @if($curStep >= 2) completed @endif">
                                    <div class="step-dot">2</div>
                                    <span class="step-label">Подтвержден</span>
                                </div>
                                <div class="step-line @if($curStep >= 3) completed @endif"></div>
                                <div class="step-item @if($curStep >= 3) completed @endif">
                                    <div class="step-dot">3</div>
                                    <span class="step-label">В сборке</span>
                                </div>
                                <div class="step-line @if($curStep >= 4) completed @endif"></div>
                                <div class="step-item @if($curStep >= 4) completed @endif">
                                    <div class="step-dot">4</div>
                                    <span class="step-label">В доставке</span>
                                </div>
                            </div>

                            <div class="tracker-footer">
                                <div>
                                    <span class="subtext">Доставка:</span>
                                    <strong class="highlight">
                                        @if($activeOrder->delivery_method === 'courier') Курьер KADIS
                                        @elseif($activeOrder->delivery_method === 'belpost' || $activeOrder->delivery_method === 'post') РУП Белпочта
                                        @elseif($activeOrder->delivery_method === 'europost') Европочта
                                        @else Пункт выдачи KADIS @endif
                                    </strong>
                                    @if($activeOrder->address)
                                        <span class="address-muted">• {{ $activeOrder->city }}, {{ $activeOrder->address }}</span>
                                    @endif
                                </div>
                                <button type="button" onclick="switchProfileTab('orders')" class="btn-tracker-link">
                                    Смотреть состав &rarr;
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- TOP SECTION: KADIS CLUB CARD & STATS -->
                    <div class="prestige-card-stats-row">
                        
                        <!-- THE PRESTIGE VIRTUAL KADIS CLUB CARD -->
                        <div class="prestige-virtual-card">
                            <div class="card-foil-reflection"></div>
                            
                            <!-- Card Header -->
                            <div class="card-top">
                                <div>
                                    <div class="card-brand-tag">KADIS CLUB</div>
                                    <div class="card-club-status">Член Клуба Привилегий</div>
                                </div>
                                <div class="card-chip-emblem">
                                    <span class="gold-text">VIP</span>
                                </div>
                            </div>

                            <!-- Card Middle: Chip Graphic & ID -->
                            <div class="card-middle">
                                <div class="card-chip-graphic">
                                    <div class="chip-wire w1"></div>
                                    <div class="chip-wire w2"></div>
                                    <div class="chip-wire w3"></div>
                                </div>
                                <div class="card-id-number">
                                    KDS • {{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>

                            <!-- Card Footer: Name & Points Balance -->
                            <div class="card-bottom">
                                <div class="card-holder-col">
                                    <span class="card-tiny-lbl">Держатель карты</span>
                                    <span class="card-holder-name">{{ mb_strtoupper($user->name) }}</span>
                                </div>
                                <div class="card-balance-col">
                                    <span class="card-tiny-lbl">Баланс бонусов</span>
                                    <div class="card-balance-val">
                                        {{ number_format($user->loyalty_points, 0, ',', ' ') }}
                                        <span class="pts">б.</span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-perk-ribbon">
                                <span>3% кэшбэк на каждый заказ</span>
                                <span>•</span>
                                <span>1 бонус = 1 рубль</span>
                                <span>•</span>
                                <span>Оплата до 50%</span>
                            </div>
                        </div>

                        <!-- 4 STATS PILLARS -->
                        <div class="prestige-stats-quad">
                            <div class="p-stat-box">
                                <div class="stat-top">
                                    <span class="stat-title">Доступно к списанию</span>
                                    <div class="stat-icon-gold">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="6"/><path d="M12 9v6"/></svg>
                                    </div>
                                </div>
                                <div class="stat-number gold">{{ number_format($user->loyalty_points, 0, ',', ' ') }} б.</div>
                                <div class="stat-desc">= {{ number_format($user->loyalty_points, 0, ',', ' ') }} руб. скидки</div>
                            </div>

                            <div class="p-stat-box">
                                <div class="stat-top">
                                    <span class="stat-title">Сэкономлено бонусами</span>
                                    <div class="stat-icon-gold">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                                    </div>
                                </div>
                                <div class="stat-number emerald">{{ number_format($totalSaved, 0, ',', ' ') }} р.</div>
                                <div class="stat-desc">Ваша персональная выгода</div>
                            </div>

                            <div class="p-stat-box">
                                <div class="stat-top">
                                    <span class="stat-title">Совершено заказов</span>
                                    <div class="stat-icon-gold">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
                                    </div>
                                </div>
                                <div class="stat-number">{{ $ordersCount }}</div>
                                <div class="stat-desc">Успешных покупок в бутике</div>
                            </div>

                            <div class="p-stat-box">
                                <div class="stat-top">
                                    <span class="stat-title">Сумма всех покупок</span>
                                    <div class="stat-icon-gold">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h12l4 6-10 12L2 9l4-6z"/><line x1="2" y1="9" x2="22" y2="9"/><line x1="12" y1="21" x2="6" y2="9"/><line x1="12" y1="21" x2="18" y2="9"/></svg>
                                    </div>
                                </div>
                                <div class="stat-number">{{ number_format($totalSpent, 2, ',', ' ') }} р.</div>
                                <div class="stat-desc">Включая доставку и скидки</div>
                            </div>
                        </div>

                    </div>

                    <!-- KADIS CLUB PRIVILEGES GRID -->
                    <div class="prestige-privileges-panel">
                        <div class="panel-header">
                            <h2 class="panel-title">Привилегии участника KADIS CLUB</h2>
                            <span class="panel-sub">Действуют для всех авторизованных клиентов KADIS</span>
                        </div>
                        <div class="privileges-grid">
                            <div class="privilege-card">
                                <div class="priv-icon">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                                </div>
                                <div class="priv-body">
                                    <h3>3% Кэшбэк на счет</h3>
                                    <p>За каждую совершенную покупку вам мгновенно возвращается 3% от стоимости товаров в виде баллов лояльности.</p>
                                </div>
                            </div>
                            <div class="privilege-card">
                                <div class="priv-icon">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                </div>
                                <div class="priv-body">
                                    <h3>Оплата до 50% чека</h3>
                                    <p>Накопленными бонусами можно списать до половины суммы заказа при оформлении в корзине. 1 бонус = 1 белорусский рубль.</p>
                                </div>
                            </div>
                            <div class="privilege-card">
                                <div class="priv-icon">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
                                </div>
                                <div class="priv-body">
                                    <h3>Подарки и закрытые релизы</h3>
                                    <p>Персональные комплименты в посылках, ранний доступ к лимитированным наборам и закрытым предновогодним распродажам.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QUICK ACTIONS FOOTER ROW -->
                    <div class="prestige-quick-actions">
                        <a href="{{ route('catalog') }}" class="btn-prestige-gold">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
                            Перейти в каталог косметики
                        </a>
                        <button type="button" onclick="switchProfileTab('orders')" class="btn-prestige-outline">
                            Посмотреть историю заказов
                        </button>
                        <button type="button" onclick="switchProfileTab('info')" class="btn-prestige-outline">
                            Настроить профиль
                        </button>
                    </div>

                </div>

                <!-- ═══════════════════════════════════════════════════════
                     TAB 2: ORDERS HISTORY
                     ═══════════════════════════════════════════════════════ -->
                <div id="pTabArea-orders" class="prestige-tab-panel" style="display: none;">
                    <div class="panel-section-title">
                        <h2>История заказов</h2>
                        <span class="sub">Список всех ваших оформленных покупок в KADIS</span>
                    </div>

                    @if($orders->isEmpty())
                        <div class="prestige-empty-state">
                            <div class="empty-icon-wrap">
                                <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0"/>
                                </svg>
                            </div>
                            <h3>Заказы не найдены</h3>
                            <p>Вы пока не совершали покупок в нашем интернет-бутике. Перейдите в каталог косметики, чтобы сделать первый заказ и получить 3% кэшбэка.</p>
                            <a href="{{ route('catalog') }}" class="btn-prestige-gold">Перейти к покупкам</a>
                        </div>
                    @else
                        <div class="prestige-orders-list">
                            @foreach($orders as $order)
                                @php
                                    $statusColor = '#9A7D4A';
                                    $statusBg = 'rgba(168,130,62,0.08)';
                                    $statusBorder = 'rgba(168,130,62,0.25)';
                                    $statusText = 'В обработке';

                                    if ($order->status === 'delivered') {
                                        $statusColor = '#3D6B2E';
                                        $statusBg = 'rgba(61,107,46,0.08)';
                                        $statusBorder = 'rgba(61,107,46,0.25)';
                                        $statusText = 'Доставлен';
                                    } elseif (in_array($order->status, ['cancelled', 'refunded'])) {
                                        $statusColor = '#8B4356';
                                        $statusBg = 'rgba(139,67,86,0.08)';
                                        $statusBorder = 'rgba(139,67,86,0.25)';
                                        $statusText = 'Отменен';
                                    } elseif ($order->status === 'shipped') {
                                        $statusColor = '#2B6CB0';
                                        $statusBg = 'rgba(43,108,176,0.08)';
                                        $statusBorder = 'rgba(43,108,176,0.25)';
                                        $statusText = 'В пути / Отправлен';
                                    } elseif ($order->status === 'confirmed') {
                                        $statusColor = '#9A7D4A';
                                        $statusText = 'Подтвержден';
                                    }
                                @endphp
                                
                                <div class="prestige-order-card">
                                    <!-- Order Card Header -->
                                    <div class="order-card-header">
                                        <div class="order-id-group">
                                            <span class="order-number">Заказ {{ $order->order_number }}</span>
                                            <span class="order-dot">•</span>
                                            <span class="order-date">{{ $order->created_at->format('d.m.Y в H:i') }}</span>
                                        </div>
                                        <div class="order-status-badge" style="color: {{ $statusColor }}; background: {{ $statusBg }}; border-color: {{ $statusBorder }};">
                                            {{ $statusText }}
                                        </div>
                                    </div>

                                    <!-- Items List -->
                                    <div class="order-items-container">
                                        @foreach($order->items as $item)
                                            <div class="order-item-row">
                                                <div class="item-visual">
                                                    @if($item->product && $item->product->image)
                                                        <img src="{{ $item->product->image }}" alt="{{ $item->name }}" loading="lazy">
                                                    @elseif($item->giftSet && $item->giftSet->image)
                                                        <img src="{{ $item->giftSet->image }}" alt="{{ $item->name }}" loading="lazy">
                                                    @else
                                                        <div class="item-placeholder">
                                                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="item-meta">
                                                    <span class="item-brand">{{ $item->brand ?? 'KADIS' }}</span>
                                                    <span class="item-name">{{ $item->name }}</span>
                                                </div>
                                                <div class="item-pricing">
                                                    <span class="item-qty">{{ $item->qty }} шт.</span>
                                                    <span class="item-price">{{ number_format($item->price, 2, ',', ' ') }} BYN</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Order Card Footer -->
                                    <div class="order-card-footer">
                                        <div class="order-logistics">
                                            <span class="logistics-type">
                                                @if($order->delivery_method === 'courier') Доставка курьером KADIS
                                                @elseif($order->delivery_method === 'belpost' || $order->delivery_method === 'post') Доставка Белпочта
                                                @elseif($order->delivery_method === 'europost') Доставка Европочта
                                                @else Самовывоз из бутика @endif
                                            </span>
                                            @if($order->address)
                                                <span class="logistics-addr">{{ $order->city }}, {{ $order->address }}</span>
                                            @endif
                                        </div>

                                        <div class="order-sum-actions">
                                            <div class="order-sum-block">
                                                <span class="lbl">Итого к оплате</span>
                                                <span class="val">{{ number_format($order->total, 2, ',', ' ') }} BYN</span>
                                            </div>

                                            <button type="button" class="btn-reorder" onclick="reorderItems({{ json_encode($order->items->map(fn($it) => ['id' => $it->product_id ?? null, 'qty' => $it->qty])->filter(fn($x) => !empty($x['id']))->values()) }})">
                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                                                Повторить заказ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- PAGINATION -->
                        @if($orders->hasPages())
                            <div class="prestige-pagination">
                                {{-- Previous Page Link --}}
                                @if ($orders->onFirstPage())
                                    <span class="page-link disabled">&larr;</span>
                                @else
                                    <a href="{{ $orders->previousPageUrl() }}" class="page-link">&larr;</a>
                                @endif

                                {{-- Numeric Links --}}
                                @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                    @if ($page == $orders->currentPage())
                                        <span class="page-link active">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($orders->hasMorePages())
                                    <a href="{{ $orders->nextPageUrl() }}" class="page-link">&rarr;</a>
                                @else
                                    <span class="page-link disabled">&rarr;</span>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>

                <!-- ═══════════════════════════════════════════════════════
                     TAB 3: BONUSES & LOYALTY HISTORY
                     ═══════════════════════════════════════════════════════ -->
                <div id="pTabArea-bonuses" class="prestige-tab-panel" style="display: none;">
                    <div class="panel-section-title">
                        <h2>Бонусы и привилегии</h2>
                        <span class="sub">История начислений и списаний баллов KADIS CLUB</span>
                    </div>

                    <!-- Balance Hero Banner -->
                    <div class="prestige-bonus-banner">
                        <div class="b-banner-left">
                            <span class="b-banner-badge">Программа лояльности</span>
                            <div class="b-banner-num">
                                {{ number_format($user->loyalty_points, 0, ',', ' ') }}
                                <span class="unit">баллов</span>
                            </div>
                            <p class="b-banner-desc">
                                Доступно для оплаты заказов в корзине. 1 бонус = 1 рубль скидки. Вы можете оплатить до 50% чека.
                            </p>
                        </div>
                        <div class="b-banner-right">
                            <div class="b-rule-item">
                                <span class="b-num">3%</span>
                                <span class="b-text">Кэшбэк на каждый заказ без промокода</span>
                            </div>
                            <div class="b-rule-item">
                                <span class="b-num">50%</span>
                                <span class="b-text">Максимальная оплата чека бонусами</span>
                            </div>
                        </div>
                    </div>

                    @php
                        $transactions = $user->loyaltyTransactions()->orderBy('created_at', 'desc')->get();
                    @endphp

                    @if($transactions->isEmpty())
                        <div class="prestige-empty-state">
                            <div class="empty-icon-wrap">
                                <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                </svg>
                            </div>
                            <h3>История бонусов пуста</h3>
                            <p>Вы еще не совершали покупок и не списывали баллы. Сделайте первый заказ, чтобы получить 3% кэшбэка на ваш клубный баланс.</p>
                        </div>
                    @else
                        <div class="prestige-table-wrap">
                            <table class="prestige-table">
                                <thead>
                                    <tr>
                                        <th>Дата и время</th>
                                        <th>Операция</th>
                                        <th>Назначение</th>
                                        <th style="text-align: right;">Баллы</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $tx)
                                        <tr>
                                            <td class="tx-date">{{ $tx->created_at->format('d.m.Y H:i') }}</td>
                                            <td class="tx-type">
                                                @if($tx->type === 'earn')
                                                    <span class="badge-tx earn">+ Начисление</span>
                                                @elseif($tx->type === 'spend')
                                                    <span class="badge-tx spend">− Списание</span>
                                                @elseif($tx->type === 'expire')
                                                    <span class="badge-tx expire">Аннулирование</span>
                                                @else
                                                    <span class="badge-tx neutral">Корректировка</span>
                                                @endif
                                            </td>
                                            <td class="tx-desc">{{ $tx->description }}</td>
                                            <td class="tx-points" style="text-align: right;">
                                                @if($tx->points > 0)
                                                    <span class="points-plus">+{{ $tx->points }} б.</span>
                                                @else
                                                    <span class="points-minus">{{ $tx->points }} б.</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- ═══════════════════════════════════════════════════════
                     TAB 4: PERSONAL DATA (INFO)
                     ═══════════════════════════════════════════════════════ -->
                <div id="pTabArea-info" class="prestige-tab-panel" style="display: none;">
                    <div class="panel-section-title">
                        <h2>Личные данные</h2>
                        <span class="sub">Контактные данные для связи и доставки посылок</span>
                    </div>

                    <div class="prestige-form-card">
                        <form onsubmit="handleProfileUpdateSubmit(event)">
                            <div id="profile-info-success" class="alert-box success" style="display: none;"></div>
                            <div id="profile-info-error" class="alert-box error" style="display: none;"></div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label" for="input-name">ФИО / Имя клиента</label>
                                    <input type="text" id="input-name" name="name" value="{{ $user->name }}" required class="form-input">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="input-email">Электронная почта (Email)</label>
                                    <input type="email" id="input-email" name="email" value="{{ $user->email }}" required class="form-input">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="input-phone">Номер телефона (для курьера и SMS-трекинга)</label>
                                <input type="text" id="input-phone" name="phone" value="{{ $user->phone }}" placeholder="+375 (XX) XXX-XX-XX" class="form-input">
                            </div>

                            <div class="form-submit-row">
                                <button type="submit" class="btn-prestige-gold">
                                    Сохранить изменения
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ═══════════════════════════════════════════════════════
                     TAB 5: SECURITY (PASSWORD)
                     ═══════════════════════════════════════════════════════ -->
                <div id="pTabArea-security" class="prestige-tab-panel" style="display: none;">
                    <div class="panel-section-title">
                        <h2>Безопасность аккаунта</h2>
                        <span class="sub">Смена пароля доступа к личному кабинету</span>
                    </div>

                    <div class="prestige-form-card">
                        <form onsubmit="handleProfilePasswordSubmit(event)">
                            <div id="profile-pwd-success" class="alert-box success" style="display: none;"></div>
                            <div id="profile-pwd-error" class="alert-box error" style="display: none;"></div>

                            <div class="form-group">
                                <label class="form-label" for="input-curr-pwd">Текущий пароль</label>
                                <input type="password" id="input-curr-pwd" name="current_password" required class="form-input" autocomplete="current-password">
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label class="form-label" for="input-new-pwd">Новый пароль</label>
                                    <input type="password" id="input-new-pwd" name="new_password" required minlength="8" class="form-input" autocomplete="new-password">
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="input-conf-pwd">Повторите новый пароль</label>
                                    <input type="password" id="input-conf-pwd" name="new_password_confirmation" required minlength="8" class="form-input" autocomplete="new-password">
                                </div>
                            </div>

                            <div class="form-submit-row">
                                <button type="submit" class="btn-prestige-gold">
                                    Обновить пароль
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        </div>

    </div>
</div>

<style>
/* ─────────────────────────────────────────────────────────────────────────────
   PRESTIGE ATELIER LUXE STYLES (CLEAN WHITE LIGHT THEME WITH GOLD ACCENTS)
   ───────────────────────────────────────────────────────────────────────────── */

.prestige-profile-page {
    background-color: #FFFFFF !important;
    min-height: 100vh;
    padding-top: 135px;
    padding-bottom: 6rem;
    position: relative;
    color: var(--burgundy, #1E0F12);
    font-family: var(--sans);
}

.prestige-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 3rem;
    position: relative;
    z-index: 1;
}

/* Breadcrumbs */
.prestige-breadcrumbs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.78rem;
    letter-spacing: 0.06em;
    color: #7A5A62;
    margin-bottom: 2rem;
}
.prestige-breadcrumbs a {
    color: #7A5A62;
    text-decoration: none;
    transition: color 0.2s;
}
.prestige-breadcrumbs a:hover {
    color: var(--burgundy, #1E0F12);
}
.prestige-breadcrumbs .sep {
    opacity: 0.4;
}
.prestige-breadcrumbs .current {
    color: var(--burgundy, #1E0F12);
    font-weight: 500;
}
.prestige-breadcrumbs .badge-club {
    background: rgba(168,130,62,0.1);
    color: #8C6A2E;
    border: 0.5px solid rgba(168,130,62,0.3);
    padding: 0.15rem 0.6rem;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.08em;
}

/* Welcome Header */
.prestige-welcome-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 2.8rem;
    padding-bottom: 1.8rem;
    border-bottom: 1px solid rgba(168,130,62,0.18);
    flex-wrap: wrap;
    gap: 1.5rem;
}
.prestige-welcome-tag {
    font-size: 0.72rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #9A7D4A;
    margin-bottom: 0.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}
.prestige-welcome-title {
    font-family: var(--serif);
    font-size: 2.5rem;
    font-weight: 300;
    line-height: 1.2;
    color: var(--burgundy, #1E0F12);
    margin: 0 0 0.5rem;
}
.prestige-welcome-title .name-accent {
    color: #9A7D4A;
    font-weight: 400;
}
.prestige-welcome-sub {
    font-size: 0.88rem;
    color: #7A5A62;
    margin: 0;
    max-width: 680px;
    line-height: 1.6;
}
.prestige-quick-club-chip {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: #FAF9F6;
    border: 1px solid rgba(168,130,62,0.25);
    padding: 0.8rem 1.4rem;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(30,15,18,0.03);
}
.prestige-quick-club-chip .chip-icon {
    color: #9A7D4A;
    display: flex;
    align-items: center;
    justify-content: center;
}
.prestige-quick-club-chip .chip-label {
    display: block;
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #7A5A62;
    margin-bottom: 0.15rem;
}
.prestige-quick-club-chip .chip-val {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    letter-spacing: 0.08em;
}

/* Layout Grid */
.prestige-layout-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 3.5rem;
    align-items: start;
}

/* Sidebar */
.prestige-sidebar {
    background: #FFFFFF !important;
    border: 1px solid rgba(168,130,62,0.2) !important;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 24px rgba(30,15,18,0.03);
    position: sticky;
    top: 130px;
    display: flex;
    flex-direction: column;
}

.prestige-member-pill {
    padding: 1.8rem 1.5rem;
    background: #FAF9F6 !important;
    border-bottom: 1px solid rgba(168,130,62,0.15);
    display: flex;
    align-items: center;
    gap: 1.2rem;
}
.member-avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #1E0F12;
    border: 2px solid #D4AF37;
    box-shadow: 0 0 12px rgba(212,175,55,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--serif);
    font-size: 1.4rem;
    font-weight: 600;
    color: #D4AF37;
    flex-shrink: 0;
}
.member-info {
    overflow: hidden;
}
.member-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 0.2rem;
}
.member-role {
    font-size: 0.72rem;
    color: #9A7D4A;
    letter-spacing: 0.05em;
    font-weight: 500;
    margin-bottom: 0.2rem;
}
.member-points {
    font-size: 0.78rem;
    font-weight: 600;
    color: #7A5A62;
}

.prestige-nav-menu {
    display: flex !important;
    flex-direction: column !important;
    position: static !important;
    background: #FFFFFF !important;
    padding: 0 !important;
    border: none !important;
    backdrop-filter: none !important;
    width: 100% !important;
}
.prestige-nav-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.15rem 1.5rem;
    background: transparent;
    border: none;
    border-left: 3px solid transparent;
    color: #7A5A62;
    font-family: var(--sans);
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 1px solid rgba(168,130,62,0.08);
    text-align: left;
}
.prestige-nav-item:hover {
    color: var(--burgundy, #1E0F12);
    background: rgba(168,130,62,0.04);
}
.prestige-nav-item.active {
    border-left-color: var(--burgundy, #1E0F12);
    color: var(--burgundy, #1E0F12);
    background: rgba(168,130,62,0.06);
    font-weight: 600;
}
.prestige-nav-item .nav-icon {
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: currentColor;
}
.prestige-nav-item.active .nav-icon {
    color: var(--burgundy, #1E0F12);
}
.prestige-nav-item .nav-badge {
    margin-left: auto;
    font-size: 0.7rem;
    padding: 0.15rem 0.55rem;
    border-radius: 12px;
    background: rgba(30,15,18,0.08);
    color: var(--burgundy, #1E0F12);
    font-weight: 600;
}
.prestige-nav-item .nav-badge.gold {
    background: rgba(168,130,62,0.15);
    color: #8C6A2E;
    border: 0.5px solid rgba(168,130,62,0.25);
}

.prestige-logout-form {
    margin: 0;
}
.prestige-nav-logout {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.15rem 1.5rem;
    background: transparent;
    border: none;
    border-left: 3px solid transparent;
    color: var(--rose-dark, #8B4356);
    font-family: var(--sans);
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: left;
}
.prestige-nav-logout:hover {
    color: #6A2D3C;
    background: rgba(139,67,86,0.06);
}

/* ═══════════════════════════════════════════════════════
   PRESTIGE CARDS & SECTIONS
   ═══════════════════════════════════════════════════════ */

/* Active Order Live Tracker Banner */
.prestige-active-order-banner {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.25);
    border-radius: 16px;
    padding: 1.8rem;
    margin-bottom: 2.5rem;
    box-shadow: 0 6px 24px rgba(30,15,18,0.03);
    position: relative;
    overflow: hidden;
}
.tracker-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.tracker-title-wrap {
    display: flex;
    align-items: center;
    gap: 0.8rem;
}
.live-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #3D6B2E;
    box-shadow: 0 0 10px #3D6B2E;
    animation: pulseGlow 1.8s infinite;
}
@keyframes pulseGlow {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.6; }
}
.tracker-headline {
    font-size: 1rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    letter-spacing: 0.02em;
}
.tracker-date {
    font-size: 0.8rem;
    color: #7A5A62;
}
.tracker-total {
    font-family: var(--serif);
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
}

/* Step Bar */
.tracker-steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 1.5rem 0;
    position: relative;
}
.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    z-index: 1;
}
.step-dot {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #FAF9F6;
    border: 1.5px solid rgba(168,130,62,0.3);
    color: #7A5A62;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.78rem;
    font-weight: 600;
    transition: all 0.3s;
}
.step-item.completed .step-dot {
    background: var(--burgundy, #1E0F12);
    border-color: var(--burgundy, #1E0F12);
    color: #FFFFFF;
    box-shadow: 0 0 10px rgba(30,15,18,0.2);
}
.step-label {
    font-size: 0.72rem;
    letter-spacing: 0.04em;
    color: #7A5A62;
    text-transform: uppercase;
}
.step-item.completed .step-label {
    color: var(--burgundy, #1E0F12);
    font-weight: 600;
}
.step-line {
    flex: 1;
    height: 2px;
    background: rgba(168,130,62,0.18);
    margin: 0 0.8rem;
    position: relative;
    top: -12px;
}
.step-line.completed {
    background: var(--burgundy, #1E0F12);
}

.tracker-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid rgba(168,130,62,0.12);
    padding-top: 1rem;
    font-size: 0.82rem;
    flex-wrap: wrap;
    gap: 1rem;
}
.tracker-footer .subtext { color: #7A5A62; margin-right: 0.4rem; }
.tracker-footer .highlight { color: var(--burgundy, #1E0F12); }
.tracker-footer .address-muted { color: #7A5A62; margin-left: 0.4rem; }
.btn-tracker-link {
    background: none;
    border: none;
    color: #9A7D4A;
    font-family: var(--sans);
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    cursor: pointer;
    text-transform: uppercase;
    transition: color 0.2s;
}
.btn-tracker-link:hover { color: var(--burgundy, #1E0F12); }

/* The Prestige Virtual KADIS Card */
.prestige-card-stats-row {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 2.5rem;
    margin-bottom: 3rem;
    align-items: stretch;
}

.prestige-virtual-card {
    background: linear-gradient(135deg, #180B0E 0%, #2A131A 45%, #180B0E 100%);
    border: 1px solid rgba(212,175,55,0.4);
    box-shadow: 0 16px 40px rgba(30,15,18,0.22), inset 0 0 25px rgba(212,175,55,0.08);
    border-radius: 20px;
    padding: 2.2rem 2.4rem;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 250px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.prestige-virtual-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 48px rgba(30,15,18,0.3), inset 0 0 35px rgba(212,175,55,0.14);
}

.card-foil-reflection {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(115deg, transparent 30%, rgba(212,175,55,0.08) 45%, rgba(255,255,255,0.12) 50%, transparent 60%);
    pointer-events: none;
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    z-index: 1;
}
.card-brand-tag {
    font-family: var(--serif);
    font-size: 1.5rem;
    font-weight: 500;
    letter-spacing: 0.18em;
    color: #FAF9F6;
    margin-bottom: 0.2rem;
}
.card-club-status {
    font-size: 0.65rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #D4AF37;
    font-weight: 600;
}
.card-chip-emblem {
    background: linear-gradient(135deg, rgba(212,175,55,0.2) 0%, rgba(212,175,55,0.05) 100%);
    border: 1px solid rgba(212,175,55,0.5);
    border-radius: 12px;
    padding: 0.4rem 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}
.card-chip-emblem .gold-text {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    color: #FAF9F6;
}

.card-middle {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin: 1.5rem 0;
    position: relative;
    z-index: 1;
}
.card-chip-graphic {
    width: 44px;
    height: 32px;
    border-radius: 6px;
    background: linear-gradient(135deg, #A8823E 0%, #D4AF37 50%, #8C6A2E 100%);
    border: 1px solid rgba(255,255,255,0.3);
    position: relative;
    box-shadow: inset 0 1px 2px rgba(255,255,255,0.4);
}
.chip-wire {
    position: absolute;
    background: rgba(0,0,0,0.25);
}
.chip-wire.w1 { top: 10px; left: 0; right: 0; height: 1px; }
.chip-wire.w2 { top: 20px; left: 0; right: 0; height: 1px; }
.chip-wire.w3 { top: 0; bottom: 0; left: 50%; width: 1px; }

.card-id-number {
    font-family: var(--sans);
    font-size: 1.15rem;
    letter-spacing: 0.25em;
    color: #FAF9F6;
    font-weight: 500;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}

.card-bottom {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    position: relative;
    z-index: 1;
    margin-bottom: 0.8rem;
}
.card-tiny-lbl {
    display: block;
    font-size: 0.62rem;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    color: #A38C91;
    margin-bottom: 0.25rem;
}
.card-holder-name {
    font-size: 0.95rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: #FAF9F6;
}
.card-balance-col {
    text-align: right;
}
.card-balance-val {
    font-family: var(--serif);
    font-size: 2rem;
    font-weight: 600;
    color: #D4AF37;
    line-height: 1;
}
.card-balance-val .pts {
    font-size: 1.1rem;
    color: #FAF9F6;
    margin-left: 0.2rem;
}

.card-perk-ribbon {
    position: relative;
    z-index: 1;
    border-top: 1px solid rgba(212,175,55,0.2);
    padding-top: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.68rem;
    letter-spacing: 0.05em;
    color: #E8C4C4;
    opacity: 0.9;
}

/* Stats Quad */
.prestige-stats-quad {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.2rem;
}
.p-stat-box {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 16px;
    padding: 1.4rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 15px rgba(30,15,18,0.02);
    transition: border-color 0.2s, transform 0.2s;
}
.p-stat-box:hover {
    border-color: #9A7D4A;
    transform: translateY(-2px);
}
.p-stat-box .stat-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}
.p-stat-box .stat-title {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #7A5A62;
    font-weight: 500;
}
.p-stat-box .stat-icon-gold {
    color: #9A7D4A;
    display: flex;
    align-items: center;
    justify-content: center;
}
.p-stat-box .stat-number {
    font-family: var(--serif);
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    line-height: 1.1;
    margin-bottom: 0.3rem;
}
.p-stat-box .stat-number.gold { color: #8C6A2E; }
.p-stat-box .stat-number.emerald { color: #3D6B2E; }
.p-stat-box .stat-desc {
    font-size: 0.72rem;
    color: #7A5A62;
}

/* Privileges Panel */
.prestige-privileges-panel {
    background: #FAF9F6;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 18px;
    padding: 2.2rem;
    box-shadow: 0 4px 20px rgba(30,15,18,0.02);
    margin-bottom: 2.5rem;
}
.prestige-privileges-panel .panel-header {
    margin-bottom: 1.8rem;
}
.prestige-privileges-panel .panel-title {
    font-family: var(--serif);
    font-size: 1.4rem;
    font-weight: 400;
    color: var(--burgundy, #1E0F12);
    margin: 0 0 0.3rem;
}
.prestige-privileges-panel .panel-sub {
    font-size: 0.8rem;
    color: #7A5A62;
}
.privileges-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.8rem;
}
.privilege-card {
    display: flex;
    gap: 1.2rem;
    align-items: flex-start;
}
.priv-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #8C6A2E;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(30,15,18,0.03);
}
.priv-body h3 {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    margin: 0 0 0.4rem;
    letter-spacing: 0.02em;
}
.priv-body p {
    font-size: 0.8rem;
    color: #7A5A62;
    line-height: 1.55;
    margin: 0;
}

/* Quick Actions */
.prestige-quick-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.btn-prestige-gold {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: var(--burgundy, #1E0F12);
    color: #FFFFFF !important;
    padding: 0.85rem 1.8rem;
    border-radius: 8px;
    font-family: var(--sans);
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    text-decoration: none;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(30,15,18,0.15);
    transition: all 0.25s ease;
}
.btn-prestige-gold:hover {
    background: #3D1A22;
    box-shadow: 0 6px 20px rgba(30,15,18,0.25);
    transform: translateY(-1px);
    color: #FFFFFF !important;
}

.btn-prestige-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    background: #FFFFFF;
    color: var(--burgundy, #1E0F12);
    padding: 0.85rem 1.6rem;
    border-radius: 8px;
    font-family: var(--sans);
    font-size: 0.8rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    text-decoration: none;
    border: 1px solid rgba(168,130,62,0.3);
    cursor: pointer;
    transition: all 0.25s ease;
}
.btn-prestige-outline:hover {
    background: #FAF9F6;
    border-color: var(--burgundy, #1E0F12);
    color: var(--burgundy, #1E0F12);
}

/* ═══════════════════════════════════════════════════════
   ORDERS TAB STYLES
   ═══════════════════════════════════════════════════════ */
.panel-section-title {
    margin-bottom: 2rem;
    border-bottom: 1px solid rgba(168,130,62,0.18);
    padding-bottom: 1rem;
}
.panel-section-title h2 {
    font-family: var(--serif);
    font-size: 2rem;
    font-weight: 300;
    color: var(--burgundy, #1E0F12);
    margin: 0 0 0.3rem;
}
.panel-section-title .sub {
    font-size: 0.82rem;
    color: #7A5A62;
}

.prestige-orders-list {
    display: flex;
    flex-direction: column;
    gap: 1.6rem;
}

.prestige-order-card {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(30,15,18,0.03);
    transition: border-color 0.2s;
}
.prestige-order-card:hover {
    border-color: #9A7D4A;
}

.order-card-header {
    background: #FAF9F6;
    border-bottom: 1px solid rgba(168,130,62,0.15);
    padding: 1.2rem 1.6rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}
.order-id-group {
    display: flex;
    align-items: center;
    gap: 0.8rem;
}
.order-number {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--burgundy, #1E0F12);
    letter-spacing: 0.02em;
}
.order-dot { color: #7A5A62; }
.order-date { font-size: 0.8rem; color: #7A5A62; }

.order-status-badge {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.35rem 0.9rem;
    border-radius: 20px;
    border: 1px solid;
}

.order-items-container {
    padding: 1.5rem 1.6rem;
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}
.order-item-row {
    display: grid;
    grid-template-columns: 50px 1fr auto;
    align-items: center;
    gap: 1.2rem;
}
.item-visual {
    width: 50px;
    height: 60px;
    border-radius: 8px;
    background: #FAF9F6;
    border: 1px solid rgba(168,130,62,0.2);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.item-visual img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.item-placeholder {
    color: #9A7D4A;
    display: flex;
    align-items: center;
    justify-content: center;
}
.item-meta {
    overflow: hidden;
}
.item-brand {
    display: block;
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #9A7D4A;
    margin-bottom: 0.2rem;
}
.item-name {
    font-size: 0.88rem;
    font-weight: 500;
    color: var(--burgundy, #1E0F12);
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.item-pricing {
    text-align: right;
}
.item-qty {
    display: block;
    font-size: 0.75rem;
    color: #7A5A62;
    margin-bottom: 0.2rem;
}
.item-price {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
}

.order-card-footer {
    background: #FAF9F6;
    border-top: 1px solid rgba(168,130,62,0.12);
    padding: 1.2rem 1.6rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.2rem;
}
.order-logistics {
    font-size: 0.8rem;
}
.logistics-type {
    display: block;
    color: var(--burgundy, #1E0F12);
    font-weight: 600;
    margin-bottom: 0.15rem;
}
.logistics-addr {
    color: #7A5A62;
}

.order-sum-actions {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}
.order-sum-block {
    text-align: right;
}
.order-sum-block .lbl {
    display: block;
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #7A5A62;
    margin-bottom: 0.2rem;
}
.order-sum-block .val {
    font-family: var(--serif);
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
}
.btn-reorder {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.3);
    color: var(--burgundy, #1E0F12);
    padding: 0.6rem 1.1rem;
    border-radius: 6px;
    font-family: var(--sans);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-reorder:hover {
    background: var(--burgundy, #1E0F12);
    color: #FFFFFF;
    border-color: var(--burgundy, #1E0F12);
    box-shadow: 0 4px 12px rgba(30,15,18,0.15);
}

/* Pagination */
.prestige-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2.5rem;
}
.page-link {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.25);
    color: var(--burgundy, #1E0F12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s;
}
.page-link:hover {
    border-color: var(--burgundy, #1E0F12);
    color: var(--burgundy, #1E0F12);
}
.page-link.active {
    background: var(--burgundy, #1E0F12);
    border-color: var(--burgundy, #1E0F12);
    color: #FFFFFF;
    font-weight: 700;
}
.page-link.disabled {
    opacity: 0.35;
    cursor: not-allowed;
    pointer-events: none;
}

/* ═══════════════════════════════════════════════════════
   BONUSES & LOYALTY TAB
   ═══════════════════════════════════════════════════════ */
.prestige-bonus-banner {
    background: #FAF9F6;
    border: 1px solid rgba(168,130,62,0.22);
    border-radius: 18px;
    padding: 2.2rem;
    margin-bottom: 2.5rem;
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 2rem;
    align-items: center;
}
.b-banner-badge {
    display: inline-block;
    font-size: 0.68rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #8C6A2E;
    margin-bottom: 0.5rem;
    font-weight: 600;
}
.b-banner-num {
    font-family: var(--serif);
    font-size: 3.2rem;
    font-weight: 600;
    color: var(--burgundy, #1E0F12);
    line-height: 1;
    margin-bottom: 0.8rem;
}
.b-banner-num .unit {
    font-size: 1.4rem;
    color: #8C6A2E;
    margin-left: 0.4rem;
}
.b-banner-desc {
    font-size: 0.85rem;
    color: #7A5A62;
    line-height: 1.55;
    margin: 0;
    max-width: 480px;
}
.b-banner-right {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    border-left: 1px solid rgba(168,130,62,0.2);
    padding-left: 2rem;
}
.b-rule-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.b-rule-item .b-num {
    font-family: var(--serif);
    font-size: 1.8rem;
    font-weight: 600;
    color: #8C6A2E;
    min-width: 55px;
}
.b-rule-item .b-text {
    font-size: 0.82rem;
    color: var(--burgundy, #1E0F12);
    line-height: 1.4;
}

.prestige-table-wrap {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(30,15,18,0.02);
}
.prestige-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
}
.prestige-table th {
    background: #FAF9F6;
    border-bottom: 1px solid rgba(168,130,62,0.18);
    color: var(--burgundy, #1E0F12);
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-weight: 600;
    padding: 1.2rem 1.6rem;
    text-align: left;
}
.prestige-table td {
    padding: 1.2rem 1.6rem;
    border-bottom: 1px solid rgba(168,130,62,0.08);
    color: var(--burgundy, #1E0F12);
}
.prestige-table tr:hover td {
    background: rgba(168,130,62,0.02);
}
.tx-date { color: #7A5A62; font-size: 0.8rem; }
.badge-tx {
    display: inline-block;
    padding: 0.25rem 0.7rem;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
}
.badge-tx.earn {
    background: rgba(61,107,46,0.1);
    color: #3D6B2E;
    border: 0.5px solid rgba(61,107,46,0.25);
}
.badge-tx.spend {
    background: rgba(139,67,86,0.1);
    color: var(--rose-dark, #8B4356);
    border: 0.5px solid rgba(139,67,86,0.25);
}
.badge-tx.expire {
    background: rgba(30,15,18,0.06);
    color: #7A5A62;
}
.badge-tx.neutral {
    background: rgba(168,130,62,0.1);
    color: #8C6A2E;
}
.points-plus { color: #3D6B2E; font-weight: 700; }
.points-minus { color: var(--rose-dark, #8B4356); font-weight: 700; }

/* ═══════════════════════════════════════════════════════
   FORMS (INFO & SECURITY)
   ═══════════════════════════════════════════════════════ */
.prestige-form-card {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 4px 20px rgba(30,15,18,0.02);
    max-width: 800px;
}
.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}
.form-group {
    margin-bottom: 1.5rem;
}
.form-label {
    display: block;
    font-size: 0.72rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #7A5A62;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.form-input {
    width: 100%;
    background: #FAF9F6;
    border: 1px solid rgba(168,130,62,0.25);
    border-radius: 8px;
    padding: 0.95rem 1.2rem;
    color: var(--burgundy, #1E0F12);
    font-family: var(--sans);
    font-size: 0.9rem;
    outline: none;
    transition: all 0.2s ease;
}
.form-input:focus {
    border-color: var(--burgundy, #1E0F12);
    box-shadow: 0 0 10px rgba(30,15,18,0.1);
    background: #FFFFFF;
}
.form-submit-row {
    margin-top: 2rem;
    display: flex;
    justify-content: flex-start;
}

.alert-box {
    padding: 1rem 1.2rem;
    border-radius: 8px;
    font-size: 0.82rem;
    margin-bottom: 1.5rem;
}
.alert-box.success {
    background: rgba(61,107,46,0.08);
    border: 1px solid #3D6B2E;
    color: #3D6B2E;
}
.alert-box.error {
    background: rgba(139,67,86,0.08);
    border: 1px solid var(--rose-dark, #8B4356);
    color: var(--rose-dark, #8B4356);
}

/* Empty State */
.prestige-empty-state {
    background: #FFFFFF;
    border: 1px solid rgba(168,130,62,0.2);
    border-radius: 16px;
    padding: 5rem 2rem;
    text-align: center;
    box-shadow: 0 4px 20px rgba(30,15,18,0.02);
}
.empty-icon-wrap {
    color: rgba(168,130,62,0.4);
    margin-bottom: 1.5rem;
}
.prestige-empty-state h3 {
    font-family: var(--serif);
    font-size: 1.8rem;
    font-weight: 300;
    color: var(--burgundy, #1E0F12);
    margin: 0 0 0.8rem;
}
.prestige-empty-state p {
    font-size: 0.85rem;
    color: #7A5A62;
    max-width: 420px;
    margin: 0 auto 2rem;
    line-height: 1.6;
}

/* ═══════════════════════════════════════════════════════
   RESPONSIVENESS (MOBILE & TABLET)
   ═══════════════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .prestige-layout-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    .prestige-sidebar {
        position: relative;
        top: 0;
    }
    .prestige-card-stats-row {
        grid-template-columns: 1fr;
    }
    .privileges-grid {
        grid-template-columns: 1fr;
    }
    .prestige-bonus-banner {
        grid-template-columns: 1fr;
    }
    .b-banner-right {
        border-left: none;
        border-top: 1px solid rgba(168,130,62,0.2);
        padding-left: 0;
        padding-top: 1.5rem;
    }
}

@media (max-width: 768px) {
    .prestige-container {
        padding: 0 1rem;
    }
    .prestige-profile-page {
        padding-top: 105px;
    }
    .prestige-welcome-header {
        margin-bottom: 1.8rem;
        padding-bottom: 1.5rem;
    }
    .prestige-welcome-title {
        font-size: 1.85rem;
    }
    .prestige-sidebar {
        position: relative;
        top: 0;
        margin-bottom: 1.5rem;
        border-radius: 14px;
    }
    .prestige-member-pill {
        padding: 1rem 1.2rem;
        gap: 1rem;
    }
    .member-avatar {
        width: 44px;
        height: 44px;
        font-size: 1.2rem;
    }
    .prestige-nav-menu {
        flex-direction: row !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 0.5rem !important;
        gap: 0.4rem;
        background: #FAF9F6 !important;
        border-top: 1px solid rgba(168,130,62,0.15) !important;
    }
    .prestige-nav-menu::-webkit-scrollbar { display: none; }
    .prestige-nav-item {
        white-space: nowrap;
        border-left: none !important;
        border-bottom: 2px solid transparent !important;
        border-radius: 8px;
        padding: 0.65rem 0.9rem !important;
        font-size: 0.75rem !important;
        flex-shrink: 0;
        background: #FFFFFF;
    }
    .prestige-nav-item.active {
        border-bottom-color: var(--burgundy, #1E0F12) !important;
        background: rgba(30,15,18,0.06) !important;
        color: var(--burgundy, #1E0F12) !important;
    }
    .prestige-nav-logout {
        white-space: nowrap;
        border-left: none !important;
        border-radius: 8px;
        padding: 0.65rem 0.9rem !important;
        font-size: 0.75rem !important;
        flex-shrink: 0;
    }
    .prestige-stats-quad {
        grid-template-columns: 1fr;
    }
    .form-row-2 {
        grid-template-columns: 1fr;
    }
    .prestige-virtual-card {
        padding: 1.6rem;
    }
    .card-id-number {
        font-size: 0.95rem;
        letter-spacing: 0.15em;
    }
    .card-balance-val {
        font-size: 1.6rem;
    }
    .tracker-steps {
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }
    .order-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-sum-actions {
        width: 100%;
        justify-content: space-between;
    }
}
</style>

<script>
function switchProfileTab(tabId) {
    // Hide all tab panels
    document.querySelectorAll('.prestige-tab-panel').forEach(el => el.style.display = 'none');
    
    // Deactivate all navigation buttons
    document.querySelectorAll('.prestige-nav-item').forEach(el => {
        el.classList.remove('active');
    });

    // Show the target tab panel
    const targetPanel = document.getElementById('pTabArea-' + tabId);
    if (targetPanel) {
        targetPanel.style.display = 'block';
    }

    // Activate the corresponding button
    const activeBtn = document.getElementById('pTabBtn-' + tabId);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }

    // Smooth scroll to content on mobile
    if (window.innerWidth <= 1024) {
        const contentArea = document.querySelector('.prestige-content-area');
        if (contentArea) {
            contentArea.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
}

async function handleProfileUpdateSubmit(event) {
    event.preventDefault();
    const successEl = document.getElementById('profile-info-success');
    const errorEl = document.getElementById('profile-info-error');
    successEl.style.display = 'none';
    errorEl.style.display = 'none';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    const res = await apiPost('/api/auth/profile', data);
    if (res.success) {
        successEl.textContent = res.message || 'Профиль успешно обновлен!';
        successEl.style.display = 'block';
        const updatedName = (res.user && res.user.name) ? res.user.name : (data.name || '');
        if (updatedName) {
            const nameAccent = document.querySelector('.prestige-welcome-title .name-accent');
            if (nameAccent) nameAccent.textContent = updatedName;
            const memberName = document.querySelector('.prestige-member-pill .member-name');
            if (memberName) {
                memberName.textContent = updatedName;
                memberName.title = updatedName;
            }
            const memberAvatar = document.querySelector('.prestige-member-pill .member-avatar span');
            if (memberAvatar) memberAvatar.textContent = updatedName.charAt(0).toUpperCase();
            const cardHolder = document.querySelector('.card-holder-name');
            if (cardHolder) cardHolder.textContent = updatedName.toUpperCase();
            const navUser = document.querySelector('.nav-user-name');
            if (navUser) navUser.textContent = updatedName;
        }
        if (window.showToast) window.showToast('Данные успешно сохранены');
    } else {
        errorEl.textContent = res.error || 'Не удалось обновить профиль';
        errorEl.style.display = 'block';
        if (window.showToast) window.showToast(res.error || 'Ошибка сохранения', 'error');
    }
}

async function handleProfilePasswordSubmit(event) {
    event.preventDefault();
    const successEl = document.getElementById('profile-pwd-success');
    const errorEl = document.getElementById('profile-pwd-error');
    successEl.style.display = 'none';
    errorEl.style.display = 'none';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    const res = await apiPost('/api/auth/password', data);
    if (res.success) {
        successEl.textContent = res.message || 'Пароль успешно обновлен!';
        successEl.style.display = 'block';
        event.target.reset();
        if (window.showToast) window.showToast('Пароль успешно обновлен');
    } else {
        errorEl.textContent = res.error || 'Не удалось изменить пароль';
        errorEl.style.display = 'block';
        if (window.showToast) window.showToast(res.error || 'Ошибка смены пароля', 'error');
    }
}

// 1-Click Reorder functionality
async function reorderItems(items) {
    if (!items || items.length === 0) {
        if (window.showToast) window.showToast('Товары недоступны для повторного заказа', 'error');
        return;
    }

    let addedCount = 0;
    for (const item of items) {
        if (item.id) {
            try {
                const res = await apiPost('/api/cart/add', { product_id: item.id, qty: item.qty || 1 });
                if (res.success) addedCount++;
            } catch (err) {
                console.error('Error reordering item:', err);
            }
        }
    }

    if (addedCount > 0) {
        if (window.loadCart) await window.loadCart();
        if (window.showToast) window.showToast(`Добавлено товаров в корзину: ${addedCount}`);
        if (window.openCartDrawer) window.openCartDrawer();
    } else {
        if (window.showToast) window.showToast('Не удалось повторить заказ', 'error');
    }
}
</script>
@endsection
