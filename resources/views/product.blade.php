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
<div class="product-page" style="padding-top: 120px; background: #FAF9F6; min-height: 100vh;">
    <!-- BREADCRUMBS -->
    <div class="product-breadcrumbs-wrap" style="max-width: 1400px; margin: 0 auto; padding: 1.5rem 4rem 0; width: 100%;">
        <div style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: flex-start; gap: 0.4rem; font-size: 0.76rem; font-family: var(--sans); letter-spacing: 0.05em; color: var(--text-muted); text-align: left;">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="margin: 0 0.5rem; opacity: 0.5;">/</span>
            @if ($product->category)
                <a href="{{ route('catalog') }}?category={{ $product->category->slug }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">{{ $product->category->name }}</a>
                <span style="margin: 0 0.5rem; opacity: 0.5;">/</span>
            @endif
            <span style="color: var(--burgundy); font-weight: 500;">{{ $product->name }}</span>
        </div>
    </div>

    <!-- PRODUCT DETAIL CONTAINER -->
    <div class="product-detail-container" style="max-width: 1400px; margin: 0 auto; padding: 0 4rem 5rem; width: 100%;">
        <div class="product-detail-grid">
            <!-- Left: Product Image & Interactive 3D Preview -->
            <div class="product-img-card" style="background: #fff; border: 1.5px solid rgba(168,130,62,0.18); padding: 3rem; border-radius: 16px; display: flex; align-items: center; justify-content: center; position: relative; box-shadow: 0 20px 50px -20px rgba(30,15,18,0.12); overflow: hidden;">
                @if ($product->badge)
                    <div style="position: absolute; top: 20px; left: 20px; background: var(--burgundy); color: #fff; font-family: var(--sans); font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase; padding: 0.4rem 0.8rem; border-radius: 3px; font-weight: 600; z-index: 6;">
                        {{ $product->badge }}
                    </div>
                @endif
                <div class="product-view-toggle" role="group" aria-label="Режим просмотра товара">
                    <button type="button" class="product-view-btn is-active" data-product-view="photo">Фото</button>
                    <button type="button" class="product-view-btn" data-product-view="3d">3D-флакон</button>
                </div>
                <div id="productPhotoStage" style="width: 100%; max-width: 400px; aspect-ratio: 1; display: flex; align-items: center; justify-content: center;">
                    @if ($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" onerror="this.style.display='none'" style="max-width: 100%; max-height: 100%; object-fit: contain; transition: transform 0.5s var(--ease-luxury);" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                    @else
                        <svg viewBox="0 0 160 220" style="width: 220px; fill: none;">
                            @php $bg = '#E8C4C4'; @endphp
                            <rect x="40" y="30" width="80" height="160" rx="14" fill="{{ $bg }}22" stroke="#C07A8A" stroke-width="0.8"/>
                            <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
                            <rect x="60" y="80" width="40" height="80" rx="3" fill="rgba(139,67,86,0.2)"/>
                            <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="8" fill="#8B4356" text-anchor="middle" letter-spacing="1">KADIS</text>
                        </svg>
                    @endif
                </div>
                <div
                    id="product3dStage"
                    class="scene3d-stage product-3d-stage"
                    data-brand="{{ $product->brand ?: 'KADIS' }}"
                    data-subtitle="{{ $product->category ? $product->category->name : 'BOTANICAL CARE' }}"
                    data-detail="{{ $product->volume_ml ? $product->volume_ml . ' ML' : ($product->weight_g ? $product->weight_g . ' G' : 'ORIGINAL FORMULA') }}"
                    aria-label="Интерактивный 3D-флакон товара"
                ></div>
            </div>

            <!-- Right: Product Info -->
            <div class="product-info-wrap" style="text-align: left;">
                <p style="font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; color: #A8823E; margin-bottom: 0.6rem; font-weight: 500;">
                    {{ $product->brand }}
                </p>
                <h1 class="product-title-h1" style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; line-height: 1.25; color: var(--burgundy); margin-bottom: 1.2rem; letter-spacing: -0.01em;">
                    {{ $product->name }}
                </h1>

                <!-- Rating and SKU -->
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.8rem; font-size: 0.8rem; font-family: var(--sans);">
                    <div style="display: flex; align-items: center; gap: 0.35rem;">
                        <span style="color: var(--champagne); font-size: 1.1rem; letter-spacing: -0.05em;">
                            {{ str_repeat('★', (int)floor($product->rating)) }}{{ str_repeat('☆', 5 - (int)floor($product->rating)) }}
                        </span>
                        <span style="color: var(--text-muted); font-weight: 500;">({{ $product->reviews_count }} {{ trans_choice('отзыв|отзыва|отзывов', $product->reviews_count, [], 'ru') }})</span>
                    </div>
                    @if ($product->sku)
                        <div style="color: var(--text-muted);">Артикул: <span style="font-weight: 500; color: var(--burgundy);">{{ $product->sku }}</span></div>
                    @endif
                </div>

                <!-- Price Block -->
                <div style="margin-bottom: 2rem; display: flex; align-items: baseline; gap: 1rem;">
                    @if ($product->price_old)
                        <span style="font-size: 1.3rem; text-decoration: line-through; color: var(--text-muted); font-family: var(--sans);">
                            {{ number_format($product->price_old, 2, ',', ' ') }} р.
                        </span>
                    @endif
                    <span style="font-size: 2.4rem; font-weight: 400; color: var(--burgundy); font-family: var(--serif);">
                        {{ number_format($product->price, 2, ',', ' ') }} р.
                    </span>
                </div>

                <!-- Spec list -->
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.2rem; border-top: 0.5px solid rgba(168,130,62,0.15); border-bottom: 0.5px solid rgba(168,130,62,0.15); padding: 1.2rem 0; margin-bottom: 2.2rem; font-family: var(--sans); font-size: 0.78rem; color: var(--text-muted);">
                    <div>Объем: <span style="font-weight: 500; color: var(--burgundy);">{{ $product->volume_ml ? $product->volume_ml . ' мл' : '—' }}</span></div>
                    <div>Вес: <span style="font-weight: 500; color: var(--burgundy);">{{ $product->weight_g ? $product->weight_g . ' г' : '—' }}</span></div>
                    <div>Наличие: 
                        <span style="font-weight: 500; color: {{ $product->stock > 0 ? '#3D6B2E' : '#8B4356' }};">
                            {{ $product->stock > 0 ? 'В наличии (' . $product->stock . ' шт)' : 'Нет в наличии' }}
                        </span>
                    </div>
                    <div>Категория: <span style="font-weight: 500; color: var(--burgundy);">{{ $product->category ? $product->category->name : '—' }}</span></div>
                </div>

                <!-- Add to Cart / Actions -->
                <div class="product-actions-bar" style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 3rem;">
                    @if ($product->stock > 0)
                        <div style="display: flex; align-items: center; border: 0.5px solid var(--burgundy); height: 48px; border-radius: 4px; overflow: hidden; background: #fff; width: 120px; justify-content: space-between;">
                            <button type="button" class="qty-btn" onclick="changeProductPageQty(-1, {{ $product->stock }})" style="width: 40px; height: 100%; border: none; background: none; cursor: pointer; color: var(--burgundy); font-size: 1.2rem;">−</button>
                            <input type="text" id="prodPageQty" value="1" readonly style="width: 40px; text-align: center; border: none; font-family: var(--sans); font-size: 0.85rem; font-weight: bold; color: var(--burgundy); background: none;">
                            <button type="button" class="qty-btn" onclick="changeProductPageQty(1, {{ $product->stock }})" style="width: 40px; height: 100%; border: none; background: none; cursor: pointer; color: var(--burgundy); font-size: 1.2rem;">+</button>
                        </div>
                        <button onclick="addToCartPage({{ $product->id }})" class="btn-primary" style="flex-grow: 1; height: 48px; border-radius: 4px; justify-content: center; display: inline-flex; align-items: center; font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600; cursor: pointer; border: none; background: var(--burgundy); color: #fff; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                            Добавить в корзину
                        </button>
                    @else
                        <button class="btn-primary" disabled style="flex-grow: 1; height: 48px; border-radius: 4px; justify-content: center; display: inline-flex; align-items: center; font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; font-weight: 600; opacity: 0.5; cursor: not-allowed; border: none; background: #888; color: #fff;">
                            Нет в наличии
                        </button>
                    @endif

                    <button class="wishlist-toggle-btn" data-id="{{ $product->id }}" onclick="toggleWishlistItem({{ $product->id }}, this)" style="border: 0.5px solid rgba(168,130,62,0.3); width: 48px; height: 48px; border-radius: 4px; display: flex; align-items: center; justify-content: center; background: #fff; cursor: pointer; color: var(--burgundy); transition: all 0.2s;">
                        <svg viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- TABS CONTAINER -->
        <div class="product-tabs-container" style="margin-top: 5rem; text-align: left;">
            <div class="product-tabs-bar" style="display: flex; gap: 3rem; border-bottom: 0.5px solid rgba(168,130,62,0.2); margin-bottom: 2rem;">
                <button class="prod-tab active" data-target="desc">Описание</button>
                <button class="prod-tab" data-target="ingredients">Состав</button>
                <button class="prod-tab" data-target="reviews">Отзывы ({{ $product->reviews_count }})</button>
            </div>

            <!-- Tab Content: Description -->
            <div class="prod-tab-content active" id="tab-desc" style="font-size: 0.95rem; line-height: 1.65; color: var(--text-muted); font-family: var(--serif); max-width: 800px; text-align: justify;">
                {!! $product->description ? nl2br(e(str_replace('&nbsp;', ' ', html_entity_decode($product->description, ENT_QUOTES | ENT_HTML5, 'UTF-8')))) : 'Описание этого товара временно отсутствует.' !!}
            </div>

            <!-- Tab Content: Ingredients -->
            <div class="prod-tab-content" id="tab-ingredients" style="display: none; font-size: 0.82rem; line-height: 1.6; color: var(--text-muted); font-family: var(--sans); letter-spacing: 0.02em; max-width: 800px; text-align: justify;">
                {!! $product->ingredients ? nl2br(e(str_replace('&nbsp;', ' ', html_entity_decode($product->ingredients, ENT_QUOTES | ENT_HTML5, 'UTF-8')))) : 'Состав этого продукта не указан производителем.' !!}
            </div>

            <!-- Tab Content: Reviews -->
            <div class="prod-tab-content" id="tab-reviews" style="display: none; max-width: 800px;">
                <!-- Review Form -->
                <div style="background: #fff; padding: 2.2rem; border-radius: 8px; border: 0.5px solid rgba(168,130,62,0.15); margin-bottom: 3rem; box-shadow: 0 5px 20px rgba(0,0,0,0.01);">
                    <h3 style="font-family: var(--serif); font-size: 1.3rem; font-weight: 300; color: var(--burgundy); margin-bottom: 1.5rem; letter-spacing: 0.02em;">Оставить отзыв о товаре</h3>
                    <form onsubmit="handleProductPageReviewSubmit(event)">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="review-form-inputs" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.2rem;">
                            <div class="form-group">
                                <label class="form-label" style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.4rem;">Ваше имя *</label>
                                <input type="text" name="author_name" class="form-control" required style="width: 100%; border: 0.5px solid rgba(168,130,62,0.2); background: #FAF9F6; font-size: 0.82rem; padding: 0.6rem 0.8rem; border-radius: 3px;">
                            </div>
                            <div class="form-group">
                                <label class="form-label" style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.4rem;">Ваш город</label>
                                <input type="text" name="author_city" class="form-control" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.2); background: #FAF9F6; font-size: 0.82rem; padding: 0.6rem 0.8rem; border-radius: 3px;">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 1.2rem;">
                            <label class="form-label" style="font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.4rem; display: block;">Ваша оценка *</label>
                            <div class="star-rating-selector" style="display:flex; gap:0.4rem; font-size:1.3rem; color:#d4c4a8; cursor:pointer;">
                                <span onclick="setPageReviewRating(1)" data-val="1">★</span>
                                <span onclick="setPageReviewRating(2)" data-val="2">★</span>
                                <span onclick="setPageReviewRating(3)" data-val="3">★</span>
                                <span onclick="setPageReviewRating(4)" data-val="4">★</span>
                                <span onclick="setPageReviewRating(5)" data-val="5" class="active" style="color: var(--champagne);">★</span>
                            </div>
                            <input type="hidden" name="rating" id="pageReviewRatingInput" value="5">
                        </div>

                        <div class="form-group" style="margin-bottom: 1.6rem;">
                            <label class="form-label" style="display: block; font-size: 0.72rem; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 0.4rem;">Текст отзыва *</label>
                            <textarea name="text" class="form-control" rows="4" required style="display: block; width: 100%; border: 0.5px solid rgba(168,130,62,0.2); background: #FAF9F6; font-size: 0.82rem; padding: 0.75rem 0.9rem; resize: vertical; border-radius: 3px;" placeholder="Поделитесь вашим мнением об этом товаре..."></textarea>
                        </div>

                        <div id="page-review-error" style="color: #8B4356; font-size: 0.75rem; display: none; margin-bottom: 1rem; font-family: var(--sans);"></div>

                        <button type="submit" class="btn-primary" style="border: none; background: var(--burgundy); color: #fff; font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.15em; text-transform: uppercase; padding: 0.75rem 2rem; cursor: pointer; border-radius: 4px; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='var(--champagne)';" onmouseout="this.style.background='var(--burgundy)';">
                            Отправить отзыв
                        </button>
                    </form>
                </div>

                <!-- Reviews List -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @forelse ($product->reviews as $r)
                        <div style="border-bottom: 0.5px solid rgba(168,130,62,0.12); padding-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; font-family: var(--sans);">
                                <strong style="color: var(--burgundy); font-size: 0.82rem;">{{ $r->author_name }} @if($r->author_city) <span style="font-weight: normal; color: #888; font-size: 0.76rem;">({{ $r->author_city }})</span> @endif</strong>
                                <span style="color: var(--champagne); font-size: 0.85rem; letter-spacing: -0.05em;">
                                    {{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}
                                </span>
                            </div>
                            <p style="margin: 0; font-size: 0.88rem; line-height: 1.55; color: var(--text-muted); font-family: var(--serif);">{{ $r->text }}</p>
                        </div>
                    @empty
                        <p style="color: var(--text-muted); font-style: italic; font-size: 0.82rem; text-align: center; padding: 2.5rem 0; font-family: var(--serif);">Отзывов об этом товаре пока нет. Станьте первым!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RELATED PRODUCTS -->
        @if ($relatedProducts->isNotEmpty())
            <div style="margin-top: 7rem; text-align: left; border-top: 0.5px solid rgba(168,130,62,0.2); padding-top: 4rem;">
                <p style="font-family: var(--sans); font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; color: #A8823E; margin-bottom: 0.5rem; font-weight: 500;">Подходит к вашей рутине</p>
                <h2 style="font-family: var(--serif); font-size: 2.2rem; font-weight: 300; color: var(--burgundy); margin-bottom: 3rem;">Похожие товары</h2>
                
                <div class="products-grid related-products-grid">
                    @php
                        $prodColors = ['#E8C4C4','#D4AFA8','#F7EDD8','#3D1A22'];
                    @endphp
                    @foreach ($relatedProducts as $idx => $rp)
                        @php
                            $bg = $prodColors[$idx % 4];
                            $rpStarsCount = (int)floor($rp->rating);
                        @endphp
                        <div class="product-card" data-id="{{ $rp->id }}">
                            <div class="product-img" style="background: #ffffff; cursor:pointer; position: relative;" onclick="location.href='{{ route('product.show', $rp->id) }}'">
                                <button class="wishlist-toggle-btn" data-id="{{ $rp->id }}" onclick="event.stopPropagation(); toggleWishlistItem({{ $rp->id }}, this)" style="position:absolute; top:12px; right:12px; background:rgba(255,255,255,0.7); border:none; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--burgundy); transition:all 0.2s; z-index:5;">
                                    <svg viewBox="0 0 24 24" style="width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:2;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>
                                <div class="product-img-inner" style="display:flex; align-items:center; justify-content:center; height:100%; width:100%; @if($rp->stock <= 0) opacity: 0.6; filter: grayscale(40%); @endif">
                                    @if ($rp->image)
                                        <img src="{{ $rp->image }}" alt="{{ $rp->name }}" style="max-width: 80%; max-height: 80%; object-fit: contain;">
                                    @else
                                        <svg class="prod-visual" viewBox="0 0 160 220" fill="none">
                                            <rect x="40" y="30" width="80" height="160" rx="14" fill="{{ $bg }}" stroke="#C07A8A" stroke-width="0.8"/>
                                            <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
                                            <rect x="60" y="80" width="40" height="80" rx="3" fill="rgba(139,67,86,0.2)"/>
                                            <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="8" fill="#8B4356" text-anchor="middle" letter-spacing="1">{{ mb_strtoupper(explode(' ', $rp->brand)[0]) }}</text>
                                        </svg>
                                    @endif
                                </div>
                                @if ($rp->stock <= 0)
                                    <div class="product-badge" style="background: var(--rose-dark);">Нет в наличии</div>
                                @elseif ($rp->badge)
                                    <div class="product-badge">{{ $rp->badge }}</div>
                                @endif
                                @if ($rp->stock > 0)
                                    <div class="product-quick" onclick="event.stopPropagation(); addToCart({{ $rp->id }}, null)">Добавить в корзину</div>
                                @else
                                    <div class="product-quick" style="background: rgba(139,67,86,0.9); cursor: not-allowed;" onclick="event.stopPropagation()">Нет в наличии</div>
                                @endif
                            </div>
                            <div class="product-info" style="cursor:pointer;" onclick="location.href='{{ route('product.show', $rp->id) }}'">
                                <p class="product-brand">{{ $rp->brand }}</p>
                                <p class="product-name">{{ $rp->name }}</p>
                                <div class="product-footer">
                                    <div>
                                        <span class="product-price">{{ number_format($rp->price, 2, ',', ' ') }} р.</span>
                                        @if ($rp->price_old)
                                            <span class="product-price-old">{{ number_format($rp->price_old, 2, ',', ' ') }} р.</span>
                                        @endif
                                    </div>
                                    <span class="product-stars">{{ str_repeat('★', $rpStarsCount) }}{{ str_repeat('☆', 5 - $rpStarsCount) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
/* PRODUCT DETAIL TABS STYLE */
.prod-tab {
    background: none;
    border: none;
    padding: 1rem 0;
    font-family: var(--sans);
    font-size: 0.78rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--text-muted);
    border-bottom: 2px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}
.prod-tab.active {
    color: var(--burgundy) !important;
    border-bottom-color: var(--champagne) !important;
    font-weight: 600;
}
.prod-tab:hover {
    color: var(--burgundy) !important;
}

/* RESPONSIVE PRODUCT PAGE FOR MOBILE */
@media (max-width: 768px) {
    .product-page {
        padding-top: 85px !important;
    }
    .product-breadcrumbs-wrap {
        padding: 1rem 1.25rem 0 !important;
    }
    .product-detail-container {
        padding: 0 1.25rem 3rem !important;
    }
    .product-detail-grid {
        grid-template-columns: 1fr !important;
        gap: 1.8rem !important;
    }
    .product-img-card {
        padding: 1.5rem !important;
        border-radius: 8px !important;
    }
    .product-title-h1 {
        font-size: 1.55rem !important;
        line-height: 1.3 !important;
    }
    .product-actions-bar {
        flex-wrap: wrap !important;
        gap: 0.8rem !important;
        margin-bottom: 2rem !important;
    }
    .product-tabs-container {
        margin-top: 2.5rem !important;
    }
    .product-tabs-bar {
        gap: 1.5rem !important;
        overflow-x: auto !important;
        padding-bottom: 0.2rem !important;
        -webkit-overflow-scrolling: touch;
    }
    .review-form-inputs {
        grid-template-columns: 1fr !important;
        gap: 1rem !important;
    }
}
</style>

<script>
// PRODUCT PAGE TABS HANDLER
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

// QUANTITY STEPPER WITH STOCK CAP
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

// ADD TO CART WITH QUANTITY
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

// REVIEW RATING SELECTOR FOR PAGE
function setPageReviewRating(rating) {
    const ratingInput = document.getElementById('pageReviewRatingInput');
    if (ratingInput) ratingInput.value = rating;
    
    const stars = document.querySelectorAll('.star-rating-selector span');
    stars.forEach((star, idx) => {
        if (idx < rating) {
            star.classList.add('active');
            star.style.color = 'var(--champagne)';
        } else {
            star.classList.remove('active');
            star.style.color = '#d4c4a8';
        }
    });
}

// REVIEW SUBMIT HANDLER FOR PAGE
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
