<?php
require_once '../includes/functions.php';
startSession();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['results' => [], 'total' => 0]);
    exit();
}

$query = trim($_POST['query'] ?? '');
if (strlen($query) < 2) {
    echo json_encode(['results' => [], 'total' => 0]);
    exit();
}

$pdo = getDB();
$search = "%{$query}%";

$stmt = $pdo->prepare("
    SELECT p.id, p.name, p.price, p.discount_price, p.image, p.stock,
           b.name as brand_name
    FROM products p
    JOIN brands b ON p.brand_id = b.id
    WHERE p.is_active = 1 AND (p.name LIKE ? OR b.name LIKE ? OR p.description LIKE ?)
    ORDER BY p.sold_count DESC, p.rating DESC
    LIMIT 5
");
$stmt->execute([$search, $search, $search]);
$results = $stmt->fetchAll();

$countStmt = $pdo->prepare("
    SELECT COUNT(*) FROM products p JOIN brands b ON p.brand_id = b.id
    WHERE p.is_active = 1 AND (p.name LIKE ? OR b.name LIKE ? OR p.description LIKE ?)
");
$countStmt->execute([$search, $search, $search]);
$total = $countStmt->fetchColumn();

foreach ($results as &$r) {
    $r['price_display'] = $r['discount_price'] ?? $r['price'];
    $r['image_url'] = getProductImage($r['image']);
}

echo json_encode(['results' => $results, 'total' => (int)$total]);
