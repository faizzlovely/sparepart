<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);
$message = '';

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId  = (int)($_POST['order_id'] ?? 0);
    $newStatus = sanitize($_POST['status'] ?? '');
    $payStatus = sanitize($_POST['payment_status'] ?? '');

    $validStatus = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $validPay    = ['unpaid', 'paid', 'failed', 'refunded'];

    if ($orderId && in_array($newStatus, $validStatus)) {
        $pdo->prepare("UPDATE orders SET status = ?, payment_status = ?, updated_at = NOW() WHERE id = ?")
            ->execute([$newStatus, in_array($payStatus, $validPay) ? $payStatus : 'unpaid', $orderId]);
        $message = 'Status pesanan berhasil diperbarui.';
    }
}

// Get single order detail
$order = null;
$orderItems = [];
if ($id) {
    $stmt = $pdo->prepare("SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    if ($order) {
        $itemStmt = $pdo->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $itemStmt->execute([$id]);
        $orderItems = $itemStmt->fetchAll();
    }
}

// Get all orders
$statusFilter = sanitize($_GET['status'] ?? '');
$whereSQL = '';
$params = [];
if ($statusFilter) {
    $whereSQL = 'WHERE o.status = ?';
    $params[] = $statusFilter;
}
$orders = $pdo->prepare("
    SELECT o.*, u.name as customer_name
    FROM orders o JOIN users u ON o.user_id = u.id
    $whereSQL ORDER BY o.created_at DESC LIMIT 50
");
$orders->execute($params);
$orders = $orders->fetchAll();
$pageTitle = 'Manajemen Pesanan - ARTgarage Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Poppins:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
    <input type="hidden" id="base_url" value="<?= BASE_URL ?>">
</head>
<body class="bg-dark-custom">
<div class="dashboard-wrapper">
    <?php include '../includes/admin-sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb">
                    <a href="<?= BASE_URL ?>/admin/" style="color:#94A3B8;text-decoration:none">Dashboard</a>
                    <span class="mx-2" style="color:#334155">/</span>
                    <span class="current-page"><?= $order ? 'Detail Pesanan' : 'Pesanan' ?></span>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <?php if ($order): ?>
            <!-- ORDER DETAIL -->
            <div class="mb-3">
                <a href="orders.php" class="btn btn-outline-orange btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Order Items -->
                    <div class="admin-card mb-3">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-box"></i>Item Pesanan</div>
                            <span class="order-number"><?= htmlspecialchars($order['order_number']) ?></span>
                        </div>
                        <div class="admin-card-body">
                            <?php foreach ($orderItems as $item): ?>
                            <div class="d-flex align-items-center gap-3 mb-3 p-3" style="background:rgba(255,255,255,0.02);border-radius:10px">
                                <img src="<?= getProductImage($item['image']) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px" onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold" style="font-size:0.9rem"><?= htmlspecialchars($item['product_name']) ?></div>
                                    <div class="text-muted" style="font-size:0.8rem">x<?= $item['quantity'] ?> &times; <?= formatRupiah($item['price']) ?></div>
                                </div>
                                <div style="font-family:'Orbitron',sans-serif;color:#F97316;font-weight:700"><?= formatRupiah($item['subtotal']) ?></div>
                            </div>
                            <?php endforeach; ?>

                            <div class="border-top pt-3 mt-1" style="border-color:#334155 !important">
                                <div class="d-flex justify-content-between mb-1 text-muted" style="font-size:0.85rem"><span>Subtotal</span><span><?= formatRupiah($order['subtotal']) ?></span></div>
                                <div class="d-flex justify-content-between mb-2 text-muted" style="font-size:0.85rem"><span>Ongkir</span><span><?= $order['shipping_cost'] == 0 ? 'GRATIS' : formatRupiah($order['shipping_cost']) ?></span></div>
                                <div class="d-flex justify-content-between fw-bold" style="font-size:1.1rem">
                                    <span>Total</span>
                                    <span style="color:#F97316;font-family:'Orbitron',sans-serif"><?= formatRupiah($order['total']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-map-marker-alt"></i>Info Pengiriman</div>
                        </div>
                        <div class="admin-card-body">
                            <div class="row g-2" style="font-size:0.85rem">
                                <div class="col-4 text-muted">Penerima</div><div class="col-8 fw-semibold"><?= htmlspecialchars($order['shipping_name']) ?></div>
                                <div class="col-4 text-muted">Telepon</div><div class="col-8"><?= htmlspecialchars($order['shipping_phone']) ?></div>
                                <div class="col-4 text-muted">Alamat</div><div class="col-8"><?= htmlspecialchars($order['shipping_address']) ?></div>
                                <div class="col-4 text-muted">Kota</div><div class="col-8"><?= htmlspecialchars($order['shipping_city']) . ', ' . htmlspecialchars($order['shipping_province'] ?? '') ?></div>
                                <?php if ($order['notes']): ?>
                                <div class="col-4 text-muted">Catatan</div><div class="col-8 text-warning"><?= htmlspecialchars($order['notes']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Customer Info -->
                    <div class="admin-card mb-3">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-user"></i>Info Customer</div>
                        </div>
                        <div class="admin-card-body">
                            <div style="font-size:0.85rem">
                                <div class="fw-bold mb-1"><?= htmlspecialchars($order['customer_name']) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($order['customer_email']) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($order['customer_phone'] ?? '-') ?></div>
                            </div>
                            <div class="mt-3">
                                <div class="d-flex gap-1 mb-1">
                                    <span class="text-muted" style="font-size:0.75rem">Status:</span>
                                    <?= getStatusBadge($order['status']) ?>
                                </div>
                                <div class="d-flex gap-1">
                                    <span class="text-muted" style="font-size:0.75rem">Bayar:</span>
                                    <?= getPaymentBadge($order['payment_status']) ?>
                                </div>
                                <div class="mt-1 text-muted" style="font-size:0.75rem"><?= getPaymentIcon($order['payment_method']) ?></div>
                            </div>
                            <div class="mt-2 text-muted" style="font-size:0.75rem">
                                Tanggal: <?= formatDateTime($order['created_at']) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Update Status -->
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-edit"></i>Update Status</div>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST" action="">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label-dark">Status Pesanan</label>
                                    <select name="status" class="form-select form-select-dark">
                                        <?php foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                                            <?= ucfirst($s) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label-dark">Status Pembayaran</label>
                                    <select name="payment_status" class="form-select form-select-dark">
                                        <?php foreach (['unpaid', 'paid', 'failed', 'refunded'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $order['payment_status'] === $s ? 'selected' : '' ?>>
                                            <?= ucfirst($s) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-orange w-100">
                                    <i class="fas fa-save me-2"></i>Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php else: ?>
            <!-- ORDERS LIST -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 style="font-family:'Orbitron',sans-serif;margin:0;font-size:0.9rem">
                    <i class="fas fa-receipt me-2 text-orange"></i>Semua Pesanan
                </h5>
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach (['', 'pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $s): ?>
                    <a href="?status=<?= $s ?>" class="btn btn-sm <?= $statusFilter === $s ? 'btn-orange' : 'btn-outline-orange' ?>" style="font-size:0.75rem">
                        <?= $s ?: 'Semua' ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Customer</th>
                                    <th>Pembayaran</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Bayar</th>
                                    <th>Tanggal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $ord): ?>
                                <tr>
                                    <td><span class="order-number"><?= htmlspecialchars($ord['order_number']) ?></span></td>
                                    <td><?= htmlspecialchars($ord['customer_name']) ?></td>
                                    <td style="font-size:0.8rem"><?= getPaymentIcon($ord['payment_method']) ?></td>
                                    <td style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($ord['total']) ?></td>
                                    <td><?= getStatusBadge($ord['status']) ?></td>
                                    <td><?= getPaymentBadge($ord['payment_status']) ?></td>
                                    <td style="font-size:0.8rem;color:#94A3B8"><?= formatDate($ord['created_at']) ?></td>
                                    <td>
                                        <a href="?id=<?= $ord['id'] ?>" class="btn btn-sm" style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3);color:#F97316;border-radius:6px;font-size:0.7rem">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
