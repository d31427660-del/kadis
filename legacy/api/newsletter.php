<?php
// ─── KADIS API — Newsletter & Popup Subscription ────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db   = Database::getInstance();
$raw  = file_get_contents('php://input');
$body = json_decode($raw, true) ?? $_POST;

$email  = sanitize($body['email'] ?? '');
$source = sanitize($body['source'] ?? 'footer');

if (!$email)              jsonResponse(['error' => 'Введите email'], 400);
if (!isValidEmail($email)) jsonResponse(['error' => 'Некорректный email'], 400);

$allowedSources = ['popup', 'footer', 'quiz'];
if (!in_array($source, $allowedSources)) $source = 'footer';

// Check if already subscribed
$check = $db->prepare("SELECT id, promo_sent FROM newsletter_subscribers WHERE email = :email");
$check->execute([':email' => $email]);
$existing = $check->fetch();

if ($existing) {
    if (!$existing['promo_sent']) {
        // Re-send promo
        $db->prepare("UPDATE newsletter_subscribers SET promo_sent = 1 WHERE email = :email")
           ->execute([':email' => $email]);
        jsonResponse([
            'success'    => true,
            'message'    => 'Промокод NEWCLIENT10 отправлен на ваш email!',
            'promo_code' => 'NEWCLIENT10',
        ]);
    }
    jsonResponse(['success' => true, 'message' => 'Вы уже подписаны на нашу рассылку!']);
}

// New subscriber
$stmt = $db->prepare("
    INSERT INTO newsletter_subscribers (email, promo_sent, source)
    VALUES (:email, 1, :source)
");
$stmt->execute([':email' => $email, ':source' => $source]);

// In production: send email with promo code here
// mail($email, 'Ваш промокод KADIS', 'Ваш промокод: NEWCLIENT10 — скидка 10% на первый заказ');

jsonResponse([
    'success'    => true,
    'message'    => 'Промокод NEWCLIENT10 отправлен на ваш email! Скидка 10% на первый заказ.',
    'promo_code' => 'NEWCLIENT10',
]);
