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
  .faq-accordion-item {
    background: #fff;
    border: 0.5px solid rgba(168,130,62,0.15);
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.01);
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .faq-accordion-item.is-open {
    border-color: rgba(168,130,62,0.35);
    box-shadow: 0 8px 24px rgba(30,15,18,0.04);
  }
  .faq-accordion-trigger {
    width: 100%;
    background: transparent;
    border: none;
    padding: 1.2rem 1.5rem;
    font-family: var(--sans);
    font-weight: 500;
    font-size: 0.92rem;
    color: var(--burgundy);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    text-align: left;
    cursor: pointer;
    outline: none;
    user-select: none;
  }
  .faq-accordion-chevron {
    font-size: 0.65rem;
    color: var(--champagne);
    display: inline-block;
    flex-shrink: 0;
    transition: transform 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }
  .faq-accordion-item.is-open .faq-accordion-chevron {
    transform: rotate(180deg);
  }
  .faq-accordion-panel {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transition: grid-template-rows 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94), opacity 0.28s ease;
  }
  .faq-accordion-item.is-open .faq-accordion-panel {
    grid-template-rows: 1fr;
    opacity: 1;
  }
  .faq-accordion-inner {
    overflow: hidden;
  }
  .faq-accordion-body {
    margin: 0 1.5rem 1.2rem;
    padding-top: 0.85rem;
    font-size: 0.82rem;
    line-height: 1.6;
    color: var(--text-muted);
    border-top: 0.5px solid rgba(168,130,62,0.12);
  }

  /* ─── WHY US ANIMATED SECTION ───────────────────────────────────── */
  .why-us-section {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #1E0F12 0%, #2C141A 52%, #1E0F12 100%);
    padding: 5.5rem 4rem;
    color: var(--cream);
  }
  .why-us-glow {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    filter: blur(70px);
    opacity: 0.28;
    animation: whyGlowFloat 9s ease-in-out infinite alternate;
  }
  .why-us-glow--1 {
    width: 420px;
    height: 420px;
    top: -120px;
    left: -80px;
    background: radial-gradient(circle, rgba(201,160,106,0.55) 0%, rgba(201,160,106,0) 70%);
  }
  .why-us-glow--2 {
    width: 460px;
    height: 460px;
    bottom: -150px;
    right: -100px;
    background: radial-gradient(circle, rgba(192,122,138,0.45) 0%, rgba(192,122,138,0) 70%);
    animation-delay: -4.5s;
  }
  @keyframes whyGlowFloat {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(28px, -18px) scale(1.08); }
  }
  .why-us-inner {
    position: relative;
    z-index: 2;
    max-width: 1320px;
    margin: 0 auto;
  }
  .why-us-header {
    text-align: center;
    margin-bottom: 3.5rem;
  }
  .why-us-title {
    font-family: var(--serif);
    font-size: clamp(2.1rem, 3.8vw, 3.2rem);
    font-weight: 300;
    line-height: 1.12;
    color: var(--cream);
    margin-bottom: 0.9rem;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .why-us-title em {
    font-style: italic;
    color: var(--champagne);
  }
  .why-us-subtitle {
    font-family: var(--sans);
    font-size: 0.9rem;
    line-height: 1.7;
    color: rgba(247,237,216,0.68);
    max-width: 560px;
    margin: 0 auto;
    opacity: 0;
    transform: translateY(16px);
    transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.12s, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.12s;
  }
  .why-us-section.is-visible .why-us-title,
  .why-us-section.is-visible .why-us-subtitle {
    opacity: 1;
    transform: translateY(0);
  }
  .why-us-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
  }
  .why-us-card {
    position: relative;
    background: rgba(255, 255, 255, 0.035);
    border: 0.5px solid rgba(201,160,106,0.22);
    border-radius: 10px;
    padding: 2.2rem 1.75rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    opacity: 0;
    transform: translateY(32px) scale(0.97);
    transition:
      opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
      transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
      border-color 0.3s ease,
      background 0.3s ease,
      box-shadow 0.35s ease;
    transition-delay: calc(var(--card-idx, 0) * 110ms);
  }
  .why-us-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 12%;
    right: 12%;
    height: 1.5px;
    background: linear-gradient(90deg, transparent, var(--champagne), transparent);
    transform: scaleX(0);
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .why-us-section.is-visible .why-us-card {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
  .why-us-section.is-visible .why-us-card:hover {
    transition-delay: 0ms;
    transform: translateY(-7px) scale(1.01);
    background: rgba(255, 255, 255, 0.065);
    border-color: rgba(201,160,106,0.55);
    box-shadow: 0 20px 42px rgba(0, 0, 0, 0.32), 0 0 24px rgba(201,160,106,0.08);
  }
  .why-us-card:hover::before {
    transform: scaleX(1);
  }
  .why-us-card-top {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.6rem;
  }
  .why-us-icon-wrap {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 0.5px solid rgba(201,160,106,0.4);
    background: rgba(201,160,106,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--champagne);
    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), background 0.3s ease, border-color 0.3s ease;
  }
  .why-us-card:hover .why-us-icon-wrap {
    transform: scale(1.1) rotate(-6deg);
    background: rgba(201,160,106,0.18);
    border-color: var(--champagne);
  }
  .why-us-icon-wrap svg {
    width: 22px;
    height: 22px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.5;
    stroke-linecap: round;
    stroke-linejoin: round;
  }
  .why-us-metric {
    font-family: var(--serif);
    font-size: 2rem;
    font-weight: 300;
    line-height: 1;
    color: var(--champagne);
    letter-spacing: 0.02em;
  }
  .why-us-card-title {
    font-family: var(--serif);
    font-size: 1.32rem;
    font-weight: 400;
    line-height: 1.25;
    color: var(--cream);
    margin-bottom: 0.7rem;
  }
  .why-us-card-text {
    font-family: var(--sans);
    font-size: 0.82rem;
    line-height: 1.65;
    color: rgba(247,237,216,0.68);
  }

  @media (max-width: 1024px) {
    .why-us-section { padding: 4.5rem 2rem; }
    .why-us-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 640px) {
    .why-us-section { padding: 3.5rem 1.25rem; }
    .why-us-grid { grid-template-columns: 1fr; gap: 1rem; }
    .why-us-card { padding: 1.75rem 1.4rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .why-us-glow { animation: none; }
    .why-us-title, .why-us-subtitle, .why-us-card {
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
  }
</style>

<!-- FULL-BLEED STUDIO SPLIT BANNER CAROUSEL -->
<section class="hero-carousel-section" aria-label="Главные предложения">
    <div class="hero-carousel" id="heroCarousel">
        <div class="hero-carousel-track" id="heroCarouselTrack">
            @foreach ($heroBanners as $bIdx => $banner)
            @php
                $bannerImg = str_starts_with($banner->image, '/') || str_starts_with($banner->image, 'http')
                    ? $banner->image
                    : asset($banner->image);
            @endphp
            <div class="hero-slide {{ $bIdx === 0 ? 'is-active' : '' }}">
                <div class="hero-slide-grid">
                    <div class="hero-slide-media">
                        <img src="{{ $bannerImg }}" alt="{{ $banner->title }}">
                    </div>
                    <div class="hero-slide-copy">
                        @if ($bIdx === 0)
                            <h1 class="hero-banner-title">{{ $banner->title }}</h1>
                        @else
                            <h2 class="hero-banner-title">{{ $banner->title }}</h2>
                        @endif
                        @if ($banner->subtitle)
                            <p class="hero-banner-subtitle">{{ $banner->subtitle }}</p>
                        @endif
                        <a href="{{ $banner->button_url }}" class="hero-banner-btn">{{ $banner->button_text }}</a>
                        @if ($banner->note)
                            <p class="hero-banner-note">{{ $banner->note }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Circular Hover Arrows -->
        <button type="button" class="hero-carousel-arrow prev" id="heroPrevBtn" aria-label="Предыдущий баннер">
            <svg viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="hero-carousel-arrow next" id="heroNextBtn" aria-label="Следующий баннер">
            <svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
        </button>
    </div>

    <!-- Centered Pagination Dots -->
    <div class="hero-carousel-dots" id="heroCarouselDots" role="tablist" aria-label="Слайды баннера">
        @foreach ($heroBanners as $bIdx => $banner)
            <button type="button" class="hero-carousel-dot {{ $bIdx === 0 ? 'active' : '' }}" data-slide="{{ $bIdx }}" aria-label="Слайд {{ $bIdx + 1 }}"></button>
        @endforeach
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('heroCarousel');
    const track = document.getElementById('heroCarouselTrack');
    const slides = track ? Array.from(track.querySelectorAll('.hero-slide')) : [];
    const dots = Array.from(document.querySelectorAll('#heroCarouselDots .hero-carousel-dot'));
    const prevBtn = document.getElementById('heroPrevBtn');
    const nextBtn = document.getElementById('heroNextBtn');
    if (!track || slides.length === 0) return;

    let current = 0;
    let timer = null;
    let touchStartX = 0;

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${current * 100}%)`;
        slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    function startAuto() {
        stopAuto();
        timer = setInterval(() => goTo(current + 1), 6000);
    }

    function stopAuto() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
    nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });
    dots.forEach((dot, idx) => dot.addEventListener('click', () => { goTo(idx); startAuto(); }));

    carousel?.addEventListener('mouseenter', stopAuto);
    carousel?.addEventListener('mouseleave', startAuto);

    carousel?.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
        stopAuto();
    }, { passive: true });
    carousel?.addEventListener('touchend', (e) => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 45) goTo(diff > 0 ? current + 1 : current - 1);
        startAuto();
    }, { passive: true });

    startAuto();
});
</script>

<!-- CATEGORIES -->
<section class="section" id="categories" style="padding-top: 2.5rem;">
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
      <button class="filter-btn" data-category="uhod-za-licom,face">Лицо</button>
      <button class="filter-btn" data-category="uxld-za-telom,body">Тело</button>
      <button class="filter-btn" data-category="dlja-volos_,hair">Волосы</button>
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

<!-- WHY US -->
<section class="why-us-section" id="why-us" aria-label="Почему выбирают нас">
  <div class="why-us-glow why-us-glow--1" aria-hidden="true"></div>
  <div class="why-us-glow why-us-glow--2" aria-hidden="true"></div>

  <div class="why-us-inner">
    <div class="why-us-header">
      <h2 class="why-us-title">Почему <em>мы</em></h2>
      <p class="why-us-subtitle">Профессиональный подход к красоте, проверенные оригинальные составы и заботливый сервис в каждом заказе</p>
    </div>

    <div class="why-us-grid">
      <div class="why-us-card" style="--card-idx: 0;">
        <div class="why-us-card-top">
          <div class="why-us-icon-wrap">
            <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
          </div>
          <span class="why-us-metric" data-count-to="100" data-count-suffix="%">100%</span>
        </div>
        <h3 class="why-us-card-title">Оригинальная продукция</h3>
        <p class="why-us-card-text">Работаем только с официальными дистрибьюторами. Вся косметика сертифицирована и хранится с соблюдением температурного режима.</p>
      </div>

      <div class="why-us-card" style="--card-idx: 1;">
        <div class="why-us-card-top">
          <div class="why-us-icon-wrap">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          </div>
          <span class="why-us-metric" data-count-to="12" data-count-suffix="+">12+</span>
        </div>
        <h3 class="why-us-card-title">Более 12 лет опыта</h3>
        <p class="why-us-card-text">С 2013 года помогаем подбирать эффективный уход для лица, волос и тела, опираясь на составы и реальные результаты.</p>
      </div>

      <div class="why-us-card" style="--card-idx: 2;">
        <div class="why-us-card-top">
          <div class="why-us-icon-wrap">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          </div>
          <span class="why-us-metric" data-count-to="24" data-count-suffix="ч">24ч</span>
        </div>
        <h3 class="why-us-card-title">Быстрая доставка</h3>
        <p class="why-us-card-text">Курьерская доставка по Минску, бесплатный самовывоз на ул. Лобанка, 81, а также быстрая отправка по всей Беларуси.</p>
      </div>

      <div class="why-us-card" style="--card-idx: 3;">
        <div class="why-us-card-top">
          <div class="why-us-icon-wrap">
            <svg viewBox="0 0 24 24"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
          </div>
          <span class="why-us-metric" data-count-to="3" data-count-suffix="%">3%</span>
        </div>
        <h3 class="why-us-card-title">Клуб лояльности</h3>
        <p class="why-us-card-text">Начисляем 3% бонусами KADIS CLUB с каждого заказа — оплачивайте накопленными баллами до 50% следующих покупок.</p>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const section = document.getElementById('why-us');
  if (!section) return;

  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let animated = false;

  function animateCounters() {
    if (animated) return;
    animated = true;
    section.classList.add('is-visible');

    if (prefersReduced) return;

    section.querySelectorAll('[data-count-to]').forEach((el) => {
      const target = parseInt(el.getAttribute('data-count-to'), 10);
      const suffix = el.getAttribute('data-count-suffix') || '';
      if (isNaN(target)) return;

      const duration = 900;
      const startTime = performance.now();

      function tick(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const val = Math.round(eased * target);
        el.textContent = val + suffix;
        if (progress < 1) {
          requestAnimationFrame(tick);
        } else {
          el.textContent = target + suffix;
        }
      }

      requestAnimationFrame(tick);
    });
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCounters();
          observer.disconnect();
        }
      });
    }, { threshold: 0.18 });
    observer.observe(section);
  } else {
    animateCounters();
  }
});
</script>


<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <p class="section-label reveal" style="justify-content:center;">Отзывы</p>
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Что говорят <em>клиенты</em></h2>
  @php
    $showcaseTestimonials = [
        [
            'author_name' => 'Алина',
            'author_city' => 'Минск',
            'rating' => 5,
            'text' => 'Заказываю в KADIS уже больше года — всегда приходит 100% оригинал с хорошими сроками годности. Очень понравилась сыворотка с витамином U, кожа буквально преобразилась за две недели!',
        ],
        [
            'author_name' => 'Вероника',
            'author_city' => 'Гродно',
            'rating' => 5,
            'text' => 'Потрясающий сервис! Помогли подобрать уход для чувствительной кожи, аккуратно упаковали посылку и отправили Европочтой в тот же день. Приятно, что ещё и бонусы начисляются сразу.',
        ],
        [
            'author_name' => 'Дарья',
            'author_city' => 'Брест',
            'rating' => 5,
            'text' => 'Брала уход для волос и подарочный сертификат подруге — всё оформлено очень красиво и со вкусом. Доставка быстрая, цены честные, обязательно вернусь за новыми средствами.',
        ],
    ];
  @endphp
  <div class="testimonials-grid">
    @foreach ($showcaseTestimonials as $i => $t)
      @php $tStars = (int)floor($t['rating']); @endphp
      <div class="testimonial-card reveal reveal-delay-{{ $i }}">
        <div class="testimonial-quote">"</div>
        <div class="testimonial-stars">{{ str_repeat('★', $tStars) }}{{ str_repeat('☆', 5 - $tStars) }}</div>
        <p class="testimonial-text">{{ $t['text'] }}</p>
        <div class="testimonial-author">
          <div class="author-avatar">{{ mb_substr($t['author_name'], 0, 1) }}</div>
          <div>
            <p class="author-name">{{ $t['author_name'] }}</p>
            <p class="author-city">{{ $t['author_city'] }}</p>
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
  <h2 class="section-title reveal reveal-delay-1 section-title-centered">Часто задаваемые <em>вопросы</em></h2>
  
  <div style="max-width: 800px; margin: 3rem auto 0; display: flex; flex-direction: column; gap: 1.2rem; text-align: left; font-family: var(--sans);">
    @php
      $faqs = [
          [
              'q' => 'Как начисляются бонусные баллы KADIS CLUB?',
              'a' => 'Бонусные баллы начисляются за каждую покупку, совершенную через сайт Kadis.by зарегистрированными и авторизованными пользователями. Сумма начисления составляет 3% от общей стоимости товаров в заказе и зачисляется автоматически сразу после оформления заказа.'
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
              'a' => 'Да, на нашем сайте в разделе «Сертификаты» вы можете заказать физические пластиковые подарочные карты в фирменном конверте номиналом 50, 100, 150, 200 и 300 рублей.'
          ],
      ];
    @endphp

    @foreach($faqs as $idx => $faq)
      <div class="faq-accordion-item reveal reveal-delay-{{ $idx }}">
        <button type="button" class="faq-accordion-trigger" aria-expanded="false" onclick="toggleFaqItem(this)">
          <span>{{ $faq['q'] }}</span>
          <span class="faq-accordion-chevron" aria-hidden="true">▼</span>
        </button>
        <div class="faq-accordion-panel">
          <div class="faq-accordion-inner">
            <div class="faq-accordion-body">
              {{ $faq['a'] }}
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

<script>
function toggleFaqItem(btn) {
  const item = btn.closest('.faq-accordion-item');
  if (!item) return;
  const isOpen = item.classList.toggle('is-open');
  btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
}
</script>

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
  "logo": "{{ asset('image/catalog/Logo/logo_cycle_1.png') }}",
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
