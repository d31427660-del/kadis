<?php
// ─── KADIS — Helper Functions ────────────────────────────────────────────────

/**
 * Start a secure session if not already started.
 */
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => false, // set true in production with HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/**
 * Return JSON response and exit.
 */
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Sanitize a string input.
 */
function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address.
 */
function isValidEmail(string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Format price in Belarusian rubles.
 */
function formatPrice(float $price): string {
    return number_format($price, 2, ',', ' ') . ' р.';
}

/**
 * Generate a random promo code.
 */
function generatePromoCode(int $length = 8): string {
    return strtoupper(substr(bin2hex(random_bytes($length)), 0, $length));
}

/**
 * Check if user is logged in.
 */
function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Check if admin is logged in.
 */
function isAdmin(): bool {
    startSession();
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect to URL.
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Get current user ID from session.
 */
function getCurrentUserId(): ?int {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get cart session key (user-specific or guest).
 */
function getCartKey(): string {
    startSession();
    if (isset($_SESSION['user_id'])) {
        return 'cart_user_' . $_SESSION['user_id'];
    }
    if (!isset($_SESSION['guest_id'])) {
        $_SESSION['guest_id'] = bin2hex(random_bytes(16));
    }
    return 'cart_guest_' . $_SESSION['guest_id'];
}

/**
 * Get cart from session.
 */
function getCart(): array {
    startSession();
    $key = getCartKey();
    return $_SESSION[$key] ?? [];
}

/**
 * Save cart to session.
 */
function saveCart(array $cart): void {
    startSession();
    $key = getCartKey();
    $_SESSION[$key] = $cart;
}

/**
 * Calculate cart totals.
 */
function calcCartTotals(array $cart): array {
    $subtotal = 0;
    $count    = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['qty'];
        $count    += $item['qty'];
    }
    return [
        'subtotal' => round($subtotal, 2),
        'count'    => $count,
        'shipping' => $subtotal >= 100 ? 0 : 5.00,
        'total'    => round($subtotal >= 100 ? $subtotal : $subtotal + 5.00, 2),
    ];
}

/**
 * Apply promo code discount to total.
 */
function applyPromoDiscount(float $total, int $discountPercent): float {
    return round($total * (1 - $discountPercent / 100), 2);
}

/**
 * Escape output for HTML.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Get POST value safely.
 */
function post(string $key, string $default = ''): string {
    return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
}

/**
 * Get GET value safely.
 */
function get(string $key, string $default = ''): string {
    return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
}

/**
 * Hash password.
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password.
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Generate order number.
 */
function generateOrderNumber(): string {
    return 'KDS-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}

/**
 * Truncate text.
 */
function truncate(string $text, int $length = 100): string {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '…';
}
