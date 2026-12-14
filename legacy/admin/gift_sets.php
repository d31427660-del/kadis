<?php
$pageTitle = 'Подарочные наборы';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'save') {
        $id          = (int)post('id');
        $name        = post('name');
        $description = post('description');
        $itemsList   = post('items_list');
        $price       = (float)str_replace(',', '.', post('price'));
        $priceOld    = post('price_old') ? (float)str_replace(',', '.', post('price_old')) : null;
        $ribbonText  = post('ribbon_text');
        $sortOrder   = (int)post('sort_order');
        $isActive    = isset($_POST['is_active']) ? 1 : 0;
        $slug        = mb_strtolower(preg_replace('/[^a-z0-9-]/i', '-', post('slug') ?: $name));

        if (!$name || !$price) { $message = 'ERROR: Заполните название и цену'; }
        else {
            if ($id) {
                $db->prepare("UPDATE gift_sets SET name=:n, slug=:s, description=:d, items_list=:il, price=:p, price_old=:po, ribbon_text=:r, sort_order=:o, is_active=:a WHERE id=:id")
                   ->execute([':n'=>$name,':s'=>$slug,':d'=>$description,':il'=>$itemsList,':p'=>$price,':po'=>$priceOld,':r'=>$ribbonText,':o'=>$sortOrder,':a'=>$isActive,':id'=>$id]);
                $message = 'Набор обновлён';
            } else {
                $db->prepare("INSERT INTO gift_sets (name, slug, description, items_list, price, price_old, ribbon_text, sort_order, is_active) VALUES (:n,:s,:d,:il,:p,:po,:r,:o,:a)")
                   ->execute([':n'=>$name,':s'=>$slug,':d'=>$description,':il'=>$itemsList,':p'=>$price,':po'=>$priceOld,':r'=>$ribbonText,':o'=>$sortOrder,':a'=>$isActive]);
                $message = 'Набор добавлен';
            }
        }
    }
    if ($action === 'toggle') {
        $db->prepare("UPDATE gift_sets SET is_active = 1 - is_active WHERE id = :id")->execute([':id' => (int)post('id')]);
        $message = 'Статус изменён';
    }
}

$editSet = null;
if ($editId = (int)get('edit')) {
    $s = $db->prepare("SELECT * FROM gift_sets WHERE id = :id");
    $s->execute([':id' => $editId]);
    $editSet = $s->fetch();
}

$sets = $db->query("SELECT * FROM gift_sets ORDER BY sort_order, created_at DESC")->fetchAll();
$isError = str_starts_with($message, 'ERROR:');
?>

<?php if ($message): ?><div class="alert <?= $isError ? 'alert-error' : 'alert-success' ?>"><?= e(ltrim($message, 'ERROR: ')) ?></div><?php endif; ?>

<div style="margin-bottom:1.5rem;">
  <a href="gift_sets.php?new=1" class="btn btn-primary">+ Добавить набор</a>
</div>

<?php if ($editSet || get('new') === '1'): ?>
<div class="card" style="max-width:600px; margin-bottom:1.5rem;">
  <div class="card-title"><?= $editSet ? 'Редактировать набор' : 'Новый набор' ?></div>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editSet['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Название *</label>
        <input type="text" name="name" class="form-control" required value="<?= e($editSet['name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Цена (р.) *</label>
        <input type="number" name="price" class="form-control" step="0.01" required value="<?= $editSet['price'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Старая цена (р.)</label>
        <input type="number" name="price_old" class="form-control" step="0.01" value="<?= $editSet['price_old'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Текст ленточки</label>
        <input type="text" name="ribbon_text" class="form-control" value="<?= e($editSet['ribbon_text'] ?? '') ?>" placeholder="Хит продаж, Лимитед...">
      </div>
      <div class="form-group">
        <label class="form-label">Порядок</label>
        <input type="number" name="sort_order" class="form-control" value="<?= $editSet['sort_order'] ?? 0 ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control" rows="2"><?= e($editSet['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Состав набора (через ·)</label>
      <textarea name="items_list" class="form-control" rows="2"><?= e($editSet['items_list'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
        <input type="checkbox" name="is_active" <?= ($editSet['is_active'] ?? 1) ? 'checked' : '' ?>>
        Активен
      </label>
    </div>
    <div style="display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить</button>
      <a href="gift_sets.php" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Название</th><th>Цена</th><th>Ленточка</th><th>Порядок</th><th>Статус</th><th>Действия</th></tr></thead>
      <tbody>
        <?php foreach ($sets as $s): ?>
        <tr>
          <td>
            <div><?= e($s['name']) ?></div>
            <div style="font-size:.7rem; color:#7A5A62;"><?= e(truncate($s['items_list'] ?? '', 50)) ?></div>
          </td>
          <td>
            <?= formatPrice((float)$s['price']) ?>
            <?php if ($s['price_old']): ?><br><span style="font-size:.7rem; text-decoration:line-through; color:#7A5A62;"><?= formatPrice((float)$s['price_old']) ?></span><?php endif; ?>
          </td>
          <td><?= e($s['ribbon_text'] ?: '—') ?></td>
          <td><?= $s['sort_order'] ?></td>
          <td><span class="badge" style="background:<?= $s['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $s['is_active'] ? '#155724' : '#721C24' ?>"><?= $s['is_active'] ? 'Активен' : 'Скрыт' ?></span></td>
          <td style="display:flex; gap:.4rem;">
            <a href="gift_sets.php?edit=<?= $s['id'] ?>" class="btn btn-secondary btn-sm">Ред.</a>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $s['id'] ?>">
              <button type="submit" class="btn btn-secondary btn-sm"><?= $s['is_active'] ? 'Скрыть' : 'Показать' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
