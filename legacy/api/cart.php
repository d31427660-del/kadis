<?php
// ─── KADIS API — Cart (session-based) ───────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db     = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

// Parse JSON body for POST/DELETE
$body = [];
if (in_array($method, ['POST', 'DELETE', 'PUT'])) {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? $_POST;
}

$action = $body['action'] ?? get('action', 'get');

switch ($action) {

    // GET cart
    case 'get':
        $cart   = getCart();
        $totals = calcCartTotals($cart);
        jsonResponse(['success' => true, 'cart' => $cart, 'totals' => $totals]);
        break;

    // Add item to cart
    case 'add':
        $productId  = (int)($body['product_id'] ?? 0);
        $giftSetId  = (int)($body['gift_set_id'] ?? 0);
        $qty        = max(1, (int)($body['qty'] ?? 1));

        if ($productId) {
            $stmt = $db->prepare("SELECT id, name, brand, price, stock, image FROM products WHERE id = :id AND is_active = 1");
            $stmt->execute([':id' => $productId]);
            $product = $stmt->fetch();
            if (!$product) jsonResponse(['error' => 'Товар не найден'], 404);
            if ($product['stock'] < $qty) jsonResponse(['error' => 'Недостаточно товара на складе'], 400);

            $cart = getCart();
            $key  = 'p_' . $productId;
            if (isset($cart[$key])) {
                $newQty = $cart[$key]['qty'] + $qty;
                if ($newQty > $product['stock']) $newQty = $product['stock'];
                $cart[$key]['qty'] = $newQty;
            } else {
                $cart[$key] = [
                    'key'        => $key,
                    'type'       => 'product',
                    'product_id' => $productId,
                    'name'       => $product['name'],
                    'brand'      => $product['brand'],
                    'price'      => (float)$product['price'],
                    'image'      => $product['image'],
                    'qty'        => $qty,
                ];
            }
            saveCart($cart);

        } elseif ($giftSetId) {
            $stmt = $db->prepare("SELECT id, name, price, image FROM gift_sets WHERE id = :id AND is_active = 1");
            $stmt->execute([':id' => $giftSetId]);
            $gift = $stmt->fetch();
            if (!$gift) jsonResponse(['error' => 'Набор не найден'], 404);

            $cart = getCart();
            $key  = 'g_' . $giftSetId;
            if (isset($cart[$key])) {
                $cart[$key]['qty'] += $qty;
            } else {
                $cart[$key] = [
                    'key'         => $key,
                    'type'        => 'gift_set',
                    'gift_set_id' => $giftSetId,
                    'name'        => $gift['name'],
                    'brand'       => 'Kadis Sets',
                    'price'       => (float)$gift['price'],
                    'image'       => $gift['image'],
                    'qty'         => $qty,
                ];
            }
            saveCart($cart);
        } else {
            jsonResponse(['error' => 'Укажите product_id или gift_set_id'], 400);
        }

        $cart   = getCart();
        $totals = calcCartTotals($cart);
        jsonResponse(['success' => true, 'message' => 'Добавлено в корзину', 'cart' => $cart, 'totals' => $totals]);
        break;

    // Update quantity
    case 'update':
        $key = sanitize($body['key'] ?? '');
        $qty = (int)($body['qty'] ?? 0);
        $cart = getCart();

        if (!isset($cart[$key])) jsonResponse(['error' => 'Товар не найден в корзине'], 404);

        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            // Check stock for products
            if ($cart[$key]['type'] === 'product') {
                $stmt = $db->prepare("SELECT stock FROM products WHERE id = :id");
                $stmt->execute([':id' => $cart[$key]['product_id']]);
                $stock = (int)$stmt->fetchColumn();
                if ($qty > $stock) $qty = $stock;
            }
            $cart[$key]['qty'] = $qty;
        }

        saveCart($cart);
        $totals = calcCartTotals($cart);
        jsonResponse(['success' => true, 'cart' => $cart, 'totals' => $totals]);
        break;

    // Remove item
    case 'remove':
        $key  = sanitize($body['key'] ?? '');
        $cart = getCart();
        unset($cart[$key]);
        saveCart($cart);
        $totals = calcCartTotals($cart);
        jsonResponse(['success' => true, 'cart' => $cart, 'totals' => $totals]);
        break;

    // Clear cart
    case 'clear':
        saveCart([]);
        jsonResponse(['success' => true, 'cart' => [], 'totals' => calcCartTotals([])]);
        break;

    // Apply promo code
    case 'promo':
        $code = strtoupper(sanitize($body['code'] ?? ''));
        if (!$code) jsonResponse(['error' => 'Введите промокод'], 400);

        $stmt = $db->prepare("
            SELECT * FROM promo_codes
            WHERE code = :code AND is_active = 1
              AND (expires_at IS NULL OR expires_at > NOW())
              AND (max_uses IS NULL OR used_count < max_uses)
        ");
        $stmt->execute([':code' => $code]);
        $promo = $stmt->fetch();

        if (!$promo) jsonResponse(['error' => 'Промокод недействителен или истёк'], 400);

        $cart   = getCart();
        $totals = calcCartTotals($cart);

        if ($totals['subtotal'] < $promo['min_order']) {
            jsonResponse(['error' => 'Минимальная сумма заказа для этого промокода: ' . formatPrice($promo['min_order'])], 400);
        }

        $discount = $promo['discount_type'] === 'percent'
            ? round($totals['subtotal'] * $promo['discount_value'] / 100, 2)
            : min((float)$promo['discount_value'], $totals['subtotal']);

        $_SESSION['promo'] = [
            'code'     => $code,
            'discount' => $discount,
            'type'     => $promo['discount_type'],
            'value'    => $promo['discount_value'],
        ];

        jsonResponse([
            'success'  => true,
            'message'  => 'Промокод применён — скидка ' . formatPrice($discount),
            'discount' => $discount,
            'total'    => round($totals['total'] - $discount, 2),
        ]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
