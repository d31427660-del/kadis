<?php
// ─── KADIS API — Auth (register / login / logout / profile) ─────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db   = Database::getInstance();
$raw  = file_get_contents('php://input');
$body = json_decode($raw, true) ?? $_POST;
$action = $body['action'] ?? get('action', '');

switch ($action) {

    // Register
    case 'register':
        $name     = sanitize($body['name'] ?? '');
        $email    = sanitize($body['email'] ?? '');
        $phone    = sanitize($body['phone'] ?? '');
        $password = $body['password'] ?? '';

        if (!$name || !$email || !$password) jsonResponse(['error' => 'Заполните все обязательные поля'], 400);
        if (!isValidEmail($email))           jsonResponse(['error' => 'Некорректный email'], 400);
        if (mb_strlen($password) < 6)        jsonResponse(['error' => 'Пароль должен быть не менее 6 символов'], 400);

        // Check duplicate
        $check = $db->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute([':email' => $email]);
        if ($check->fetch()) jsonResponse(['error' => 'Этот email уже зарегистрирован'], 409);

        $hash  = hashPassword($password);
        $token = bin2hex(random_bytes(32));

        $stmt = $db->prepare("
            INSERT INTO users (name, email, phone, password_hash, verify_token)
            VALUES (:name, :email, :phone, :hash, :token)
        ");
        $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':hash' => $hash, ':token' => $token]);
        $userId = (int)$db->lastInsertId();

        // Auto-login after registration
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email']= $email;

        jsonResponse([
            'success' => true,
            'message' => 'Регистрация прошла успешно! Добро пожаловать в KADIS.',
            'user'    => ['id' => $userId, 'name' => $name, 'email' => $email],
        ]);
        break;

    // Login
    case 'login':
        $email    = sanitize($body['email'] ?? '');
        $password = $body['password'] ?? '';

        if (!$email || !$password) jsonResponse(['error' => 'Введите email и пароль'], 400);

        $stmt = $db->prepare("SELECT id, name, email, password_hash, loyalty_tier, loyalty_points, is_active FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !verifyPassword($password, $user['password_hash'])) {
            jsonResponse(['error' => 'Неверный email или пароль'], 401);
        }
        if (!$user['is_active']) {
            jsonResponse(['error' => 'Аккаунт заблокирован. Обратитесь в поддержку.'], 403);
        }

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        jsonResponse([
            'success' => true,
            'message' => 'Добро пожаловать, ' . $user['name'] . '!',
            'user'    => [
                'id'             => $user['id'],
                'name'           => $user['name'],
                'email'          => $user['email'],
                'loyalty_tier'   => $user['loyalty_tier'],
                'loyalty_points' => $user['loyalty_points'],
            ],
        ]);
        break;

    // Logout
    case 'logout':
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Вы вышли из аккаунта']);
        break;

    // Get current user
    case 'me':
        if (!isLoggedIn()) jsonResponse(['error' => 'Не авторизован', 'logged_in' => false], 401);

        $stmt = $db->prepare("SELECT id, name, email, phone, loyalty_tier, loyalty_points, total_spent, created_at FROM users WHERE id = :id");
        $stmt->execute([':id' => getCurrentUserId()]);
        $user = $stmt->fetch();

        jsonResponse(['success' => true, 'logged_in' => true, 'user' => $user]);
        break;

    // Update profile
    case 'update_profile':
        if (!isLoggedIn()) jsonResponse(['error' => 'Не авторизован'], 401);

        $name  = sanitize($body['name'] ?? '');
        $phone = sanitize($body['phone'] ?? '');
        if (!$name) jsonResponse(['error' => 'Имя обязательно'], 400);

        $stmt = $db->prepare("UPDATE users SET name = :name, phone = :phone WHERE id = :id");
        $stmt->execute([':name' => $name, ':phone' => $phone, ':id' => getCurrentUserId()]);
        $_SESSION['user_name'] = $name;

        jsonResponse(['success' => true, 'message' => 'Профиль обновлён']);
        break;

    // Change password
    case 'change_password':
        if (!isLoggedIn()) jsonResponse(['error' => 'Не авторизован'], 401);

        $current = $body['current_password'] ?? '';
        $new     = $body['new_password'] ?? '';
        if (!$current || !$new) jsonResponse(['error' => 'Заполните все поля'], 400);
        if (mb_strlen($new) < 6) jsonResponse(['error' => 'Новый пароль должен быть не менее 6 символов'], 400);

        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = :id");
        $stmt->execute([':id' => getCurrentUserId()]);
        $hash = $stmt->fetchColumn();

        if (!verifyPassword($current, $hash)) jsonResponse(['error' => 'Неверный текущий пароль'], 400);

        $db->prepare("UPDATE users SET password_hash = :hash WHERE id = :id")
           ->execute([':hash' => hashPassword($new), ':id' => getCurrentUserId()]);

        jsonResponse(['success' => true, 'message' => 'Пароль успешно изменён']);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
