<!-- ─── CHECKOUT MODAL ──────────────────────────────────────────────────── -->
<div class="popup-overlay" id="checkoutModal" style="z-index:500;">
  <div class="popup-box" style="max-width:640px; grid-template-columns:1fr; padding:0;">
    <button class="popup-close" id="checkoutModalClose">✕</button>
    <div style="padding:2.5rem;">
      <h2 style="font-family:var(--serif); font-size:1.8rem; font-weight:300; color:var(--burgundy); margin-bottom:1.5rem;">Оформление заказа</h2>
      <form id="checkoutForm">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Имя *</label>
            <input type="text" name="customer_name" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="Ваше имя" value="<?= e($currentUser['name'] ?? '') ?>">
          </div>
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Телефон *</label>
            <input type="tel" name="customer_phone" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="+375 (29) ...">
          </div>
          <div style="grid-column:1/-1;">
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Email *</label>
            <input type="email" name="customer_email" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="email@example.com">
          </div>
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Способ доставки</label>
            <select name="delivery_method" class="newsletter-input" style="width:100%; padding:.8rem 1rem; cursor:pointer;">
              <option value="courier">Курьер по Минску</option>
              <option value="pickup">Самовывоз</option>
              <option value="post">Почта Беларуси</option>
            </select>
          </div>
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Способ оплаты</label>
            <select name="payment_method" class="newsletter-input" style="width:100%; padding:.8rem 1rem; cursor:pointer;">
              <option value="card">Банковская карта</option>
              <option value="erip">ЕРИП</option>
              <option value="cash">Наличные при получении</option>
            </select>
          </div>
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Город</label>
            <input type="text" name="city" class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="Минск">
          </div>
          <div>
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Адрес</label>
            <input type="text" name="address" class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="ул. Ленина, 1, кв. 5">
          </div>
          <div style="grid-column:1/-1;">
            <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Комментарий</label>
            <textarea name="comment" class="newsletter-input" style="width:100%; padding:.8rem 1rem; resize:vertical; min-height:70px;" placeholder="Пожелания к заказу..."></textarea>
          </div>
        </div>
        <button type="submit" class="nav-cart-btn" style="width:100%; margin-top:1.5rem; padding:1rem; font-size:.75rem;">Оформить заказ →</button>
      </form>
    </div>
  </div>
</div>

<!-- ─── ORDER SUCCESS MODAL ──────────────────────────────────────────────── -->
<div class="popup-overlay" id="orderSuccessModal" style="z-index:600;">
  <div class="popup-box" style="max-width:440px; grid-template-columns:1fr; text-align:center; padding:3rem;">
    <div style="font-family:var(--serif); font-size:3rem; color:var(--champagne); margin-bottom:1rem;">✓</div>
    <h2 style="font-family:var(--serif); font-size:1.8rem; font-weight:300; color:var(--burgundy); margin-bottom:.5rem;">Заказ оформлен!</h2>
    <p style="font-size:.85rem; color:var(--text-muted); margin-bottom:1rem;">Номер вашего заказа:</p>
    <p id="orderNumber" style="font-family:var(--serif); font-size:1.5rem; color:var(--burgundy); font-weight:500; margin-bottom:1.5rem;"></p>
    <p style="font-size:.82rem; color:var(--text-muted); line-height:1.7; margin-bottom:2rem;">Мы свяжемся с вами в ближайшее время для подтверждения заказа.</p>
    <button id="orderSuccessClose" class="nav-cart-btn" style="width:100%;">Продолжить покупки</button>
  </div>
</div>

<!-- ─── AUTH MODAL ───────────────────────────────────────────────────────── -->
<div class="popup-overlay" id="authModal" style="z-index:500;">
  <div class="popup-box" style="max-width:440px; grid-template-columns:1fr; padding:0;">
    <button class="popup-close" id="authModalClose">✕</button>
    <div style="padding:2.5rem;">
      <div style="display:flex; gap:0; margin-bottom:2rem; border-bottom:.5px solid rgba(168,130,62,.2);">
        <button class="auth-tab active" data-tab="login" style="flex:1; background:none; border:none; padding:.8rem; font-family:var(--sans); font-size:.7rem; letter-spacing:.15em; text-transform:uppercase; cursor:pointer; color:var(--text-muted); border-bottom:2px solid transparent; transition:all .2s;" onclick="switchAuthTab('login')">Войти</button>
        <button class="auth-tab" data-tab="register" style="flex:1; background:none; border:none; padding:.8rem; font-family:var(--sans); font-size:.7rem; letter-spacing:.15em; text-transform:uppercase; cursor:pointer; color:var(--text-muted); border-bottom:2px solid transparent; transition:all .2s;" onclick="switchAuthTab('register')">Регистрация</button>
      </div>

      <form id="authForm_login" class="auth-form active">
        <div style="margin-bottom:1rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Email</label>
          <input type="email" name="email" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="email@example.com">
        </div>
        <div style="margin-bottom:1.5rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Пароль</label>
          <input type="password" name="password" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="••••••">
        </div>
        <button type="submit" class="nav-cart-btn" style="width:100%; padding:1rem;">Войти</button>
      </form>

      <form id="authForm_register" class="auth-form" style="display:none;">
        <div style="margin-bottom:1rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Имя *</label>
          <input type="text" name="name" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="Ваше имя">
        </div>
        <div style="margin-bottom:1rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Email *</label>
          <input type="email" name="email" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="email@example.com">
        </div>
        <div style="margin-bottom:1rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Телефон</label>
          <input type="tel" name="phone" class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="+375 (29) ...">
        </div>
        <div style="margin-bottom:1.5rem;">
          <label style="display:block; font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.4rem;">Пароль *</label>
          <input type="password" name="password" required class="newsletter-input" style="width:100%; padding:.8rem 1rem;" placeholder="Минимум 6 символов">
        </div>
        <button type="submit" class="nav-cart-btn" style="width:100%; padding:1rem;">Зарегистрироваться</button>
      </form>
    </div>
  </div>
</div>

<style>
.auth-tab.active { color: var(--burgundy) !important; border-bottom-color: var(--champagne) !important; }
.auth-form { display: block; }
.auth-form:not(.active) { display: none; }
</style>
