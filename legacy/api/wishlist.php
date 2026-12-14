<?php
// ─── KADIS API — Wishlist ────────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) jsonResponse(['error' => 'Необходима авторизация', 'logged_in' => false], 401);

$db     = Database::getInstance();
$raw    = file_get_contents('php://input');
$body   = json_decode($raw, true) ?? $_POST;
$action = $body['action'] ?? get('action', 'list');
$userId = getCurrentUserId();

switch ($action) {

    case 'list':
        $stmt = $db->prepare("
            SELECT p.id, p.name, p.slug, p.brand, p.price, p.price_old, p.image, p.rating
            FROM wishlist w
            JOIN products p ON p.id = w.product_id
            WHERE w.user_id = :uid AND p.is_active = 1
            ORDER BY w.created_at DESC
        ");
        $stmt->execute([':uid' => $userId]);
        jsonResponse(['success' => true, 'wishlist' => $stmt->fetchAll()]);
        break;

    case 'toggle':
        $productId = (int)($body['product_id'] ?? 0);
        if (!$productId) jsonResponse(['error' => 'product_id required'], 400);

        $check = $db->prepare("SELECT id FROM wishlist WHERE user_id = :uid AND product_id = :pid");
        $check->execute([':uid' => $userId, ':pid' => $productId]);

        if ($check->fetch()) {
            $db->prepare("DELETE FROM wishlist WHERE user_id = :uid AND product_id = :pid")
               ->execute([':uid' => $userId, ':pid' => $productId]);
            jsonResponse(['success' => true, 'action' => 'removed', 'message' => 'Удалено из избранного']);
        } else {
            $db->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (:uid, :pid)")
               ->execute([':uid' => $userId, ':pid' => $productId]);
            jsonResponse(['success' => true, 'action' => 'added', 'message' => 'Добавлено в избранное']);
        }
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
