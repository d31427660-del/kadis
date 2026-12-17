@extends('layouts.app')

@section('title', 'KADIS — ' . $product->name)
@section('meta_description', strip_tags(mb_substr($product->description, 0, 160)))
@section('og_image', asset($product->image))
@section('og_type', 'product')

@section('content')
<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "Product",
  "name": {!! json_encode($product->name) !!},
  "image": [
    {!! json_encode(asset($product->image)) !!}
    @if(!empty($product->images) && is_array($product->images))
      @foreach($product->images as $extraImg)
        , {!! json_encode(asset($extraImg)) !!}
      @endforeach
    @endif
  ],
  "description": {!! json_encode(strip_tags($product->description)) !!},
  "sku": "{{ $product->sku ?? ('KDS-' . $product->id) }}",
  "brand": {
    "{{ '@' }}type": "Brand",
    "name": {!! json_encode($product->brand ?: 'KADIS') !!}
  },
  @if(($product->reviews_count ?? 0) > 0)
  "aggregateRating": {
    "{{ '@' }}type": "AggregateRating",
    "ratingValue": "{{ $product->rating ?? 5.0 }}",
    "reviewCount": "{{ $product->reviews_count }}"
  },
  @endif
  "offers": {
    "{{ '@' }}type": "Offer",
    "url": {!! json_encode(url()->current()) !!},
    "priceCurrency": "BYN",
    "price": "{{ number_format($product->price, 2, '.', '') }}",
    "priceValidUntil": "{{ date('Y-12-31') }}",
    "itemCondition": "https://schema.org/NewCondition",
    "availability": "{{ $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
    "seller": {
      "{{ '@' }}type": "Organization",
      "name": "KADIS"
    }
  }
}
</script>

<script type="application/ld+json">
{
  "{{ '@' }}context": "https://schema.org",
  "{{ '@' }}type": "BreadcrumbList",
  "itemListElement": [
    {
      "{{ '@' }}type": "ListItem",
      "position": 1,
      "name": "Главная",
      "item": "{{ route('home') }}"
    },
    @if ($product->category)
    {
      "{{ '@' }}type": "ListItem",
      "position": 2,
      "name": "{{ $product->category->name }}",
      "item": "{{ route('catalog') }}?category={{ $product->category->slug }}"
    },
    @endif
    {
      "{{ '@' }}type": "ListItem",
      "position": {{ $product->category ? 3 : 2 }},
      "name": "{{ $product->name }}",
      "item": "{{ url()->current() }}"
    }
  ]
}
</script>

<div class="page-shell">
    <div class="site-container">
        <!-- BREADCRUMBS -->
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('catalog') }}?category={{ $product->category->slug }}">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="current">{{ $product->name }}</span>
        </div>

        <!-- PRODUCT DETAIL GRID -->
        <div class="product-detail-grid">
            <!-- Left: 1:1 Studio Image Frame -->
            <div style="background: var(--bg-media); aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center; padding: 3rem; position: relative;">
                <div class="product-stickers" style="top: 14px; left: 14px;">
                    @if ($product->stock <= 0)
                        <span class="product-badge out-of-stock">Нет в наличии</span>
                    @else
                        @if ($product->price_old && (float)$product->price_old > (float)$product->price)
                            <span class="product-badge">SALE</span>
                        @endif
                        @if ($product->badge)
                            <span class="product-badge">{{ $product->badge }}</span>
                        @endif
                    @endif
                </div>

                @if ($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" onerror="this.style.display='none'" style="max-width: 88%; max-height: 88%; object-fit: contain; mix-blend-mode: multiply; transition: transform 0.35s ease;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
                @else
                    <svg viewBox="0 0 160 220" style="width: 210px; fill: none;">
                        <rect x="44" y="34" width="72" height="152" rx="6" fill="#E6E2D8" stroke="#251216" stroke-width="1.2"/>
                        <rect x="60" y="18" width="40" height="16" rx="2" fill="#251216"/>
                        <rect x="56" y="82" width="48" height="64" rx="2" fill="#FFFFFF" stroke="rgba(37,18,22,0.22)"/>
                        <text x="80" y="118" font-family="Montserrat,sans-serif" font-size="8" font-weight="500" fill="#141413" text-anchor="middle" letter-spacing="1.8">KADIS</text>
                    </svg>
                @endif
            </div>

            <!-- Right: Product Info -->
            <div style="text-align: left;">
                @if ($product->brand)
                    <a href="{{ route('catalog') }}?brand={{ urlencode($product->brand) }}" style="display:inline-block; font-size: 0.72rem; font-weight: 500; letter-spacing: 0.16em; text-transform: uppercase; color: var(--accent); text-decoration: none; margin-bottom: 0.6rem;">
                        {{ $product->brand }}
                    </a>
                @endif

                <h1 class="product-title-h1" style="font-size: clamp(1.5rem, 2.5vw, 2.05rem); font-weight: 500; line-height: 1.3; color: var(--ink); margin-bottom: 1rem;">
                    {{ $product->name }}
                </h1>

                <!-- Rating and SKU -->
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 1.25rem; margin-bottom: 1.65rem; font-size: 0.8rem;">
                    <div style="display: flex; align-items: center; gap: 0.4rem;">
                        <span style="color: var(--accent); font-size: 0.95rem; letter-spacing: 1px;">
                            {{ str_repeat('★', (int)floor($product->rating)) }}{{ str_repeat('☆', max(0, 5 - (int)floor($product->rating))) }}
                        </span>
                        <span style="color: var(--ink-muted);">({{ $product->reviews_count }} {{ trans_choice('отзыв|отзыва|отзывов', $product->reviews_count, [], 'ru') }})</span>
                    </div>
                    @if ($product->sku)
                        <div style="color: var(--ink-muted);">Артикул: <span style="font-weight: 500; color: var(--ink);">{{ $product->sku }}</span></div>
                    @endif
                </div>

                <!-- Price Block -->
                <div style="margin-bottom: 1.75rem; display: flex; align-items: baseline; gap: 1rem;">
                    <span style="font-size: 1.95rem; font-weight: 500; color: var(--ink);">
                        {{ number_format($product->price, 2, ',', ' ') }} р.
                    </span>
                    @if ($product->price_old)
                        <span style="font-size: 1.15rem; text-decoration: line-through; text-decoration-thickness: 1.5px; color: var(--ink-faint);">
                            {{ number_format($product->price_old, 2, ',', ' ') }} р.
                        </span>
                    @endif
                </div>

                <!-- Spec grid -->
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; border-top: 1px solid var(--hairline); border-bottom: 1px solid var(--hairline); padding: 1.15rem 0; margin-bottom: 2rem; font-size: 0.8rem; color: var(--ink-muted);">
                    <div>Объем: <span style="font-weight: 500; color: var(--ink);">{{ $product->volume_ml ? $product->volume_ml . ' мл' : '—' }}</span></div>
                    <div>Вес: <span style="font-weight: 500; color: var(--ink);">{{ $product->weight_g ? $product->weight_g . ' г' : '—' }}</span></div>
                    <div>Наличие:
                        <span style="font-weight: 500; color: {{ $product->stock > 0 ? 'var(--success)' : 'var(--danger)' }};">
                            {{ $product->stock > 0 ? 'В наличии (' . $product->stock . ' шт)' : 'Нет в наличии' }}
                        </span>
                    </div>
                    <div>Категория: <span style="font-weight: 500; color: var(--ink);">{{ $product->category ? $product->category->name : '—' }}</span></div>
                </div>

                <!-- Add to Cart / Actions -->
                <div class="product-actions-bar" style="display: flex; gap: 0.85rem; align-items: center; margin-bottom: 2.25rem; flex-wrap: wrap;">
                    @if ($product->stock > 0)
                        <div style="display: flex; align-items: center; border: 1px solid var(--hairline-strong); height: 48px; border-radius: 4px; overflow: hidden; background: #FFFFFF; width: 122px; justify-content: space-between;">
                            <button type="button" onclick="changeProductPageQty(-1, {{ $product->stock }})" style="width: 38px; height: 100%; border: none; background: none; cursor: pointer; color: var(--ink); font-size: 1.1rem;">−</button>
                            <input type="text" id="prodPageQty" value="1" readonly style="width: 44px; text-align: center; border: none; font-family: var(--sans); font-size: 0.88rem; font-weight: 500; color: var(--ink); background: none; outline: none;">
                            <button type="button" onclick="changeProductPageQty(1, {{ $product->stock }})" style="width: 38px; height: 100%; border: none; background: none; cursor: pointer; color: var(--ink); font-size: 1.1rem;">+</button>
                        </div>
                        <button onclick="addToCartPage({{ $product->id }})" class="btn-primary" style="flex: 1; min-width: 210px; height: 48px;">
                            Добавить в корзину
                        </button>
                    @else
                        <button class="btn-primary" disabled style="flex: 1; height: 48px; opacity: 0.5; cursor: not-allowed; background: #76736D; border-color: #76736D;">
                            Нет в наличии
                        </button>
                    @endif

                    <button class="wishlist-toggle-btn" data-id="{{ $product->id }}" onclick="toggleWishlistItem({{ $product->id }}, this)" aria-label="В избранное" style="border: 1px solid var(--hairline-strong); width: 48px; height: 48px; border-radius: 4px; display: flex; align-items: center; justify-content: center; background: #FFFFFF; cursor: pointer; transition: border-color 0.2s;">
                        <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </div>

                <!-- Delivery mini-info -->
                <div style="background: var(--bg-subtle); border: 1px solid var(--hairline); border-radius: 6px; padding: 1.15rem 1.35rem; font-size: 0.78rem; color: var(--ink-soft); line-height: 1.65;">
                    <div><strong>Доставка по Минску и Беларуси:</strong> бесплатно при заказе от 100 р.</div>
                    <div><strong>Самовывоз:</strong> г. Минск, ул. Лобанка, 81 — бесплатно.</div>
                </div>
            </div>
        </div>

        <!-- TABS CONTAINER -->
        <div class="product-tabs-container" style="margin-top: 4.5rem; text-align: left;">
            <div class="product-tabs-bar" style="display: flex; gap: 2.5rem; border-bottom: 1px solid var(--hairline); margin-bottom: 2rem; overflow-x: auto;">
                <button class="prod-tab active" data-target="desc">Описание</button>
                <button class="prod-tab" data-target="ingredients">Состав</button>
                <button class="prod-tab" data-target="reviews">Отзывы ({{ $product->reviews_count }})</button>
            </div>

            <!-- Tab Content: Description -->
            <div class="prod-tab-content active" id="tab-desc" style="font-size: 0.9rem; line-height: 1.8; color: var(--ink-soft); max-width: 820px;">
                {!! $product->description ? nl2br(e(str_replace('&nbsp;', ' ', html_entity_decode($product->description, ENT_QUOTES | ENT_HTML5, 'UTF-8')))) : 'Описание этого товара временно отсутствует.' !!}
            </div>

            <!-- Tab Content: Ingredients -->
            <div class="prod-tab-content" id="tab-ingredients" style="display: none; font-size: 0.85rem; line-height: 1.75; color: var(--ink-muted); max-width: 820px;">
                {!! $product->ingredients ? nl2br(e(str_replace('&nbsp;', ' ', html_entity_decode($product->ingredients, ENT_QUOTES | ENT_HTML5, 'UTF-8')))) : 'Состав этого продукта не указан производителем.' !!}
            </div>

            <!-- Tab Content: Reviews -->
            <div class="prod-tab-content" id="tab-reviews" style="display: none; max-width: 820px;">
                <!-- Review Form -->
                <div style="background: var(--bg-subtle); padding: 2rem; border-radius: 6px; border: 1px solid var(--hairline); margin-bottom: 2.5rem;">
                    <h3 style="font-size: 1.1rem; font-weight: 500; color: var(--ink); margin-bottom: 1.35rem;">Оставить отзыв о товаре</h3>
                    <form onsubmit="handleProductPageReviewSubmit(event)">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="review-form-inputs" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.15rem; margin-bottom: 1.15rem;">
                            <div>
                                <label class="auth-form-label">Ваше имя *</label>
                                <input type="text" name="author_name" class="auth-form-control" style="background: #FFFFFF;" required>
                            </div>
                            <div>
                                <label class="auth-form-label">Ваш город</label>
                                <input type="text" name="author_city" class="auth-form-control" style="background: #FFFFFF;">
                            </div>
                        </div>

                        <div style="margin-bottom: 1.15rem;">
                            <label class="auth-form-label">Ваша оценка *</label>
                            <div class="star-rating-selector" style="display:flex; gap:0.4rem; font-size:1.45rem; color:#D5D2CA; cursor:pointer;">
                                <span onclick="setPageReviewRating(1)" data-val="1">★</span>
                                <span onclick="setPageReviewRating(2)" data-val="2">★</span>
                                <span onclick="setPageReviewRating(3)" data-val="3">★</span>
                                <span onclick="setPageReviewRating(4)" data-val="4">★</span>
                                <span onclick="setPageReviewRating(5)" data-val="5" class="active" style="color: var(--accent);">★</span>
                            </div>
                            <input type="hidden" name="rating" id="pageReviewRatingInput" value="5">
                        </div>

                        <div style="margin-bottom: 1.35rem;">
                            <label class="auth-form-label">Текст отзыва *</label>
                            <textarea name="text" class="auth-form-control" rows="4" required style="background: #FFFFFF; resize: vertical;" placeholder="Поделитесь вашим мнением об этом товаре..."></textarea>
                        </div>

                        <div id="page-review-error" style="color: var(--danger); font-size: 0.78rem; display: none; margin-bottom: 1rem;"></div>

                        <button type="submit" class="btn-primary">Отправить отзыв</button>
                    </form>
                </div>

                <!-- Reviews List -->
                <div style="display: flex; flex-direction: column; gap: 1.4rem;">
                    @forelse ($product->reviews as $r)
                        <div style="border-bottom: 1px solid var(--hairline); padding-bottom: 1.4rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.45rem;">
                                <strong style="color: var(--ink); font-size: 0.84rem;">
                                    {{ $r->author_name }}
                                    @if($r->author_city)
                                        <span style="font-weight: 400; color: var(--ink-muted); font-size: 0.78rem;">({{ $r->author_city }})</span>
                                    @endif
                                </strong>
                                <span style="color: var(--accent); font-size: 0.85rem;">
                                    {{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', max(0, 5 - $r->rating)) }}
                                </span>
                            </div>
                            <p style="margin: 0; font-size: 0.86rem; line-height: 1.65; color: var(--ink-soft);">{{ $r->text }}</p>
                        </div>
                    @empty
                        <p style="color: var(--ink-muted); font-size: 0.84rem; text-align: center; padding: 2rem 0;">Отзывов об этом товаре пока нет. Станьте первым!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RELATED PRODUCTS -->
        @if ($relatedProducts->isNotEmpty())
            <div style="margin-top: 5.5rem; border-top: 1px solid var(--hairline); padding-top: 4rem;">
                <div class="section-header-center">
                    <p class="section-label">Подходит к вашей рутине</p>
                    <h2 class="section-title">Похожие товары</h2>
                </div>
                
                <div class="related-products-grid">
                    @foreach ($relatedProducts as $idx => $rp)
                        @include('partials.product-card', ['p' => $rp])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.prod-tab {
    background: none;
    border: none;
    padding: 0.9rem 0;
    font-family: var(--sans);
    font-size: 0.76rem;
    font-weight: 500;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ink-muted);
    border-bottom: 2px solid transparent;
    cursor: pointer;
    transition: color 0.2s ease, border-color 0.2s ease;
    white-space: nowrap;
}
.prod-tab.active {
    color: var(--ink);
    border-bottom-color: var(--accent);
}
.prod-tab:hover {
    color: var(--ink);
}
@media (max-width: 768px) {
    .review-form-inputs {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.prod-tab');
    const contents = document.querySelectorAll('.prod-tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-target');
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.style.display = 'none');
            tab.classList.add('active');
            const targetEl = document.getElementById(`tab-${target}`);
            if (targetEl) targetEl.style.display = 'block';
        });
    });
});

function changeProductPageQty(delta, maxStock) {
    const q = document.getElementById('prodPageQty');
    if (!q) return;
    const current = parseInt(q.value, 10) || 1;
    const next = current + delta;
    if (next < 1) {
        q.value = 1;
        return;
    }
    if (maxStock > 0 && next > maxStock) {
        q.value = maxStock;
        if (window.showToast) window.showToast(`На складе доступно максимум ${maxStock} шт.`, 'error');
        return;
    }
    q.value = next;
}

async function addToCartPage(productId) {
    const qtyInput = document.getElementById('prodPageQty');
    const quantity = parseInt(qtyInput ? qtyInput.value : 1, 10);

    if (!Number.isInteger(quantity) || quantity < 1) {
        window.showToast('Укажите корректное количество товара', 'error');
        return;
    }

    const data = await apiPost('/api/cart/add', {
        product_id: productId,
        gift_set_id: null,
        qty: quantity
    });

    if (data.success) {
        if (typeof window.setCartData === 'function') {
            window.setCartData(data);
        } else if (typeof window.loadCart === 'function') {
            await window.loadCart();
        }
        if (typeof window.openCartDrawer === 'function') {
            window.openCartDrawer();
        } else if (typeof window.toggleCart === 'function') {
            window.toggleCart();
        }
        window.showToast(data.message || 'Товар добавлен в корзину');
    } else {
        window.showToast(data.error || 'Не удалось добавить товар', 'error');
    }
}

function setPageReviewRating(rating) {
    const ratingInput = document.getElementById('pageReviewRatingInput');
    if (ratingInput) ratingInput.value = rating;
    
    const stars = document.querySelectorAll('.star-rating-selector span');
    stars.forEach((star, idx) => {
        if (idx < rating) {
            star.classList.add('active');
            star.style.color = 'var(--accent)';
        } else {
            star.classList.remove('active');
            star.style.color = '#D5D2CA';
        }
    });
}

async function handleProductPageReviewSubmit(event) {
    event.preventDefault();
    const errorEl = document.getElementById('page-review-error');
    if (errorEl) errorEl.style.display = 'none';

    const btn = event.target.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Отправка...';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    data.product_id = parseInt(data.product_id);
    data.rating = parseInt(data.rating);

    const res = await apiPost('/api/reviews/add', data);

    btn.disabled = false;
    btn.textContent = originalText;

    if (res.success) {
        window.showToast(res.message || 'Отзыв отправлен на модерацию!');
        event.target.reset();
        setPageReviewRating(5);
    } else {
        if (errorEl) {
            errorEl.textContent = res.error || 'Произошла ошибка при отправке отзыва';
            errorEl.style.display = 'block';
        }
    }
}
</script>
@endsection
