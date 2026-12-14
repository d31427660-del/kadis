<?php
// ─── KADIS API — Orders ──────────────────────────────────────────────────────
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$db     = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];
$body   = [];

if ($method === 'POST') {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? $_POST;
}

$action = $body['action'] ?? get('action', '');

switch ($action) {

    // POST — place a new order
    case 'place':
        // Validate required fields
        $required = ['name', 'email', 'phone', 'payment_method', 'delivery_method'];
        foreach ($required as $field) {
            if (empty($body[$field])) {
                jsonResponse(['error' => 'Заполните поле: ' . $field], 400);
            }
        }

        $name     = sanitize($body['name']);
        $email    = sanitize($body['email']);
        $phone    = sanitize($body['phone']);
        $payment  = sanitize($body['payment_method']);
        $delivery = sanitize($body['delivery_method']);
        $city     = sanitize($body['city'] ?? '');
        $address  = sanitize($body['address'] ?? '');
        $zip      = sanitize($body['zip'] ?? '');
        $comment  = sanitize($body['comment'] ?? '');

        if (!isValidEmail($email)) jsonResponse(['error' => 'Некорректный email'], 400);

        $allowedPayment  = ['card', 'cash', 'erip'];
        $allowedDelivery = ['courier', 'pickup', 'post'];
        if (!in_array($payment, $allowedPayment))   jsonResponse(['error' => 'Неверный способ оплаты'], 400);
        if (!in_array($delivery, $allowedDelivery)) jsonResponse(['error' => 'Неверный способ доставки'], 400);

        $cart = getCart();
        if (empty($cart)) jsonResponse(['error' => 'Корзина пуста'], 400);

        $totals   = calcCartTotals($cart);
        $promo    = $_SESSION['promo'] ?? null;
        $discount = $promo ? $promo['discount'] : 0;
        $total    = round($totals['total'] - $discount, 2);

        $orderNumber = generateOrderNumber();
        $userId      = getCurrentUserId();

        try {
            $db->beginTransaction();

            // Insert order
            $stmt = $db->prepare("
                INSERT INTO orders
                  (order_number, user_id, status, payment_method, delivery_method,
                   customer_name, customer_email, customer_phone,
                   city, address, zip, subtotal, shipping, discount, total, promo_code, comment)
                VALUES
                  (:order_number, :user_id, 'pending', :payment, :delivery,
                   :name, :email, :phone,
                   :city, :address, :zip, :subtotal, :shipping, :discount, :total, :promo_code, :comment)
            ");
            $stmt->execute([
                ':order_number' => $orderNumber,
                ':user_id'      => $userId,
                ':payment'      => $payment,
                ':delivery'     => $delivery,
                ':name'         => $name,
                ':email'        => $email,
                ':phone'        => $phone,
                ':city'         => $city,
                ':address'      => $address,
                ':zip'          => $zip,
                ':subtotal'     => $totals['subtotal'],
                ':shipping'     => $totals['shipping'],
                ':discount'     => $discount,
                ':total'        => $total,
                ':promo_code'   => $promo ? $promo['code'] : null,
                ':comment'      => $comment,
            ]);
            $orderId = (int)$db->lastInsertId();

            // Insert order items
            $itemStmt = $db->prepare("
                INSERT INTO order_items (order_id, product_id, gift_set_id, name, brand, price, qty, total)
                VALUES (:order_id, :product_id, :gift_set_id, :name, :brand, :price, :qty, :total)
            ");
            foreach ($cart as $item) {
                $itemStmt->execute([
                    ':order_id'    => $orderId,
                    ':product_id'  => $item['type'] === 'product'  ? $item['product_id']  : null,
                    ':gift_set_id' => $item['type'] === 'gift_set' ? $item['gift_set_id'] : null,
                    ':name'        => $item['name'],
                    ':brand'       => $item['brand'],
                    ':price'       => $item['price'],
                    ':qty'         => $item['qty'],
                    ':total'       => round($item['price'] * $item['qty'], 2),
                ]);

                // Decrease stock for products
                if ($item['type'] === 'product') {
                    $db->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty")
                       ->execute([':qty' => $item['qty'], ':id' => $item['product_id']]);
                }
            }

            // Mark promo code as used
            if ($promo) {
                $db->prepare("UPDATE promo_codes SET used_count = used_count + 1 WHERE code = :code")
                   ->execute([':code' => $promo['code']]);
            }

            // Add loyalty points for registered users (1 point per 1 BYN)
            if ($userId) {
                $points = (int)floor($total);
                $db->prepare("UPDATE users SET loyalty_points = loyalty_points + :pts, total_spent = total_spent + :spent WHERE id = :id")
                   ->execute([':pts' => $points, ':spent' => $total, ':id' => $userId]);

                $db->prepare("INSERT INTO loyalty_transactions (user_id, order_id, type, points, description) VALUES (:uid, :oid, 'earn', :pts, :desc)")
                   ->execute([':uid' => $userId, ':oid' => $orderId, ':pts' => $points, ':desc' => 'Начислено за заказ ' . $orderNumber]);

                // Update loyalty tier
                $spentStmt = $db->prepare("SELECT total_spent FROM users WHERE id = :id");
                $spentStmt->execute([':id' => $userId]);
                $totalSpent = (float)$spentStmt->fetchColumn();
                $tier = 'bronze';
                if ($totalSpent >= 2000) $tier = 'platinum';
                elseif ($totalSpent >= 800) $tier = 'gold';
                elseif ($totalSpent >= 300) $tier = 'silver';
                $db->prepare("UPDATE users SET loyalty_tier = :tier WHERE id = :id")
                   ->execute([':tier' => $tier, ':id' => $userId]);
            }

            $db->commit();

            // Clear cart and promo from session
            saveCart([]);
            unset($_SESSION['promo']);

            jsonResponse([
                'success'      => true,
                'order_number' => $orderNumber,
                'order_id'     => $orderId,
                'total'        => $total,
                'message'      => 'Заказ успешно оформлен! Номер заказа: ' . $orderNumber,
            ]);

        } catch (Exception $e) {
            $db->rollBack();
            jsonResponse(['error' => 'Ошибка при оформлении заказа. Попробуйте ещё раз.'], 500);
        }
        break;

    // GET — order status by order number
    case 'status':
        $orderNumber = get('order_number');
        $email       = get('email');
        if (!$orderNumber || !$email) jsonResponse(['error' => 'Укажите номер заказа и email'], 400);

        $stmt = $db->prepare("
            SELECT o.order_number, o.status, o.payment_status, o.total,
                   o.delivery_method, o.created_at,
                   GROUP_CONCAT(oi.name SEPARATOR ', ') AS items
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.id
            WHERE o.order_number = :num AND o.customer_email = :email
            GROUP BY o.id
        ");
        $stmt->execute([':num' => $orderNumber, ':email' => $email]);
        $order = $stmt->fetch();

        if (!$order) jsonResponse(['error' => 'Заказ не найден'], 404);
        jsonResponse(['success' => true, 'order' => $order]);
        break;

    // GET — user's order history
    case 'history':
        if (!isLoggedIn()) jsonResponse(['error' => 'Необходима авторизация'], 401);

        $stmt = $db->prepare("
            SELECT o.id, o.order_number, o.status, o.total, o.created_at,
                   COUNT(oi.id) AS items_count
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.id
            WHERE o.user_id = :uid
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([':uid' => getCurrentUserId()]);
        jsonResponse(['success' => true, 'orders' => $stmt->fetchAll()]);
        break;

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
