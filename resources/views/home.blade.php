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

<!-- FULL-BLEED STUDIO SPLIT BANNER CAROUSEL -->
<section class="hero-carousel-section" aria-label="Главные предложения">
    <div class="hero-carousel" id="heroCarousel">
        <div class="hero-carousel-track" id="heroCarouselTrack">
            <!-- Slide 1: New Collection -->
            <div class="hero-slide is-active">
                <div class="hero-slide-grid">
                    <div class="hero-slide-media">
                        <img src="{{ asset('image/banners/hero-skincare.jpg') }}" alt="Новая коллекция KADIS">
                    </div>
                    <div class="hero-slide-copy">
                        <h1 class="hero-banner-title">НОВАЯ КОЛЛЕКЦИЯ</h1>
                        <p class="hero-banner-subtitle">
                            <strong>КРАСОТА РОЖДАЕТСЯ ИЗНУТРИ</strong> — НАТУРАЛЬНЫЙ ПРЕМИАЛЬНЫЙ УХОД ДЛЯ СИЯНИЯ ВАШЕЙ КОЖИ
                        </p>
                        <a href="#products" class="hero-banner-btn">Купить</a>
                        <p class="hero-banner-note">Без парабенов и силиконов</p>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Bestsellers -->
            <div class="hero-slide">
                <div class="hero-slide-grid">
                    <div class="hero-slide-media">
                        <img src="{{ asset('image/banners/hero-bestsellers.jpg') }}" alt="Хиты продаж KADIS">
                    </div>
                    <div class="hero-slide-copy">
                        <h2 class="hero-banner-title">ХИТЫ ПРОДАЖ</h2>
                        <p class="hero-banner-subtitle">
                            <strong>MUST-HAVE</strong> СРЕДСТВА ДЛЯ ЕЖЕДНЕВНОГО УХОДА, ПРОВЕРЕННЫЕ ТЫСЯЧАМИ КЛИЕНТОВ
                        </p>
                        <a href="{{ route('catalog') }}?badge=Хит" class="hero-banner-btn">Купить</a>
                        <p class="hero-banner-note">Оригинальная продукция с доставкой по Беларуси</p>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Gift Certificates -->
            <div class="hero-slide">
                <div class="hero-slide-grid">
                    <div class="hero-slide-media">
                        <img src="{{ asset('image/banners/hero-gifts.jpg') }}" alt="Подарочные сертификаты KADIS">
                    </div>
                    <div class="hero-slide-copy">
                        <h2 class="hero-banner-title">СЕРТИФИКАТЫ</h2>
                        <p class="hero-banner-subtitle">
                            <strong>ИДЕАЛЬНЫЙ ПОДАРОК</strong> — СВОБОДА ВЫБОРА ПРОФЕССИОНАЛЬНОЙ КОСМЕТИКИ KADIS
                        </p>
                        <a href="{{ route('certificates') }}" class="hero-banner-btn">Выбрать</a>
                        <p class="hero-banner-note">Электронный PDF или карта от 50 до 300 р.</p>
                    </div>
                </div>
            </div>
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
        <button type="button" class="hero-carousel-dot active" data-slide="0" aria-label="Слайд 1"></button>
        <button type="button" class="hero-carousel-dot" data-slide="1" aria-label="Слайд 2"></button>
        <button type="button" class="hero-carousel-dot" data-slide="2" aria-label="Слайд 3"></button>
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

<!-- EDITORIAL CATEGORY TRIO -->
@if ($categories->isNotEmpty())
<section class="section" id="categories" style="padding-top: 2.5rem; padding-bottom: 1.5rem;">
    <div class="site-container">
        <div class="categories-grid">
            @php
                $catGradients = [
                    0 => 'linear-gradient(135deg, #3D3628 0%, #242018 100%)',
                    1 => 'linear-gradient(135deg, #5A4F3B 0%, #332D22 100%)',
                    2 => 'linear-gradient(135deg, #74664B 0%, #443B2B 100%)',
                ];
                $catFallbackPhotos = [
                    0 => 'image/catalog/nanesenie-syvorotki-na-lico.jpg',
                    1 => 'image/catalog/patchi-dlya-vek.jpg',
                    2 => 'image/catalog/uhod-za-volosami-koreiskaya-kosmetika.jpg',
                ];
                $catTags = ['Новинка сезона', 'Тело', 'Декор'];
            @endphp
            @foreach ($categories as $i => $cat)
                @php
                    $catPhoto = $cat->image ?: ($catFallbackPhotos[$i] ?? $catFallbackPhotos[0]);
                    $catTagText = !empty($cat->homepage_tag) ? $cat->homepage_tag : ($catTags[$i] ?? '');
                @endphp
                <a class="cat-card cat-{{ $i + 1 }}" href="{{ route('catalog') }}?category={{ $cat->slug }}">
                    <div class="cat-card-bg" style="background-image: url('{{ asset($catPhoto) }}'), {{ $catGradients[$i] ?? $catGradients[0] }};"></div>
                    <div class="cat-card-content">
                        @if ($catTagText)
                            <p class="cat-tag">{{ $catTagText }}</p>
                        @endif
                        <h3 class="cat-title">{{ $cat->name }}</h3>
                        <span class="cat-link">
                            Смотреть
                            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- BESTSELLERS PRODUCT SHELF -->
<section class="section products-section" id="products">
    <div class="site-container">
        <div class="products-header-bar">
            <div class="section-header-center" style="margin-bottom: 0;">
                <p class="section-label">Каталог</p>
                <h2 class="section-title">Бестселлеры</h2>
                <a href="{{ route('catalog') }}" class="section-sublink">Смотреть все товары</a>
            </div>

            <div class="products-filter">
                <button class="filter-btn active" data-category="">Все</button>
                <button class="filter-btn" data-category="uhod-za-licom,face">Лицо</button>
                <button class="filter-btn" data-category="uxld-za-telom,body">Тело</button>
                <button class="filter-btn" data-category="dlja-volos_,hair">Волосы</button>
            </div>
        </div>

        @php
            $getRootSlug = function ($cat) {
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

        <div class="products-grid" id="productsGrid">
            @foreach ($featuredProducts as $idx => $p)
                @php
                    $parentCatSlug = $p->category ? $getRootSlug($p->category) : '';
                @endphp
                @include('partials.product-card', ['p' => $p, 'catSlug' => $parentCatSlug])
            @endforeach
        </div>

        <div id="productsEmptyState" style="display:none; text-align:center; padding:3rem 1.5rem; background:var(--bg-subtle); border:1px solid var(--hairline); border-radius:6px; margin-top:1.5rem;">
            <p style="font-size:1.1rem; font-weight:500; color:var(--ink); margin-bottom:0.5rem;">В этой категории сейчас нет бестселлеров на витрине</p>
            <p style="font-size:0.84rem; color:var(--ink-muted); margin-bottom:1.25rem;">Посмотрите полный ассортимент категории в нашем каталоге.</p>
            <a href="{{ route('catalog') }}" class="btn-primary">Перейти в каталог →</a>
        </div>

        <div style="text-align:center; margin-top:3rem;">
            <a href="{{ route('catalog') }}" class="btn-secondary-outline">
                Весь каталог
                <svg viewBox="0 0 24 24" style="width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.6"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- EDITORIAL BRAND STORY -->
<section class="editorial-story" id="story">
    <div class="site-container">
        <p class="section-label">О бренде</p>
        <h2 class="editorial-story-heading">История KADIS</h2>

        <div class="editorial-story-grid">
            <div class="story-visual-panel">
                <img src="{{ asset('image/catalog/patchi-dlya-vek.jpg') }}" alt="История KADIS" class="story-visual-photo">
                <div class="story-emblem">
                    <span class="story-num">12</span>
                    <span class="story-num-label">лет на рынке</span>
                </div>
            </div>

            <div class="story-copy-panel">
                <p class="story-lead">«Мы верим, что каждая женщина заслуживает лучшего ухода — без лишних компромиссов.»</p>
                <p class="story-text">KADIS был основан в Минске в 2013 году командой косметологов и химиков, влюблённых в белорусскую природу. Мы черпаем вдохновение в чистоте белорусских лесов и лугов, создавая продукты, которые работают в гармонии с кожей.</p>
                <p class="story-text">Вся продукция разрабатывается и производится в Беларуси. Мы гордимся тем, что входим в тройку ведущих натуральных косметических брендов страны.</p>

                <div class="story-stats">
                    <div class="stat-item">
                        <p class="stat-num">50+</p>
                        <p class="stat-label">продуктов в линейке</p>
                    </div>
                    <div class="stat-item">
                        <p class="stat-num">38K</p>
                        <p class="stat-label">довольных клиентов</p>
                    </div>
                    <div class="stat-item">
                        <p class="stat-num">100%</p>
                        <p class="stat-label">натуральный состав</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
    <div class="site-container">
        <div class="section-header-center">
            <p class="section-label">Отзывы</p>
            <h2 class="section-title">Что говорят клиенты</h2>
        </div>

        <div class="testimonials-grid">
            @foreach ($testimonials as $i => $t)
                @php $tStars = max(0, min(5, (int) floor($t->rating))); @endphp
                <div class="testimonial-card">
                    <div>
                        <div class="testimonial-stars">{{ str_repeat('★', $tStars) }}{{ str_repeat('☆', 5 - $tStars) }}</div>
                        <p class="testimonial-text">{{ $t->text }}</p>
                    </div>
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

        <div style="text-align:center; margin-top:2.5rem;">
            <button onclick="openReviewModal()" class="btn-primary">
                Оставить отзыв
                <svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </button>
        </div>
    </div>
</section>

<!-- FAQ & LOYALTY SECTION -->
<section class="faq-section" id="loyalty">
    <div class="site-container">
        <div id="faq"></div>
        <div class="section-header-center">
            <p class="section-label">Вопросы и ответы</p>
            <h2 class="section-title">Часто задаваемые вопросы</h2>
        </div>
        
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

        <div class="faq-list">
            @foreach($faqs as $idx => $faq)
                <details class="faq-item">
                    <summary>
                        <span>{{ $faq['q'] }}</span>
                        <span class="faq-chevron">▼</span>
                    </summary>
                    <div class="faq-answer">
                        {{ $faq['a'] }}
                    </div>
                </details>
            @endforeach
        </div>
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
