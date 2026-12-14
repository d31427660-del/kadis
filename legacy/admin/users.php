<?php
$pageTitle = 'Пользователи';
require_once __DIR__ . '/includes/admin_header.php';

$db      = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $id     = (int)post('id');
    if ($action === 'toggle') {
        $db->prepare("UPDATE users SET is_active = 1 - is_active WHERE id = :id")->execute([':id' => $id]);
        $message = 'Статус пользователя изменён';
    }
}

$search = get('search');
$tier   = get('tier');
$page   = max(1, (int)get('page', '1'));
$limit  = 20;
$offset = ($page - 1) * $limit;

$where  = ['1=1'];
$params = [];
if ($search) { $where[] = '(name LIKE :s OR email LIKE :s OR phone LIKE :s)'; $params[':s'] = '%'.$search.'%'; }
if ($tier)   { $where[] = 'loyalty_tier = :tier'; $params[':tier'] = $tier; }
$whereSQL = implode(' AND ', $where);

$total = $db->prepare("SELECT COUNT(*) FROM users WHERE $whereSQL");
$total->execute($params);
$totalCount = (int)$total->fetchColumn();

$params[':limit']  = $limit;
$params[':offset'] = $offset;
$stmt = $db->prepare("SELECT * FROM users WHERE $whereSQL ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->execute($params);
$users = $stmt->fetchAll();

$tierColors = ['bronze'=>'#CD7F32','silver'=>'#C0C0C0','gold'=>'#FFD700','platinum'=>'#E5E4E2'];
?>

<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

<div style="display:flex; gap:1rem; margin-bottom:1.5rem; align-items:center;">
  <form method="GET" style="display:flex; gap:.8rem; flex:1;">
    <input type="text" name="search" class="form-control" placeholder="Поиск по имени, email, телефону..." value="<?= e($search) ?>" style="flex:1; max-width:350px;">
    <select name="tier" class="form-control" style="width:160px;">
      <option value="">Все уровни</option>
      <option value="bronze"   <?= $tier === 'bronze'   ? 'selected' : '' ?>>Bronze</option>
      <option value="silver"   <?= $tier === 'silver'   ? 'selected' : '' ?>>Silver</option>
      <option value="gold"     <?= $tier === 'gold'     ? 'selected' : '' ?>>Gold</option>
      <option value="platinum" <?= $tier === 'platinum' ? 'selected' : '' ?>>Platinum</option>
    </select>
    <button type="submit" class="btn btn-primary">Найти</button>
    <?php if ($search || $tier): ?><a href="users.php" class="btn btn-secondary">Сброс</a><?php endif; ?>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Уровень</th><th>Баллы</th><th>Потрачено</th><th>Дата рег.</th><th>Статус</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['phone'] ?: '—') ?></td>
          <td>
            <span style="color:<?= $tierColors[$u['loyalty_tier']] ?>; font-weight:500; font-size:.78rem; text-transform:capitalize;">
              <?= e($u['loyalty_tier']) ?>
            </span>
          </td>
          <td><?= number_format($u['loyalty_points']) ?></td>
          <td><?= formatPrice((float)$u['total_spent']) ?></td>
          <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
          <td>
            <span class="badge" style="background:<?= $u['is_active'] ? '#D4EDDA' : '#F8D7DA' ?>; color:<?= $u['is_active'] ? '#155724' : '#721C24' ?>">
              <?= $u['is_active'] ? 'Активен' : 'Заблокирован' ?>
            </span>
          </td>
          <td>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button type="submit" class="btn btn-secondary btn-sm"><?= $u['is_active'] ? 'Блок.' : 'Разблок.' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
        <tr><td colspan="10" style="text-align:center; color:#7A5A62; padding:2rem;">Пользователей не найдено</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalCount > $limit): ?>
  <div class="pagination">
    <?php $pages = ceil($totalCount / $limit); for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>&search=<?= e($search) ?>&tier=<?= e($tier) ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
