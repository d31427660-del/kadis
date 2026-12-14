<?php
$pageTitle = 'Промокоды';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');

    if ($action === 'save') {
        $id       = (int)post('id');
        $code     = strtoupper(sanitize(post('code')));
        $type     = post('discount_type') === 'fixed' ? 'fixed' : 'percent';
        $value    = (float)str_replace(',', '.', post('discount_value'));
        $minOrder = (float)str_replace(',', '.', post('min_order') ?: '0');
        $maxUses  = post('max_uses') ? (int)post('max_uses') : null;
        $expires  = post('expires_at') ?: null;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (!$code || !$value) { $message = 'ERROR: Заполните код и значение скидки'; }
        else {
            if ($id) {
                $db->prepare("UPDATE promo_codes SET code=:c, discount_type=:t, discount_value=:v, min_order=:m, max_uses=:mu, expires_at=:e, is_active=:a WHERE id=:id")
                   ->execute([':c'=>$code,':t'=>$type,':v'=>$value,':m'=>$minOrder,':mu'=>$maxUses,':e'=>$expires,':a'=>$isActive,':id'=>$id]);
                $message = 'Промокод обновлён';
            } else {
                try {
                    $db->prepare("INSERT INTO promo_codes (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (:c,:t,:v,:m,:mu,:e,:a)")
                       ->execute([':c'=>$code,':t'=>$type,':v'=>$value,':m'=>$minOrder,':mu'=>$maxUses,':e'=>$expires,':a'=>$isActive]);
                    $message = 'Промокод создан';
                } catch (PDOException $e) {
                    $message = 'ERROR: Такой промокод уже существует';
                }
            }
        }
    }

    if ($action === 'delete') {
        $db->prepare("DELETE FROM promo_codes WHERE id = :id")->execute([':id' => (int)post('id')]);
        $message = 'Промокод удалён';
    }

    if ($action === 'generate') {
        $code = 'KADIS' . generatePromoCode(5);
        $db->prepare("INSERT INTO promo_codes (code, discount_type, discount_value) VALUES (:c, 'percent', 10)")
           ->execute([':c' => $code]);
        $message = 'Сгенерирован промокод: ' . $code;
    }
}

$editPromo = null;
if ($editId = (int)get('edit')) {
    $s = $db->prepare("SELECT * FROM promo_codes WHERE id = :id");
    $s->execute([':id' => $editId]);
    $editPromo = $s->fetch();
}

$promos = $db->query("SELECT * FROM promo_codes ORDER BY created_at DESC")->fetchAll();
$isError = str_starts_with($message, 'ERROR:');
?>

<?php if ($message): ?>
<div class="alert <?= $isError ? 'alert-error' : 'alert-success' ?>"><?= e(ltrim($message, 'ERROR: ')) ?></div>
<?php endif; ?>

<div style="display:flex; gap:1rem; margin-bottom:1.5rem;">
  <a href="promo_codes.php?new=1" class="btn btn-primary">+ Создать промокод</a>
  <form method="POST" style="display:inline;">
    <input type="hidden" name="action" value="generate">
    <button type="submit" class="btn btn-secondary">⚡ Сгенерировать</button>
  </form>
</div>

<?php if ($editPromo || get('new') === '1'): ?>
<div class="card" style="max-width:600px;">
  <div class="card-title"><?= $editPromo ? 'Редактировать промокод' : 'Новый промокод' ?></div>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editPromo['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Код *</label>
        <input type="text" name="code" class="form-control" required value="<?= e($editPromo['code'] ?? '') ?>" style="text-transform:uppercase;">
      </div>
      <div class="form-group">
        <label class="form-label">Тип скидки</label>
        <select name="discount_type" class="form-control">
          <option value="percent" <?= ($editPromo['discount_type'] ?? '') === 'percent' ? 'selected' : '' ?>>Процент (%)</option>
          <option value="fixed"   <?= ($editPromo['discount_type'] ?? '') === 'fixed'   ? 'selected' : '' ?>>Фиксированная (р.)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Значение скидки *</label>
        <input type="number" name="discount_value" class="form-control" step="0.01" required value="<?= $editPromo['discount_value'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Мин. сумма заказа (р.)</label>
        <input type="number" name="min_order" class="form-control" step="0.01" value="<?= $editPromo['min_order'] ?? 0 ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Макс. использований</label>
        <input type="number" name="max_uses" class="form-control" value="<?= $editPromo['max_uses'] ?? '' ?>" placeholder="Без ограничений">
      </div>
      <div class="form-group">
        <label class="form-label">Действует до</label>
        <input type="datetime-local" name="expires_at" class="form-control" value="<?= $editPromo['expires_at'] ? date('Y-m-d\TH:i', strtotime($editPromo['expires_at'])) : '' ?>">
      </div>
    </div>
    <div class="form-group">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
        <input type="checkbox" name="is_active" <?= ($editPromo['is_active'] ?? 1) ? 'checked' : '' ?>>
        Активен
      </label>
    </div>
    <div style="display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить</button>
      <a href="promo_codes.php" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Код</th><th>Скидка</th><th>Мин. заказ</th><th>Использований</th><th>Истекает</th><th>Статус</th><th>Действия</th></tr>
      </thead>
      <tbody>
        <?php foreach ($promos as $p): ?>
        <tr>
          <td><strong><?= e($p['code']) ?></strong></td>
          <td><?= $p['discount_type'] === 'percent' ? $p['discount_value'] . '%' : formatPrice((float)$p['discount_value']) ?></td>
          <td><?= $p['min_order'] > 0 ? formatPrice((float)$p['min_order']) : '—' ?></td>
          <td><?= $p['used_count'] ?><?= $p['max_uses'] ? ' / ' . $p['max_uses'] : '' ?></td>
          <td><?= $p['expires_at'] ? date('d.m.Y', strtotime($p['expires_at'])) : '∞' ?></td>
          <td><span class="badge" style="background:<?= $p['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $p['is_active'] ? '#155724' : '#721C24' ?>"><?= $p['is_active'] ? 'Активен' : 'Отключён' ?></span></td>
          <td style="display:flex; gap:.4rem;">
            <a href="promo_codes.php?edit=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Ред.</a>
            <form method="POST" onsubmit="return confirm('Удалить промокод?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">✕</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
