<?php
// ─── KADIS API — Skin Quiz ───────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db   = Database::getInstance();
$raw  = file_get_contents('php://input');
$body = json_decode($raw, true) ?? $_POST;

$action = $body['action'] ?? get('action', 'result');

switch ($action) {

    // Save quiz result and return recommended products
    case 'result':
        $skinType    = sanitize($body['skin_type'] ?? '');
        $skinGoal    = sanitize($body['skin_goal'] ?? '');
        $skinConcern = sanitize($body['skin_concern'] ?? '');
        $email       = sanitize($body['email'] ?? '');

        $validTypes    = ['dry', 'oily', 'combo', 'sensitive', 'normal'];
        $validGoals    = ['hydra', 'anti-age', 'glow', 'acne'];
        $validConcerns = ['pores', 'wrinkles', 'spots', 'redness', 'none'];

        if (!in_array($skinType, $validTypes))       jsonResponse(['error' => 'Неверный тип кожи'], 400);
        if (!in_array($skinGoal, $validGoals))       jsonResponse(['error' => 'Неверная цель'], 400);
        if (!in_array($skinConcern, $validConcerns)) jsonResponse(['error' => 'Неверная проблема'], 400);

        // Save result
        $stmt = $db->prepare("
            INSERT INTO quiz_results (user_id, session_id, skin_type, skin_goal, skin_concern, email)
            VALUES (:uid, :sid, :type, :goal, :concern, :email)
        ");
        $stmt->execute([
            ':uid'     => getCurrentUserId(),
            ':sid'     => session_id(),
            ':type'    => $skinType,
            ':goal'    => $skinGoal,
            ':concern' => $skinConcern,
            ':email'   => $email ?: null,
        ]);

        // Map quiz answers to product recommendations
        // Priority: goal-based, then skin-type-based
        $productSlugs = getRecommendedSlugs($skinType, $skinGoal, $skinConcern);

        $placeholders = implode(',', array_fill(0, count($productSlugs), '?'));
        $stmt = $db->prepare("
            SELECT id, name, brand, price, price_old, image, rating, slug
            FROM products
            WHERE slug IN ($placeholders) AND is_active = 1
            LIMIT 3
        ");
        $stmt->execute($productSlugs);
        $products = $stmt->fetchAll();

        // Build result title
        $skinMap = [
            'dry'       => 'сухой',
            'oily'      => 'жирной',
            'combo'     => 'комбинированной',
            'sensitive' => 'чувствительной',
            'normal'    => 'нормальной',
        ];
        $goalMap = [
            'hydra'    => 'Интенсивное увлажнение',
            'anti-age' => 'Антивозрастной ритуал',
            'glow'     => 'Сияние и выравнивание тона',
            'acne'     => 'Чистота и матирование',
        ];

        jsonResponse([
            'success'      => true,
            'result_title' => ($goalMap[$skinGoal] ?? 'Персональный уход') . ' для ' . ($skinMap[$skinType] ?? 'вашей') . ' кожи',
            'result_sub'   => '3 средства, идеально подобранных именно для вас',
            'products'     => $products,
        ]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}

/**
 * Map quiz answers to product slugs.
 */
function getRecommendedSlugs(string $skinType, string $skinGoal, string $skinConcern): array {
    $map = [
        'hydra'    => ['serum-hyaluron', 'night-cream-rose', 'toner-birch'],
        'anti-age' => ['serum-hyaluron', 'night-cream-rose', 'day-cream-spf30'],
        'glow'     => ['toner-birch', 'day-cream-spf30', 'serum-hyaluron'],
        'acne'     => ['toner-birch', 'mask-white-clay', 'day-cream-spf30'],
    ];

    // Adjust for skin type
    if ($skinType === 'dry') {
        return ['serum-hyaluron', 'night-cream-rose', 'body-oil-argan'];
    }
    if ($skinType === 'sensitive') {
        return ['serum-hyaluron', 'toner-birch', 'night-cream-rose'];
    }

    return $map[$skinGoal] ?? ['serum-hyaluron', 'night-cream-rose', 'toner-birch'];
}
