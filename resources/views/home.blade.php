@extends('layouts.app')

@section('title', 'KADIS — Премиальная косметика')
@section('meta_description', 'Интернет-магазин KADIS предлагает премиальную натуральную косметику в Беларуси. Большой выбор уходовых средств для лица, волос и тела. Быстрая доставка по всей стране.')

@section('content')
<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "CosmeticsStore",
  "name": "KADIS",
  "alternateName": "Интернет-магазин косметики KADIS",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('image/catalog/Logo/logo_cycle_1.png') }}",
  "description": "Интернет-магазин натуральной премиальной корейской и европейской косметики в Беларуси.",
  "telephone": "+375296434494",
  "email": "kadiscosmetics@gmail.com",
  "address": {
    "{{ '@' }}type": "PostalAddress",
    "streetAddress": "ул. Лобанка, 81",
    "addressLocality": "Минск",
    "postalCode": "220019",
    "addressCountry": "BY"
  },
  "openingHoursSpecification": [
    {
      "{{ '@' }}type": "OpeningHoursSpecification",
      "dayOfWeek": [
        "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"
      ],
      "opens": "09:00",
      "closes": "23:00"
    }
  ],
  "priceRange": "$$"
}
</script>
<style>
  /* Disable scroll reveal animations on the home page as requested */
  .reveal {
    opacity: 1 !important;
    transform: none !important;
    transition: none !important;
  }
  details summary::-webkit-details-marker {
    display: none;
  }
  details[open] summary span:last-child {
    transform: rotate(180deg);
  }
</style>

<!-- HERO -->
<section class="hero-centered" style="min-height: 75vh; background: linear-gradient(180deg, #1E0F12 0%, #2D161B 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 8rem 2rem 3.5rem; position: relative; overflow: hidden;">
  <!-- Background glowing gradient spots -->
  <div style="position: absolute; top: -10%; left: -10%; width: 350px; height: 350px; border-radius: 50%; background: rgba(201,160,106,0.05); filter: blur(40px);"></div>
  <div style="position: absolute; bottom: -10%; right: -10%; width: 350px; height: 350px; border-radius: 50%; background: rgba(232,196,196,0.05); filter: blur(40px);"></div>
  <!-- Ambient golden glow behind text -->
  <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 600px; height: 600px; border-radius: 50%; background: radial-gradient(circle, rgba(201,160,106,0.12) 0%, rgba(201,160,106,0) 70%); filter: blur(50px); pointer-events: none; z-index: 1;"></div>

  <div style="max-width: 800px; position: relative; z-index: 2;">
    <p class="hero-tag" style="justify-content: center; margin-bottom: 1.5rem; color: var(--champagne); font-size: 0.68rem; letter-spacing: 0.3em; text-transform: uppercase; display: flex; align-items: center; gap: 1rem;">
      <span style="display: inline-block; width: 30px; height: 0.5px; background: var(--champagne);"></span>
      Новая коллекция 2025
      <span style="display: inline-block; width: 30px; height: 0.5px; background: var(--champagne);"></span>
    </p>
    
    <h1 class="hero-title" style="font-family: var(--serif); font-size: clamp(2.5rem, 5.5vw, 4.8rem); font-weight: 300; line-height: 1.1; color: var(--cream); margin-bottom: 2rem;">
      Красота рождается <em style="font-style: italic; color: var(--blush);">изнутри</em>
    </h1>
    
    <p class="hero-desc" style="font-size: 0.9rem; line-height: 1.8; letter-spacing: 0.03em; color: rgba(247,237,216,0.7); max-width: 520px; margin: 0 auto 3rem;">
      Натуральная премиальная косметика, вдохновлённая чистой природой Беларуси. Без парабенов и силиконов — только сила экологичных компонентов для сияния вашей кожи.
    </p>
    
    <div class="hero-cta" style="display: flex; align-items: center; justify-content: center; gap: 2rem;">
      <a href="#products" class="btn-primary">Смотреть коллекцию <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.5;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
      <a href="#story" class="btn-ghost">Наша история</a>
    </div>
  </div>

  <div class="hero-scroll" style="position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; align-items: center; gap: 0.5rem; font-size: 0.6rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--champagne);">
    <div class="hero-scroll-line" style="width: 0.5px; height: 40px; background: var(--champagne); animation: scrollLine 2s ease-in-out infinite;"></div>
    Листать
  </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><rect x="1" y="3" width="22" height="16" rx="2"/><path d="M1 9h22"/></svg>Оплата: карта, наличные, ЕРИП</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Доставка по всей Беларуси</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>Самовывоз в Минске</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>Оригинальная продукция</div>
</div>

<!-- CATEGORIES -->
<section class="section" id="categories" style="padding-top: 2rem;">
  <p class="section-label reveal">Ассортимент</p>
  <h2 class="section-title reveal reveal-delay-1">Найдите <em>свой</em><br>уход</h2>
  <div class="categories-grid">
    @php
      $catGradients = [
          0 => 'linear-gradient(135deg,#5C2D3B 0%,#3D1A22 100%)',
          1 => 'linear-gradient(135deg,#8B4356 0%,#5C2D3B 100%)',
          2 => 'linear-gradient(135deg,#C07A8A 0%,#8B4356 100%)',
      ];
      $catIcons = ['✦','◈','◇'];
      $catTags  = ['Новинка сезона','Тело','Декор'];
    @endphp
    @foreach ($categories as $i => $cat)
      <a class="cat-card cat-{{ $i + 1 }}" href="{{ route('catalog') }}?category={{ $cat->slug }}">
        <div class="cat-card-bg" style="background: {{ $catGradients[$i] ?? $catGradients[0] }}; {{ $cat->image ? 'background-image: url(' . asset($cat->image) . '), ' . ($catGradients[$i] ?? $catGradients[0]) . '; background-size: cover; background-position: center;' : '' }}"></div>
        <div class="cat-icon-float">{{ $catIcons[$i] ?? '✦' }}</div>
        <div class="cat-card-content">
          <p class="cat-tag">{{ $cat->homepage_tag ?: ($catTags[$i] ?? '') }}</p>
          <h3 class="cat-title">{{ $cat->name }}</h3>
          <span class="cat-link">Смотреть <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></span>
        </div>
      </a>
    @endforeach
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
      <button class="filter-btn" data-category="uhod-za-licom">Лицо</button>
      <button class="filter-btn" data-category="uxld-za-telom">Тело</button>
      <button class="filter-btn" data-category="dlja-volos_">Волосы</button>
    </div>
  </div>
  <div class="products-grid" id="productsGrid">
    @php
      $prodColors = ['#E8C4C4','#D4AFA8','#F7EDD8','#3D1A22'];
      // Helper function to resolve absolute root category slug recursively
      $getRootSlug = function($cat) {
          if (!$cat) return '';
          $curr = $cat;
          while ($curr->parent_id !== null) {
              $parent = $curr->parent;
              if (!$parent) break;
              $curr = $parent;
          }
          return $curr->slug;
      };
    @endphp
    @foreach ($featuredProducts as $idx => $p)
      @php
        $bg = $prodColors[$idx % 4];
        $starsCount = (int)floor($p->rating);
        $parentCatSlug = $p->category ? $getRootSlug($p->category) : '';
      @endphp
      <div class="product-card reveal{{ $idx > 0 ? ' reveal-delay-'.$idx : '' }}" data-id="{{ $p->id }}" data-cat-slug="{{ $parentCatSlug }}">
        <div class="product-img" style="background: #ffffff; position: relative;">
          <button class="wishlist-toggle-btn" data-id="{{ $p->id }}" onclick="event.stopPropagation(); toggleWishlistItem({{ $p->id }}, this)" style="position:absolute; top:12px; right:12px; background:rgba(255,255,255,0.7); border:none; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--burgundy); transition:all 0.2s; z-index:5;">
              <svg viewBox="0 0 24 24" style="width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:2;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          </button>
          <a href="{{ route('product.show', $p->id) }}" class="product-img-inner" style="display:flex; align-items:center; justify-content:center; height:100%; width:100%; text-decoration:none; {{ $p->stock <= 0 ? 'opacity: 0.6; filter: grayscale(40%);' : '' }}">
            @if ($p->image)
              <img src="{{ $p->image }}" alt="{{ $p->name }}" onerror="this.style.display='none'" style="max-width: 80%; max-height: 80%; object-fit: contain;">
            @else
              <svg class="prod-visual" viewBox="0 0 160 220" fill="none">
                <rect x="40" y="30" width="80" height="160" rx="14" fill="{{ $bg }}" stroke="#C07A8A" stroke-width="0.8"/>
                <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
                <rect x="60" y="80" width="40" height="80" rx="3" fill="rgba(139,67,86,0.2)"/>
                <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="8" fill="#8B4356" text-anchor="middle" letter-spacing="1">{{ mb_strtoupper(explode(' ', $p->brand)[0]) }}</text>
              </svg>
            @endif
          </a>
          @if ($p->stock <= 0)
            <div class="product-badge" style="background: var(--rose-dark);">Нет в наличии</div>
          @elseif ($p->badge)
            <div class="product-badge">{{ $p->badge }}</div>
          @endif
          @if ($p->stock > 0)
            <div class="product-quick" onclick="event.stopPropagation(); addToCart({{ $p->id }}, null)">Добавить в корзину</div>
          @else
            <div class="product-quick" style="background: rgba(139,67,86,0.9); cursor: not-allowed;" onclick="event.stopPropagation()">Нет в наличии</div>
          @endif
        </div>
        <a href="{{ route('product.show', $p->id) }}" class="product-info" style="display:block; text-decoration:none; color:inherit;">
          <p class="product-brand">{{ $p->brand }}</p>
          <p class="product-name">{{ $p->name }}</p>
          <div class="product-footer">
            <div>
              <span class="product-price">{{ number_format($p->price, 2, ',', '') }} р.</span>
              @if ($p->price_old)
                <span class="product-price-old">{{ number_format($p->price_old, 2, ',', '') }} р.</span>
              @endif
            </div>
            <span class="product-stars">{{ str_repeat('★', $starsCount) }}{{ str_repeat('☆', 5 - $starsCount) }}</span>
          </div>
        </a>
      </div>
    @endforeach
  </div>
  <div id="productsEmptyState" style="display:none; text-align:center; padding:3rem 1.5rem; background:var(--ivory); border:0.5px solid rgba(168,130,62,0.2); border-radius:8px; margin-top:1rem;">
    <p style="font-family:var(--serif); font-size:1.35rem; color:var(--burgundy); margin-bottom:0.6rem;">В этой категории сейчас нет бестселлеров на витрине</p>
    <p style="font-size:0.82rem; color:var(--text-muted); margin-bottom:1.2rem;">Посмотрите полный ассортимент категории в нашем каталоге.</p>
    <a href="{{ route('catalog') }}" class="btn-primary" style="display:inline-flex;">Перейти в каталог →</a>
  </div>
  <div style="text-align:center;margin-top:3rem;">
    <a href="{{ route('catalog') }}" class="btn-primary" style="display:inline-flex;">Весь каталог <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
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


<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <p class="section-label reveal" style="justify-content:center;">Отзывы</p>
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Что говорят <em>клиенты</em></h2>
  <div class="testimonials-grid">
    @foreach ($testimonials as $i => $t)
      @php $tStars = (int)floor($t->rating); @endphp
      <div class="testimonial-card reveal reveal-delay-{{ $i }}">
        <div class="testimonial-quote">"</div>
        <div class="testimonial-stars">{{ str_repeat('★', $tStars) }}{{ str_repeat('☆', 5 - $tStars) }}</div>
        <p class="testimonial-text">{{ $t->text }}</p>
        <div class="testimonial-author">
          <div class="author-avatar">{{ mb_substr($t->author_name, 0, 1) }}</div>
          <div>
            <p class="author-name">{{ $t->author_name }}</p>
            <p class="author-city">{{ $t->author_city }}</p>
          </div>
        </a>
      </div>
    @endforeach
  </div>
  <div id="productsEmptyState" style="display:none; text-align:center; padding:3rem 1.5rem; background:var(--ivory); border:0.5px solid rgba(168,130,62,0.2); border-radius:8px; margin-top:1rem;">
    <p style="font-family:var(--serif); font-size:1.35rem; color:var(--burgundy); margin-bottom:0.6rem;">В этой категории сейчас нет бестселлеров на витрине</p>
    <p style="font-size:0.82rem; color:var(--text-muted); margin-bottom:1.2rem;">Посмотрите полный ассортимент категории в нашем каталоге.</p>
    <a href="{{ route('catalog') }}" class="btn-primary" style="display:inline-flex;">Перейти в каталог →</a>
  </div>
  <div style="text-align:center; margin-top:3rem;" class="reveal">
    <button onclick="openReviewModal()" class="btn-primary" style="display:inline-flex; gap:.8rem;">
      Оставить отзыв <svg viewBox="0 0 24 24" style="width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
    </button>
  </div>
</section>

<!-- FAQ & LOYALTY SECTION -->
<section class="section faq-section" id="loyalty" style="background: rgba(168,130,62,0.02); border-top: 0.5px solid rgba(168,130,62,0.15); border-bottom: 0.5px solid rgba(168,130,62,0.15); padding: 5rem 2rem;">
  <div id="faq"></div>
  <p class="section-label reveal" style="justify-content:center;">Вопросы и ответы</p>
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Часто задаваемые <em>вопросы</em></h2>
  
  <div style="max-width: 800px; margin: 3rem auto 0; display: flex; flex-direction: column; gap: 1.2rem; text-align: left; font-family: var(--sans);">
    @php
      $faqs = [
          [
              'q' => 'Как начисляются бонусные баллы KADIS CLUB?',
              'a' => 'Бонусные баллы начисляются за каждую покупку, совершенную через сайт Kadis.by зарегистрированными и авторизованными пользователями. Сумма начисления составляет 3% от общей стоимости товаров в заказе. Начисление происходит автоматически после перевода заказа администратором в статус «Доставлен».'
          ],
          [
              'q' => 'Как я могу потратить накопленные бонусы?',
              'a' => 'Накопленными бонусами вы можете оплатить до 50% стоимости любого заказа при его оформлении через корзину на нашем сайте. Для этого на странице оформления заказа достаточно переключить тумблер «Оплатить бонусами». 1 бонусный балл равен 1 белорусскому рублю.'
          ],
          [
              'q' => 'Какие условия доставки заказов по Минску и Беларуси?',
              'a' => 'Мы осуществляем курьерскую доставку по Минску (бесплатно при заказе от 100 рублей, иначе — 7 рублей), а также отправку Белпочтой (6 рублей) или Европочтой (5 рублей) по всей Беларуси (бесплатно при сумме заказа от 100 рублей). Также доступен бесплатный самовывоз в Минске по адресу ул. Лобанка, 81.'
          ],
          [
              'q' => 'Можно ли вернуть парфюмерно-косметические товары?',
              'a' => 'В соответствии с законодательством Республики Беларусь (Постановление Совета Министров РБ № 778), парфюмерно-косметические товары надлежащего качества не подлежат обмену и возврату. Возврат или замена возможны исключительно при обнаружении заводского брака или ошибочного вложения.'
          ],
          [
              'q' => 'Есть ли у вас в продаже подарочные сертификаты?',
              'a' => 'Да, на нашем сайте в разделе «Сертификаты» вы можете заказать электронные сертификаты (высылаются мгновенно в PDF формате на ваш e-mail) или физические пластиковые карты в фирменном подарочном конверте номиналом 50, 100, 150, 200 и 300 рублей.'
          ],
      ];
    @endphp

    @foreach($faqs as $idx => $faq)
      <details style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 1.2rem 1.5rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.01);" class="reveal reveal-delay-{{ $idx }}">
        <summary style="font-weight: 500; font-size: 0.92rem; color: var(--burgundy); display: flex; justify-content: space-between; align-items: center; list-style: none; outline: none; user-select: none;">
          <span>{{ $faq['q'] }}</span>
          <span style="font-size: 0.65rem; color: var(--champagne); transition: transform 0.2s; display: inline-block;">▼</span>
        </summary>
        <div style="margin-top: 1rem; font-size: 0.82rem; line-height: 1.6; color: var(--text-muted); border-top: 0.5px solid rgba(168,130,62,0.1); padding-top: 0.8rem; cursor: default;">
          {{ $faq['a'] }}
        </div>
      </details>
    @endforeach
  </div>
</section>

<!-- FAQ JSON-LD MICRODATA -->
<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "FAQPage",
  "mainEntity": [
    @foreach($faqs as $idx => $faq)
    {
      "{{ '@' }}type": "Question",
      "name": {!! json_encode($faq['q']) !!},
      "acceptedAnswer": {
        "{{ '@' }}type": "Answer",
        "text": {!! json_encode($faq['a']) !!}
      }
    }{{ $idx < count($faqs) - 1 ? ',' : '' }}
    @endforeach
  ]
}
</script>

<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "Organization",
  "name": "KADIS",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('image/logo.png') }}",
  "description": "Натуральная премиальная косметика из Беларуси. Без парабенов, без силиконов.",
  "address": {
    "{{ '@' }}type": "PostalAddress",
    "addressLocality": "Минск",
    "addressCountry": "BY"
  }
}
</script>

<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "WebSite",
  "name": "KADIS",
  "url": "{{ url('/') }}",
  "potentialAction": {
    "{{ '@' }}type": "SearchAction",
    "target": "{{ url('/catalog') }}?search={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
@endsection
