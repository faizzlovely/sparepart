<?php
require_once '../includes/functions.php';
startSession();

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$action = sanitize($_POST['action'] ?? '');
$pdo = getDB();

function getCartCount2(PDO $pdo): int {
    startSession();
    if (isLoggedIn()) {
        $s = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM carts WHERE user_id = ?");
        $s->execute([$_SESSION['user_id']]);
    } else {
        $s = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM carts WHERE session_id = ?");
        $s->execute([session_id()]);
    }
    return (int)$s->fetchColumn();
}

function getCartTotal2(PDO $pdo): float {
    startSession();
    if (isLoggedIn()) {
        $s = $pdo->prepare("SELECT COALESCE(SUM(COALESCE(p.discount_price, p.price) * c.quantity), 0) FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
        $s->execute([$_SESSION['user_id']]);
    } else {
        $s = $pdo->prepare("SELECT COALESCE(SUM(COALESCE(p.discount_price, p.price) * c.quantity), 0) FROM carts c JOIN products p ON c.product_id = p.id WHERE c.session_id = ?");
        $s->execute([session_id()]);
    }
    return (float)$s->fetchColumn();
}

switch ($action) {
    case 'add':
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int)($_POST['quantity'] ?? 1));

        $product = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1 AND stock > 0");
        $product->execute([$productId]);
        $product = $product->fetch();

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Produk tidak tersedia']);
            exit();
        }

        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
        $sessionId = session_id();

        $existing = $pdo->prepare("SELECT * FROM carts WHERE product_id = ? AND " . ($userId ? "user_id = ?" : "session_id = ?"));
        $existing->execute([$productId, $userId ?? $sessionId]);
        $cartItem = $existing->fetch();

        if ($cartItem) {
            $newQty = min($cartItem['quantity'] + $quantity, $product['stock']);
            $pdo->prepare("UPDATE carts SET quantity = ?, updated_at = NOW() WHERE id = ?")->execute([$newQty, $cartItem['id']]);
        } else {
            $pdo->prepare("INSERT INTO carts (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, ?)")
                ->execute([$userId, $sessionId, $productId, min($quantity, $product['stock'])]);
        }

        echo json_encode([
            'success'    => true,
            'message'    => 'Produk ditambahkan ke keranjang',
            'cart_count' => getCartCount2($pdo),
        ]);
        break;

    case 'update':
        $cartId  = (int)($_POST['cart_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;

        $cartCheck = $pdo->prepare("SELECT c.*, p.stock, COALESCE(p.discount_price, p.price) as unit_price FROM carts c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND (" . ($userId ? "c.user_id = ?" : "c.session_id = ?") . ")");
        $cartCheck->execute([$cartId, $userId ?? session_id()]);
        $cartItem = $cartCheck->fetch();

        if (!$cartItem) {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
            exit();
        }

        $qty = min($quantity, $cartItem['stock']);
        $pdo->prepare("UPDATE carts SET quantity = ?, updated_at = NOW() WHERE id = ?")->execute([$qty, $cartId]);

        echo json_encode([
            'success'       => true,
            'cart_count'    => getCartCount2($pdo),
            'total'         => getCartTotal2($pdo),
            'item_subtotal' => $cartItem['unit_price'] * $qty,
        ]);
        break;

    case 'remove':
        $cartId = (int)($_POST['cart_id'] ?? 0);
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;

        $del = $pdo->prepare("DELETE FROM carts WHERE id = ? AND " . ($userId ? "user_id = ?" : "session_id = ?"));
        $del->execute([$cartId, $userId ?? session_id()]);

        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount2($pdo),
            'total'      => getCartTotal2($pdo),
        ]);
        break;

    case 'clear':
        if (isLoggedIn()) {
            $pdo->prepare("DELETE FROM carts WHERE user_id = ?")->execute([$_SESSION['user_id']]);
        } else {
            $pdo->prepare("DELETE FROM carts WHERE session_id = ?")->execute([session_id()]);
        }
        echo json_encode(['success' => true, 'cart_count' => 0, 'total' => 0]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action tidak dikenal']);
}
