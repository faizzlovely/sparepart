<?php
require_once '../includes/functions.php';
startSession();
requireCustomer();

$pdo = getDB();
$userId = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$order = null;
$orderItems = [];
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    $order = $stmt->fetch();
    if ($order) {
        $itemStmt = $pdo->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $itemStmt->execute([$id]);
        $orderItems = $itemStmt->fetchAll();
    }
}

$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$userId]);
$orders = $orders->fetchAll();
$pageTitle = 'Pesanan Saya - ARTgarage';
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
</head>
<body class="bg-dark-custom">
<div class="dashboard-wrapper">
    <?php include '../includes/customer-sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb">
                    <?php if ($order): ?>
                    <a href="orders.php" style="color:#94A3B8;text-decoration:none">Pesanan</a>
                    <span class="mx-2" style="color:#334155">/</span>
                    <span class="current-page"><?= htmlspecialchars($order['order_number']) ?></span>
                    <?php else: ?>
                    <span class="current-page">Pesanan Saya</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="dashboard-content">

            <?php if ($order): ?>
            <!-- Order Detail -->
            <div class="mb-3">
                <a href="orders.php" class="btn btn-outline-orange btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="admin-card mb-3">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-box"></i>Item Pesanan</div>
                            <div>
                                <?= getStatusBadge($order['status']) ?>
                                <?= getPaymentBadge($order['payment_status']) ?>
                            </div>
                        </div>
                        <div class="admin-card-body">
                            <?php foreach ($orderItems as $item): ?>
                            <div class="d-flex align-items-center gap-3 mb-3 p-2" style="background:rgba(255,255,255,0.02);border-radius:8px">
                                <img src="<?= getProductImage($item['image'] ?? '') ?>" style="width:55px;height:55px;object-fit:cover;border-radius:8px" onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">
                                <div class="flex-grow-1">
                                    <div style="font-size:0.85rem;font-weight:600"><?= htmlspecialchars($item['product_name']) ?></div>
                                    <div style="font-size:0.75rem;color:#94A3B8">x<?= $item['quantity'] ?> &times; <?= formatRupiah($item['price']) ?></div>
                                </div>
                                <div style="font-family:'Orbitron',sans-serif;color:#F97316;font-weight:700;font-size:0.9rem"><?= formatRupiah($item['subtotal']) ?></div>
                            </div>
                            <?php endforeach; ?>

                            <div class="border-top pt-3" style="border-color:#334155 !important">
                                <div class="d-flex justify-content-between text-muted mb-1" style="font-size:0.85rem"><span>Subtotal</span><span><?= formatRupiah($order['subtotal']) ?></span></div>
                                <div class="d-flex justify-content-between text-muted mb-2" style="font-size:0.85rem"><span>Ongkir</span><span><?= $order['shipping_cost'] == 0 ? 'GRATIS' : formatRupiah($order['shipping_cost']) ?></span></div>
                                <div class="d-flex justify-content-between fw-bold" style="font-size:1.1rem">
                                    <span>Total</span><span style="color:#F97316;font-family:'Orbitron',sans-serif"><?= formatRupiah($order['total']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="admin-card mb-3">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-info-circle"></i>Info Pesanan</div></div>
                        <div class="admin-card-body" style="font-size:0.85rem">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">No. Pesanan</span>
                                <span class="order-number"><?= htmlspecialchars($order['order_number']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tanggal</span>
                                <span><?= formatDateTime($order['created_at']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Pembayaran</span>
                                <span><?= getPaymentIcon($order['payment_method']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Status Bayar</span>
                                <?= getPaymentBadge($order['payment_status']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="admin-card">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-map-marker-alt"></i>Alamat Pengiriman</div></div>
                        <div class="admin-card-body" style="font-size:0.85rem">
                            <div class="fw-semibold mb-1"><?= htmlspecialchars($order['shipping_name']) ?></div>
                            <div class="text-muted"><?= htmlspecialchars($order['shipping_phone']) ?></div>
                            <div class="text-muted mt-1"><?= htmlspecialchars($order['shipping_address']) ?></div>
                            <div class="text-muted"><?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_province'] ?? '') ?></div>
                        </div>
                    </div>

                    <!-- Download Invoice -->
                    <a href="invoice.php?id=<?= $order['id'] ?>" class="btn btn-outline-orange w-100 mt-3" target="_blank">
                        <i class="fas fa-download me-2"></i>Download Invoice
                    </a>
                </div>
            </div>

            <?php else: ?>
            <!-- Orders List -->
            <div class="admin-card">
                <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-receipt"></i>Riwayat Pesanan (<?= count($orders) ?>)</div></div>
                <div class="admin-card-body p-0">
                    <?php if (empty($orders)): ?>
                    <div class="text-center py-5">
                        <div style="font-size:4rem;opacity:0.2">📦</div>
                        <p class="text-muted mt-2">Belum ada pesanan</p>
                        <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange btn-sm">Mulai Belanja</a>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead><tr><th>No. Pesanan</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Tanggal</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach ($orders as $ord): ?>
                                <tr>
                                    <td><span class="order-number"><?= htmlspecialchars($ord['order_number']) ?></span></td>
                                    <td style="font-size:0.8rem"><?= getPaymentIcon($ord['payment_method']) ?></td>
                                    <td style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($ord['total']) ?></td>
                                    <td><?= getStatusBadge($ord['status']) ?></td>
                                    <td><?= getPaymentBadge($ord['payment_status']) ?></td>
                                    <td style="font-size:0.8rem;color:#94A3B8"><?= formatDate($ord['created_at']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="?id=<?= $ord['id'] ?>" class="btn btn-sm" style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3);color:#F97316;border-radius:6px;font-size:0.7rem">Detail</a>
                                            <a href="invoice.php?id=<?= $ord['id'] ?>" class="btn btn-sm" target="_blank" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#10B981;border-radius:6px;font-size:0.7rem"><i class="fas fa-download"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
