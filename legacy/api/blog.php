<?php
// ─── KADIS API — Blog Posts ──────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db     = Database::getInstance();
$action = get('action', 'list');

switch ($action) {

    case 'list':
        $limit    = max(1, min(50, (int)get('limit', '10')));
        $page     = max(1, (int)get('page', '1'));
        $offset   = ($page - 1) * $limit;
        $category = get('category');
        $featured = get('featured');

        $where  = ['is_published = 1'];
        $params = [];

        if ($category) {
            $where[]  = 'category = :category';
            $params[':category'] = $category;
        }
        if ($featured === '1') {
            $where[] = 'is_featured = 1';
        }

        $whereSQL = implode(' AND ', $where);

        $countStmt = $db->prepare("SELECT COUNT(*) FROM blog_posts WHERE $whereSQL");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $params[':limit']  = $limit;
        $params[':offset'] = $offset;
        $stmt = $db->prepare("
            SELECT id, title, slug, category, excerpt, image, read_time, is_featured, published_at
            FROM blog_posts
            WHERE $whereSQL
            ORDER BY published_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->execute($params);

        jsonResponse([
            'success' => true,
            'posts'   => $stmt->fetchAll(),
            'total'   => $total,
            'page'    => $page,
            'pages'   => (int)ceil($total / $limit),
        ]);
        break;

    case 'single':
        $slug = get('slug');
        if (!$slug) jsonResponse(['error' => 'Slug required'], 400);

        $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = :slug AND is_published = 1");
        $stmt->execute([':slug' => $slug]);
        $post = $stmt->fetch();

        if (!$post) jsonResponse(['error' => 'Статья не найдена'], 404);
        jsonResponse(['success' => true, 'post' => $post]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
