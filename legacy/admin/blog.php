<?php
$pageTitle = 'Блог';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');

    if ($action === 'save') {
        $id          = (int)post('id');
        $title       = post('title');
        $category    = post('category');
        $excerpt     = post('excerpt');
        $content     = $_POST['content'] ?? '';
        $readTime    = (int)post('read_time') ?: 5;
        $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        $publishedAt = $isPublished ? date('Y-m-d H:i:s') : null;

        if (!$title) { $message = 'ERROR: Введите заголовок'; }
        else {
            $slug = transliterateSlug($title);
            if ($id) {
                $db->prepare("UPDATE blog_posts SET title=:t, slug=:s, category=:c, excerpt=:e, content=:co, read_time=:rt, is_featured=:f, is_published=:p WHERE id=:id")
                   ->execute([':t'=>$title,':s'=>$slug,':c'=>$category,':e'=>$excerpt,':co'=>$content,':rt'=>$readTime,':f'=>$isFeatured,':p'=>$isPublished,':id'=>$id]);
                $message = 'Статья обновлена';
            } else {
                $db->prepare("INSERT INTO blog_posts (title, slug, category, excerpt, content, read_time, is_featured, is_published, published_at) VALUES (:t,:s,:c,:e,:co,:rt,:f,:p,:pa)")
                   ->execute([':t'=>$title,':s'=>$slug,':c'=>$category,':e'=>$excerpt,':co'=>$content,':rt'=>$readTime,':f'=>$isFeatured,':p'=>$isPublished,':pa'=>$publishedAt]);
                $message = 'Статья создана';
            }
        }
    }

    if ($action === 'delete') {
        $db->prepare("DELETE FROM blog_posts WHERE id = :id")->execute([':id' => (int)post('id')]);
        $message = 'Статья удалена';
    }

    if ($action === 'toggle') {
        $db->prepare("UPDATE blog_posts SET is_published = 1 - is_published WHERE id = :id")->execute([':id' => (int)post('id')]);
        $message = 'Статус статьи изменён';
    }
}

$editPost = null;
if ($editId = (int)get('edit')) {
    $s = $db->prepare("SELECT * FROM blog_posts WHERE id = :id");
    $s->execute([':id' => $editId]);
    $editPost = $s->fetch();
}

$posts = $db->query("SELECT id, title, category, is_featured, is_published, published_at, read_time FROM blog_posts ORDER BY created_at DESC")->fetchAll();

function transliterateSlug(string $str): string {
    $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',' '=>'-'];
    return preg_replace('/-+/', '-', trim(strtr(mb_strtolower($str), $map), '-'));
}
$isError = str_starts_with($message, 'ERROR:');
?>

<?php if ($message): ?><div class="alert <?= $isError ? 'alert-error' : 'alert-success' ?>"><?= e(ltrim($message, 'ERROR: ')) ?></div><?php endif; ?>

<?php if ($editPost || get('new') === '1'): ?>
<div style="margin-bottom:1rem;"><a href="blog.php" class="btn btn-secondary btn-sm">← Назад</a></div>
<div class="card">
  <div class="card-title"><?= $editPost ? 'Редактировать статью' : 'Новая статья' ?></div>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editPost['id'] ?? 0 ?>">
    <div class="form-grid">
      <div class="form-group" style="grid-column:1/-1">
        <label class="form-label">Заголовок *</label>
        <input type="text" name="title" class="form-control" required value="<?= e($editPost['title'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Категория</label>
        <input type="text" name="category" class="form-control" value="<?= e($editPost['category'] ?? '') ?>" placeholder="Уход за кожей, Советы...">
      </div>
      <div class="form-group">
        <label class="form-label">Время чтения (мин.)</label>
        <input type="number" name="read_time" class="form-control" min="1" value="<?= $editPost['read_time'] ?? 5 ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Краткое описание</label>
      <textarea name="excerpt" class="form-control" rows="2"><?= e($editPost['excerpt'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Содержание (HTML)</label>
      <textarea name="content" class="form-control" rows="12"><?= e($editPost['content'] ?? '') ?></textarea>
    </div>
    <div style="display:flex; gap:2rem; margin-bottom:1.2rem;">
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
        <input type="checkbox" name="is_featured" <?= ($editPost['is_featured'] ?? 0) ? 'checked' : '' ?>>
        Главная статья
      </label>
      <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.82rem;">
        <input type="checkbox" name="is_published" <?= ($editPost['is_published'] ?? 0) ? 'checked' : '' ?>>
        Опубликовать
      </label>
    </div>
    <div style="display:flex; gap:1rem;">
      <button type="submit" class="btn btn-primary">Сохранить</button>
      <a href="blog.php" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>

<?php else: ?>
<div style="margin-bottom:1.5rem;">
  <a href="blog.php?new=1" class="btn btn-primary">+ Новая статья</a>
</div>
<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Заголовок</th><th>Категория</th><th>Чтение</th><th>Статус</th><th>Дата</th><th>Действия</th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
        <tr>
          <td>
            <?= e(truncate($p['title'], 50)) ?>
            <?php if ($p['is_featured']): ?><span class="badge" style="background:#FFF3CD; color:#856404; margin-left:.3rem;">Главная</span><?php endif; ?>
          </td>
          <td><?= e($p['category'] ?: '—') ?></td>
          <td><?= $p['read_time'] ?> мин.</td>
          <td><span class="badge" style="background:<?= $p['is_published'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $p['is_published'] ? '#155724' : '#721C24' ?>"><?= $p['is_published'] ? 'Опубликована' : 'Черновик' ?></span></td>
          <td><?= $p['published_at'] ? date('d.m.Y', strtotime($p['published_at'])) : '—' ?></td>
          <td style="display:flex; gap:.4rem;">
            <a href="blog.php?edit=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Ред.</a>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-secondary btn-sm"><?= $p['is_published'] ? 'Скрыть' : 'Опубл.' ?></button>
            </form>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить статью?')">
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
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
