<?php
$pageTitle = 'Товары';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';
$error   = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');

    if ($action === 'save') {
        $id          = (int)post('id');
        $categoryId  = (int)post('category_id');
        $name        = post('name');
        $brand       = post('brand');
        $description = post('description');
        $ingredients = post('ingredients');
        $price       = (float)str_replace(',', '.', post('price'));
        $priceOld    = post('price_old') ? (float)str_replace(',', '.', post('price_old')) : null;
        $stock       = (int)post('stock');
        $sku         = post('sku');
        $badge       = post('badge');
        $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;
        $isActive    = isset($_POST['is_active']) ? 1 : 0;
        $volumeMl    = post('volume_ml') ? (int)post('volume_ml') : null;

        if (!$name || !$price || !$categoryId) {
            $error = 'Заполните обязательные поля: название, цена, категория';
        } else {
            // Generate slug
            $slug = mb_strtolower(preg_replace('/[^a-z0-9]+/i', '-', transliterate($name)));
            if ($id) {
                $db->prepare("
                    UPDATE products SET category_id=:cat, name=:name, slug=:slug, brand=:brand,
                    description=:desc, ingredients=:ing, price=:price, price_old=:pold,
                    stock=:stock, sku=:sku, badge=:badge, is_featured=:feat, is_active=:active, volume_ml=:vol
                    WHERE id=:id
                ")->execute([':cat'=>$categoryId,':name'=>$name,':slug'=>$slug,':brand'=>$brand,
                    ':desc'=>$description,':ing'=>$ingredients,':price'=>$price,':pold'=>$priceOld,
                    ':stock'=>$stock,':sku'=>$sku,':badge'=>$badge,':feat'=>$isFeatured,
                    ':active'=>$isActive,':vol'=>$volumeMl,':id'=>$id]);
                $message = 'Товар обновлён';
            } else {
                $db->prepare("
                    INSERT INTO products (category_id, name, slug, brand, description, ingredients,
                    price, price_old, stock, sku, badge, is_featured, is_active, volume_ml)
                    VALUES (:cat,:name,:slug,:brand,:desc,:ing,:price,:pold,:stock,:sku,:badge,:feat,:active,:vol)
                ")->execute([':cat'=>$categoryId,':name'=>$name,':slug'=>$slug,':brand'=>$brand,
                    ':desc'=>$description,':ing'=>$ingredients,':price'=>$price,':pold'=>$priceOld,
                    ':stock'=>$stock,':sku'=>$sku,':badge'=>$badge,':feat'=>$isFeatured,
                    ':active'=>$isActive,':vol'=>$volumeMl]);
                $message = 'Товар добавлен';
            }
        }
    }

    if ($action === 'delete') {
        $id = (int)post('id');
        $db->prepare("UPDATE products SET is_active = 0 WHERE id = :id")->execute([':id' => $id]);
        $message = 'Товар деактивирован';
    }

    if ($action === 'toggle') {
        $id = (int)post('id');
        $db->prepare("UPDATE products SET is_active = 1 - is_active WHERE id = :id")->execute([':id' => $id]);
        $message = 'Статус товара изменён';
    }
}

// Edit mode
$editProduct = null;
if ($editId = (int)get('edit')) {
    $s = $db->prepare("SELECT * FROM products WHERE id = :id");
    $s->execute([':id' => $editId]);
    $editProduct = $s->fetch();
}

// List
$search = get('search');
$catFilter = (int)get('cat');
$where  = ['1=1'];
$params = [];
if ($search) { $where[] = '(p.name LIKE :s OR p.brand LIKE :s OR p.sku LIKE :s)'; $params[':s'] = '%'.$search.'%'; }
if ($catFilter) { $where[] = 'p.category_id = :cat'; $params[':cat'] = $catFilter; }
$whereSQL = implode(' AND ', $where);

$products = $db->prepare("
    SELECT p.*, c.name AS cat_name
    FROM products p JOIN categories c ON c.id = p.category_id
    WHERE $whereSQL ORDER BY p.created_at DESC
");
$products->execute($params);
$products = $products->fetchAll();

$categories = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll();

// Simple transliteration helper
function transliterate(string $str): string {
    $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',' '=>'-'];
    return strtr(mb_strtolower($str), $map);
}
?>

<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<?php if ($editProduct || get('new') === '1'): ?>
<!-- Edit / Add Form -->
<div style="margin-bottom:1rem;">
  <a href="products.php" class="btn btn-secondary btn-sm">← Назад к списку</a>
</div>
<div class="card">
  <div class="card-title"><?= $editProduct ? 'Редактировать товар' : 'Добавить товар' ?></div>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editProduct['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Название *</label>
        <input type="text" name="name" class="form-control" required value="<?= e($editProduct['name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Бренд</label>
        <input type="text" name="brand" class="form-control" value="<?= e($editProduct['brand'] ?? 'Kadis') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Категория *</label>
        <select name="category_id" class="form-control" required>
          <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Артикул (SKU)</label>
        <input type="text" name="sku" class="form-control" value="<?= e($editProduct['sku'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Цена (р.) *</label>
        <input type="number" name="price" class="form-control" step="0.01" required value="<?= $editProduct['price'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Старая цена (р.)</label>
        <input type="number" name="price_old" class="form-control" step="0.01" value="<?= $editProduct['price_old'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Остаток на складе</label>
        <input type="number" name="stock" class="form-control" min="0" value="<?= $editProduct['stock'] ?? 0 ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Объём (мл)</label>
        <input type="number" name="volume_ml" class="form-control" min="0" value="<?= $editProduct['volume_ml'] ?? '' ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Бейдж (Хит / New / и т.д.)</label>
        <input type="text" name="badge" class="form-control" value="<?= e($editProduct['badge'] ?? '') ?>">
      </div>
      <div class="form-group" style="display:flex; align-items:center; gap:2rem; padding-top:1.5rem;">
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
          <input type="checkbox" name="is_featured" <?= ($editProduct['is_featured'] ?? 0) ? 'checked' : '' ?>>
          Показывать на главной
        </label>
        <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
          <input type="checkbox" name="is_active" <?= ($editProduct['is_active'] ?? 1) ? 'checked' : '' ?>>
          Активен
        </label>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control" rows="4"><?= e($editProduct['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Состав / Ингредиенты</label>
      <textarea name="ingredients" class="form-control" rows="3"><?= e($editProduct['ingredients'] ?? '') ?></textarea>
    </div>
    <div style="display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить</button>
      <a href="products.php" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>

<?php else: ?>
<!-- Products List -->
<div style="display:flex; gap:1rem; margin-bottom:1.5rem; align-items:center;">
  <form method="GET" style="display:flex; gap:.8rem; flex:1;">
    <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>" style="flex:1; max-width:300px;">
    <select name="cat" class="form-control" style="width:180px;">
      <option value="">Все категории</option>
      <?php foreach ($categories as $cat): ?>
      <option value="<?= $cat['id'] ?>" <?= $catFilter == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Найти</button>
  </form>
  <a href="products.php?new=1" class="btn btn-primary">+ Добавить товар</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Склад</th><th>Статус</th><th>Действия</th></tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td>
            <div><?= e($p['name']) ?></div>
            <div style="font-size:.7rem; color:#7A5A62;"><?= e($p['brand']) ?> <?= $p['sku'] ? '· ' . e($p['sku']) : '' ?></div>
          </td>
          <td><?= e($p['cat_name']) ?></td>
          <td>
            <?= formatPrice((float)$p['price']) ?>
            <?php if ($p['price_old']): ?><br><span style="font-size:.7rem; text-decoration:line-through; color:#7A5A62;"><?= formatPrice((float)$p['price_old']) ?></span><?php endif; ?>
          </td>
          <td>
            <span style="<?= $p['stock'] < 5 ? 'color:#8B1A1A; font-weight:500;' : '' ?>"><?= $p['stock'] ?></span>
          </td>
          <td>
            <span class="badge" style="background:<?= $p['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $p['is_active'] ? '#155724' : '#721C24' ?>">
              <?= $p['is_active'] ? 'Активен' : 'Скрыт' ?>
            </span>
            <?php if ($p['is_featured']): ?><span class="badge" style="background:#FFF3CD; color:#856404; margin-left:.3rem;">Главная</span><?php endif; ?>
          </td>
          <td style="display:flex; gap:.4rem;">
            <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Ред.</a>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-secondary btn-sm"><?= $p['is_active'] ? 'Скрыть' : 'Показать' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
        <tr><td colspan="7" style="text-align:center; color:#7A5A62; padding:2rem;">Товаров не найдено</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
