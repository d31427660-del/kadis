<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KADIS — Админ панель')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --gold:#9a7d4a;--gold-light:#c4a97d;--dark:#16171b;--mid:#666;--light:#999;
            --border:#eae7e1;--bg:#f8f7f4;--white:#fff;
            --sidebar:250px;--header-h:62px;
            --font:'Montserrat',sans-serif;--font-s:'Cormorant Garamond',serif;
            --green:#27ae60;--red:#e74c3c;--blue:#2980b9;--orange:#e67e22;
        }
        body{font-family:var(--font);background:var(--bg);color:var(--dark);font-size:13px;min-height:100vh}
        a{text-decoration:none;color:inherit;cursor:pointer}
        button{cursor:pointer;font-family:var(--font)}
        input,select,textarea{font-family:var(--font)}
        ::-webkit-scrollbar{width:5px;height:5px}
        ::-webkit-scrollbar-thumb{background:#ccc;border-radius:3px}

        /* LAYOUT */
        .sidebar{position:fixed;top:0;left:0;width:var(--sidebar);height:100vh;background:var(--dark);display:flex;flex-direction:column;z-index:100;overflow-y:auto}
        .s-logo{padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.08)}
        .s-logo-text{font-family:var(--font-s);font-size:28px;letter-spacing:5px;color:#fff}
        .s-logo-text span{color:var(--gold-light)}
        .s-logo-sub{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-top:2px}
        .s-menu{padding:12px 0;flex:1}
        .s-section{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.25);padding:16px 24px 6px}
        .s-item{display:flex;align-items:center;gap:12px;padding:11px 24px;font-size:12px;color:rgba(255,255,255,.6);transition:all .2s;position:relative;cursor:pointer}
        .s-item:hover{color:#fff;background:rgba(255,255,255,.05)}
        .s-item.active{color:#fff;background:rgba(154,125,74,.25)}
        .s-item.active::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--gold)}
        .s-icon{font-size:16px;width:20px;text-align:center;flex-shrink:0}
        .s-badge{background:var(--gold);color:#fff;font-size:9px;padding:2px 6px;border-radius:10px;margin-left:auto}
        .s-footer{padding:16px 24px;border-top:1px solid rgba(255,255,255,.08)}
        .s-user{display:flex;align-items:center;gap:10px}
        .s-avatar{width:32px;height:32px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;font-weight:600}
        .s-uname{font-size:12px;color:rgba(255,255,255,.7);max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .s-urole{font-size:10px;color:rgba(255,255,255,.3)}
        .s-logout{background:none;border:none;color:rgba(255,255,255,.3);font-size:18px;margin-left:auto;padding:4px;transition:color .2s}
        .s-logout:hover{color:#fff}

        /* MAIN */
        .main{margin-left:var(--sidebar);min-height:100vh;display:flex;flex-direction:column;min-width:0;overflow-x:hidden}
        .topbar{min-height:var(--header-h);background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;padding:10px 28px;gap:12px;position:sticky;top:0;z-index:50;flex-wrap:wrap;}
        .tb-title{font-size:16px;font-weight:600;color:var(--dark);flex:1;min-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .admin-burger{display:none;background:#fff;border:1px solid var(--border);border-radius:4px;width:36px;height:36px;align-items:center;justify-content:center;font-size:18px;color:var(--dark);flex-shrink:0}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:95}
        .sidebar-overlay.open{display:block}
        .tb-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border:1px solid var(--border);background:#fff;font-size:12px;color:var(--mid);transition:all .2s;border-radius:4px;white-space:nowrap}
        .tb-btn:hover{border-color:var(--dark);color:var(--dark)}
        .tb-btn.primary{background:var(--dark);color:#fff;border-color:var(--dark)}
        .tb-btn.primary:hover{background:var(--gold);border-color:var(--gold)}
        .tb-btn.green-btn{background:var(--green);color:#fff;border-color:var(--green)}
        .tb-btn.green-btn:hover{background:#219a52}
        .content{padding:24px 28px;flex:1;min-width:0}

        /* RESPONSIVE GRIDS */
        .admin-split-grid{display:grid;grid-template-columns:minmax(270px,330px) minmax(0,1fr);gap:1.5rem;align-items:start}
        .admin-2col-grid{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:1.5rem;align-items:start}
        .admin-filter-bar{display:flex;gap:.75rem;margin-bottom:1.5rem;align-items:center;justify-content:space-between;flex-wrap:wrap}
        .admin-filter-form{display:flex;gap:.65rem;flex:1;align-items:center;flex-wrap:wrap}

        /* CARDS ROW */
        .stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:24px}
        .stat-card{background:#fff;border:1px solid var(--border);padding:20px 22px;border-radius:6px;box-shadow:0 2px 10px rgba(0,0,0,0.02);position:relative;overflow:hidden;min-width:0}
        .stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg, var(--gold-light), var(--gold));opacity:0.8;}
        .stat-card-label{font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--light);margin-bottom:10px}
        .stat-card-value{font-family:var(--font-s);font-size:30px;font-weight:400;color:var(--dark);line-height:1.1;white-space:nowrap}
        .stat-card-sub{font-size:11px;color:var(--light);margin-top:6px}

        /* TABLE */
        .card{background:#fff;border:1px solid var(--border);padding:22px;margin-bottom:22px;border-radius:6px;box-shadow:0 2px 10px rgba(0,0,0,0.02);min-width:0}
        .card-title{font-size:14px;font-weight:500;margin-bottom:18px;color:var(--dark)}
        .table-wrap{background:#fff;border:1px solid var(--border);width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
        .tw-head{display:flex;align-items:center;padding:16px 20px;border-bottom:1px solid var(--border);gap:12px;flex-wrap:wrap}
        .tw-title{font-size:14px;font-weight:500;flex:1}
        .search-box{display:flex;align-items:center;gap:8px;border:1px solid var(--border);padding:6px 12px;background:#fff}
        .search-box input{border:none;outline:none;font-size:12px;width:180px}
        .select-box{border:1px solid var(--border);padding:6px 10px;font-size:12px;color:var(--mid);outline:none;background:#fff}
        table{width:100%;border-collapse:collapse}
        th{padding:10px 14px;text-align:left;font-size:10px;letter-spacing:1px;text-transform:uppercase;color:var(--light);border-bottom:1px solid var(--border);font-weight:500;white-space:nowrap}
        td{padding:11px 14px;font-size:12px;color:var(--mid);border-bottom:1px solid #f5f5f5;vertical-align:middle}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#fafafa}
        .td-name{color:var(--dark);font-weight:500}
        .td-price{font-family:var(--font-s);font-size:15px;color:var(--dark);white-space:nowrap}
        .badge{display:inline-block;font-size:9px;padding:3px 8px;letter-spacing:.5px;font-weight:600;text-transform:uppercase;white-space:nowrap}
        
        .badge-new{background:#eaf4fd;color:var(--blue)}
        .badge-pending{background:#fff8ee;color:var(--gold)}
        .badge-confirmed{background:#fff8ee;color:var(--gold)}
        .badge-processing{background:#fef9e7;color:var(--orange)}
        .badge-shipped{background:#eaf4fd;color:var(--blue)}
        .badge-delivered{background:#eafaf1;color:var(--green)}
        .badge-cancelled{background:#fdf2f2;color:var(--red)}
        .badge-refunded{background:#f4f4f4;color:var(--mid)}
        
        .badge-paid{background:#eafaf1;color:var(--green)}
        .badge-unpaid{background:#fdf2f2;color:var(--red)}

        .btn{display:inline-flex;align-items:center;justify-content:center;padding:6px 12px;font-size:11px;border:1px solid var(--border);background:#fff;color:var(--mid);cursor:pointer;transition:all .2s;text-transform:uppercase;letter-spacing:.5px}
        .btn:hover{border-color:var(--dark);color:var(--dark)}
        .btn-sm{padding:4px 8px;font-size:10px}
        .btn-primary{background:var(--dark);color:#fff;border-color:var(--dark)}
        .btn-primary:hover{background:var(--gold);border-color:var(--gold)}
        .btn-danger{background:var(--red);color:#fff;border-color:var(--red)}
        .btn-danger:hover{background:#c0392b;border-color:#c0392b}

        /* ALERTS */
        .alert{padding:12px 16px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:10px}
        .alert-success{background:#eafaf1;border:1px solid #a9dfbf;color:var(--green)}
        .alert-danger{background:#fdf2f2;border:1px solid #f5b7b1;color:var(--red)}

        /* FORM */
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px; }
        .form-group { margin-bottom: 18px; min-width: 0; }
        .form-label { display:block; font-size:10px; letter-spacing:1.5px; text-transform:uppercase; color:var(--mid); margin-bottom:7px; font-weight:500; }
        .form-control { width:100%; max-width:100%; border:1px solid var(--border); padding:10px 13px; font-size:13px; outline:none; transition:border .2s; background:#fff; }
        .form-control:focus { border-color:var(--dark); }
        textarea.form-control { resize:vertical; min-height:80px; }

        /* ADMIN RESPONSIVE BREAKPOINTS */
        @media (max-width: 1200px) {
            .admin-split-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .admin-burger { display: inline-flex; }
            .topbar { padding: 10px 16px; }
            .content { padding: 18px 16px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-2col-grid { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 600px) {
            .stats-grid { grid-template-columns: 1fr; }
            .tb-pill-hide-mobile { display: none !important; }
            .card { padding: 14px; }
            th, td { padding: 9px 10px; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="adminSidebarOverlay" onclick="toggleAdminSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="adminSidebar">
    <div class="s-logo">
        <div class="s-logo-text">KAD<span>I</span>S</div>
        <div class="s-logo-sub">Панель управления</div>
    </div>
    <nav class="s-menu">
        <div class="s-section">Главное</div>
        <a href="{{ route('admin.dashboard') }}" class="s-item @if(Route::is('admin.dashboard*')) active @endif">
            <span class="s-icon">📊</span>Дашборд
        </a>
        <div class="s-section">Магазин</div>
        <a href="{{ route('admin.products.index') }}" class="s-item @if(Route::is('admin.products*')) active @endif">
            <span class="s-icon">🧴</span>Товары
            @if(($adminBadges['low_stock'] ?? 0) > 0)
                <span class="s-badge" title="Товаров с остатком менее 5 шт.">{{ $adminBadges['low_stock'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.categories.index') }}" class="s-item @if(Route::is('admin.categories*')) active @endif">
            <span class="s-icon">🗂️</span>Категории
        </a>
        <a href="{{ route('admin.brands.index') }}" class="s-item @if(Route::is('admin.brands*')) active @endif">
            <span class="s-icon">🏷️</span>Бренды
        </a>
        <a href="{{ route('admin.orders.index') }}" class="s-item @if(Route::is('admin.orders*')) active @endif">
            <span class="s-icon">📦</span>Заказы
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="s-item @if(Route::is('admin.reviews*')) active @endif">
            <span class="s-icon">💬</span>Отзывы
            @if(($adminBadges['reviews_pending'] ?? 0) > 0)
                <span class="s-badge" title="Новые отзывы на модерации">{{ $adminBadges['reviews_pending'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.promo_codes.index') }}" class="s-item @if(Route::is('admin.promo_codes*')) active @endif">
            <span class="s-icon">🎟️</span>Промокоды
        </a>
        <a href="{{ route('admin.users.index') }}" class="s-item @if(Route::is('admin.users*')) active @endif">
            <span class="s-icon">👤</span>Пользователи
        </a>
        <div class="s-section">Контент и маркетинг</div>
        <a href="{{ route('admin.banners.index') }}" class="s-item @if(Route::is('admin.banners*')) active @endif">
            <span class="s-icon">🖼️</span>Баннеры на главной
        </a>
        <a href="{{ route('admin.featured-products.index') }}" class="s-item @if(Route::is('admin.featured-products*')) active @endif">
            <span class="s-icon">★</span>Бестселлеры
        </a>
        <a href="{{ route('admin.featured-categories.index') }}" class="s-item @if(Route::is('admin.featured-categories*')) active @endif">
            <span class="s-icon">✦</span>Найдите свой уход
        </a>
        <a href="{{ route('admin.newsletter.index') }}" class="s-item @if(Route::is('admin.newsletter*')) active @endif">
            <span class="s-icon">✉️</span>Рассылка
        </a>
        <div class="s-section">Система</div>
        <a href="{{ route('admin.settings.index') }}" class="s-item @if(Route::is('admin.settings*')) active @endif">
            <span class="s-icon">⚙️</span>Настройки магазина
        </a>
        <a href="{{ route('admin.profile') }}" class="s-item @if(Route::is('admin.profile*')) active @endif">
            <span class="s-icon">🔐</span>Профиль и пароль
        </a>
    </nav>
    <div class="s-footer">
        @auth('admin')
            <div class="s-user">
                <a href="{{ route('admin.profile') }}" style="display:flex; align-items:center; gap:10px; flex:1; min-width:0;" title="Профиль и смена пароля">
                    <div class="s-avatar">{{ mb_substr(Auth::guard('admin')->user()->name, 0, 1) }}</div>
                    <div style="min-width:0;">
                        <div class="s-uname">{{ Auth::guard('admin')->user()->name }}</div>
                        <div class="s-urole">Администратор</div>
                    </div>
                </a>
                <button class="s-logout" title="Выйти" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">↩</button>
                <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        @endauth
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <button type="button" class="admin-burger" onclick="toggleAdminSidebar()" aria-label="Меню">☰</button>
        <div class="tb-title">@yield('page_title', 'Панель управления')</div>
        <div class="tb-pill-hide-mobile" style="display:flex; align-items:center; gap:8px; background:#eafaf1; border:1px solid #a9dfbf; padding:5px 12px; border-radius:14px; font-size:11px; color:#27ae60; font-weight:600; white-space:nowrap;">
            <span style="display:inline-block; width:7px; height:7px; border-radius:50%; background:#27ae60; box-shadow:0 0 0 2px rgba(39,174,96,0.3);"></span>
            Магазин онлайн
        </div>
        <div class="tb-pill-hide-mobile" style="font-size:11px; color:var(--mid); border:1px solid var(--border); padding:6px 14px; background:#fff; border-radius:4px; font-weight:500; white-space:nowrap;">
            Сегодня: <strong>{{ date('d.m.Y') }}</strong>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="tb-btn" style="border-radius:4px;">🌐 Открыть сайт</a>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script>
function toggleAdminSidebar() {
    document.getElementById('adminSidebar')?.classList.toggle('open');
    document.getElementById('adminSidebarOverlay')?.classList.toggle('open');
}
</script>
</body>
</html>
