<?php
$pageTitle = 'Дашборд';
require_once __DIR__ . '/includes/admin_header.php';

$db = Database::getInstance();

// Stats
$stats = [];

$stats['orders_today'] = $db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$stats['orders_total'] = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$stats['revenue_today']= $db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'")->fetchColumn();
$stats['revenue_month']= $db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW()) AND status != 'cancelled'")->fetchColumn();
$stats['users_total']  = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['products']     = $db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$stats['low_stock']    = $db->query("SELECT COUNT(*) FROM products WHERE stock < 5 AND is_active = 1")->fetchColumn();
$stats['pending']      = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Recent orders
$recentOrders = $db->query("
    SELECT o.order_number, o.customer_name, o.total, o.status, o.payment_status, o.created_at,
           COUNT(oi.id) AS items
    FROM orders o
    JOIN order_items oi ON oi.order_id = o.id
    GROUP BY o.id
    ORDER BY o.created_at DESC LIMIT 8
")->fetchAll();

// Top products
$topProducts = $db->query("
    SELECT p.name, p.brand, SUM(oi.qty) AS sold, SUM(oi.total) AS revenue
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    GROUP BY oi.product_id
    ORDER BY sold DESC LIMIT 5
")->fetchAll();

// Newsletter count
$newsletterCount = $db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active = 1")->fetchColumn();
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-card-label">Заказов сегодня</div>
    <div class="stat-card-value"><?= $stats['orders_today'] ?></div>
    <div class="stat-card-sub">Ожидают: <?= $stats['pending'] ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Выручка за месяц</div>
    <div class="stat-card-value"><?= formatPrice((float)$stats['revenue_month']) ?></div>
    <div class="stat-card-sub">Сегодня: <?= formatPrice((float)$stats['revenue_today']) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Пользователей</div>
    <div class="stat-card-value"><?= $stats['users_total'] ?></div>
    <div class="stat-card-sub">Подписчиков: <?= $newsletterCount ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Товаров</div>
    <div class="stat-card-value"><?= $stats['products'] ?></div>
    <div class="stat-card-sub" style="<?= $stats['low_stock'] > 0 ? 'color:#8B1A1A' : '' ?>">
      <?= $stats['low_stock'] > 0 ? 'Мало на складе: ' . $stats['low_stock'] : 'Всё в наличии' ?>
    </div>
  </div>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">

  <div class="card">
    <div class="card-title">Последние заказы</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Оплата</th>
            <th>Дата</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentOrders as $order): ?>
          <tr>
            <td><strong><?= e($order['order_number']) ?></strong></td>
            <td><?= e($order['customer_name']) ?></td>
            <td><?= formatPrice((float)$order['total']) ?></td>
            <td><span class="badge badge-<?= $order['status'] ?>"><?= e($order['status']) ?></span></td>
            <td><span class="badge badge-<?= $order['payment_status'] ?>"><?= e($order['payment_status']) ?></span></td>
            <td><?= date('d.m H:i', strtotime($order['created_at'])) ?></td>
            <td><a href="orders.php?id=<?= $order['order_number'] ?>" class="btn btn-secondary btn-sm">→</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recentOrders)): ?>
          <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Заказов пока нет</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:1rem;">
      <a href="orders.php" class="btn btn-secondary btn-sm">Все заказы →</a>
    </div>
  </div>

  <div class="card">
    <div class="card-title">Топ товаров</div>
    <?php if (empty($topProducts)): ?>
      <p style="color:#7A5A62; font-size:.82rem;">Данных пока нет</p>
    <?php else: ?>
      <?php foreach ($topProducts as $p): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; padding:.6rem 0; border-bottom:.5px solid rgba(168,130,62,.1);">
        <div>
          <div style="font-size:.82rem; color:var(--burgundy);"><?= e(truncate($p['name'], 30)) ?></div>
          <div style="font-size:.65rem; color:#7A5A62;"><?= e($p['brand']) ?> · продано: <?= $p['sold'] ?> шт.</div>
        </div>
        <div style="font-size:.85rem; font-weight:500;"><?= formatPrice((float)$p['revenue']) ?></div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
