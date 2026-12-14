<?php
$pageTitle = 'Заказы';
require_once __DIR__ . '/includes/admin_header.php';

$db = Database::getInstance();

// Handle status update
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = sanitize($_POST['status']);
    $payStatus = sanitize($_POST['payment_status']);
    $note    = sanitize($_POST['admin_note'] ?? '');

    $allowed = ['pending','confirmed','processing','shipped','delivered','cancelled','refunded'];
    if (in_array($status, $allowed)) {
        $db->prepare("UPDATE orders SET status = :s, payment_status = :ps, admin_note = :note WHERE id = :id")
           ->execute([':s' => $status, ':ps' => $payStatus, ':note' => $note, ':id' => $orderId]);
        $message = 'Статус заказа обновлён';
    }
}

// Filters
$statusFilter = get('status');
$search       = get('search');
$page         = max(1, (int)get('page', '1'));
$limit        = 20;
$offset       = ($page - 1) * $limit;

$where  = ['1=1'];
$params = [];
if ($statusFilter) { $where[] = 'o.status = :status'; $params[':status'] = $statusFilter; }
if ($search) {
    $where[] = '(o.order_number LIKE :s OR o.customer_name LIKE :s OR o.customer_email LIKE :s)';
    $params[':s'] = '%' . $search . '%';
}
$whereSQL = implode(' AND ', $where);

$total = $db->prepare("SELECT COUNT(*) FROM orders o WHERE $whereSQL");
$total->execute($params);
$totalCount = (int)$total->fetchColumn();

$params[':limit']  = $limit;
$params[':offset'] = $offset;
$stmt = $db->prepare("
    SELECT o.*, COUNT(oi.id) AS items_count
    FROM orders o
    LEFT JOIN order_items oi ON oi.order_id = o.id
    WHERE $whereSQL
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Single order view
$viewOrder = null;
$viewItems = [];
if ($orderId = get('id')) {
    $viewOrder = $db->prepare("SELECT * FROM orders WHERE order_number = :n")->execute([':n' => $orderId]) ? null : null;
    $s = $db->prepare("SELECT * FROM orders WHERE order_number = :n");
    $s->execute([':n' => $orderId]);
    $viewOrder = $s->fetch();
    if ($viewOrder) {
        $is = $db->prepare("SELECT * FROM order_items WHERE order_id = :id");
        $is->execute([':id' => $viewOrder['id']]);
        $viewItems = $is->fetchAll();
    }
}
?>

<?php if ($message): ?>
<div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>

<?php if ($viewOrder): ?>
<!-- Single Order View -->
<div style="margin-bottom:1rem;">
  <a href="orders.php" class="btn btn-secondary btn-sm">← Назад к заказам</a>
</div>
<div style="display:grid; grid-template-columns: 2fr 1fr; gap:1.5rem;">
  <div>
    <div class="card">
      <div class="card-title">Заказ <?= e($viewOrder['order_number']) ?></div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Товар</th><th>Бренд</th><th>Цена</th><th>Кол-во</th><th>Итого</th></tr></thead>
          <tbody>
            <?php foreach ($viewItems as $item): ?>
            <tr>
              <td><?= e($item['name']) ?></td>
              <td><?= e($item['brand']) ?></td>
              <td><?= formatPrice((float)$item['price']) ?></td>
              <td><?= $item['qty'] ?></td>
              <td><?= formatPrice((float)$item['total']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div style="margin-top:1.2rem; text-align:right; font-size:.85rem;">
        <div style="margin-bottom:.3rem;">Сумма: <?= formatPrice((float)$viewOrder['subtotal']) ?></div>
        <div style="margin-bottom:.3rem;">Доставка: <?= formatPrice((float)$viewOrder['shipping']) ?></div>
        <?php if ($viewOrder['discount'] > 0): ?>
        <div style="margin-bottom:.3rem; color:#3D6B2E;">Скидка: -<?= formatPrice((float)$viewOrder['discount']) ?></div>
        <?php endif; ?>
        <div style="font-size:1.1rem; font-weight:500;">Итого: <?= formatPrice((float)$viewOrder['total']) ?></div>
      </div>
    </div>
    <div class="card">
      <div class="card-title">Данные клиента</div>
      <div class="form-grid">
        <div><strong>Имя:</strong> <?= e($viewOrder['customer_name']) ?></div>
        <div><strong>Email:</strong> <?= e($viewOrder['customer_email']) ?></div>
        <div><strong>Телефон:</strong> <?= e($viewOrder['customer_phone']) ?></div>
        <div><strong>Доставка:</strong> <?= e($viewOrder['delivery_method']) ?></div>
        <?php if ($viewOrder['address']): ?>
        <div style="grid-column:1/-1"><strong>Адрес:</strong> <?= e($viewOrder['city'] . ', ' . $viewOrder['address']) ?></div>
        <?php endif; ?>
        <?php if ($viewOrder['comment']): ?>
        <div style="grid-column:1/-1"><strong>Комментарий:</strong> <?= e($viewOrder['comment']) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div>
    <div class="card">
      <div class="card-title">Управление заказом</div>
      <form method="POST">
        <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
        <input type="hidden" name="update_status" value="1">
        <div class="form-group">
          <label class="form-label">Статус заказа</label>
          <select name="status" class="form-control">
            <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
            <option value="<?= $s ?>" <?= $viewOrder['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Статус оплаты</label>
          <select name="payment_status" class="form-control">
            <option value="unpaid"   <?= $viewOrder['payment_status'] === 'unpaid'   ? 'selected' : '' ?>>Не оплачен</option>
            <option value="paid"     <?= $viewOrder['payment_status'] === 'paid'     ? 'selected' : '' ?>>Оплачен</option>
            <option value="refunded" <?= $viewOrder['payment_status'] === 'refunded' ? 'selected' : '' ?>>Возврат</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Заметка администратора</label>
          <textarea name="admin_note" class="form-control" rows="3"><?= e($viewOrder['admin_note'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Сохранить</button>
      </form>
    </div>
    <div class="card">
      <div class="card-title">Информация</div>
      <div style="font-size:.82rem; line-height:2;">
        <div>Создан: <?= date('d.m.Y H:i', strtotime($viewOrder['created_at'])) ?></div>
        <div>Оплата: <?= e($viewOrder['payment_method']) ?></div>
        <?php if ($viewOrder['promo_code']): ?>
        <div>Промокод: <strong><?= e($viewOrder['promo_code']) ?></strong></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php else: ?>
<!-- Orders List -->
<div style="display:flex; gap:1rem; margin-bottom:1.5rem; align-items:center; flex-wrap:wrap;">
  <form method="GET" style="display:flex; gap:.8rem; flex:1; min-width:300px;">
    <input type="text" name="search" class="form-control" placeholder="Поиск по номеру, имени, email..." value="<?= e($search) ?>" style="flex:1;">
    <select name="status" class="form-control" style="width:160px;">
      <option value="">Все статусы</option>
      <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
      <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Найти</button>
    <?php if ($search || $statusFilter): ?>
    <a href="orders.php" class="btn btn-secondary">Сброс</a>
    <?php endif; ?>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Номер</th><th>Клиент</th><th>Товаров</th><th>Сумма</th>
          <th>Статус</th><th>Оплата</th><th>Способ</th><th>Дата</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong><?= e($o['order_number']) ?></strong></td>
          <td>
            <div><?= e($o['customer_name']) ?></div>
            <div style="font-size:.7rem; color:#7A5A62;"><?= e($o['customer_email']) ?></div>
          </td>
          <td><?= $o['items_count'] ?></td>
          <td><?= formatPrice((float)$o['total']) ?></td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= e($o['status']) ?></span></td>
          <td><span class="badge badge-<?= $o['payment_status'] ?>"><?= e($o['payment_status']) ?></span></td>
          <td><?= e($o['payment_method']) ?></td>
          <td><?= date('d.m.Y', strtotime($o['created_at'])) ?></td>
          <td><a href="orders.php?id=<?= e($o['order_number']) ?>" class="btn btn-secondary btn-sm">Открыть</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
        <tr><td colspan="9" style="text-align:center; color:#7A5A62; padding:2rem;">Заказов не найдено</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($totalCount > $limit): ?>
  <div class="pagination">
    <?php $pages = ceil($totalCount / $limit); ?>
    <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>&status=<?= e($statusFilter) ?>&search=<?= e($search) ?>"
       class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
