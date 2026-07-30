<?php
require_once '../includes/functions.php';
startSession();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Login diperlukan']);
    exit();
}

$productId = (int)($_POST['product_id'] ?? 0);
$rating    = (int)($_POST['rating'] ?? 0);
$comment   = sanitize($_POST['comment'] ?? '');

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating tidak valid']);
    exit();
}
if (empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Komentar tidak boleh kosong']);
    exit();
}

$pdo = getDB();
$userId = $_SESSION['user_id'];

$exist = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
$exist->execute([$userId, $productId]);
if ($exist->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Anda sudah memberi ulasan untuk produk ini']);
    exit();
}

$pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)")
    ->execute([$productId, $userId, $rating, $comment]);

// Update product rating
$pdo->prepare("UPDATE products SET rating = (SELECT AVG(rating) FROM reviews WHERE product_id = ? AND is_approved = 1), reviews_count = (SELECT COUNT(*) FROM reviews WHERE product_id = ? AND is_approved = 1) WHERE id = ?")
    ->execute([$productId, $productId, $productId]);

echo json_encode(['success' => true, 'message' => 'Ulasan berhasil dikirim']);
