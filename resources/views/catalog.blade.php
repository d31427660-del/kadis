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

<div class="catalog-page" style="background: #FFFFFF; min-height: 85vh;">
    <!-- BREADCRUMBS & HEADER -->
    <div class="catalog-top-bar">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span class="current">Каталог</span>
        </div>
        
        <div class="catalog-header-flex">
            <div>
                <h1 style="font-size: clamp(1.6rem, 2.5vw, 2.1rem); font-weight: 500; color: var(--ink); margin: 0; line-height: 1.2;">
                    {{ $filterTitle }}
                </h1>
                <p style="font-size: 0.78rem; color: var(--ink-muted); margin: 0.45rem 0 0;">
                    Найдено: {{ $products->total() }} {{ trans_choice('товар|товара|товаров', $products->total(), [], 'ru') }}
                </p>
            </div>

            <!-- SORTING DROPDOWN -->
            <div class="catalog-sort-box" style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8rem;">
                <span style="color: var(--ink-muted); white-space: nowrap;">Сортировать:</span>
                <select onchange="handleSortChange(this.value)" style="border: 1px solid var(--hairline-strong); background: #FFFFFF; padding: 0.5rem 2rem 0.5rem 0.85rem; border-radius: 4px; color: var(--ink); cursor: pointer; font-family: var(--sans); font-size: 0.78rem; font-weight: 500; outline: none;">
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
        <div class="catalog-mobile-filter-bar" style="display: none; margin-bottom: 1.25rem;">
            <button type="button" onclick="toggleCatalogMobileFilters()" class="btn-secondary-outline" style="width: 100%;">
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8;"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                <span>Фильтры и категории</span>
                @if(!empty($activeFilters))
                    <span style="background: var(--accent); color: #fff; font-size: 0.65rem; padding: 0.12rem 0.45rem; border-radius: 999px;">{{ count($activeFilters) }}</span>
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

                    @if(!empty($activeFilters))
                        <a href="{{ route('catalog') }}" class="btn-secondary-outline" style="width: 100%; height: 38px; font-size: 0.7rem;">
                            Сбросить фильтры
                            <svg viewBox="0 0 24 24" style="width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 2;"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </a>
                    @endif

                    <!-- Categories accordion block -->
                    <div class="filter-panel-card">
                        <h3 class="filter-panel-title">Категории</h3>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.82rem;">
                            @foreach ($filterCategories as $cat)
                                @php
                                    $isParentActive = $activeCategory && ($activeCategory->id === $cat->id || $activeCategory->parent_id === $cat->id);
                                @endphp
                                <li>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <a href="{{ route('catalog') }}?category={{ $cat->slug }}&sort={{ $sort }}{{ $search ? '&search=' . urlencode($search) : '' }}" style="color: {{ $activeCategory && $activeCategory->id === $cat->id ? 'var(--accent)' : 'var(--ink-soft)' }}; text-decoration: none; font-weight: {{ $activeCategory && $activeCategory->id === $cat->id ? '600' : '400' }}; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="if(!({{ $activeCategory && $activeCategory->id === $cat->id ? 'true' : 'false' }})) this.style.color='var(--ink-soft)'">
                                            {{ $cat->name }}
                                        </a>
                                        @if ($cat->children->isNotEmpty())
                                            <span class="category-toggle" onclick="toggleCategoryAccordion(event, 'cat-sub-{{ $cat->id }}')" style="cursor: pointer; padding: 0.2rem 0.45rem; font-size: 0.62rem; color: var(--accent); transition: transform 0.2s; transform: {{ $isParentActive ? 'rotate(90deg)' : 'rotate(0deg)' }};">
                                                ▶
                                            </span>
                                        @endif
                                    </div>
                                    @if ($cat->children->isNotEmpty())
                                        <ul id="cat-sub-{{ $cat->id }}" style="list-style: none; padding-left: 0.9rem; margin-top: 0.45rem; display: {{ $isParentActive ? 'flex' : 'none' }}; flex-direction: column; gap: 0.45rem; font-size: 0.76rem; border-left: 1px solid var(--hairline); margin-left: 0.2rem;">
                                            @foreach ($cat->children as $sub)
                                                <li>
                                                    <a href="{{ route('catalog') }}?category={{ $sub->slug }}&sort={{ $sort }}{{ $search ? '&search=' . urlencode($search) : '' }}" style="color: {{ $activeCategory && $activeCategory->id === $sub->id ? 'var(--accent)' : 'var(--ink-muted)' }}; text-decoration: none; font-weight: {{ $activeCategory && $activeCategory->id === $sub->id ? '600' : '400' }}; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="if(!({{ $activeCategory && $activeCategory->id === $sub->id ? 'true' : 'false' }})) this.style.color='var(--ink-muted)'">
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
                    <div class="filter-panel-card">
                        <h3 class="filter-panel-title">Цена (р.)</h3>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.85rem;">
                            <input type="number" name="price_min" min="0" step="0.01" value="{{ $priceMin }}" placeholder="От" class="auth-form-control" style="padding: 0.48rem 0.65rem; font-size: 0.8rem;">
                            <span style="color: var(--ink-muted); font-size: 0.8rem;">—</span>
                            <input type="number" name="price_max" min="0" step="0.01" value="{{ $priceMax }}" placeholder="До" class="auth-form-control" style="padding: 0.48rem 0.65rem; font-size: 0.8rem;">
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%; height: 38px; font-size: 0.7rem;">
                            Применить цену
                        </button>
                    </div>

                    <!-- In-Stock Filter Block -->
                    <div class="filter-panel-card">
                        <label style="display: flex; align-items: center; gap: 0.7rem; font-size: 0.82rem; color: var(--ink); cursor: pointer; user-select: none;">
                            <input type="checkbox" name="in_stock" value="1" {{ $inStockOnly ? 'checked' : '' }} onchange="submitFilterForm()" style="accent-color: var(--accent); width: 16px; height: 16px; cursor: pointer;">
                            <span style="font-weight: 500;">Только в наличии</span>
                        </label>
                    </div>

                    <!-- Brands filter block -->
                    <div class="filter-panel-card" style="border-bottom: none;">
                        <h3 class="filter-panel-title">Бренды</h3>
                        <div style="display: flex; flex-direction: column; gap: 0.55rem; font-size: 0.8rem; max-height: 280px; overflow-y: auto;">
                            @foreach ($filterBrands as $brand)
                                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--ink-soft); cursor: pointer; user-select: none; transition: color 0.18s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--ink-soft)'">
                                    <input type="checkbox" name="brands[]" value="{{ $brand }}" {{ in_array($brand, $activeBrands) ? 'checked' : '' }} onchange="submitFilterForm()" style="accent-color: var(--accent); cursor: pointer; width: 15px; height: 15px;">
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
                    <div style="display: flex; flex-wrap: wrap; gap: 0.55rem; margin-bottom: 1.75rem; align-items: center; text-align: left;">
                        <span style="font-size: 0.76rem; color: var(--ink-muted); margin-right: 0.35rem;">Активные фильтры:</span>
                        @foreach($activeFilters as $filter)
                            <div style="background: var(--bg-subtle); border: 1px solid var(--hairline-strong); border-radius: 999px; padding: 0.25rem 0.75rem; display: flex; align-items: center; gap: 0.45rem; font-size: 0.74rem; color: var(--ink); font-weight: 500;">
                                <span>{{ $filter['label'] }}</span>
                                <button type="button" onclick="removeFilter('{{ $filter['key'] }}', '{{ $filter['value'] }}')" style="background: none; border: none; color: var(--ink-muted); cursor: pointer; font-size: 0.78rem; padding: 0; display: flex; align-items: center;" onmouseover="this.style.color='var(--ink)'" onmouseout="this.style.color='var(--ink-muted)'">
                                    ✕
                                </button>
                            </div>
                        @endforeach
                        <a href="{{ route('catalog') }}" style="font-size: 0.74rem; color: var(--accent); text-decoration: underline; margin-left: 0.4rem;">Сбросить все</a>
                    </div>
                @endif

                @if ($products->isEmpty())
                    <div style="background: var(--bg-subtle); border: 1px solid var(--hairline); border-radius: 8px; padding: 4.5rem 2rem; text-align: center;">
                        <svg viewBox="0 0 24 24" style="width: 44px; height: 44px; stroke: var(--accent); fill: none; stroke-width: 1.3; margin: 0 auto 1.25rem;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35M14 8h-4"/></svg>
                        <h2 style="font-size: 1.35rem; font-weight: 500; color: var(--ink); margin: 0 0 0.7rem;">Товары не найдены</h2>
                        <p style="font-size: 0.84rem; color: var(--ink-muted); margin: 0 0 1.75rem; max-width: 400px; margin-inline: auto; line-height: 1.6;">К сожалению, по вашему запросу не найдено ни одного товара. Попробуйте сбросить фильтры или изменить поисковый запрос.</p>
                        <a href="{{ route('catalog') }}" class="btn-primary">К полному каталогу</a>
                    </div>
                @else
                    <div class="catalog-products-grid">
                        @foreach ($products as $idx => $p)
                            @include('partials.product-card', ['p' => $p])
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
                        <div class="catalog-pagination" style="margin-top: 3.5rem; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 0.4rem;">
                            @if ($products->onFirstPage())
                                <span class="pag-btn disabled">‹</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="pag-btn" aria-label="Предыдущая страница">‹</a>
                            @endif

                            @if ($startPage > 1)
                                <a href="{{ $products->url(1) }}" class="pag-btn {{ $currentPage == 1 ? 'active' : '' }}">1</a>
                                @if ($startPage > 2)
                                    <span class="pag-dots">...</span>
                                @endif
                            @endif

                            @for ($page = $startPage; $page <= $endPage; $page++)
                                @if ($page == $currentPage)
                                    <span class="pag-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $products->url($page) }}" class="pag-btn">{{ $page }}</a>
                                @endif
                            @endfor

                            @if ($endPage < $lastPage)
                                @if ($endPage < $lastPage - 1)
                                    <span class="pag-dots">...</span>
                                @endif
                                <a href="{{ $products->url($lastPage) }}" class="pag-btn {{ $currentPage == $lastPage ? 'active' : '' }}">{{ $lastPage }}</a>
                            @endif

                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="pag-btn" aria-label="Следующая страница">›</a>
                            @else
                                <span class="pag-btn disabled">›</span>
                            @endif
                        </div>
                    @endif
                @endif

                @if($activeCategory && $activeCategory->description)
                    <div class="category-seo-text" style="margin-top: 4rem; border-top: 1px solid var(--hairline); padding-top: 2rem; font-size: 0.84rem; line-height: 1.8; color: var(--ink-muted); text-align: left;">
                        {!! $activeCategory->description !!}
                    </div>
                @elseif(!$activeCategory && empty($activeBrands) && !$search)
                    <div class="category-seo-text" style="margin-top: 4rem; border-top: 1px solid var(--hairline); padding-top: 2rem; font-size: 0.84rem; line-height: 1.8; color: var(--ink-muted); text-align: left;">
                        Добро пожаловать в полный каталог интернет-магазина KADIS. Здесь собран полный ассортимент оригинальной премиальной косметики от ведущих мировых брендов. Мы предлагаем профессиональные решения для очищения, увлажнения, питания и защиты всех типов кожи. В нашем каталоге вы найдете сыворотки, кремы, тонеры, маски, уход за телом и волосами, а также готовые подарочные наборы. Все товары сертифицированы и поставляются напрямую от дистрибьюторов. Бесплатная доставка по Минску и всей Беларуси при заказе от 100 рублей.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('filterForm')?.addEventListener('submit', () => {
    sessionStorage.setItem('catalog_scroll', window.scrollY);
});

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
    url.searchParams.delete('page');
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
    
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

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
@endsection
