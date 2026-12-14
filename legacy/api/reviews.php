<?php
// ─── KADIS API — Reviews ─────────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db     = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];
$action = get('action', 'list');

if ($method === 'POST') {
    $raw    = file_get_contents('php://input');
    $body   = json_decode($raw, true) ?? $_POST;
    $action = $body['action'] ?? 'add';
} else {
    $body = [];
}

switch ($action) {

    // GET reviews for a product
    case 'list':
        $productId = (int)get('product_id');
        if (!$productId) jsonResponse(['error' => 'product_id required'], 400);

        $stmt = $db->prepare("
            SELECT author_name, author_city, rating, text, created_at
            FROM reviews
            WHERE product_id = :id AND is_approved = 1
            ORDER BY created_at DESC
            LIMIT 20
        ");
        $stmt->execute([':id' => $productId]);
        $reviews = $stmt->fetchAll();

        // Average rating
        $avgStmt = $db->prepare("SELECT AVG(rating) FROM reviews WHERE product_id = :id AND is_approved = 1");
        $avgStmt->execute([':id' => $productId]);
        $avg = round((float)$avgStmt->fetchColumn(), 1);

        jsonResponse(['success' => true, 'reviews' => $reviews, 'average' => $avg, 'count' => count($reviews)]);
        break;

    // POST — add a review
    case 'add':
        $productId  = (int)($body['product_id'] ?? 0);
        $authorName = sanitize($body['author_name'] ?? '');
        $authorCity = sanitize($body['author_city'] ?? '');
        $rating     = max(1, min(5, (int)($body['rating'] ?? 5)));
        $text       = sanitize($body['text'] ?? '');

        if (!$productId)   jsonResponse(['error' => 'Укажите товар'], 400);
        if (!$authorName)  jsonResponse(['error' => 'Введите ваше имя'], 400);
        if (!$text)        jsonResponse(['error' => 'Напишите отзыв'], 400);
        if (mb_strlen($text) < 10) jsonResponse(['error' => 'Отзыв слишком короткий (минимум 10 символов)'], 400);

        // Check product exists
        $check = $db->prepare("SELECT id FROM products WHERE id = :id AND is_active = 1");
        $check->execute([':id' => $productId]);
        if (!$check->fetch()) jsonResponse(['error' => 'Товар не найден'], 404);

        $stmt = $db->prepare("
            INSERT INTO reviews (product_id, user_id, author_name, author_city, rating, text, is_approved)
            VALUES (:pid, :uid, :name, :city, :rating, :text, 0)
        ");
        $stmt->execute([
            ':pid'    => $productId,
            ':uid'    => getCurrentUserId(),
            ':name'   => $authorName,
            ':city'   => $authorCity,
            ':rating' => $rating,
            ':text'   => $text,
        ]);

        jsonResponse([
            'success' => true,
            'message' => 'Спасибо за отзыв! Он появится после проверки модератором.',
        ]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
