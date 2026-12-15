@extends('layouts.app')

@section('title', $activeCategory && $activeCategory->meta_title ? $activeCategory->meta_title : 'KADIS — ' . $filterTitle)
@section('meta_description', $activeCategory && $activeCategory->meta_description ? $activeCategory->meta_description : ($activeCategory ? strip_tags(mb_substr($activeCategory->description, 0, 160)) : 'Купить качественную косметику ' . $filterTitle . ' в интернет-магазине KADIS. Оригинальная продукция премиум-класса с доставкой по Беларуси.'))
@section('canonical_url')
{{ route('catalog') }}{{ $activeCategory ? '?category=' . $activeCategory->slug : (!empty($activeBrands) && count($activeBrands) === 1 ? '?brand=' . urlencode($activeBrands[0]) : ($activeBadge ? '?badge=' . urlencode($activeBadge) : '')) }}
@endsection

@section('content')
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
    {
      "{{ '@' }}type": "ListItem",
      "position": 2,
      "name": "{{ $filterTitle }}",
      "item": "{{ url()->current() }}"
    }
  ]
}
</script>
<div class="catalog-page" style="padding-top: 120px; background: #FAF9F6; min-height: 100vh;">
    <!-- BREADCRUMBS & HEADER -->
    <div class="catalog-top-bar">
        <div class="catalog-breadcrumbs">
            <a href="{{ route('home') }}" style="color: var(--text-muted); text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Главная</a>
            <span style="margin: 0 0.5rem; opacity: 0.5;">/</span>
            <span style="color: var(--burgundy); font-weight: 500;">Каталог</span>
        </div>
        
        <div class="catalog-header-flex">
            <div>
                <h1 style="font-family: var(--serif); font-size: 2.4rem; font-weight: 300; color: var(--burgundy); margin: 0; line-height: 1.1;">
                    {{ $filterTitle }}
                </h1>
                <p style="font-family: var(--sans); font-size: 0.78rem; color: var(--text-muted); margin: 0.4rem 0 0; font-weight: 500; letter-spacing: 0.02em;">
                    Найдено: {{ $products->total() }} {{ trans_choice('товар|товара|товаров', $products->total(), [], 'ru') }}
                </p>
            </div>

            <!-- SORTING DROPDOWN -->
            <div class="catalog-sort-box" style="display: flex; align-items: center; gap: 0.8rem; font-family: var(--sans); font-size: 0.8rem;">
                <span style="color: var(--text-muted); white-space: nowrap;">Сортировать:</span>
                <select onchange="handleSortChange(this.value)" style="border: 0.5px solid rgba(168,130,62,0.3); background: #fff; padding: 0.4rem 1.8rem 0.4rem 0.8rem; border-radius: 4px; color: var(--burgundy); cursor: pointer; font-size: 0.78rem; font-weight: 500; outline: none;">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Новинки</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Сначала дешевле</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Сначала дороже</option>
                    <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>По рейтингу</option>
                </select>
            </div>
        </div>
    </div>

    <!-- MAIN GRID CONTAINER -->
    <div class="catalog-main-container">
        <!-- MOBILE FILTER TOGGLE BUTTON -->
        <div class="catalog-mobile-filter-bar" style="display: none; margin-bottom: 1.5rem;">
            <button type="button" onclick="toggleCatalogMobileFilters()" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.6rem; background: #fff; border: 0.5px solid var(--burgundy); color: var(--burgundy); font-family: var(--sans); font-size: 0.8rem; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 600; padding: 0.75rem 1rem; border-radius: 6px; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2;"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                <span>Фильтры и категории</span>
                @if(!empty($activeFilters))
                    <span style="background: var(--burgundy); color: #fff; font-size: 0.65rem; padding: 0.15rem 0.45rem; border-radius: 10px;">{{ count($activeFilters) }}</span>
                @endif
            </button>
        </div>

        <div class="catalog-main-grid">
            <!-- SIDEBAR FILTERS FORM -->
            <aside class="catalog-sidebar" id="catalogSidebar" style="text-align: left;">
                <form id="filterForm" action="{{ route('catalog') }}" method="GET" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @if($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                    @endif
                    @if($search)
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    @if($activeBadge)
                        <input type="hidden" name="badge" value="{{ $activeBadge }}">
                    @endif
                    <input type="hidden" name="sort" id="filterSortInput" value="{{ $sort }}">

                    <!-- Reset Filters Button -->
                    @if(!empty($activeFilters))
                        <a href="{{ route('catalog') }}" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; background: #fff; border: 0.5px solid var(--burgundy); color: var(--burgundy); font-family: var(--sans); font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 600; padding: 0.7rem; border-radius: 4px; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='var(--burgundy)'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='var(--burgundy)';">
                            Сбросить фильтры
                            <svg viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 2;"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </a>
                    @endif

                    <!-- Categories accordion block -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.1rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.2rem; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 0.4rem;">Категории</h3>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.8rem; font-family: var(--sans); font-size: 0.82rem;">
                            @foreach ($filterCategories as $cat)
                                @php
                                    $isParentActive = $activeCategory && ($activeCategory->id === $cat->id || $activeCategory->parent_id === $cat->id);
                                @endphp
                                <li>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <a href="{{ route('catalog') }}?category={{ $cat->slug }}&sort={{ $sort }}{{ $search ? '&search=' . urlencode($search) : '' }}" style="color: {{ $activeCategory && $activeCategory->id === $cat->id ? 'var(--burgundy)' : 'var(--text-muted)' }}; text-decoration: none; font-weight: {{ $activeCategory && $activeCategory->id === $cat->id ? '600' : 'normal' }}; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="if(!({{ $activeCategory && $activeCategory->id === $cat->id ? 'true' : 'false' }})) this.style.color='var(--text-muted)'">
                                            {{ $cat->name }}
                                        </a>
                                        @if ($cat->children->isNotEmpty())
                                            <span class="category-toggle" onclick="toggleCategoryAccordion(event, 'cat-sub-{{ $cat->id }}')" style="cursor: pointer; padding: 0.2rem 0.5rem; font-size: 0.65rem; color: var(--champagne); transition: transform 0.2s; transform: {{ $isParentActive ? 'rotate(90deg)' : 'rotate(0deg)' }};">
                                                ▶
                                            </span>
                                        @endif
                                    </div>
                                    @if ($cat->children->isNotEmpty())
                                        <ul id="cat-sub-{{ $cat->id }}" style="list-style: none; padding-left: 1rem; margin-top: 0.5rem; display: {{ $isParentActive ? 'flex' : 'none' }}; flex-direction: column; gap: 0.5rem; font-size: 0.76rem; border-left: 0.5px solid rgba(168,130,62,0.15); margin-left: 0.2rem;">
                                            @foreach ($cat->children as $sub)
                                                <li>
                                                    <a href="{{ route('catalog') }}?category={{ $sub->slug }}&sort={{ $sort }}{{ $search ? '&search=' . urlencode($search) : '' }}" style="color: {{ $activeCategory && $activeCategory->id === $sub->id ? 'var(--burgundy)' : '#888' }}; text-decoration: none; font-weight: {{ $activeCategory && $activeCategory->id === $sub->id ? '600' : 'normal' }}; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="if(!({{ $activeCategory && $activeCategory->id === $sub->id ? 'true' : 'false' }})) this.style.color='#888'">
                                                        {{ $sub->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Price Filter Block -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.1rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.2rem; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 0.4rem;">Цена (р.)</h3>
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-family: var(--sans); margin-bottom: 1rem;">
                            <input type="number" name="price_min" min="0" step="0.01" value="{{ $priceMin }}" placeholder="От" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); padding: 0.4rem 0.6rem; border-radius: 4px; font-size: 0.8rem; outline: none; background: #FAF9F6; -moz-appearance: textfield;">
                            <span style="color: var(--text-muted); font-size: 0.8rem;">—</span>
                            <input type="number" name="price_max" min="0" step="0.01" value="{{ $priceMax }}" placeholder="До" style="width: 100%; border: 0.5px solid rgba(168,130,62,0.3); padding: 0.4rem 0.6rem; border-radius: 4px; font-size: 0.8rem; outline: none; background: #FAF9F6; -moz-appearance: textfield;">
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%; padding: 0.6rem; border-radius: 4px; font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 600; cursor: pointer; border: none; background: var(--burgundy); color: #fff; transition: background 0.2s;" onmouseover="this.style.background='var(--wine)'" onmouseout="this.style.background='var(--burgundy)'">
                            Применить цену
                        </button>
                    </div>

                    <!-- In-Stock Filter Block -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 1.2rem 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <label style="display: flex; align-items: center; gap: 0.8rem; font-family: var(--sans); font-size: 0.82rem; color: var(--burgundy); cursor: pointer; user-select: none;">
                            <input type="checkbox" name="in_stock" value="1" {{ $inStockOnly ? 'checked' : '' }} onchange="submitFilterForm()" style="accent-color: var(--burgundy); width: 16px; height: 16px; cursor: pointer;">
                            <span style="font-weight: 500;">Только в наличии</span>
                        </label>
                    </div>

                    <!-- Brands filter block -->
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <h3 style="font-family: var(--serif); font-size: 1.1rem; font-weight: 400; color: var(--burgundy); margin: 0 0 1.2rem; border-bottom: 0.5px solid rgba(168,130,62,0.15); padding-bottom: 0.4rem;">Бренды</h3>
                        <div style="display: flex; flex-direction: column; gap: 0.6rem; font-family: var(--sans); font-size: 0.8rem;">
                            @foreach ($filterBrands as $brand)
                                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text-muted); cursor: pointer; user-select: none; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">
                                    <input type="checkbox" name="brands[]" value="{{ $brand }}" {{ in_array($brand, $activeBrands) ? 'checked' : '' }} onchange="submitFilterForm()" style="accent-color: var(--burgundy); cursor: pointer; width: 15px; height: 15px;">
                                    <span>{{ $brand }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </aside>

            <!-- PRODUCTS GRID & CHIPS -->
            <div>
                <!-- ACTIVE FILTERS TAG CHIPS -->
                @if(!empty($activeFilters))
                    <div style="display: flex; flex-wrap: wrap; gap: 0.6rem; margin-bottom: 1.8rem; font-family: var(--sans); align-items: center; text-align: left;">
                        <span style="font-size: 0.78rem; color: var(--text-muted); margin-right: 0.4rem;">Активные фильтры:</span>
                        @foreach($activeFilters as $filter)
                            <div style="background: rgba(168,130,62,0.08); border: 0.5px solid rgba(168,130,62,0.25); border-radius: 100px; padding: 0.25rem 0.75rem; display: flex; align-items: center; gap: 0.4rem; font-size: 0.74rem; color: var(--burgundy); font-weight: 500;">
                                <span>{{ $filter['label'] }}</span>
                                <button type="button" onclick="removeFilter('{{ $filter['key'] }}', '{{ $filter['value'] }}')" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 0.8rem; padding: 0; display: flex; align-items: center; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">
                                    ✕
                                </button>
                            </div>
                        @endforeach
                        
                        <a href="{{ route('catalog') }}" style="font-size: 0.74rem; color: var(--text-muted); text-decoration: underline; margin-left: 0.6rem; transition: color 0.2s;" onmouseover="this.style.color='var(--burgundy)'" onmouseout="this.style.color='var(--text-muted)'">Сбросить все</a>
                    </div>
                @endif

                @if ($products->isEmpty())
                    <div style="background: #fff; border: 0.5px solid rgba(168,130,62,0.15); border-radius: 8px; padding: 5rem 2rem; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.01);">
                        <svg viewBox="0 0 24 24" style="width: 48px; height: 48px; stroke: rgba(168,130,62,0.4); fill: none; stroke-width: 1.2; margin-bottom: 1.5rem;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35M14 8h-4"/></svg>
                        <h2 style="font-family: var(--serif); font-size: 1.6rem; font-weight: 300; color: var(--burgundy); margin: 0 0 0.8rem;">Товары не найдены</h2>
                        <p style="font-family: var(--sans); font-size: 0.82rem; color: var(--text-muted); margin: 0 0 2rem; max-width: 380px; margin-inline: auto; line-height: 1.5;">К сожалению, по вашему запросу не найдено ни одного товара. Попробуйте сбросить фильтры или изменить поисковый запрос.</p>
                        <a href="{{ route('catalog') }}" class="btn-primary" style="display: inline-flex; border-radius: 4px; padding: 0.7rem 1.8rem;">К полному каталогу</a>
                    </div>
                @else
                    <div class="products-grid catalog-products-grid">
                        @php
                            $prodColors = ['#E8C4C4','#D4AFA8','#F7EDD8','#3D1A22'];
                        @endphp
                        @foreach ($products as $idx => $p)
                            @php
                                $bg = $prodColors[$idx % 4];
                                $starsCount = (int)floor($p->rating);
                            @endphp
                            <div class="product-card tilt-card reveal reveal-delay-{{ $idx % 3 }}" data-tilt-max="4" data-id="{{ $p->id }}">
                                <div class="product-img" style="background: #ffffff; position: relative;">
                                    <button class="wishlist-toggle-btn" data-id="{{ $p->id }}" onclick="event.stopPropagation(); toggleWishlistItem({{ $p->id }}, this)" style="position:absolute; top:12px; right:12px; background:rgba(255,255,255,0.7); border:none; width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--burgundy); transition:all 0.2s; z-index:5;">
                                        <svg viewBox="0 0 24 24" style="width:15px; height:15px; fill:none; stroke:currentColor; stroke-width:2;"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    </button>
                                    <a href="{{ route('product.show', $p->id) }}" class="product-img-inner" style="text-decoration:none; @if($p->stock <= 0) opacity: 0.6; filter: grayscale(40%); @endif">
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
                                            <span class="product-price">{{ number_format($p->price, 2, ',', ' ') }} р.</span>
                                            @if ($p->price_old)
                                                <span class="product-price-old">{{ number_format($p->price_old, 2, ',', ' ') }} р.</span>
                                            @endif
                                        </div>
                                        <span class="product-stars">{{ str_repeat('★', $starsCount) }}{{ str_repeat('☆', 5 - $starsCount) }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- PAGINATION SECTION -->
                    @if ($products->hasPages())
                        @php
                            $currentPage = $products->currentPage();
                            $lastPage = $products->lastPage();
                            $startPage = max(1, $currentPage - 1);
                            $endPage = min($lastPage, $currentPage + 1);
                        @endphp
                        <div class="catalog-pagination" style="margin-top: 3.5rem; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 0.35rem; font-family: var(--sans); font-size: 0.8rem;">
                            {{-- Previous Page Link --}}
                            @if ($products->onFirstPage())
                                <span class="pag-btn disabled">‹</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="pag-btn" aria-label="Предыдущая страница">‹</a>
                            @endif

                            {{-- First Page --}}
                            @if ($startPage > 1)
                                <a href="{{ $products->url(1) }}" class="pag-btn {{ $currentPage == 1 ? 'active' : '' }}">1</a>
                                @if ($startPage > 2)
                                    <span class="pag-dots">...</span>
                                @endif
                            @endif

                            {{-- Middle Pages --}}
                            @for ($page = $startPage; $page <= $endPage; $page++)
                                @if ($page == $currentPage)
                                    <span class="pag-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $products->url($page) }}" class="pag-btn">{{ $page }}</a>
                                @endif
                            @endfor

                            {{-- Last Page --}}
                            @if ($endPage < $lastPage)
                                @if ($endPage < $lastPage - 1)
                                    <span class="pag-dots">...</span>
                                @endif
                                <a href="{{ $products->url($lastPage) }}" class="pag-btn {{ $currentPage == $lastPage ? 'active' : '' }}">{{ $lastPage }}</a>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="pag-btn" aria-label="Следующая страница">›</a>
                            @else
                                <span class="pag-btn disabled">›</span>
                            @endif
                        </div>
                    @endif
                @endif
                @if($activeCategory && $activeCategory->description)
                    <div class="category-seo-text" style="margin-top: 4rem; border-top: 0.5px solid rgba(168,130,62,0.15); padding-top: 2.5rem; font-family: var(--sans); font-size: 0.82rem; line-height: 1.8; color: var(--text-muted); text-align: justify; max-width: 100%; letter-spacing: 0.01em;">
                        {!! $activeCategory->description !!}
                    </div>
                @elseif(!$activeCategory && empty($activeBrands) && !$search)
                    <div class="category-seo-text" style="margin-top: 4rem; border-top: 0.5px solid rgba(168,130,62,0.15); padding-top: 2.5rem; font-family: var(--sans); font-size: 0.82rem; line-height: 1.8; color: var(--text-muted); text-align: justify; max-width: 100%; letter-spacing: 0.01em;">
                        Добро пожаловать в полный каталог интернет-магазина KADIS. Здесь собран полный ассортимент оригинальной премиальной косметики от ведущих мировых брендов. Мы предлагаем профессиональные решения для очищения, увлажнения, питания и защиты всех типов кожи. В нашем каталоге вы найдете сыворотки, кремы, тонеры, маски, уход за телом и волосами, а также готовые подарочные наборы. Все товары сертифицированы и поставляются напрямую от дистрибьюторов. Бесплатная доставка по Минску и всей Беларуси при заказе от 100 рублей.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// Save scroll position before submitting the filter form
document.getElementById('filterForm')?.addEventListener('submit', () => {
    sessionStorage.setItem('catalog_scroll', window.scrollY);
});

// Also save scroll position for category links inside the sidebar only
document.querySelectorAll('aside a[href*="category="]').forEach(link => {
    link.addEventListener('click', () => {
        sessionStorage.setItem('catalog_scroll', window.scrollY);
    });
});

function submitFilterForm() {
    sessionStorage.setItem('catalog_scroll', window.scrollY);
    document.getElementById('filterForm')?.submit();
}

function handleSortChange(sortVal) {
    sessionStorage.setItem('catalog_scroll', window.scrollY);
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.searchParams.delete('page'); // сбрасываем пагинацию на первую страницу при смене сортировки
    window.location.href = url.toString();
}

function toggleCategoryAccordion(event, targetId) {
    event.stopPropagation();
    event.preventDefault();
    const subList = document.getElementById(targetId);
    const toggleBtn = event.currentTarget;
    if (subList.style.display === 'none') {
        subList.style.display = 'flex';
        toggleBtn.style.transform = 'rotate(90deg)';
    } else {
        subList.style.display = 'none';
        toggleBtn.style.transform = 'rotate(0deg)';
    }
}

function toggleCatalogMobileFilters() {
    const sb = document.getElementById('catalogSidebar');
    if (sb) {
        sb.classList.toggle('is-open');
    }
}

function removeFilter(key, value) {
    sessionStorage.setItem('catalog_scroll', window.scrollY);
    const url = new URL(window.location.href);
    if (key === 'brands') {
        // brands is an array. Get all values, filter out the one we want to remove
        const brands = url.searchParams.getAll('brands[]');
        const singleBrand = url.searchParams.get('brand');
        
        url.searchParams.delete('brands[]');
        url.searchParams.delete('brand');
        
        const remainingBrands = brands.filter(b => b !== value);
        if (singleBrand && singleBrand !== value) {
            remainingBrands.push(singleBrand);
        }
        
        remainingBrands.forEach(b => {
            url.searchParams.append('brands[]', b);
        });
    } else if (key === 'category') {
        url.searchParams.delete('category');
    } else if (key === 'price_min') {
        url.searchParams.delete('price_min');
    } else if (key === 'price_max') {
        url.searchParams.delete('price_max');
    } else if (key === 'in_stock') {
        url.searchParams.delete('in_stock');
    } else if (key === 'badge') {
        url.searchParams.delete('badge');
    } else if (key === 'search') {
        url.searchParams.delete('search');
    }
    
    url.searchParams.delete('page'); // сбрасываем пагинацию на первую страницу
    window.location.href = url.toString();
}

// Restore scroll position immediately during HTML parsing (before repaint) to prevent visual jumping
(function() {
    const scrollPos = sessionStorage.getItem('catalog_scroll');
    if (scrollPos) {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, parseInt(scrollPos, 10));
        sessionStorage.removeItem('catalog_scroll');
    } else {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'auto';
        }
    }
})();
</script>

<style>
@media (max-width: 768px) {
    .catalog-main-container {
        padding: 0 1rem 3rem !important;
    }
    .catalog-main-grid {
        grid-template-columns: 1fr !important;
        gap: 1.5rem !important;
    }
}
</style>
@endsection
