<?php
require_once __DIR__ . '/includes/bootstrap.php';

$db = Database::getInstance();

$featuredProducts = $db->query("
    SELECT p.id, p.name, p.slug, p.brand, p.price, p.price_old, p.badge, p.rating, p.reviews_count, p.volume_ml
    FROM products p JOIN categories c ON c.id = p.category_id
    WHERE p.is_featured = 1 AND p.is_active = 1
    ORDER BY p.created_at DESC LIMIT 4
")->fetchAll();

$giftSets = $db->query("SELECT * FROM gift_sets WHERE is_active = 1 ORDER BY sort_order LIMIT 5")->fetchAll();

$blogPosts = $db->query("
    SELECT id, title, slug, category, excerpt, read_time, is_featured, published_at
    FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT 5
")->fetchAll();

$categories = $db->query("
    SELECT c.*, COUNT(p.id) AS product_count
    FROM categories c LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
    WHERE c.is_active = 1 AND c.slug != 'gift-sets'
    GROUP BY c.id ORDER BY c.sort_order LIMIT 3
")->fetchAll();

$testimonials = $db->query("
    SELECT r.author_name, r.author_city, r.rating, r.text
    FROM reviews r WHERE r.is_approved = 1 ORDER BY r.created_at DESC LIMIT 3
")->fetchAll();

if (empty($testimonials)) {
    $testimonials = [
        ['author_name'=>'Анна К.',     'author_city'=>'Минск',  'rating'=>5, 'text'=>'Сыворотка с гиалуроном — просто чудо! Кожа увлажнена весь день. Уже третий флакон покупаю.'],
        ['author_name'=>'Мария Л.',    'author_city'=>'Гродно', 'rating'=>5, 'text'=>'Ночной крем «Бархатная роза» — лучшее, что я пробовала. Утром кожа как шёлк!'],
        ['author_name'=>'Светлана В.', 'author_city'=>'Брест',  'rating'=>5, 'text'=>'Заказываю KADIS уже 2 года. Качество стабильное, доставка быстрая.'],
    ];
}

$cart      = getCart();
$cartCount = array_sum(array_column($cart, 'qty'));

$currentUser = null;
if (isLoggedIn()) {
    $s = $db->prepare("SELECT name, loyalty_tier, loyalty_points FROM users WHERE id = :id");
    $s->execute([':id' => getCurrentUserId()]);
    $currentUser = $s->fetch();
}

function stars(float $r): string {
    return str_repeat('★', (int)floor($r)) . str_repeat('☆', 5 - (int)floor($r));
}

// Category gradient map
$catGradients = [
    0 => 'linear-gradient(135deg,#5C2D3B 0%,#3D1A22 100%)',
    1 => 'linear-gradient(135deg,#8B4356 0%,#5C2D3B 100%)',
    2 => 'linear-gradient(135deg,#C07A8A 0%,#8B4356 100%)',
];
$catIcons = ['✦','◈','◇'];
$catTags  = ['Новинка сезона','Тело','Декор'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KADIS — Премиальная косметика</title>
<meta name="description" content="Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAV -->
<nav id="mainNav">
  <a href="/" class="nav-logo">KAD<span>I</span>S</a>
  <ul class="nav-links">
    <li><a href="#categories">Каталог</a></li>
    <li><a href="#products">Новинки</a></li>
    <li><a href="#story">О нас</a></li>
    <li><a href="#">Акции</a></li>
    <li><a href="#">Блог</a></li>
  </ul>
  <div class="nav-actions">
    <svg class="nav-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
    <?php if ($currentUser): ?>
      <span style="font-size:.7rem;letter-spacing:.08em;color:var(--text-muted);"><?= e($currentUser['name']) ?></span>
      <button id="logoutBtn" style="background:none;border:none;cursor:pointer;font-family:var(--sans);font-size:.65rem;letter-spacing:.12em;text-transform:uppercase;color:var(--text-muted);">Выйти</button>
    <?php else: ?>
      <svg class="nav-icon nav-icon-user" style="cursor:pointer;" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    <?php endif; ?>
    <svg class="nav-icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    <button class="nav-cart-btn">Корзина <span class="nav-cart-count"><?= $cartCount > 0 ? "($cartCount)" : '' ?></span></button>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <p class="hero-tag">Новая коллекция 2025</p>
    <h1 class="hero-title">Красота <br>рождается <br><em>изнутри</em></h1>
    <p class="hero-desc">Натуральная премиальная косметика, вдохновлённая природой Беларуси. Без парабенов, без силиконов — только чистые компоненты для вашей кожи.</p>
    <div class="hero-cta">
      <a href="#products" class="btn-primary">Смотреть коллекцию <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
      <a href="#story" class="btn-ghost">Наша история</a>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-visual">
      <svg class="hero-visual-svg" viewBox="0 0 300 420" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="95" y="80" width="110" height="280" rx="20" fill="rgba(247,237,216,0.12)" stroke="rgba(247,237,216,0.35)" stroke-width="0.8"/>
        <rect x="115" y="60" width="70" height="30" rx="6" fill="rgba(247,237,216,0.08)" stroke="rgba(247,237,216,0.3)" stroke-width="0.8"/>
        <rect x="125" y="45" width="50" height="18" rx="4" fill="rgba(201,160,106,0.5)" stroke="rgba(201,160,106,0.8)" stroke-width="0.8"/>
        <rect x="105" y="140" width="90" height="160" rx="4" fill="rgba(30,15,18,0.4)" stroke="rgba(201,160,106,0.2)" stroke-width="0.5"/>
        <line x1="120" y1="165" x2="180" y2="165" stroke="rgba(247,237,216,0.5)" stroke-width="0.5"/>
        <text x="150" y="200" font-family="Cormorant Garamond,serif" font-size="18" fill="rgba(247,237,216,0.85)" text-anchor="middle" font-weight="300" letter-spacing="3">KADIS</text>
        <text x="150" y="220" font-family="Jost,sans-serif" font-size="7" fill="rgba(201,160,106,0.7)" text-anchor="middle" letter-spacing="3">SÉRUM VISAGE</text>
        <line x1="120" y1="237" x2="180" y2="237" stroke="rgba(247,237,216,0.2)" stroke-width="0.5"/>
        <text x="150" y="260" font-family="Jost,sans-serif" font-size="6" fill="rgba(247,237,216,0.3)" text-anchor="middle" letter-spacing="2">30 ML</text>
        <line x1="120" y1="95" x2="120" y2="340" stroke="rgba(247,237,216,0.07)" stroke-width="8"/>
        <line x1="125" y1="45" x2="175" y2="45" stroke="rgba(201,160,106,0.9)" stroke-width="1.5"/>
        <rect x="215" y="180" width="60" height="160" rx="12" fill="rgba(247,237,216,0.06)" stroke="rgba(247,237,216,0.2)" stroke-width="0.6"/>
        <rect x="227" y="165" width="36" height="18" rx="4" fill="rgba(201,160,106,0.3)" stroke="rgba(201,160,106,0.5)" stroke-width="0.6"/>
        <rect x="25" y="200" width="55" height="140" rx="10" fill="rgba(247,237,216,0.06)" stroke="rgba(247,237,216,0.15)" stroke-width="0.6"/>
        <circle cx="60" cy="140" r="3" fill="rgba(201,160,106,0.4)"/>
        <circle cx="240" cy="160" r="2" fill="rgba(247,237,216,0.3)"/>
        <circle cx="150" cy="240" r="130" stroke="rgba(247,237,216,0.05)" stroke-width="0.5" fill="none"/>
      </svg>
      <div class="hero-badge"><span>★</span>Бест&shy;селлер<br>2025</div>
    </div>
  </div>
  <div class="hero-scroll"><div class="hero-scroll-line"></div>Листать</div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><rect x="1" y="3" width="22" height="16" rx="2"/><path d="M1 9h22"/></svg>Оплата: карта, наличные, ЕРИП</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Доставка по всей Беларуси</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>Самовывоз в Минске</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>Оригинальная продукция</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>Возврат 14 дней</div>
</div>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <?php $items = ['Натуральные ингредиенты','Дерматологически протестировано','Без жестокости к животным','Белорусское производство','Eco-friendly упаковка','100% Оригинал']; ?>
    <?php foreach (array_merge($items,$items) as $item): ?>
    <span class="marquee-item"><span class="marquee-dot"></span><?= e($item) ?></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- CATEGORIES -->
<section class="section" id="categories">
  <p class="section-label reveal">Ассортимент</p>
  <h2 class="section-title reveal reveal-delay-1">Найдите <em>свой</em><br>уход</h2>
  <div class="categories-grid">
    <?php foreach ($categories as $i => $cat): ?>
    <a class="cat-card cat-<?= $i+1 ?>" href="#">
      <div class="cat-card-bg" style="background:<?= $catGradients[$i] ?? $catGradients[0] ?>;"></div>
      <div class="cat-icon-float"><?= $catIcons[$i] ?? '✦' ?></div>
      <div class="cat-card-content">
        <p class="cat-tag"><?= e($catTags[$i] ?? '') ?></p>
        <h3 class="cat-title"><?= e($cat['name']) ?></h3>
        <span class="cat-link">Смотреть <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- PRODUCTS -->
<section class="section products-section" id="products">
  <div class="products-header">
    <div>
      <p class="section-label reveal">Каталог</p>
      <h2 class="section-title reveal reveal-delay-1" style="margin-bottom:0">Бестселлеры</h2>
    </div>
    <div class="products-filter reveal">
      <button class="filter-btn active" data-category="">Все</button>
      <button class="filter-btn" data-category="face">Лицо</button>
      <button class="filter-btn" data-category="body">Тело</button>
      <button class="filter-btn" data-category="hair">Волосы</button>
    </div>
  </div>
  <div class="products-grid" id="productsGrid">
    <?php
    $prodColors = ['#E8C4C4','#D4AFA8','#F7EDD8','#3D1A22'];
    foreach ($featuredProducts as $idx => $p):
      $bg = $prodColors[$idx % 4];
    ?>
    <div class="product-card reveal<?= $idx > 0 ? ' reveal-delay-'.$idx : '' ?>" data-id="<?= $p['id'] ?>">
      <div class="product-img" style="background:<?= $bg ?>22;">
        <div class="product-img-inner">
          <svg class="prod-visual" viewBox="0 0 160 220" fill="none">
            <rect x="40" y="30" width="80" height="160" rx="14" fill="<?= $bg ?>" stroke="#C07A8A" stroke-width="0.8"/>
            <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
            <rect x="60" y="80" width="40" height="80" rx="3" fill="rgba(139,67,86,0.2)"/>
            <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="8" fill="#8B4356" text-anchor="middle" letter-spacing="1"><?= e(mb_strtoupper(explode(' ',$p['brand'])[0])) ?></text>
          </svg>
        </div>
        <?php if ($p['badge']): ?><div class="product-badge"><?= e($p['badge']) ?></div><?php endif; ?>
        <div class="product-quick" onclick="addToCart(<?= $p['id'] ?>)">Добавить в корзину</div>
      </div>
      <div class="product-info">
        <p class="product-brand"><?= e($p['brand']) ?></p>
        <p class="product-name"><?= e($p['name']) ?></p>
        <div class="product-footer">
          <div>
            <span class="product-price"><?= number_format($p['price'],2,',','') ?> р.</span>
            <?php if ($p['price_old']): ?><span class="product-price-old"><?= number_format($p['price_old'],2,',','') ?> р.</span><?php endif; ?>
          </div>
          <span class="product-stars"><?= stars((float)$p['rating']) ?></span>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;margin-top:3rem;">
    <a href="#" class="btn-primary" style="display:inline-flex;">Весь каталог <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
  </div>
</section>

<!-- BRAND STORY -->
<section class="story-section" id="story">
  <div class="story-visual">
    <div class="story-visual-decor"></div>
    <div class="story-visual-decor"></div>
    <div class="story-circle reveal">
      <span class="story-num">12</span>
      <span class="story-num-label">лет на рынке</span>
    </div>
  </div>
  <div class="story-content">
    <p class="section-label reveal">О бренде</p>
    <h2 class="section-title reveal reveal-delay-1">История <em>KADIS</em></h2>
    <p class="story-lead reveal reveal-delay-2">«Мы верим, что каждая женщина заслуживает лучшего ухода — без лишних компромиссов.»</p>
    <p class="story-text reveal reveal-delay-2">KADIS был основан в Минске в 2013 году командой косметологов и химиков, влюблённых в белорусскую природу. Мы черпаем вдохновение в чистоте белорусских лесов и лугов, создавая продукты, которые работают в гармонии с кожей.</p>
    <p class="story-text reveal reveal-delay-3">Вся продукция разрабатывается и производится в Беларуси. Мы гордимся тем, что входим в тройку ведущих натуральных косметических брендов страны.</p>
    <div class="story-stats reveal reveal-delay-2">
      <div class="stat-item"><p class="stat-num">50+</p><p class="stat-label">продуктов в линейке</p></div>
      <div class="stat-item"><p class="stat-num">38K</p><p class="stat-label">довольных клиентов</p></div>
      <div class="stat-item"><p class="stat-num">100%</p><p class="stat-label">натуральный состав</p></div>
    </div>
  </div>
</section>

<!-- INGREDIENTS -->
<section class="ingredients-section">
  <div style="text-align:center;margin-bottom:3.5rem;">
    <p class="section-label reveal" style="justify-content:center;">Философия</p>
    <h2 class="section-title reveal reveal-delay-1" style="color:var(--cream);text-align:center;margin-bottom:0;">Только <em style="color:var(--blush);">лучшие</em> ингредиенты</h2>
  </div>
  <div class="ingredients-grid">
    <?php
    $ingredients = [
      ['01','Экстракт берёзы','Берёзовый сок, богатый витаминами и минералами, глубоко увлажняет и тонизирует кожу.'],
      ['02','Гиалуроновая кислота','Удерживает влагу на всех уровнях кожи, разглаживает морщины и придаёт упругость.'],
      ['03','Арганово масло','«Жидкое золото» Марокко — питает, восстанавливает и защищает кожу от внешних воздействий.'],
      ['04','Дамасская роза','Экстракт лепестков розы успокаивает, тонизирует и придаёт коже нежное сияние.'],
    ];
    foreach ($ingredients as $ing):
    ?>
    <div class="ingredient-card reveal">
      <div class="ingredient-num"><?= $ing[0] ?></div>
      <svg class="ingredient-icon" viewBox="0 0 40 40"><path d="M20 5 C20 5 8 15 8 24 a12 12 0 0 0 24 0 C32 15 20 5 20 5z"/></svg>
      <p class="ingredient-name"><?= e($ing[1]) ?></p>
      <p class="ingredient-desc"><?= e($ing[2]) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <p class="section-label reveal" style="justify-content:center;">Отзывы</p>
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Что говорят <em>клиенты</em></h2>
  <div class="testimonials-grid">
    <?php foreach ($testimonials as $i => $t): ?>
    <div class="testimonial-card reveal reveal-delay-<?= $i ?>">
      <div class="testimonial-quote">"</div>
      <div class="testimonial-stars"><?= stars((float)$t['rating']) ?></div>
      <p class="testimonial-text"><?= e($t['text']) ?></p>
      <div class="testimonial-author">
        <div class="author-avatar"><?= mb_substr($t['author_name'],0,1) ?></div>
        <div>
          <p class="author-name"><?= e($t['author_name']) ?></p>
          <p class="author-city"><?= e($t['author_city']) ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- GIFT SETS -->
<section class="gifts-section">
  <div class="gifts-header">
    <div>
      <p class="section-label reveal">Подарки</p>
      <h2 class="section-title reveal reveal-delay-1" style="margin-bottom:0">Подарочные <em>наборы</em></h2>
    </div>
    <a href="#" class="btn-primary reveal" style="display:inline-flex;gap:.8rem;margin-bottom:.5rem;">Все наборы <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
  </div>
  <div class="gifts-scroll-track" id="giftsTrack">
    <?php
    $giftBgs = ['linear-gradient(135deg,#E8C4C4,#8B4356)','linear-gradient(135deg,#F7EDD8,#C9A06A)','linear-gradient(135deg,#3D1A22,#8B4356)','linear-gradient(135deg,#EAF3DE,#3D6B2E)','linear-gradient(135deg,#E8C4C4,#C07A8A)'];
    foreach ($giftSets as $gi => $g):
      $save = $g['price_old'] ? round(100 - ($g['price'] / $g['price_old'] * 100)) : 0;
    ?>
    <div class="gift-card">
      <div class="gift-img">
        <div class="gift-img-inner" style="background:<?= $giftBgs[$gi % 5] ?>;"></div>
        <?php if ($g['ribbon_text']): ?><div class="gift-ribbon"><?= e($g['ribbon_text']) ?></div><?php endif; ?>
      </div>
      <div class="gift-info">
        <p class="gift-name"><?= e($g['name']) ?></p>
        <p class="gift-items-list"><?= e($g['items_list']) ?></p>
        <div class="gift-footer">
          <div>
            <span class="gift-price"><?= number_format($g['price'],2,',','') ?> р.</span>
            <?php if ($save > 0): ?><span class="gift-save">−<?= $save ?>%</span><?php endif; ?>
          </div>
          <button class="gift-btn" onclick="addToCart(null, <?= $g['id'] ?>)">В корзину</button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- SKIN QUIZ -->
<section class="quiz-section">
  <div class="quiz-wrap">
    <div style="text-align:center;margin-bottom:2.5rem;">
      <p class="section-label reveal" style="justify-content:center;">Персонализация</p>
      <h2 class="section-title reveal reveal-delay-1" style="color:var(--cream);text-align:center;margin-bottom:0;">Подберём уход <em style="color:var(--blush);">для вас</em></h2>
    </div>
    <div id="quizStep1" class="quiz-step active">
      <p class="quiz-question">Какой у вас тип кожи?</p>
      <div class="quiz-options">
        <button class="quiz-option" data-step="1" data-val="dry"><span class="quiz-option-icon">💧</span><span class="quiz-option-text">Сухая</span><span class="quiz-option-sub">Ощущение стянутости, шелушение</span></button>
        <button class="quiz-option" data-step="1" data-val="oily"><span class="quiz-option-icon">✨</span><span class="quiz-option-text">Жирная</span><span class="quiz-option-sub">Блеск, расширенные поры</span></button>
        <button class="quiz-option" data-step="1" data-val="combo"><span class="quiz-option-icon">⚖️</span><span class="quiz-option-text">Комбинированная</span><span class="quiz-option-sub">Жирная Т-зона, сухие щёки</span></button>
        <button class="quiz-option" data-step="1" data-val="sensitive"><span class="quiz-option-icon">🌸</span><span class="quiz-option-text">Чувствительная</span><span class="quiz-option-sub">Покраснения, реакции</span></button>
      </div>
      <div class="quiz-nav">
        <div class="quiz-progress"><div class="quiz-dot active"></div><div class="quiz-dot"></div><div class="quiz-dot"></div></div>
        <button class="btn-quiz-next" id="quizNext1" disabled>Далее →</button>
      </div>
    </div>
    <div id="quizStep2" class="quiz-step">
      <p class="quiz-question">Какова ваша главная цель?</p>
      <div class="quiz-options">
        <button class="quiz-option" data-step="2" data-val="hydra"><span class="quiz-option-icon">💦</span><span class="quiz-option-text">Увлажнение</span><span class="quiz-option-sub">Напитать и удержать влагу</span></button>
        <button class="quiz-option" data-step="2" data-val="anti-age"><span class="quiz-option-icon">⏳</span><span class="quiz-option-text">Антивозрастной уход</span><span class="quiz-option-sub">Разгладить и подтянуть</span></button>
        <button class="quiz-option" data-step="2" data-val="glow"><span class="quiz-option-icon">🌟</span><span class="quiz-option-text">Сияние</span><span class="quiz-option-sub">Выровнять тон и придать блеск</span></button>
        <button class="quiz-option" data-step="2" data-val="acne"><span class="quiz-option-icon">🍃</span><span class="quiz-option-text">Чистота</span><span class="quiz-option-sub">Матирование и сужение пор</span></button>
      </div>
      <div class="quiz-nav">
        <button class="btn-quiz-back" id="quizBack2">← Назад</button>
        <div class="quiz-progress"><div class="quiz-dot"></div><div class="quiz-dot active"></div><div class="quiz-dot"></div></div>
        <button class="btn-quiz-next" id="quizNext2" disabled>Далее →</button>
      </div>
    </div>
    <div id="quizStep3" class="quiz-step">
      <p class="quiz-question">Есть ли особые проблемы?</p>
      <div class="quiz-options">
        <button class="quiz-option" data-step="3" data-val="pores"><span class="quiz-option-icon">🔬</span><span class="quiz-option-text">Расширенные поры</span></button>
        <button class="quiz-option" data-step="3" data-val="wrinkles"><span class="quiz-option-icon">〰️</span><span class="quiz-option-text">Морщины</span></button>
        <button class="quiz-option" data-step="3" data-val="spots"><span class="quiz-option-icon">🎯</span><span class="quiz-option-text">Пигментация</span></button>
        <button class="quiz-option" data-step="3" data-val="none"><span class="quiz-option-icon">✅</span><span class="quiz-option-text">Нет особых проблем</span></button>
      </div>
      <div class="quiz-nav">
        <button class="btn-quiz-back" id="quizBack3">← Назад</button>
        <div class="quiz-progress"><div class="quiz-dot"></div><div class="quiz-dot"></div><div class="quiz-dot active"></div></div>
        <button class="btn-quiz-next" id="quizNext3" disabled>Показать результат</button>
      </div>
    </div>
    <div id="quizResult" class="quiz-step quiz-result">
      <p class="quiz-result-title" id="quizResultTitle">Ваш персональный уход</p>
      <p class="quiz-result-sub" id="quizResultSub">3 средства, идеально подобранных для вас</p>
      <div class="quiz-result-products" id="quizResultProducts"></div>
      <button class="btn-quiz-next" onclick="document.getElementById('quizResult').classList.remove('active'); document.getElementById('quizStep1').classList.add('active');">Пройти заново</button>
    </div>
  </div>
</section>

<!-- LOYALTY -->
<section class="loyalty-section">
  <p class="section-label reveal" style="justify-content:center;">Программа лояльности</p>
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Клуб <em>KADIS</em></h2>
  <div class="loyalty-tiers">
    <?php
    $tiers = [
      ['Bronze','До 300 р. в год',['Скидка 5%','Бонусные баллы','Доступ к акциям'],''],
      ['Silver','От 300 р. в год',['Скидка 8% + кэшбэк','Ранний доступ к новинкам','Бесплатная доставка от 50 р.'],''],
      ['Gold','От 800 р. в год',['Скидка 12% + кэшбэк','Персональный консультант','Подарок в день рождения'],'featured-tier'],
      ['Platinum','От 2000 р. в год',['Скидка 18% + кэшбэк','Приоритетная доставка 24ч','Индивидуальный рецептурный уход'],''],
    ];
    foreach ($tiers as $tier):
    ?>
    <div class="tier-card <?= $tier[3] ?>">
      <div class="tier-highlight"></div>
      <svg class="tier-gem" viewBox="0 0 48 48" fill="none">
        <polygon points="24,4 44,16 44,32 24,44 4,32 4,16" stroke="<?= $tier[3] ? 'var(--champagne)' : 'var(--gold)' ?>" stroke-width="1" fill="<?= $tier[3] ? 'rgba(201,160,106,0.15)' : 'rgba(168,130,62,0.08)' ?>"/>
        <polygon points="24,12 36,20 36,28 24,36 12,28 12,20" stroke="<?= $tier[3] ? 'var(--champagne)' : 'var(--gold)' ?>" stroke-width="0.5" fill="none"/>
      </svg>
      <p class="tier-name"><?= $tier[0] ?></p>
      <p class="tier-threshold"><?= $tier[1] ?></p>
      <ul class="tier-perks">
        <?php foreach ($tier[2] as $perk): ?>
        <li class="tier-perk"><?= e($perk) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;margin-top:2.5rem;" class="reveal">
    <button onclick="openAuthModal('register')" class="btn-primary" style="display:inline-flex;gap:.8rem;border:none;cursor:pointer;">
      Вступить в клуб бесплатно <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </button>
  </div>
</section>

<!-- BLOG -->
<section class="blog-section">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:0;">
    <div>
      <p class="section-label reveal">Журнал</p>
      <h2 class="section-title reveal reveal-delay-1" style="margin-bottom:0">Красота &amp; <em>советы</em></h2>
    </div>
    <a href="#" class="btn-primary reveal" style="display:inline-flex;gap:.8rem;margin-bottom:.5rem;">Все статьи <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
  </div>
  <div class="blog-grid">
    <?php $featured = array_shift($blogPosts); if ($featured): ?>
    <div class="blog-featured reveal">
      <div class="blog-featured-img">
        <div class="blog-featured-img-bg" style="width:100%;height:100%;background:linear-gradient(135deg,#E8C4C4 0%,#8B4356 60%,#3D1A22 100%);"></div>
        <div class="blog-featured-content">
          <span class="blog-cat"><?= e($featured['category']) ?></span>
          <h3 class="blog-title-lg"><?= e($featured['title']) ?></h3>
          <p class="blog-meta"><?= date('d M Y', strtotime($featured['published_at'])) ?> · <?= $featured['read_time'] ?> мин. чтения</p>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <div class="blog-list reveal reveal-delay-1">
      <?php
      $blogBgs = ['linear-gradient(135deg,#C9A06A,#3D1A22)','linear-gradient(135deg,#EAF3DE,#3D6B2E)','linear-gradient(135deg,#F7EDD8,#C07A8A)','linear-gradient(135deg,#3D1A22,#C07A8A)'];
      foreach ($blogPosts as $bi => $post):
      ?>
      <div class="blog-list-item">
        <div class="blog-list-img">
          <div class="blog-list-img-inner" style="background:<?= $blogBgs[$bi % 4] ?>;height:100%;"></div>
        </div>
        <div>
          <p class="blog-list-cat"><?= e($post['category']) ?></p>
          <p class="blog-list-title"><?= e($post['title']) ?></p>
          <p class="blog-list-meta"><?= date('d M', strtotime($post['published_at'])) ?> · <?= $post['read_time'] ?> мин.</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section">
  <div>
    <h2 class="newsletter-title">Получите скидку <em style="font-style:italic;">10%</em> на первый заказ</h2>
    <p class="newsletter-sub">Подпишитесь на нашу рассылку и получите промокод прямо сейчас. Только актуальные новости, никакого спама.</p>
  </div>
  <div>
    <div class="newsletter-form">
      <input type="email" class="newsletter-input" placeholder="Ваш email" id="newsletterEmail">
      <button class="newsletter-btn" id="newsletterBtn">Подписаться</button>
    </div>
    <p class="newsletter-note">Нажимая кнопку, вы соглашаетесь с политикой конфиденциальности. Отписаться можно в любой момент.</p>
  </div>
</section>
