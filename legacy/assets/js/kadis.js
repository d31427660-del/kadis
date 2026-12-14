/* ══════════════════════════════════════════════════════════════════════════
   KADIS — Main JavaScript (API-connected)
   All cart, auth, newsletter, quiz, wishlist operations go through PHP API
══════════════════════════════════════════════════════════════════════════ */

const API = {
  cart:       '/kadis/api/cart.php',
  products:   '/kadis/api/products.php',
  orders:     '/kadis/api/orders.php',
  auth:       '/kadis/api/auth.php',
  newsletter: '/kadis/api/newsletter.php',
  quiz:       '/kadis/api/quiz.php',
  reviews:    '/kadis/api/reviews.php',
  wishlist:   '/kadis/api/wishlist.php',
  blog:       '/kadis/api/blog.php',
};

/* ── Utility: fetch JSON ─────────────────────────────────────────────────── */
async function apiPost(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
  });
  return res.json();
}

async function apiGet(url, params = {}) {
  const qs = new URLSearchParams(params).toString();
  const res = await fetch(qs ? `${url}?${qs}` : url);
  return res.json();
}

/* ── Toast ───────────────────────────────────────────────────────────────── */
function showToast(msg, type = 'default') {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.className = 'toast show' + (type === 'error' ? ' toast-error' : '');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), 3500);
}

/* ── Cart State ──────────────────────────────────────────────────────────── */
let cartData = { cart: {}, totals: { count: 0, subtotal: 0, total: 0, shipping: 0 } };

async function loadCart() {
  const data = await apiGet(API.cart, { action: 'get' });
  if (data.success) {
    cartData = data;
    renderCart();
  }
}

function renderCart() {
  const { cart, totals } = cartData;
  const items = Object.values(cart);

  // Update nav counter
  document.querySelectorAll('.nav-cart-count').forEach(el => {
    el.textContent = totals.count > 0 ? `(${totals.count})` : '';
  });

  const cartEmpty  = document.getElementById('cartEmpty');
  const cartItems  = document.getElementById('cartItems');
  const cartFooter = document.getElementById('cartFooter');

  if (!cartItems) return;

  if (items.length === 0) {
    cartEmpty.style.display  = 'flex';
    cartItems.style.display  = 'none';
    cartFooter.style.display = 'none';
    return;
  }

  cartEmpty.style.display  = 'none';
  cartItems.style.display  = 'block';
  cartFooter.style.display = 'block';

  cartItems.innerHTML = items.map(item => `
    <div class="cart-item">
      <div class="cart-item-img">
        <svg viewBox="0 0 70 80" width="40" fill="none">
          <rect x="10" y="8" width="50" height="65" rx="7" fill="#E8C4C4" stroke="rgba(168,130,62,0.3)" stroke-width="0.7"/>
          <rect x="22" y="2" width="26" height="9" rx="3" fill="rgba(201,160,106,0.5)"/>
        </svg>
      </div>
      <div>
        <p class="cart-item-brand">${item.brand}</p>
        <p class="cart-item-name">${item.name}</p>
        <div class="cart-item-qty">
          <button class="qty-btn" onclick="updateCartItem('${item.key}', ${item.qty - 1})">−</button>
          <span class="qty-num">${item.qty}</span>
          <button class="qty-btn" onclick="updateCartItem('${item.key}', ${item.qty + 1})">+</button>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-end;">
        <span class="cart-item-price">${(item.price * item.qty).toFixed(2)} р.</span>
        <button class="cart-item-remove" onclick="removeCartItem('${item.key}')">✕</button>
      </div>
    </div>
  `).join('');

  const sub = document.getElementById('cartSubtotal');
  const tot = document.getElementById('cartTotal');
  if (sub) sub.textContent = totals.subtotal.toFixed(2) + ' р.';
  if (tot) tot.textContent = totals.total.toFixed(2) + ' р.';
}

async function addToCart(productId, giftSetId = null) {
  const payload = giftSetId
    ? { action: 'add', gift_set_id: giftSetId, qty: 1 }
    : { action: 'add', product_id: productId, qty: 1 };

  const data = await apiPost(API.cart, payload);
  if (data.success) {
    cartData = data;
    renderCart();
    openCart();
    showToast(data.message);
  } else {
    showToast(data.error || 'Ошибка', 'error');
  }
}

async function updateCartItem(key, qty) {
  const data = await apiPost(API.cart, { action: 'update', key, qty });
  if (data.success) { cartData = data; renderCart(); }
}

async function removeCartItem(key) {
  const data = await apiPost(API.cart, { action: 'remove', key });
  if (data.success) { cartData = data; renderCart(); }
}

/* ── Cart Sidebar ────────────────────────────────────────────────────────── */
function openCart()  {
  document.getElementById('cartSidebar')?.classList.add('open');
  document.getElementById('cartOverlay')?.classList.add('open');
}
function closeCart() {
  document.getElementById('cartSidebar')?.classList.remove('open');
  document.getElementById('cartOverlay')?.classList.remove('open');
}

/* ── Promo Code ──────────────────────────────────────────────────────────── */
async function applyPromo() {
  const code = document.getElementById('promoInput')?.value?.trim();
  if (!code) return;
  const data = await apiPost(API.cart, { action: 'promo', code });
  if (data.success) {
    showToast(data.message);
    const tot = document.getElementById('cartTotal');
    if (tot) { tot.textContent = data.total.toFixed(2) + ' р.'; tot.style.color = '#3D6B2E'; }
  } else {
    showToast(data.error, 'error');
  }
}

/* ── Checkout ────────────────────────────────────────────────────────────── */
async function placeOrder(formData) {
  const data = await apiPost(API.orders, { action: 'place', ...formData });
  if (data.success) {
    cartData = { cart: {}, totals: { count: 0, subtotal: 0, total: 0, shipping: 0 } };
    renderCart();
    closeCart();
    showToast(data.message);
    // Show order confirmation
    const modal = document.getElementById('orderSuccessModal');
    if (modal) {
      document.getElementById('orderNumber').textContent = data.order_number;
      modal.classList.add('open');
    }
  } else {
    showToast(data.error, 'error');
  }
  return data;
}

/* ── Auth ────────────────────────────────────────────────────────────────── */
async function login(email, password) {
  const data = await apiPost(API.auth, { action: 'login', email, password });
  if (data.success) {
    showToast(data.message);
    setTimeout(() => location.reload(), 800);
  } else {
    showToast(data.error, 'error');
  }
  return data;
}

async function register(name, email, phone, password) {
  const data = await apiPost(API.auth, { action: 'register', name, email, phone, password });
  if (data.success) {
    showToast(data.message);
    setTimeout(() => location.reload(), 800);
  } else {
    showToast(data.error, 'error');
  }
  return data;
}

async function logout() {
  await apiPost(API.auth, { action: 'logout' });
  location.reload();
}

/* ── Newsletter ──────────────────────────────────────────────────────────── */
async function subscribeNewsletter(email, source = 'footer') {
  const data = await apiPost(API.newsletter, { email, source });
  if (data.success) {
    showToast(data.message);
  } else {
    showToast(data.error, 'error');
  }
  return data;
}

/* ── Skin Quiz ───────────────────────────────────────────────────────────── */
const quizAnswers = {};

async function submitQuiz(email = '') {
  const data = await apiPost(API.quiz, {
    action:       'result',
    skin_type:    quizAnswers[1] || 'normal',
    skin_goal:    quizAnswers[2] || 'hydra',
    skin_concern: quizAnswers[3] || 'none',
    email,
  });
  if (data.success) {
    document.getElementById('quizResultTitle').textContent = data.result_title;
    document.getElementById('quizResultSub').textContent   = data.result_sub;

    const container = document.getElementById('quizResultProducts');
    if (container && data.products) {
      container.innerHTML = data.products.map(p => `
        <div class="quiz-prod-card">
          <svg viewBox="0 0 80 100" width="50" fill="none">
            <rect x="15" y="10" width="50" height="80" rx="8" fill="#E8C4C4" stroke="#C07A8A" stroke-width="0.8"/>
            <rect x="25" y="4" width="30" height="10" rx="4" fill="#C07A8A"/>
          </svg>
          <p class="quiz-prod-name">${p.name}</p>
          <p class="quiz-prod-price">${parseFloat(p.price).toFixed(2)} р.</p>
          <button onclick="addToCart(${p.id})" style="margin-top:.5rem; background:var(--champagne); border:none; color:var(--burgundy); font-family:var(--sans); font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; padding:.4rem .8rem; cursor:pointer;">В корзину</button>
        </div>
      `).join('');
    }
    goToStep(3, 'quizResult');
  }
}

function goToStep(from, to) {
  document.getElementById('quizStep' + from)?.classList.remove('active');
  document.getElementById(to)?.classList.add('active');
}

/* ── Wishlist ────────────────────────────────────────────────────────────── */
async function toggleWishlist(productId, btn) {
  const data = await apiPost(API.wishlist, { action: 'toggle', product_id: productId });
  if (data.success) {
    showToast(data.message);
    if (btn) btn.style.color = data.action === 'added' ? 'var(--rose-dark)' : '';
  } else if (data.logged_in === false) {
    showToast('Войдите в аккаунт, чтобы добавить в избранное', 'error');
    openAuthModal('login');
  } else {
    showToast(data.error, 'error');
  }
}

/* ── Auth Modal ──────────────────────────────────────────────────────────── */
function openAuthModal(tab = 'login') {
  const modal = document.getElementById('authModal');
  if (!modal) return;
  modal.classList.add('open');
  switchAuthTab(tab);
}
function closeAuthModal() {
  document.getElementById('authModal')?.classList.remove('open');
}
function switchAuthTab(tab) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === tab));
  document.querySelectorAll('.auth-form').forEach(f => f.classList.toggle('active', f.id === 'authForm_' + tab));
}

/* ── Checkout Modal ──────────────────────────────────────────────────────── */
function openCheckout() {
  if (cartData.totals.count === 0) { showToast('Корзина пуста', 'error'); return; }
  document.getElementById('checkoutModal')?.classList.add('open');
}
function closeCheckout() {
  document.getElementById('checkoutModal')?.classList.remove('open');
}

/* ── Products: load from API ─────────────────────────────────────────────── */
async function loadProducts(category = '', page = 1) {
  const grid = document.getElementById('productsGrid');
  if (!grid) return;
  grid.style.opacity = '0.5';

  const data = await apiGet(API.products, { action: 'list', category, page, limit: 8 });
  if (data.success) {
    grid.innerHTML = data.products.map(p => `
      <div class="product-card reveal visible" data-id="${p.id}">
        <div class="product-img">
          <div class="product-img-inner">
            <svg class="prod-visual" viewBox="0 0 160 220" fill="none">
              <rect x="40" y="30" width="80" height="160" rx="14" fill="#E8C4C4" stroke="#C07A8A" stroke-width="0.8"/>
              <rect x="55" y="18" width="50" height="16" rx="5" fill="#C07A8A" stroke="#8B4356" stroke-width="0.6"/>
              <text x="80" y="125" font-family="Cormorant Garamond,serif" font-size="9" fill="#8B4356" text-anchor="middle" letter-spacing="2">${p.brand.toUpperCase()}</text>
            </svg>
          </div>
          ${p.badge ? `<div class="product-badge">${p.badge}</div>` : ''}
          <div class="product-quick" onclick="addToCart(${p.id})">Добавить в корзину</div>
        </div>
        <div class="product-info">
          <p class="product-brand">${p.brand}</p>
          <p class="product-name">${p.name}</p>
          <div class="product-footer">
            <div>
              <span class="product-price">${parseFloat(p.price).toFixed(2)} р.</span>
              ${p.price_old ? `<span class="product-price-old">${parseFloat(p.price_old).toFixed(2)} р.</span>` : ''}
            </div>
            <span class="product-stars">${'★'.repeat(Math.round(p.rating))}${'☆'.repeat(5 - Math.round(p.rating))}</span>
          </div>
        </div>
      </div>
    `).join('');
    grid.style.opacity = '1';
  }
}

/* ── Init ────────────────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {

  // Load cart
  loadCart();

  // Cart open/close
  document.querySelector('.nav-cart-btn')?.addEventListener('click', openCart);
  document.getElementById('cartClose')?.addEventListener('click', closeCart);
  document.getElementById('cartOverlay')?.addEventListener('click', closeCart);

  // Promo
  document.getElementById('promoBtn')?.addEventListener('click', applyPromo);
  document.getElementById('promoInput')?.addEventListener('keydown', e => { if (e.key === 'Enter') applyPromo(); });

  // Checkout button in cart
  document.querySelector('.cart-checkout-btn')?.addEventListener('click', openCheckout);

  // Filter buttons
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const cat = this.dataset.category || '';
      loadProducts(cat);
    });
  });

  // Newsletter footer
  document.querySelector('.newsletter-btn')?.addEventListener('click', async () => {
    const inp = document.querySelector('.newsletter-input');
    if (!inp) return;
    const email = inp.value.trim();
    if (!email.includes('@')) {
      inp.style.outline = '1.5px solid #8B4356';
      setTimeout(() => inp.style.outline = '', 1500);
      return;
    }
    const data = await subscribeNewsletter(email, 'footer');
    if (data.success) {
      const btn = document.querySelector('.newsletter-btn');
      btn.textContent = '✓ Подписано!';
      btn.style.background = '#3D6B2E';
      inp.value = '';
    }
  });

  // Popup newsletter
  document.getElementById('popupSubmit')?.addEventListener('click', async () => {
    const email = document.getElementById('popupEmail')?.value;
    if (!email?.includes('@')) {
      document.getElementById('popupEmail').style.outline = '1.5px solid #8B4356';
      setTimeout(() => document.getElementById('popupEmail').style.outline = '', 1500);
      return;
    }
    const data = await subscribeNewsletter(email, 'popup');
    if (data.success) {
      document.getElementById('discountPopup')?.classList.remove('open');
      showToast(data.message);
    }
  });

  // Quiz options
  document.querySelectorAll('.quiz-option').forEach(opt => {
    opt.addEventListener('click', function () {
      const step = this.dataset.step;
      this.closest('.quiz-options').querySelectorAll('.quiz-option').forEach(o => o.classList.remove('selected'));
      this.classList.add('selected');
      quizAnswers[step] = this.dataset.val;
      const nextBtn = document.getElementById('quizNext' + step);
      if (nextBtn) nextBtn.disabled = false;
    });
  });

  document.getElementById('quizNext1')?.addEventListener('click', () => goToStep(1, 'quizStep2'));
  document.getElementById('quizNext2')?.addEventListener('click', () => goToStep(2, 'quizStep3'));
  document.getElementById('quizBack2')?.addEventListener('click', () => goToStep(2, 'quizStep1'));
  document.getElementById('quizBack3')?.addEventListener('click', () => goToStep(3, 'quizStep2'));
  document.getElementById('quizNext3')?.addEventListener('click', () => submitQuiz());

  // Auth modal tabs
  document.querySelectorAll('.auth-tab').forEach(tab => {
    tab.addEventListener('click', () => switchAuthTab(tab.dataset.tab));
  });

  // Login form
  document.getElementById('loginForm')?.addEventListener('submit', async e => {
    e.preventDefault();
    const email    = e.target.email.value;
    const password = e.target.password.value;
    await login(email, password);
  });

  // Register form
  document.getElementById('registerForm')?.addEventListener('submit', async e => {
    e.preventDefault();
    const name     = e.target.name.value;
    const email    = e.target.email.value;
    const phone    = e.target.phone?.value || '';
    const password = e.target.password.value;
    await register(name, email, phone, password);
  });

  // Checkout form
  document.getElementById('checkoutForm')?.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = e.target.querySelector('[type=submit]');
    btn.disabled = true;
    btn.textContent = 'Оформляем...';

    const formData = {
      name:            e.target.customer_name.value,
      email:           e.target.customer_email.value,
      phone:           e.target.customer_phone.value,
      payment_method:  e.target.payment_method.value,
      delivery_method: e.target.delivery_method.value,
      city:            e.target.city?.value || '',
      address:         e.target.address?.value || '',
      comment:         e.target.comment?.value || '',
    };

    const data = await placeOrder(formData);
    if (!data.success) {
      btn.disabled = false;
      btn.textContent = 'Оформить заказ';
    }
  });

  // Auth icons in nav
  document.querySelector('.nav-icon-user')?.addEventListener('click', () => {
    openAuthModal('login');
  });

  // Logout
  document.getElementById('logoutBtn')?.addEventListener('click', logout);

  // Close auth modal
  document.getElementById('authModalClose')?.addEventListener('click', closeAuthModal);
  document.getElementById('authModal')?.addEventListener('click', e => {
    if (e.target === document.getElementById('authModal')) closeAuthModal();
  });

  // Close checkout modal
  document.getElementById('checkoutModalClose')?.addEventListener('click', closeCheckout);

  // Order success modal close
  document.getElementById('orderSuccessClose')?.addEventListener('click', () => {
    document.getElementById('orderSuccessModal')?.classList.remove('open');
  });
});
