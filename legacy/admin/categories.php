<?php
$pageTitle = 'Категории';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'save') {
        $id          = (int)post('id');
        $name        = post('name');
        $description = post('description');
        $sortOrder   = (int)post('sort_order');
        $isActive    = isset($_POST['is_active']) ? 1 : 0;
        $slug        = mb_strtolower(preg_replace('/[^a-z0-9-]/i', '-', post('slug') ?: $name));

        if (!$name) { $message = 'ERROR: Введите название'; }
        else {
            if ($id) {
                $db->prepare("UPDATE categories SET name=:n, slug=:s, description=:d, sort_order=:o, is_active=:a WHERE id=:id")
                   ->execute([':n'=>$name,':s'=>$slug,':d'=>$description,':o'=>$sortOrder,':a'=>$isActive,':id'=>$id]);
                $message = 'Категория обновлена';
            } else {
                $db->prepare("INSERT INTO categories (name, slug, description, sort_order, is_active) VALUES (:n,:s,:d,:o,:a)")
                   ->execute([':n'=>$name,':s'=>$slug,':d'=>$description,':o'=>$sortOrder,':a'=>$isActive]);
                $message = 'Категория добавлена';
            }
        }
    }
    if ($action === 'toggle') {
        $db->prepare("UPDATE categories SET is_active = 1 - is_active WHERE id = :id")->execute([':id' => (int)post('id')]);
        $message = 'Статус изменён';
    }
}

$editCat = null;
if ($editId = (int)get('edit')) {
    $s = $db->prepare("SELECT * FROM categories WHERE id = :id");
    $s->execute([':id' => $editId]);
    $editCat = $s->fetch();
}

$cats = $db->query("
    SELECT c.*, COUNT(p.id) AS product_count
    FROM categories c LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
    GROUP BY c.id ORDER BY c.sort_order
")->fetchAll();

$isError = str_starts_with($message, 'ERROR:');
?>

<?php if ($message): ?><div class="alert <?= $isError ? 'alert-error' : 'alert-success' ?>"><?= e(ltrim($message, 'ERROR: ')) ?></div><?php endif; ?>

<div style="display:flex; gap:1rem; margin-bottom:1.5rem;">
  <a href="categories.php?new=1" class="btn btn-primary">+ Добавить категорию</a>
</div>

<?php if ($editCat || get('new') === '1'): ?>
<div class="card" style="max-width:500px; margin-bottom:1.5rem;">
  <div class="card-title"><?= $editCat ? 'Редактировать' : 'Новая категория' ?></div>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editCat['id'] ?? 0 ?>">
    <div class="form-group">
      <label class="form-label">Название *</label>
      <input type="text" name="name" class="form-control" required value="<?= e($editCat['name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Slug (URL)</label>
      <input type="text" name="slug" class="form-control" value="<?= e($editCat['slug'] ?? '') ?>" placeholder="face, body, makeup...">
    </div>
    <div class="form-group">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control" rows="2"><?= e($editCat['description'] ?? '') ?></textarea>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Порядок сортировки</label>
        <input type="number" name="sort_order" class="form-control" value="<?= $editCat['sort_order'] ?? 0 ?>">
      </div>
      <div class="form-group" style="display:flex; align-items:center; padding-top:1.5rem;">
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
          <input type="checkbox" name="is_active" <?= ($editCat['is_active'] ?? 1) ? 'checked' : '' ?>>
          Активна
        </label>
      </div>
    </div>
    <div style="display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить</button>
      <a href="categories.php" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Название</th><th>Slug</th><th>Товаров</th><th>Порядок</th><th>Статус</th><th>Действия</th></tr></thead>
      <tbody>
        <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= e($c['name']) ?></td>
          <td><code style="font-size:.75rem;"><?= e($c['slug']) ?></code></td>
          <td><?= $c['product_count'] ?></td>
          <td><?= $c['sort_order'] ?></td>
          <td><span class="badge" style="background:<?= $c['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $c['is_active'] ? '#155724' : '#721C24' ?>"><?= $c['is_active'] ? 'Активна' : 'Скрыта' ?></span></td>
          <td style="display:flex; gap:.4rem;">
            <a href="categories.php?edit=<?= $c['id'] ?>" class="btn btn-secondary btn-sm">Ред.</a>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button type="submit" class="btn btn-secondary btn-sm"><?= $c['is_active'] ? 'Скрыть' : 'Показать' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
