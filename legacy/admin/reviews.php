<?php
$pageTitle = 'Отзывы';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $id     = (int)post('id');

    if ($action === 'approve') {
        $db->prepare("UPDATE reviews SET is_approved = 1 WHERE id = :id")->execute([':id' => $id]);
        // Update product rating
        $db->prepare("
            UPDATE products p SET
              rating = (SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1),
              reviews_count = (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1)
            WHERE p.id = (SELECT product_id FROM reviews WHERE id = :id)
        ")->execute([':id' => $id]);
        $message = 'Отзыв одобрен';
    }
    if ($action === 'reject') {
        $db->prepare("DELETE FROM reviews WHERE id = :id")->execute([':id' => $id]);
        $message = 'Отзыв удалён';
    }
}

$filter = get('filter', 'pending');
$where  = $filter === 'pending' ? 'r.is_approved = 0' : ($filter === 'approved' ? 'r.is_approved = 1' : '1=1');

$reviews = $db->query("
    SELECT r.*, p.name AS product_name
    FROM reviews r
    JOIN products p ON p.id = r.product_id
    WHERE $where
    ORDER BY r.created_at DESC
")->fetchAll();

$counts = $db->query("SELECT is_approved, COUNT(*) AS cnt FROM reviews GROUP BY is_approved")->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

<div style="display:flex; gap:.5rem; margin-bottom:1.5rem;">
  <a href="?filter=pending"  class="btn <?= $filter === 'pending'  ? 'btn-primary' : 'btn-secondary' ?>">На модерации (<?= $counts[0] ?? 0 ?>)</a>
  <a href="?filter=approved" class="btn <?= $filter === 'approved' ? 'btn-primary' : 'btn-secondary' ?>">Одобренные (<?= $counts[1] ?? 0 ?>)</a>
  <a href="?filter=all"      class="btn <?= $filter === 'all'      ? 'btn-primary' : 'btn-secondary' ?>">Все</a>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Товар</th><th>Автор</th><th>Рейтинг</th><th>Отзыв</th><th>Дата</th><th>Действия</th></tr>
      </thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
          <td style="font-size:.78rem;"><?= e(truncate($r['product_name'], 30)) ?></td>
          <td>
            <div><?= e($r['author_name']) ?></div>
            <?php if ($r['author_city']): ?><div style="font-size:.7rem; color:#7A5A62;"><?= e($r['author_city']) ?></div><?php endif; ?>
          </td>
          <td><?= str_repeat('★', $r['rating']) . str_repeat('☆', 5 - $r['rating']) ?></td>
          <td style="max-width:300px; font-size:.82rem;"><?= e(truncate($r['text'], 100)) ?></td>
          <td><?= date('d.m.Y', strtotime($r['created_at'])) ?></td>
          <td style="display:flex; gap:.4rem;">
            <?php if (!$r['is_approved']): ?>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="approve">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button type="submit" class="btn btn-primary btn-sm">✓ Одобрить</button>
            </form>
            <?php endif; ?>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить отзыв?')">
              <input type="hidden" name="action" value="reject">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">✕</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($reviews)): ?>
        <tr><td colspan="6" style="text-align:center; color:#7A5A62; padding:2rem;">Отзывов нет</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
