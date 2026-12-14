<?php
// ─── KADIS Admin — Login / Dashboard entry point ────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

if (isAdmin()) {
    redirect(APP_URL . '/admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize(post('email'));
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT id, name, email, password_hash, role, is_active FROM admins WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();

        if ($admin && verifyPassword($password, $admin['password_hash']) && $admin['is_active']) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_role'] = $admin['role'];

            $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id")
               ->execute([':id' => $admin['id']]);

            redirect(APP_URL . '/admin/dashboard.php');
        } else {
            $error = 'Неверный email или пароль';
        }
    } else {
        $error = 'Заполните все поля';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KADIS Admin — Вход</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
  :root {
    --burgundy: #1E0F12; --wine: #3D1A22; --champagne: #C9A06A;
    --cream: #F7EDD8; --ivory: #FBF6EE; --serif: 'Cormorant Garamond', serif; --sans: 'Jost', sans-serif;
  }
  body { font-family: var(--sans); background: var(--burgundy); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
  .login-box { background: var(--ivory); width: 420px; padding: 3.5rem; }
  .login-logo { font-family: var(--serif); font-size: 2rem; font-weight: 300; letter-spacing: .25em; color: var(--burgundy); margin-bottom: .3rem; }
  .login-logo span { color: var(--champagne); }
  .login-sub { font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; color: #7A5A62; margin-bottom: 2.5rem; }
  .form-group { margin-bottom: 1.2rem; }
  label { display: block; font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; color: #7A5A62; margin-bottom: .4rem; }
  input { width: 100%; padding: .85rem 1rem; background: var(--cream); border: .5px solid rgba(168,130,62,.25); font-family: var(--sans); font-size: .85rem; color: var(--burgundy); outline: none; transition: border-color .2s; }
  input:focus { border-color: var(--champagne); }
  .btn { width: 100%; background: var(--burgundy); color: var(--cream); border: none; font-family: var(--sans); font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; padding: 1rem; cursor: pointer; margin-top: .5rem; transition: background .2s; }
  .btn:hover { background: var(--wine); }
  .error { background: #fde8e8; color: #8B1A1A; font-size: .78rem; padding: .7rem 1rem; margin-bottom: 1.2rem; border-left: 3px solid #8B1A1A; }
  .hint { font-size: .7rem; color: #7A5A62; margin-top: 1.5rem; text-align: center; }
</style>
</head>
<body>
<div class="login-box">
  <div class="login-logo">KAD<span>I</span>S</div>
  <div class="login-sub">Панель управления</div>
  <?php if ($error): ?>
    <div class="error"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required autocomplete="email" value="<?= e(post('email')) ?>">
    </div>
    <div class="form-group">
      <label>Пароль</label>
      <input type="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn">Войти</button>
  </form>
  <p class="hint">admin@kadis.by / admin123</p>
</div>
</body>
</html>
