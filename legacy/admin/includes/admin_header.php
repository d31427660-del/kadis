<?php
// ─── KADIS Admin — Header / Auth Guard ──────────────────────────────────────
require_once __DIR__ . '/../../includes/bootstrap.php';

if (!isAdmin()) {
    redirect(APP_URL . '/admin/index.php');
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$adminRole = $_SESSION['admin_role'] ?? 'manager';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KADIS Admin — <?= e($pageTitle ?? 'Панель') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --burgundy: #1E0F12; --wine: #3D1A22; --rose-dark: #8B4356;
    --champagne: #C9A06A; --gold: #A8823E; --cream: #F7EDD8;
    --ivory: #FBF6EE; --sidebar-w: 240px;
    --serif: 'Cormorant Garamond', serif; --sans: 'Jost', sans-serif;
  }
  body { font-family: var(--sans); background: #F0EBE3; color: var(--burgundy); display: flex; min-height: 100vh; }

  /* Sidebar */
  .sidebar { width: var(--sidebar-w); background: var(--burgundy); position: fixed; top: 0; left: 0; height: 100vh; display: flex; flex-direction: column; z-index: 100; }
  .sidebar-logo { padding: 1.8rem 1.5rem; border-bottom: .5px solid rgba(201,160,106,.15); }
  .sidebar-logo a { font-family: var(--serif); font-size: 1.5rem; font-weight: 300; letter-spacing: .2em; color: var(--cream); text-decoration: none; }
  .sidebar-logo a span { color: var(--champagne); }
  .sidebar-logo small { display: block; font-size: .6rem; letter-spacing: .2em; text-transform: uppercase; color: rgba(247,237,216,.35); margin-top: .2rem; }
  .sidebar-nav { flex: 1; padding: 1.5rem 0; overflow-y: auto; }
  .nav-section { padding: .5rem 1.5rem .3rem; font-size: .55rem; letter-spacing: .25em; text-transform: uppercase; color: rgba(247,237,216,.25); }
  .sidebar-nav a { display: flex; align-items: center; gap: .8rem; padding: .7rem 1.5rem; font-size: .78rem; color: rgba(247,237,216,.55); text-decoration: none; transition: background .2s, color .2s; }
  .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(201,160,106,.1); color: var(--cream); }
  .sidebar-nav a.active { border-left: 2px solid var(--champagne); }
  .sidebar-nav a svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.5; flex-shrink: 0; }
  .sidebar-footer { padding: 1.2rem 1.5rem; border-top: .5px solid rgba(201,160,106,.15); }
  .sidebar-user { font-size: .75rem; color: rgba(247,237,216,.5); margin-bottom: .7rem; }
  .sidebar-user strong { display: block; color: var(--cream); font-weight: 400; }
  .sidebar-logout { font-size: .65rem; letter-spacing: .15em; text-transform: uppercase; color: rgba(247,237,216,.35); text-decoration: none; transition: color .2s; }
  .sidebar-logout:hover { color: var(--champagne); }

  /* Main */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
  .topbar { background: var(--ivory); border-bottom: .5px solid rgba(168,130,62,.2); padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
  .topbar-title { font-family: var(--serif); font-size: 1.4rem; font-weight: 300; color: var(--burgundy); }
  .topbar-actions { display: flex; gap: 1rem; align-items: center; }
  .content { padding: 2rem; flex: 1; }

  /* Cards */
  .card { background: var(--ivory); border: .5px solid rgba(168,130,62,.15); padding: 1.5rem; margin-bottom: 1.5rem; }
  .card-title { font-family: var(--serif); font-size: 1.1rem; font-weight: 400; color: var(--burgundy); margin-bottom: 1.2rem; padding-bottom: .7rem; border-bottom: .5px solid rgba(168,130,62,.15); }

  /* Stats grid */
  .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; margin-bottom: 2rem; }
  .stat-card { background: var(--ivory); border: .5px solid rgba(168,130,62,.15); padding: 1.5rem; }
  .stat-card-label { font-size: .65rem; letter-spacing: .15em; text-transform: uppercase; color: #7A5A62; margin-bottom: .5rem; }
  .stat-card-value { font-family: var(--serif); font-size: 2rem; font-weight: 300; color: var(--burgundy); }
  .stat-card-sub { font-size: .7rem; color: #7A5A62; margin-top: .3rem; }

  /* Table */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: .82rem; }
  th { text-align: left; font-size: .65rem; letter-spacing: .15em; text-transform: uppercase; color: #7A5A62; padding: .7rem 1rem; border-bottom: .5px solid rgba(168,130,62,.2); font-weight: 400; }
  td { padding: .8rem 1rem; border-bottom: .5px solid rgba(168,130,62,.1); color: var(--burgundy); vertical-align: middle; }
  tr:hover td { background: rgba(201,160,106,.04); }

  /* Badges */
  .badge { display: inline-block; font-size: .6rem; letter-spacing: .1em; text-transform: uppercase; padding: .25rem .6rem; border-radius: 2px; }
  .badge-pending    { background: #FFF3CD; color: #856404; }
  .badge-confirmed  { background: #D1ECF1; color: #0C5460; }
  .badge-processing { background: #CCE5FF; color: #004085; }
  .badge-shipped    { background: #D4EDDA; color: #155724; }
  .badge-delivered  { background: #D4EDDA; color: #155724; }
  .badge-cancelled  { background: #F8D7DA; color: #721C24; }
  .badge-paid       { background: #D4EDDA; color: #155724; }
  .badge-unpaid     { background: #F8D7DA; color: #721C24; }

  /* Buttons */
  .btn { display: inline-flex; align-items: center; gap: .5rem; padding: .6rem 1.2rem; font-family: var(--sans); font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; cursor: pointer; border: none; text-decoration: none; transition: background .2s; }
  .btn-primary { background: var(--burgundy); color: var(--cream); }
  .btn-primary:hover { background: var(--wine); }
  .btn-secondary { background: transparent; border: .5px solid rgba(168,130,62,.4); color: var(--burgundy); }
  .btn-secondary:hover { background: rgba(201,160,106,.1); }
  .btn-danger { background: #8B1A1A; color: #fff; }
  .btn-danger:hover { background: #6B1414; }
  .btn-sm { padding: .35rem .8rem; font-size: .65rem; }

  /* Forms */
  .form-group { margin-bottom: 1.2rem; }
  .form-label { display: block; font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; color: #7A5A62; margin-bottom: .4rem; }
  .form-control { width: 100%; padding: .75rem 1rem; background: var(--cream); border: .5px solid rgba(168,130,62,.25); font-family: var(--sans); font-size: .85rem; color: var(--burgundy); outline: none; transition: border-color .2s; }
  .form-control:focus { border-color: var(--champagne); }
  select.form-control { cursor: pointer; }
  textarea.form-control { resize: vertical; min-height: 100px; }
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
  .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.2rem; }

  /* Alert */
  .alert { padding: .8rem 1.2rem; margin-bottom: 1.2rem; font-size: .82rem; }
  .alert-success { background: #D4EDDA; color: #155724; border-left: 3px solid #28A745; }
  .alert-error   { background: #F8D7DA; color: #721C24; border-left: 3px solid #DC3545; }

  /* Pagination */
  .pagination { display: flex; gap: .4rem; margin-top: 1.5rem; }
  .page-btn { padding: .4rem .8rem; font-size: .75rem; background: var(--ivory); border: .5px solid rgba(168,130,62,.2); color: var(--burgundy); cursor: pointer; text-decoration: none; transition: background .2s; }
  .page-btn.active, .page-btn:hover { background: var(--burgundy); color: var(--cream); border-color: var(--burgundy); }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <a href="<?= APP_URL ?>/admin/dashboard.php">KAD<span>I</span>S</a>
    <small>Admin Panel</small>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Главное</div>
    <a href="dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Дашборд
    </a>
    <div class="nav-section">Магазин</div>
    <a href="orders.php" class="<?= $currentPage === 'orders' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      Заказы
    </a>
    <a href="products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
      Товары
    </a>
    <a href="gift_sets.php" class="<?= $currentPage === 'gift_sets' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
      Наборы
    </a>
    <a href="categories.php" class="<?= $currentPage === 'categories' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
      Категории
    </a>
    <div class="nav-section">Клиенты</div>
    <a href="users.php" class="<?= $currentPage === 'users' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Пользователи
    </a>
    <a href="reviews.php" class="<?= $currentPage === 'reviews' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      Отзывы
    </a>
    <div class="nav-section">Маркетинг</div>
    <a href="promo_codes.php" class="<?= $currentPage === 'promo_codes' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
      Промокоды
    </a>
    <a href="newsletter.php" class="<?= $currentPage === 'newsletter' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      Рассылка
    </a>
    <div class="nav-section">Контент</div>
    <a href="blog.php" class="<?= $currentPage === 'blog' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      Блог
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <strong><?= e($adminName) ?></strong>
      <?= $adminRole === 'superadmin' ? 'Суперадмин' : 'Менеджер' ?>
    </div>
    <a href="logout.php" class="sidebar-logout">← Выйти</a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <span class="topbar-title"><?= e($pageTitle ?? 'Панель управления') ?></span>
    <div class="topbar-actions">
      <a href="<?= APP_URL ?>" target="_blank" class="btn btn-secondary btn-sm">Открыть сайт</a>
    </div>
  </div>
  <div class="content">
