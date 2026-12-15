import { initAll3DScenes } from './scenes3d';

// CSRF Setup for Axios / Fetch
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Helper to extract a user-friendly error message from Laravel API responses
function extractApiError(json) {
    if (!json) return 'Произошла непредвиденная ошибка';
    if (json.error) return json.error;
    if (json.errors && typeof json.errors === 'object') {
        const flat = Object.values(json.errors).flat();
        if (flat.length > 0) return flat[0];
    }
    if (json.message) return json.message;
    return 'Произошла непредвиденная ошибка';
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatPrice(value) {
    return (Number(value) || 0).toFixed(2).replace('.', ',') + ' р.';
}
window.formatPrice = formatPrice;

// Helper to make POST requests easily
async function apiPost(url, data = {}) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });
        const json = await response.json();
        if (!response.ok && !json.error) {
            json.error = extractApiError(json);
        }
        return json;
    } catch (error) {
        console.error('API Post error:', error);
        return { success: false, error: 'Произошла непредвиденная ошибка' };
    }
}

// Helper to make GET requests easily
async function apiGet(url, params = {}) {
    try {
        const urlObj = new URL(url, window.location.origin);
        Object.keys(params).forEach(key => urlObj.searchParams.append(key, params[key]));
        
        const response = await fetch(urlObj, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });
        const json = await response.json();
        if (!response.ok && !json.error) {
            json.error = extractApiError(json);
        }
        return json;
    } catch (error) {
        console.error('API Get error:', error);
        return { success: false, error: 'Произошла непредвиденная ошибка' };
    }
}

// Make helper functions globally accessible in blade views
window.apiPost = apiPost;
window.apiGet = apiGet;

// Global Toast notification
window.showToast = function(message, type = 'default') {
    const toast = document.getElementById('toast');
    if (!toast) return;
    toast.textContent = message;
    toast.className = 'toast show';
    if (type === 'error') {
        toast.style.background = '#8B4356';
    } else {
        toast.style.background = 'var(--burgundy)';
    }
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
};

// ─── CART FUNCTIONALITY ──────────────────────────────────────────
let cartData = { items: [], totals: { count: 0, subtotal: 0, discount: 0, shipping: 0, total: 0 } };

window.setCartData = function(data) {
    if (data && data.success) {
        cartData = data;
        renderCart();
    }
};

window.loadCart = async function() {
    const data = await apiGet('/api/cart');
    if (data.success) {
        cartData = data;
        renderCart();
    }
};

window.renderCart = function() {
    const cartCountElements = document.querySelectorAll('.nav-cart-count');
    cartCountElements.forEach(el => {
        el.textContent = cartData.totals.count > 0 ? `(${cartData.totals.count})` : '';
    });

    const cartBody = document.getElementById('cartBody');
    const cartFooter = document.getElementById('cartFooter');
    
    if (!cartBody) return;

    if (cartData.items.length === 0) {
        cartBody.innerHTML = `
            <div class="cart-empty">
                <div class="cart-empty-icon" style="display:flex; justify-content:center; margin-bottom:12px;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--champagne)" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </div>
                <p class="cart-empty-text">Ваша корзина пуста.<br>Выберите что-нибудь прекрасное из нашего каталога.</p>
            </div>
        `;
        if (cartFooter) cartFooter.style.display = 'none';
        return;
    }

    if (cartFooter) cartFooter.style.display = 'block';

    cartBody.innerHTML = cartData.items.map(item => {
        const itemKey = escapeHtml(item.key);
        const name = escapeHtml(item.name);
        const brand = escapeHtml(item.brand || '');
        const qty = item.qty;
        return `
            <div class="cart-item">
                <div class="cart-item-img" style="width: 56px; height: 68px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: rgba(168,130,62,0.05); border-radius: 6px; overflow: hidden; padding: 4px;">
                    ${item.image ? `<img src="${escapeHtml(item.image)}" alt="${name}" onerror="this.style.display='none'" style="max-width: 100%; max-height: 100%; object-fit: contain;">` : `
                    <svg viewBox="0 0 70 80" width="36" fill="none">
                        <rect x="10" y="8" width="50" height="65" rx="7" fill="#E8C4C4" stroke="rgba(168,130,62,0.3)" stroke-width="0.7"/>
                        <rect x="22" y="2" width="26" height="9" rx="3" fill="rgba(201,160,106,0.5)"/>
                    </svg>`}
                </div>
                <div>
                    <p class="cart-item-brand">${brand}</p>
                    <p class="cart-item-name" style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${name}</p>
                    <div class="cart-item-qty">
                        <button class="qty-btn" onclick="updateCartQty('${itemKey}', ${qty - 1})">−</button>
                        <span class="qty-num">${qty}</span>
                        <button class="qty-btn" onclick="updateCartQty('${itemKey}', ${qty + 1})">+</button>
                    </div>
                </div>
                <div style="display:flex; flex-direction:column; align-items:flex-end;">
                    <span class="cart-item-price">${formatPrice(item.price * qty)}</span>
                    <button class="cart-item-remove" onclick="removeCartItem('${itemKey}')">✕</button>
                </div>
            </div>
        `;
    }).join('');

    // Update totals in UI
    const subtotalEl = document.getElementById('cartSubtotal');
    const shippingEl = document.getElementById('cartShipping');
    if (subtotalEl) subtotalEl.textContent = formatPrice(cartData.totals.subtotal);
    if (shippingEl) shippingEl.textContent = formatPrice(cartData.totals.shipping);

    const discountRow = document.getElementById('cartDiscountRow');
    const discountVal = (cartData.totals.discount || 0) + (cartData.totals.points_applied || 0);
    if (discountRow) {
        if (discountVal > 0) {
            discountRow.style.display = 'flex';
            const discountEl = document.getElementById('cartDiscount');
            if (discountEl) discountEl.textContent = '−' + formatPrice(discountVal);
        } else {
            discountRow.style.display = 'none';
        }
    }

    const finalTotal = cartData.totals.total_promo !== undefined ? cartData.totals.total_promo : (cartData.totals.subtotal - discountVal);
    const totalEl = document.getElementById('cartTotal');
    if (totalEl) totalEl.textContent = formatPrice(Math.max(0, finalTotal));
};

window.toggleMobileMenu = function() {
    const menu = document.getElementById('mobileMenu');
    if (menu) {
        menu.classList.toggle('open');
        document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
    }
};

window.toggleCart = function() {
    document.getElementById('cartSidebar')?.classList.toggle('open');
    document.getElementById('cartOverlay')?.classList.toggle('open');
};

window.openCartDrawer = function() {
    document.getElementById('cartSidebar')?.classList.add('open');
    document.getElementById('cartOverlay')?.classList.add('open');
};

window.addToCart = async function(productId, giftSetId = null) {
    const data = await apiPost('/api/cart/add', {
        product_id: productId,
        gift_set_id: giftSetId,
        qty: 1
    });

    if (data.success) {
        cartData = data;
        renderCart();
        toggleCart();
        window.showToast(data.message || 'Товар добавлен в корзину');
    } else {
        window.showToast(data.error || 'Не удалось добавить товар', 'error');
    }
};

window.updateCartQty = async function(itemKey, quantity) {
    if (quantity <= 0) {
        return window.removeCartItem(itemKey);
    }
    const data = await apiPost('/api/cart/update', { key: itemKey, qty: quantity });
    if (data.success) {
        cartData = data;
        renderCart();
    }
};

window.removeCartItem = async function(itemKey) {
    const data = await apiPost('/api/cart/remove', { key: itemKey });
    if (data.success) {
        cartData = data;
        renderCart();
    }
};

window.applyPromo = async function() {
    const code = document.getElementById('promoInput')?.value?.trim();
    if (!code) {
        window.showToast('Введите промокод', 'error');
        return;
    }
    const data = await apiPost('/api/cart/promo', { code });
    if (data.success) {
        cartData = data;
        renderCart();
        window.showToast(data.message || 'Промокод применен');
    } else {
        window.showToast(data.error || 'Неверный промокод', 'error');
    }
};

// ─── CHECKOUT REDIRECTS ──────────────────────────────────────
window.openCheckout = function() {
    window.location.href = '/checkout';
};
window.closeCheckout = function() {};
window.closeOrderSuccess = function() {};

// ─── AUTH MODALS ──────────────────────────────────────────────
window.openAuthModal = function(tab = 'login') {
    window.location.href = '/login';
};
window.closeAuthModal = function() {};

// ─── SKIN QUIZ ────────────────────────────────────────────────
const quizAnswers = {};

window.selectQuizOption = function(step, val, btn) {
    const optionsGroup = btn.closest('.quiz-options');
    optionsGroup.querySelectorAll('.quiz-option').forEach(opt => opt.classList.remove('selected'));
    btn.classList.add('selected');
    
    quizAnswers[step] = val;
    
    // Enable the "Next" button for this step
    const nextBtn = document.getElementById(`quizNext${step}`);
    if (nextBtn) nextBtn.disabled = false;
};

window.nextQuizStep = function(targetStep) {
    // Hide all steps
    document.querySelectorAll('.quiz-step').forEach(step => step.classList.remove('active'));
    
    // Show target step
    if (targetStep === 1) {
        document.getElementById('quizStep1')?.classList.add('active');
    } else if (targetStep === 2) {
        document.getElementById('quizStep2')?.classList.add('active');
    } else if (targetStep === 3) {
        document.getElementById('quizStep3')?.classList.add('active');
    }
};

window.submitQuiz = async function() {
    const data = {
        skin_type: quizAnswers[1] || '',
        skin_goal: quizAnswers[2] || '',
        skin_concern: quizAnswers[3] || ''
    };

    const res = await apiPost('/api/quiz/result', data);
    
    if (res.success) {
        document.getElementById('quizResultTitle').textContent = res.result_title;
        document.getElementById('quizResultSub').textContent = res.result_sub;

        const productsContainer = document.getElementById('quizResultProducts');
        if (productsContainer && res.products) {
            const productHtml = res.products.map(p => {
                const bg = '#E8C4C4'; // default pink visual background
                return `
                    <div class="quiz-prod-card">
                        <svg viewBox="0 0 80 100" width="50" fill="none">
                            <rect x="15" y="10" width="50" height="80" rx="8" fill="${bg}" stroke="#C07A8A" stroke-width="0.8"/>
                            <rect x="25" y="4" width="30" height="10" rx="4" fill="#C07A8A"/>
                        </svg>
                        <p class="quiz-prod-name">${p.name}</p>
                        <p class="quiz-prod-price">${parseFloat(p.price).toFixed(2)} р.</p>
                        <button onclick="addToCart(${p.id}, null)" style="margin-top:.5rem; background:var(--champagne); border:none; color:var(--burgundy); font-family:var(--sans); font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; padding:.4rem .8rem; cursor:pointer;">В корзину</button>
                    </div>
                `;
            }).join('');
            productsContainer.innerHTML = productHtml;
        }

        document.querySelectorAll('.quiz-step').forEach(step => step.classList.remove('active'));
        document.getElementById('quizResult')?.classList.add('active');
    } else {
        window.showToast('Не удалось рассчитать результаты квиза', 'error');
    }
};

window.resetQuiz = function() {
    // Clear selections
    document.querySelectorAll('.quiz-option').forEach(opt => opt.classList.remove('selected'));
    document.querySelectorAll('.btn-quiz-next').forEach(btn => btn.disabled = true);
    
    // Reset answers
    Object.keys(quizAnswers).forEach(key => delete quizAnswers[key]);
    
    // Go to first step
    window.nextQuizStep(1);
};

// ─── NEWSLETTER SUBSCRIPTION ──────────────────────────────────
window.openNewsletterModal = function() {
    document.getElementById('newsletterModal')?.classList.add('open');
    setTimeout(() => document.getElementById('newsletterEmail')?.focus(), 100);
};

window.closeNewsletterModal = function() {
    document.getElementById('newsletterModal')?.classList.remove('open');
};

window.submitNewsletter = async function(event) {
    if (event && typeof event.preventDefault === 'function') event.preventDefault();
    const input = document.getElementById('newsletterEmail');
    if (!input) return;
    const email = input.value.trim();
    if (!email || !email.includes('@')) {
        input.style.outline = '1.5px solid #8B4356';
        setTimeout(() => input.style.outline = '', 1500);
        window.showToast('Введите корректный email', 'error');
        return;
    }

    const res = await apiPost('/api/newsletter/subscribe', { email, source: 'footer' });
    if (res.success) {
        window.showToast(res.message || 'Спасибо за подписку!');
        input.value = '';
        window.closeNewsletterModal();
    } else {
        window.showToast(res.error || 'Не удалось оформить подписку', 'error');
    }
};

// ─── COOKIES BANNER ───────────────────────────────────────────
window.acceptCookies = function() {
    localStorage.setItem('cookies_accepted', 'true');
    document.getElementById('cookieBanner')?.classList.remove('show');
    document.body.classList.remove('has-cookie-banner');
};

window.declineCookies = function() {
    localStorage.setItem('cookies_accepted', 'false');
    document.getElementById('cookieBanner')?.classList.remove('show');
    document.body.classList.remove('has-cookie-banner');
};

// ─── BACK TO TOP & SCROLL ─────────────────────────────────────
window.scrollToTop = function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

// ─── ADD REVIEW MODAL ──────────────────────────────────────────
let reviewSearchTimer = null;

window.loadReviewProducts = async function(search = '') {
    const select = document.getElementById('reviewProductSelect');
    if (!select) return;
    select.innerHTML = '<option value="">Поиск товаров...</option>';
    const data = await apiGet('/api/reviews/products', search ? { search } : {});
    if (data.success && Array.isArray(data.products)) {
        if (data.products.length === 0) {
            select.innerHTML = '<option value="">Товары не найдены — измените запрос</option>';
        } else {
            select.innerHTML = '<option value="">-- Выберите товар --</option>' +
                data.products.map(p => `<option value="${p.id}">${escapeHtml(p.brand ? p.brand + ' — ' : '')}${escapeHtml(p.name)}</option>`).join('');
        }
    } else {
        select.innerHTML = '<option value="">Ошибка загрузки товаров</option>';
    }
};

window.onReviewProductSearch = function(val) {
    clearTimeout(reviewSearchTimer);
    reviewSearchTimer = setTimeout(() => window.loadReviewProducts(val.trim()), 250);
};

window.openReviewModal = async function() {
    document.getElementById('reviewModal')?.classList.add('open');
    setReviewRating(5);
    const searchInput = document.getElementById('reviewProductSearch');
    if (searchInput) searchInput.value = '';
    await window.loadReviewProducts('');
};

window.closeReviewModal = function() {
    document.getElementById('reviewModal')?.classList.remove('open');
};

window.setReviewRating = function(rating) {
    const ratingInput = document.getElementById('reviewRatingInput');
    if (ratingInput) ratingInput.value = rating;
    
    const stars = document.querySelectorAll('.star-rating-selector span');
    stars.forEach((star, idx) => {
        if (idx < rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
};

window.handleReviewSubmit = async function(event) {
    event.preventDefault();
    const errorEl = document.getElementById('review-error');
    if (errorEl) errorEl.style.display = 'none';

    const btn = event.target.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Отправка...';

    const formData = new FormData(event.target);
    const data = {};
    formData.forEach((value, key) => data[key] = value);

    // Make sure we have integer product_id and rating
    data.product_id = parseInt(data.product_id);
    data.rating = parseInt(data.rating);

    const res = await apiPost('/api/reviews/add', data);

    btn.disabled = false;
    btn.textContent = originalText;

    if (res.success) {
        window.showToast(res.message || 'Отзыв отправлен на модерацию!');
        closeReviewModal();
        event.target.reset();
        setReviewRating(5);
    } else {
        if (errorEl) {
            errorEl.textContent = res.error || 'Произошла ошибка при отправке отзыва';
            errorEl.style.display = 'block';
        }
    }
};

// ─── QUICK VIEW MODAL ──────────────────────────────────────────
window.openQuickView = async function(productId) {
    const modal = document.getElementById('quickViewModal');
    if (!modal) return;

    modal.classList.add('open');
    window.switchQvTab('desc'); // Reset to description tab

    const data = await apiGet(`/api/products/${productId}`);
    if (data.success && data.product) {
        const p = data.product;
        
        // Populate basic info
        document.getElementById('qvBrand').textContent = p.brand || 'KADIS';
        document.getElementById('qvName').textContent = p.name;
        document.getElementById('qvPrice').textContent = parseFloat(p.price).toFixed(2) + ' р.';
        
        const priceOldEl = document.getElementById('qvPriceOld');
        if (p.price_old) {
            priceOldEl.textContent = parseFloat(p.price_old).toFixed(2) + ' р.';
            priceOldEl.style.display = 'inline';
        } else {
            priceOldEl.style.display = 'none';
        }

        const starsCount = Math.round(p.rating || 5);
        document.getElementById('qvStars').textContent = '★'.repeat(starsCount) + '☆'.repeat(5 - starsCount);

        // Populate specs
        document.getElementById('qvVolume').textContent = p.volume_ml ? `Объем: ${p.volume_ml} мл` : 'Объем: --';
        document.getElementById('qvWeight').textContent = p.weight_g ? `Вес: ${p.weight_g} г` : 'Вес: --';
        document.getElementById('qvStock').textContent = p.stock > 0 ? `В наличии: ${p.stock} шт` : 'Нет в наличии';
        document.getElementById('qvStock').style.color = p.stock > 0 ? '#3D6B2E' : '#8B4356';

        // Populate tabs content
        document.getElementById('qvTab_desc').textContent = p.description || 'Описание товара временно отсутствует.';
        document.getElementById('qvTab_ing').textContent = p.ingredients || 'Состав не указан.';

        // Reviews tab count
        const reviewsCount = p.reviews ? p.reviews.length : 0;
        document.getElementById('qvReviewCount').textContent = reviewsCount;

        // Reviews list
        const reviewsListEl = document.getElementById('qvReviewsList');
        if (reviewsListEl) {
            if (p.reviews && p.reviews.length > 0) {
                reviewsListEl.innerHTML = p.reviews.map(r => `
                    <div style="border-bottom:0.5px solid rgba(168,130,62,0.1); padding-bottom:0.6rem; margin-bottom:0.6rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.2rem;">
                            <strong style="color:var(--burgundy); font-size:0.78rem;">${r.author_name} (${r.author_city || 'Минск'})</strong>
                            <span style="color:var(--champagne); font-size:0.75rem;">${'★'.repeat(r.rating)}${'☆'.repeat(5 - r.rating)}</span>
                        </div>
                        <p style="margin:0; font-size:0.78rem; line-height:1.4; color:var(--text-muted);">${r.text}</p>
                    </div>
                `).join('');
            } else {
                reviewsListEl.innerHTML = '<p style="font-size:0.78rem; color:var(--text-muted); font-style:italic; text-align:center; padding:1rem 0;">Отзывов пока нет. Будьте первым, кто оставит отзыв!</p>';
            }
        }

        // Setup add to cart button
        const atcBtn = document.getElementById('qvAddToCartBtn');
        if (atcBtn) {
            atcBtn.onclick = function() {
                addToCart(p.id, null);
                closeQuickView();
            };
        }
    } else {
        window.showToast(data.error || 'Не удалось загрузить данные о товаре', 'error');
        closeQuickView();
    }
};

window.closeQuickView = function() {
    document.getElementById('quickViewModal')?.classList.remove('open');
};

window.switchQvTab = function(tabName) {
    document.querySelectorAll('.qv-tab').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.qv-tab-content').forEach(content => {
        content.classList.remove('active');
        content.style.display = 'none';
    });

    const activeBtn = document.getElementById(`tabQv-${tabName}`);
    if (activeBtn) activeBtn.classList.add('active');

    const activeContent = document.getElementById(`qvTab_${tabName}`);
    if (activeContent) {
        activeContent.classList.add('active');
        activeContent.style.display = 'block';
    }
};

// ─── PROFILE REDIRECTS ──────────────────────────────────────────
window.openProfileModal = function() {
    window.location.href = '/profile';
};
window.closeProfileModal = function() {};

// ─── WISHLIST ──────────────────────────────────────────────────
window.toggleWishlist = function() {
    const sidebar = document.getElementById('wishlistSidebar');
    const overlay = document.getElementById('wishlistOverlay');
    if (sidebar && overlay) {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
        if (sidebar.classList.contains('open')) {
            window.renderWishlist();
        }
    }
};

window.openWishlist = function() {
    window.toggleWishlist();
};

window.loadWishlistIds = async function() {
    const data = await apiGet('/api/wishlist/ids');
    if (data.success && data.ids) {
        // Clear all active states first
        document.querySelectorAll('.wishlist-toggle-btn').forEach(btn => {
            btn.classList.remove('in-wishlist');
        });
        // Paint active states
        data.ids.forEach(id => {
            document.querySelectorAll(`.wishlist-toggle-btn[data-id="${id}"]`).forEach(btn => {
                btn.classList.add('in-wishlist');
            });
        });
        // Update badge
        const badge = document.getElementById('nav-wishlist-count');
        if (badge) {
            if (data.ids.length > 0) {
                badge.textContent = data.ids.length;
                badge.style.display = 'inline-flex';
            } else {
                badge.style.display = 'none';
            }
        }
    }
};

window.toggleWishlistItem = async function(productId, btn) {
    const data = await apiPost('/api/wishlist/toggle', { product_id: productId });
    if (data.success) {
        window.showToast(data.message || 'Связь с избранным обновлена');
        
        // Sync all buttons for this product
        document.querySelectorAll(`.wishlist-toggle-btn[data-id="${productId}"]`).forEach(b => {
            if (data.in_wishlist) {
                b.classList.add('in-wishlist');
            } else {
                b.classList.remove('in-wishlist');
            }
        });

        // Update badge
        const badge = document.getElementById('nav-wishlist-count');
        if (badge) {
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'inline-flex';
            } else {
                badge.style.display = 'none';
            }
        }

        // Reload wishlist sidebar if open
        const sidebar = document.getElementById('wishlistSidebar');
        if (sidebar && sidebar.classList.contains('open')) {
            window.renderWishlist();
        }
    } else {
        if (data.error && data.error.includes('авторизация')) {
            window.showToast('Для добавления в избранное необходимо войти', 'error');
            openAuthModal('login');
        } else {
            window.showToast(data.error || 'Произошла ошибка', 'error');
        }
    }
};

window.renderWishlist = async function() {
    const body = document.getElementById('wishlistBody');
    if (!body) return;

    body.innerHTML = '<div style="text-align:center; padding:3rem 0; color:var(--text-muted); font-size:0.8rem;">Загрузка избранного...</div>';

    try {
        const data = await apiGet('/api/wishlist');
        if (data && data.success && Array.isArray(data.products)) {
            if (data.products.length > 0) {
                body.innerHTML = data.products.map(p => {
                    const safeName = escapeHtml(p.name);
                    const safeImg = p.image ? escapeHtml(p.image) : '';
                    return `
                        <div class="cart-item" style="align-items:center; padding:1.2rem 0; border-bottom:0.5px solid rgba(168,130,62,0.15);">
                            <div style="width:50px; height:50px; background:rgba(168,130,62,0.06); border-radius:6px; display:flex; align-items:center; justify-content:center; cursor:pointer; overflow:hidden; flex-shrink:0;" onclick="closeWishlistAndOpenQV(${p.id})">
                                ${safeImg ? `<img src="${safeImg}" alt="${safeName}" onerror="this.style.display='none'" style="max-width:100%; max-height:100%; object-fit:contain;">` : `
                                <svg style="width:25px; height:35px; fill:none; stroke:currentColor; stroke-width:0.5;" viewBox="0 0 160 220">
                                    <rect x="40" y="30" width="80" height="160" rx="14" fill="#e8c4c4" stroke="#C07A8A" stroke-width="0.8"/>
                                    <rect x="55" y="80" width="50" height="40" fill="#FAF5EF" rx="2" stroke="#A8823E" stroke-width="0.4"/>
                                </svg>`}
                            </div>
                            <div class="cart-item-info" style="min-width:0; flex:1;">
                                <h4 class="cart-item-name" style="cursor:pointer;" onclick="closeWishlistAndOpenQV(${p.id})">${safeName}</h4>
                                <p class="cart-item-price" style="font-size:0.75rem;">${formatPrice(p.price)}</p>
                            </div>
                            <div style="display:flex; flex-direction:column; gap:0.5rem; align-items:flex-end;">
                                <button onclick="event.stopPropagation(); toggleWishlistItem(${p.id}, this)" class="wishlist-toggle-btn in-wishlist" data-id="${p.id}" style="background:none; border:none; cursor:pointer; color:#8B4356;" title="Удалить">
                                    ✕
                                </button>
                                <button onclick="event.stopPropagation(); addToCart(${p.id}, null); toggleWishlist();" style="background:none; border:0.5px solid var(--burgundy); color:var(--burgundy); font-family:var(--sans); font-size:0.6rem; letter-spacing:0.05em; text-transform:uppercase; padding:0.4rem 0.6rem; cursor:pointer; border-radius:3px; transition:all 0.2s;" onmouseover="this.style.background='var(--burgundy)'; this.style.color='#fff';" onmouseout="this.style.background='none'; this.style.color='var(--burgundy)';">
                                    В корзину
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                body.innerHTML = '<div style="text-align:center; padding:3rem 0; color:var(--text-muted); font-size:0.8rem; font-style:italic;">В вашем списке избранного пока пусто.</div>';
            }
        } else {
            body.innerHTML = `<div style="text-align:center; padding:3rem 0; color:#8B4356; font-size:0.8rem;">${escapeHtml(data?.error || 'Для просмотра избранного необходимо войти в аккаунт.')}</div>`;
        }
    } catch (e) {
        console.error('Wishlist render error:', e);
        body.innerHTML = '<div style="text-align:center; padding:3rem 0; color:#8B4356; font-size:0.8rem;">Не удалось загрузить избранное. Попробуйте ещё раз.</div>';
    }
};

window.closeWishlistAndOpenQV = function(productId) {
    toggleWishlist();
    setTimeout(() => {
        window.location.href = '/product/' + productId;
    }, 150);
};

// ─── INITIALIZATION ───────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isCoarsePointer = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;

    // 0. Initialize Three.js 3D luxury scenes
    initAll3DScenes();

    // 1. Load cart data
    loadCart();
    loadWishlistIds();

    // 2. Silky compositor-only custom cursor (requestAnimationFrame lerp)
    const cursor = document.getElementById('cursor');
    const cursorRing = document.getElementById('cursorRing');

    if (cursor && cursorRing && !reducedMotion && !isCoarsePointer) {
        let mouseX = -100, mouseY = -100;
        let ringX = -100, ringY = -100;
        let cursorActive = false;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            if (!cursorActive) {
                cursorActive = true;
                ringX = mouseX;
                ringY = mouseY;
                cursor.classList.add('is-active');
                cursorRing.classList.add('is-active');
            }
            cursor.style.transform = `translate3d(${mouseX}px, ${mouseY}px, 0) translate(-50%, -50%)`;
        }, { passive: true });

        document.addEventListener('mouseleave', () => {
            cursorActive = false;
            cursor.classList.remove('is-active');
            cursorRing.classList.remove('is-active');
        });

        const tickCursor = () => {
            if (cursorActive) {
                ringX += (mouseX - ringX) * 0.16;
                ringY += (mouseY - ringY) * 0.16;
                cursorRing.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) translate(-50%, -50%)`;
            }
            requestAnimationFrame(tickCursor);
        };
        requestAnimationFrame(tickCursor);

        document.addEventListener('mouseover', (e) => {
            const target = e.target.closest('a, button, .product-card, .cat-card, summary');
            const stage3d = e.target.closest('.scene3d-stage');
            cursorRing.classList.toggle('is-hovering', Boolean(target));
            cursorRing.classList.toggle('is-dragging-3d', Boolean(stage3d));
        });
    }

    // 3. Elevated glassmorphic header + Back to Top + Scroll progress fallback
    const mainNav = document.getElementById('mainNav');
    const backToTop = document.getElementById('backToTop');
    const progressBar = document.getElementById('scrollProgressBar');
    const supportsScrollTimeline = CSS.supports && CSS.supports('animation-timeline: scroll()');

    const onScroll = () => {
        const y = window.scrollY;
        if (mainNav) {
            mainNav.classList.toggle('is-scrolled', y > 36);
        }
        if (backToTop) {
            backToTop.classList.toggle('visible', y > 500);
        }
        if (progressBar && !supportsScrollTimeline && !reducedMotion) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(1, Math.max(0, y / docHeight)) : 0;
            progressBar.style.transform = `scaleX(${ratio})`;
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 4. Cookies Banner visibility logic
    if (!localStorage.getItem('cookies_accepted')) {
        setTimeout(() => {
            const banner = document.getElementById('cookieBanner');
            if (banner) {
                banner.classList.add('show');
                document.body.classList.add('has-cookie-banner');
            }
        }, 1500);
    }

    // 5. Performant IntersectionObserver Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0) {
        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealElements.forEach((el) => el.classList.add('visible'));
        } else {
            const revealObserver = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
            );
            revealElements.forEach((el) => revealObserver.observe(el));
        }
    }

    // 6. Animated stat counters
    const statCounters = document.querySelectorAll('[data-count-to]');
    if (statCounters.length > 0 && !reducedMotion && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = parseFloat(el.dataset.countTo || '0');
                    const suffix = el.dataset.countSuffix || '';
                    const duration = 1200;
                    const start = performance.now();

                    const step = (now) => {
                        const p = Math.min(1, (now - start) / duration);
                        const eased = 1 - Math.pow(1 - p, 3);
                        el.textContent = Math.round(target * eased) + suffix;
                        if (p < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                    obs.unobserve(el);
                });
            },
            { threshold: 0.35 }
        );
        statCounters.forEach((el) => counterObserver.observe(el));
    }

    // 7. 3D Perspective Tilt + Specular Sheen on .tilt-card elements
    if (!reducedMotion && !isCoarsePointer) {
        document.querySelectorAll('.tilt-card').forEach((card) => {
            let sheen = card.querySelector('.tilt-sheen');
            if (!sheen) {
                sheen = document.createElement('div');
                sheen.className = 'tilt-sheen';
                card.appendChild(sheen);
            }

            const maxTilt = parseFloat(card.dataset.tiltMax || '6');

            card.addEventListener('pointerenter', () => {
                card.classList.add('is-tilting');
            });

            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                if (!rect.width || !rect.height) return;
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                const rotY = (px - 0.5) * (maxTilt * 2);
                const rotX = (0.5 - py) * (maxTilt * 2);

                card.style.transform = `perspective(900px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) translateY(-5px)`;
                card.style.setProperty('--sheen-x', `${(px * 100).toFixed(1)}%`);
                card.style.setProperty('--sheen-y', `${(py * 100).toFixed(1)}%`);
            }, { passive: true });

            card.addEventListener('pointerleave', () => {
                card.classList.remove('is-tilting');
                card.style.transform = '';
            });
        });
    }

    // 8. Megamenu tabs switching on hover
    const tabTriggers = document.querySelectorAll('.megamenu-tab-trigger');
    const tabContents = document.querySelectorAll('.megamenu-tab-content');

    tabTriggers.forEach(trigger => {
        trigger.addEventListener('mouseenter', () => {
            const targetId = trigger.getAttribute('data-target');
            if (!targetId) return;

            tabTriggers.forEach(t => t.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));

            trigger.classList.add('active');
            const targetContent = document.getElementById(targetId);
            if (targetContent) targetContent.classList.add('active');
        });
    });

    // 9. Homepage Bestsellers Filter with smooth transition
    const homeFilterButtons = document.querySelectorAll('.products-filter .filter-btn');
    const homeProductCards = document.querySelectorAll('#productsGrid .product-card');
    const emptyState = document.getElementById('productsEmptyState');

    if (homeFilterButtons.length > 0 && homeProductCards.length > 0) {
        homeFilterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                homeFilterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const selectedCat = btn.getAttribute('data-category');
                let visibleCount = 0;

                homeProductCards.forEach(card => {
                    const cardCat = card.getAttribute('data-cat-slug');
                    const match = selectedCat === '' || cardCat === selectedCat;
                    if (match) {
                        card.style.display = 'block';
                        card.classList.remove('is-filtering-out');
                        card.classList.add('visible');
                        visibleCount++;
                    } else {
                        card.classList.add('is-filtering-out');
                        card.style.display = 'none';
                    }
                });

                if (emptyState) {
                    if (visibleCount === 0) {
                        emptyState.style.display = 'block';
                        const link = emptyState.querySelector('a');
                        if (link) {
                            link.href = selectedCat ? `/catalog?category=${encodeURIComponent(selectedCat)}` : '/catalog';
                        }
                    } else {
                        emptyState.style.display = 'none';
                    }
                }
            });
        });
    }

    // 10. Auto-scroll to products if query filters are active
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('category') || urlParams.has('brand') || urlParams.has('badge')) {
        const productsSection = document.getElementById('products');
        if (productsSection) {
            setTimeout(() => {
                productsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 650);
        }
    }
});
