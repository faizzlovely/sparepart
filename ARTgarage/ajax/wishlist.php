<?php
require_once '../includes/functions.php';
startSession();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false]);
    exit();
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'require_login' => true, 'message' => 'Login diperlukan']);
    exit();
}

$action    = sanitize($_POST['action'] ?? '');
$productId = (int)($_POST['product_id'] ?? 0);
$userId    = $_SESSION['user_id'];
$pdo       = getDB();

if ($action === 'add') {
    try {
        $pdo->prepare("INSERT IGNORE INTO wishlists (user_id, product_id) VALUES (?, ?)")->execute([$userId, $productId]);
        echo json_encode(['success' => true, 'action' => 'added']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menambah wishlist']);
    }
} elseif ($action === 'remove') {
    $pdo->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_id = ?")->execute([$userId, $productId]);
    echo json_encode(['success' => true, 'action' => 'removed']);
} else {
    echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
