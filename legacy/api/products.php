<?php
// ─── KADIS API — Products ────────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db     = Database::getInstance();
$action = get('action', 'list');

switch ($action) {

    // GET /api/products.php?action=list[&category=face][&featured=1][&limit=8][&page=1]
    case 'list':
        $category = get('category');
        $featured = get('featured');
        $limit    = max(1, min(100, (int)get('limit', '8')));
        $page     = max(1, (int)get('page', '1'));
        $offset   = ($page - 1) * $limit;
        $search   = get('search');

        $where  = ['p.is_active = 1'];
        $params = [];

        if ($category) {
            $where[]  = 'c.slug = :category';
            $params[':category'] = $category;
        }
        if ($featured === '1') {
            $where[] = 'p.is_featured = 1';
        }
        if ($search) {
            $where[]  = '(p.name LIKE :search OR p.brand LIKE :search OR p.description LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        $whereSQL = implode(' AND ', $where);

        // Total count
        $countStmt = $db->prepare("
            SELECT COUNT(*) FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE $whereSQL
        ");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Products
        $params[':limit']  = $limit;
        $params[':offset'] = $offset;
        $stmt = $db->prepare("
            SELECT p.id, p.name, p.slug, p.brand, p.price, p.price_old,
                   p.stock, p.image, p.badge, p.rating, p.reviews_count,
                   p.volume_ml, p.is_featured,
                   c.name AS category_name, c.slug AS category_slug
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE $whereSQL
            ORDER BY p.is_featured DESC, p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        jsonResponse([
            'success'  => true,
            'products' => $products,
            'total'    => $total,
            'page'     => $page,
            'pages'    => (int)ceil($total / $limit),
        ]);
        break;

    // GET /api/products.php?action=single&slug=serum-hyaluron
    case 'single':
        $slug = get('slug');
        if (!$slug) jsonResponse(['error' => 'Slug required'], 400);

        $stmt = $db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE p.slug = :slug AND p.is_active = 1
        ");
        $stmt->execute([':slug' => $slug]);
        $product = $stmt->fetch();

        if (!$product) jsonResponse(['error' => 'Product not found'], 404);

        // Reviews
        $revStmt = $db->prepare("
            SELECT author_name, author_city, rating, text, created_at
            FROM reviews
            WHERE product_id = :id AND is_approved = 1
            ORDER BY created_at DESC LIMIT 10
        ");
        $revStmt->execute([':id' => $product['id']]);
        $product['reviews'] = $revStmt->fetchAll();

        jsonResponse(['success' => true, 'product' => $product]);
        break;

    // GET /api/products.php?action=categories
    case 'categories':
        $stmt = $db->query("
            SELECT c.id, c.name, c.slug, c.description, c.image,
                   COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
            WHERE c.is_active = 1
            GROUP BY c.id
            ORDER BY c.sort_order
        ");
        jsonResponse(['success' => true, 'categories' => $stmt->fetchAll()]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
