<?php
$pageTitle = 'Рассылка';
require_once __DIR__ . '/includes/admin_header.php';

$db = Database::getInstance();

$total    = $db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active = 1")->fetchColumn();
$today    = $db->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$bySource = $db->query("SELECT source, COUNT(*) AS cnt FROM newsletter_subscribers WHERE is_active = 1 GROUP BY source")->fetchAll();

$page   = max(1, (int)get('page', '1'));
$limit  = 30;
$offset = ($page - 1) * $limit;

$subs = $db->prepare("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC LIMIT :l OFFSET :o");
$subs->execute([':l' => $limit, ':o' => $offset]);
$subs = $subs->fetchAll();
$totalCount = (int)$db->query("SELECT COUNT(*) FROM newsletter_subscribers")->fetchColumn();
?>

<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
  <div class="stat-card">
    <div class="stat-card-label">Активных подписчиков</div>
    <div class="stat-card-value"><?= $total ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Новых сегодня</div>
    <div class="stat-card-value"><?= $today ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">По источникам</div>
    <div class="stat-card-value" style="font-size:1rem; line-height:1.8;">
      <?php foreach ($bySource as $s): ?>
      <div style="font-size:.78rem;"><?= e($s['source']) ?>: <?= $s['cnt'] ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-title">Список подписчиков</div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Email</th><th>Источник</th><th>Промокод отправлен</th><th>Статус</th><th>Дата</th></tr>
      </thead>
      <tbody>
        <?php foreach ($subs as $s): ?>
        <tr>
          <td><?= e($s['email']) ?></td>
          <td><?= e($s['source']) ?></td>
          <td><?= $s['promo_sent'] ? '✓' : '—' ?></td>
          <td><span class="badge" style="background:<?= $s['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $s['is_active'] ? '#155724' : '#721C24' ?>"><?= $s['is_active'] ? 'Активен' : 'Отписан' ?></span></td>
          <td><?= date('d.m.Y H:i', strtotime($s['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalCount > $limit): ?>
  <div class="pagination">
    <?php $pages = ceil($totalCount / $limit); for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
