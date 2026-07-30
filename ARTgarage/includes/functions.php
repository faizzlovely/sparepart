<?php
require_once __DIR__ . '/../config/database.php';

// ============================================================
// SESSION & SECURITY
// ============================================================

function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 86400,
            'path'     => '/',
            'secure'   => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function generateCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRF(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin(): bool {
    startSession();
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isCustomer(): bool {
    startSession();
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect(BASE_URL . '/auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function requireCustomer(): void {
    if (!isCustomer()) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit();
}

// ============================================================
// FORMAT HELPERS
// ============================================================

function formatRupiah(float $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function formatDate(string $date): string {
    if (empty($date)) return '-';
    return date('d M Y', strtotime($date));
}

function formatDateTime(string $datetime): string {
    if (empty($datetime)) return '-';
    return date('d M Y H:i', strtotime($datetime));
}

function timeAgo(string $datetime): string {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return $diff . ' detik lalu';
    if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
    if ($diff < 2592000) return floor($diff / 86400) . ' hari lalu';
    return date('d M Y', $time);
}

function generateOrderNumber(): string {
    $pdo = getDB();
    $prefix = 'ORD-ART-';
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $count = $stmt->fetchColumn();
    return $prefix . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
}

function generateSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s]+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

function renderStars(float $rating): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $html .= '<i class="fas fa-star text-warning"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
        } else {
            $html .= '<i class="far fa-star text-warning"></i>';
        }
    }
    return $html;
}

function getStatusBadge(string $status): string {
    $badges = [
        'pending'    => '<span class="badge bg-warning text-dark">Menunggu</span>',
        'confirmed'  => '<span class="badge bg-info">Dikonfirmasi</span>',
        'processing' => '<span class="badge bg-primary">Diproses</span>',
        'shipped'    => '<span class="badge bg-secondary">Dikirim</span>',
        'delivered'  => '<span class="badge bg-success">Selesai</span>',
        'cancelled'  => '<span class="badge bg-danger">Dibatalkan</span>',
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
}

function getPaymentBadge(string $status): string {
    $badges = [
        'unpaid'   => '<span class="badge bg-warning text-dark">Belum Bayar</span>',
        'paid'     => '<span class="badge bg-success">Lunas</span>',
        'failed'   => '<span class="badge bg-danger">Gagal</span>',
        'refunded' => '<span class="badge bg-info">Refund</span>',
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
}

function getPaymentIcon(string $method): string {
    $icons = [
        'qris'          => '<i class="fas fa-qrcode text-primary"></i> QRIS',
        'dana'          => '<i class="fas fa-wallet text-info"></i> Dana',
        'ovo'           => '<i class="fas fa-wallet text-purple"></i> OVO',
        'gopay'         => '<i class="fas fa-wallet text-success"></i> GoPay',
        'transfer_bank' => '<i class="fas fa-university text-warning"></i> Transfer Bank',
    ];
    return $icons[$method] ?? $method;
}

// ============================================================
// IMAGE HELPERS
// ============================================================

function getProductImage(string $image = ''): string {
    if (!empty($image) && file_exists(UPLOAD_PATH . 'products/' . $image)) {
        return UPLOAD_URL . 'products/' . $image;
    }
    return BASE_URL . '/assets/images/no-product.png';
}

function getAvatarImage(string $avatar = ''): string {
    if (!empty($avatar) && $avatar !== 'default-avatar.png' && file_exists(UPLOAD_PATH . 'avatars/' . $avatar)) {
        return UPLOAD_URL . 'avatars/' . $avatar;
    }
    return BASE_URL . '/assets/images/default-avatar.png';
}

function uploadImage(array $file, string $folder = 'products'): string|false {
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if (!in_array($file['type'], $allowedTypes)) return false;
    if ($file['size'] > $maxSize) return false;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('art_', true) . '.' . strtolower($ext);
    $destination = UPLOAD_PATH . $folder . '/' . $filename;

    if (!is_dir(UPLOAD_PATH . $folder)) {
        mkdir(UPLOAD_PATH . $folder, 0755, true);
    }

    return move_uploaded_file($file['tmp_name'], $destination) ? $filename : false;
}

// ============================================================
// CART FUNCTIONS
// ============================================================

function getCartCount(): int {
    startSession();
    $pdo = getDB();
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM carts WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $sessionId = session_id();
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM carts WHERE session_id = ?");
        $stmt->execute([$sessionId]);
    }
    return (int) $stmt->fetchColumn();
}

function getCartItems(): array {
    startSession();
    $pdo = getDB();
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("
            SELECT c.*, p.name, p.price, p.discount_price, p.image, p.stock,
                   b.name as brand_name
            FROM carts c
            JOIN products p ON c.product_id = p.id
            JOIN brands b ON p.brand_id = b.id
            WHERE c.user_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
    } else {
        $sessionId = session_id();
        $stmt = $pdo->prepare("
            SELECT c.*, p.name, p.price, p.discount_price, p.image, p.stock,
                   b.name as brand_name
            FROM carts c
            JOIN products p ON c.product_id = p.id
            JOIN brands b ON p.brand_id = b.id
            WHERE c.session_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$sessionId]);
    }
    return $stmt->fetchAll();
}

function getCartTotal(): float {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $price = $item['discount_price'] ?? $item['price'];
        $total += $price * $item['quantity'];
    }
    return $total;
}

// ============================================================
// PRODUCT FUNCTIONS
// ============================================================

function getFeaturedProducts(int $limit = 8): array {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, b.name as brand_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        JOIN brands b ON p.brand_id = b.id
        WHERE p.is_featured = 1 AND p.is_active = 1
        ORDER BY p.sold_count DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getProductById(int $id): array|false {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, b.name as brand_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        JOIN brands b ON p.brand_id = b.id
        WHERE p.id = ? AND p.is_active = 1
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProductReviews(int $productId): array {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as user_name, u.avatar
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        WHERE r.product_id = ? AND r.is_approved = 1
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function isInWishlist(int $productId): bool {
    if (!isLoggedIn()) return false;
    startSession();
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $productId]);
    return (bool) $stmt->fetch();
}

// ============================================================
// FLASH MESSAGES
// ============================================================

function setFlash(string $type, string $message): void {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): array|null {
    startSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash(): void {
    $flash = getFlash();
    if ($flash) {
        $typeMap = [
            'success' => 'success',
            'error'   => 'danger',
            'warning' => 'warning',
            'info'    => 'info',
        ];
        $bsType = $typeMap[$flash['type']] ?? 'info';
        echo '<div class="alert alert-' . $bsType . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

// ============================================================
// DASHBOARD STATS (Admin)
// ============================================================

function getDashboardStats(): array {
    $pdo = getDB();
    $stats = [];

    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1");
    $stats['total_products'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    $stats['total_customers'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $stats['total_orders'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE payment_status = 'paid'");
    $stats['total_revenue'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $stats['pending_orders'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT p.name, p.sold_count, p.image, b.name as brand FROM products p JOIN brands b ON p.brand_id = b.id ORDER BY p.sold_count DESC LIMIT 5");
    $stats['top_products'] = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM products WHERE stock <= 5 AND is_active = 1 ORDER BY stock ASC LIMIT 5");
    $stats['low_stock'] = $stmt->fetchAll();

    return $stats;
}
