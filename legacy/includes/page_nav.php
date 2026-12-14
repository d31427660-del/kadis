<!-- ─── NAVIGATION ─────────────────────────────────── -->
<nav id="mainNav">
  <a href="<?= APP_URL ?>" class="nav-logo">KAD<span>I</span>S</a>
  <ul class="nav-links">
    <li><a href="#categories">Каталог</a></li>
    <li><a href="#products">Новинки</a></li>
    <li><a href="#story">О нас</a></li>
    <li><a href="#">Акции</a></li>
    <li><a href="#">Блог</a></li>
  </ul>
  <div class="nav-actions">
    <svg class="nav-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
    <?php if ($currentUser): ?>
      <span style="font-size:.7rem; letter-spacing:.1em; color:var(--text-muted);"><?= e($currentUser['name']) ?></span>
      <button id="logoutBtn" class="nav-icon" style="background:none; border:none; cursor:pointer; font-size:.65rem; letter-spacing:.1em; text-transform:uppercase; color:var(--text-muted);">Выйти</button>
    <?php else: ?>
      <svg class="nav-icon nav-icon-user" viewBox="0 0 24 24" style="cursor:pointer;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    <?php endif; ?>
    <svg class="nav-icon" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    <button class="nav-cart-btn">
      Корзина <span class="nav-cart-count"><?= $cartCount > 0 ? "($cartCount)" : '' ?></span>
    </button>
  </div>
</nav>
