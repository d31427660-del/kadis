@php
    $starsCount = max(0, min(5, (int) floor($p->rating ?? 5)));
    $brandShort = $p->brand ? mb_strtoupper(explode(' ', trim($p->brand))[0]) : 'KADIS';
    $hasDiscount = !empty($p->price_old) && (float) $p->price_old > (float) $p->price;
    $badgeUpper = $p->badge ? mb_strtoupper(trim($p->badge)) : '';
@endphp
<div class="product-card {{ $extraClass ?? '' }}" data-id="{{ $p->id }}" @if(isset($catSlug)) data-cat-slug="{{ $catSlug }}" @endif>
    <div class="product-img">
        <!-- Top-left sharp olive-taupe stickers -->
        <div class="product-stickers">
            @if ($p->stock <= 0)
                <span class="product-badge out-of-stock">Нет в наличии</span>
            @else
                @if ($hasDiscount && !in_array($badgeUpper, ['SALE', 'СКИДКА', 'АКЦИЯ']))
                    <span class="product-badge">SALE</span>
                @endif
                @if ($p->badge)
                    <span class="product-badge">{{ $p->badge }}</span>
                @endif
            @endif
        </div>

        <!-- Top-right wishlist heart -->
        <button type="button" class="wishlist-toggle-btn" data-id="{{ $p->id }}" aria-label="В избранное" onclick="event.stopPropagation(); toggleWishlistItem({{ $p->id }}, this)">
            <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </button>

        <!-- 1:1 Product Image Link -->
        <a href="{{ route('product.show', $p->id) }}" class="product-img-inner" style="{{ $p->stock <= 0 ? 'opacity: 0.55; filter: grayscale(35%);' : '' }}">
            @if ($p->image)
                <img src="{{ $p->image }}" alt="{{ $p->name }}" loading="lazy" onerror="this.style.display='none'">
            @else
                <svg class="prod-visual" viewBox="0 0 160 220" fill="none">
                    <rect x="46" y="38" width="68" height="148" rx="6" fill="#E6E2D8" stroke="#251216" stroke-width="1.1"/>
                    <rect x="61" y="22" width="38" height="16" rx="2" fill="#251216"/>
                    <rect x="56" y="82" width="48" height="62" rx="2" fill="#FFFFFF" stroke="rgba(37,18,22,0.22)" stroke-width="0.8"/>
                    <text x="80" y="116" font-family="Montserrat,sans-serif" font-size="7.5" font-weight="500" fill="#141413" text-anchor="middle" letter-spacing="1.6">{{ mb_substr($brandShort, 0, 8) }}</text>
                </svg>
            @endif
        </a>

        <!-- Bottom-right circular quick-add bag button -->
        @if ($p->stock > 0)
            <button type="button" class="product-quick-bag" title="Добавить в корзину" aria-label="Добавить в корзину" onclick="event.stopPropagation(); addToCart({{ $p->id }}, null)">
                <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </button>
        @else
            <button type="button" class="product-quick-bag disabled" title="Нет в наличии" aria-label="Нет в наличии" onclick="event.stopPropagation()" disabled>
                <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        @endif
    </div>

    <!-- Volume / Weight Pill -->
    <div class="product-volume-row">
        @if ($p->volume_ml)
            <span class="product-volume-pill">{{ $p->volume_ml }} мл</span>
        @elseif ($p->weight_g)
            <span class="product-volume-pill">{{ $p->weight_g }} г</span>
        @endif
    </div>

    <!-- Typography Info -->
    <a href="{{ route('product.show', $p->id) }}" class="product-info">
        @if ($p->brand)
            <p class="product-brand">{{ $p->brand }}</p>
        @endif
        <p class="product-name">{{ $p->name }}</p>
        <div class="product-footer">
            <div class="product-price-stack">
                <span class="product-price">{{ number_format($p->price, 2, ',', ' ') }} р.</span>
                @if ($p->price_old)
                    <span class="product-price-old">{{ number_format($p->price_old, 2, ',', ' ') }} р.</span>
                @endif
            </div>
            <span class="product-stars" aria-label="Рейтинг {{ $starsCount }} из 5">{{ str_repeat('★', $starsCount) }}{{ str_repeat('☆', 5 - $starsCount) }}</span>
        </div>
    </a>
</div>
