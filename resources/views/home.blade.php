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
<!-- HERO 3D EDITORIAL SHOWCASE -->
<section class="hero-luxury">
  <div class="hero-ambient-orb hero-ambient-orb--gold" aria-hidden="true"></div>
  <div class="hero-ambient-orb hero-ambient-orb--rose" aria-hidden="true"></div>

  <div class="hero-luxury-grid">
    <div class="hero-luxury-content">
      <p class="hero-tag hero-stagger hero-stagger-1">
        Новая коллекция 2026
      </p>

      <h1 class="hero-title hero-stagger hero-stagger-2">
        Красота рождается <em>изнутри</em>
      </h1>

      <p class="hero-desc hero-stagger hero-stagger-3">
        Натуральная премиальная косметика, вдохновлённая чистой природой Беларуси. Без парабенов и силиконов — только сила экологичных компонентов для сияния вашей кожи.
      </p>

      <div class="hero-pills hero-stagger hero-stagger-4">
        <span class="hero-pill">100% натуральный состав</span>
        <span class="hero-pill">Минск · с 2013 года</span>
        <span class="hero-pill">KADIS Club 3%</span>
      </div>

      <div class="hero-cta hero-stagger hero-stagger-5">
        <a href="#products" class="btn-primary">
          Смотреть коллекцию
          <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="#story" class="btn-ghost">Наша история</a>
      </div>
    </div>

    <div class="hero-3d-column hero-stagger hero-stagger-3">
      <div class="scene3d-stage" id="hero3dStage" aria-label="Интерактивная 3D-модель флакона сыворотки KADIS">
        <div class="scene3d-fallback">
          <svg class="hero-visual-svg" viewBox="0 0 220 340" fill="none">
            <rect x="52" y="102" width="116" height="200" rx="22" fill="rgba(232,196,196,0.22)" stroke="#C9A06A" stroke-width="1.2"/>
            <rect x="82" y="64" width="56" height="38" rx="6" fill="rgba(201,160,106,0.7)"/>
            <rect x="96" y="28" width="28" height="36" rx="14" fill="#F7EDD8"/>
            <rect x="68" y="148" width="84" height="106" rx="4" fill="#FBF6EE"/>
            <text x="110" y="198" font-family="Cormorant Garamond, serif" font-size="18" fill="#1E0F12" text-anchor="middle" letter-spacing="3">KADIS</text>
            <text x="110" y="220" font-family="Jost, sans-serif" font-size="7" fill="#C9A06A" text-anchor="middle" letter-spacing="2">ELIXIR BOTANIQUE</text>
          </svg>
        </div>
      </div>

      <div class="hero-3d-controls">
        <span class="hero-3d-hint">
          <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.5;"><path d="M12 2a10 10 0 1 0 10 10"/><path d="M12 6v6l4 2"/></svg>
          360° интерактив · потяните флакон
        </span>
        <button type="button" id="hero3dMotionToggle" class="hero-3d-motion-btn">Пауза 3D</button>
      </div>
    </div>
  </div>

  <div class="hero-scroll">
    <div class="hero-scroll-line"></div>
    Листать
  </div>
</section>

<!-- LUXURY MARQUEE -->
<div class="marquee-wrap" aria-hidden="true">
  <div class="marquee-track">
    @for ($m = 0; $m < 2; $m++)
      <span class="marquee-item"><span class="marquee-dot"></span>Натуральная косметика премиум-класса</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Без парабенов и силиконов</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Бесплатная доставка от 100 р.</span>
      <span class="marquee-item"><span class="marquee-dot"></span>KADIS Club — 3% бонусами</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Оригинальная продукция</span>
      <span class="marquee-item"><span class="marquee-dot"></span>Самовывоз в Минске</span>
    @endfor
  </div>
</div>

<!-- TRUST BAR -->
<div class="trust-bar">
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><rect x="1" y="3" width="22" height="16" rx="2"/><path d="M1 9h22"/></svg>Оплата: карта, наличные, ЕРИП</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Доставка по всей Беларуси</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>Самовывоз в Минске</div>
  <div class="trust-item"><svg class="trust-icon" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>Оригинальная продукция</div>
</div>

@if ($categories->isNotEmpty())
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
      <a class="cat-card tilt-card reveal reveal-delay-{{ $i }} cat-{{ $i + 1 }}" data-tilt-max="5" href="{{ route('catalog') }}?category={{ $cat->slug }}">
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
@endif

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
      <div class="product-card tilt-card reveal{{ $idx > 0 ? ' reveal-delay-'.min($idx, 4) : '' }}" data-tilt-max="4" data-id="{{ $p->id }}" data-cat-slug="{{ $parentCatSlug }}">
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
    <div class="scene3d-stage story-3d-stage" id="story3dStage" aria-label="Интерактивная 3D-модель крема KADIS">
      <div class="scene3d-fallback">
        <div class="story-circle">
          <span class="story-num">12</span>
          <span class="story-num-label">лет на рынке</span>
        </div>
      </div>
    </div>
    <div class="story-badge-float reveal">
      <span class="story-num" data-count-to="12" data-count-suffix="">12</span>
      <span class="story-num-label">лет на рынке<br>Беларуси</span>
    </div>
  </div>
  <div class="story-content">
    <p class="section-label reveal">О бренде</p>
    <h2 class="section-title reveal reveal-delay-1">История <em>KADIS</em></h2>
    <p class="story-lead reveal reveal-delay-2">«Мы верим, что каждая женщина заслуживает лучшего ухода — без лишних компромиссов.»</p>
    <p class="story-text reveal reveal-delay-2">KADIS был основан в Минске в 2013 году командой косметологов и химиков, влюблённых в белорусскую природу. Мы черпаем вдохновение в чистоте белорусских лесов и лугов, создавая продукты, которые работают в гармонии с кожей.</p>
    <p class="story-text reveal reveal-delay-3">Вся продукция разрабатывается и производится в Беларуси. Мы гордимся тем, что входим в тройку ведущих натуральных косметических брендов страны.</p>
    <div class="story-stats reveal reveal-delay-2">
      <div class="stat-item"><p class="stat-num" data-count-to="50" data-count-suffix="+">50+</p><p class="stat-label">продуктов в линейке</p></div>
      <div class="stat-item"><p class="stat-num" data-count-to="38" data-count-suffix="K">38K</p><p class="stat-label">довольных клиентов</p></div>
      <div class="stat-item"><p class="stat-num" data-count-to="100" data-count-suffix="%">100%</p><p class="stat-label">натуральный состав</p></div>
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
      <div class="testimonial-card tilt-card reveal reveal-delay-{{ min($i, 4) }}" data-tilt-max="4">
        <div class="testimonial-quote">"</div>
        <div class="testimonial-stars">{{ str_repeat('★', $tStars) }}{{ str_repeat('☆', 5 - $tStars) }}</div>
        <p class="testimonial-text">{{ $t->text }}</p>
        <div class="testimonial-author">
          <div class="author-avatar">{{ mb_substr($t->author_name, 0, 1) }}</div>
          <div>
            <p class="author-name">{{ $t->author_name }}</p>
            <p class="author-city">{{ $t->author_city }}</p>
          </div>
        </div>
      </div>
    @endforeach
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
      <details class="faq-item reveal reveal-delay-{{ min($idx, 4) }}">
        <summary>
          <span>{{ $faq['q'] }}</span>
          <span class="faq-chevron" aria-hidden="true">▾</span>
        </summary>
        <div class="faq-answer">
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
