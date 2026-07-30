<?php
require_once '../includes/functions.php';
startSession();
requireCustomer();

$pdo = getDB();
$userId = $_SESSION['user_id'];

$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$user = $user->fetch();

$totalOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$totalOrders->execute([$userId]);
$totalOrders = $totalOrders->fetchColumn();

$totalSpent = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE user_id = ? AND payment_status = 'paid'");
$totalSpent->execute([$userId]);
$totalSpent = $totalSpent->fetchColumn();

$wishlistCount = $pdo->prepare("SELECT COUNT(*) FROM wishlists WHERE user_id = ?");
$wishlistCount->execute([$userId]);
$wishlistCount = $wishlistCount->fetchColumn();

$recentOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recentOrders->execute([$userId]);
$recentOrders = $recentOrders->fetchAll();

$pendingCount = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending'");
$pendingCount->execute([$userId]);
$pendingCount = $pendingCount->fetchColumn();

$pageTitle = 'Dashboard - ARTgarage';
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
    <!-- Customer Sidebar -->
    <?php include '../includes/customer-sidebar.php'; ?>

    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb">
                    <i class="fas fa-home me-1 text-orange"></i>
                    <span class="current-page">Dashboard</span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange btn-sm">
                    <i class="fas fa-shopping-bag me-1"></i>Belanja
                </a>
            </div>
        </div>

        <div class="dashboard-content">
            <?php showFlash(); ?>

            <!-- Welcome Banner -->
            <div class="glass-card p-4 mb-4 position-relative overflow-hidden" style="border-color:rgba(249,115,22,0.4)">
                <div style="position:absolute;right:-20px;top:-20px;font-size:6rem;opacity:0.05">🏎️</div>
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="<?= getAvatarImage($user['avatar']) ?>" style="width:70px;height:70px;border-radius:50%;object-fit:cover;border:3px solid #F97316" onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'">
                    </div>
                    <div class="col">
                        <h4 style="font-family:'Orbitron',sans-serif;margin:0">Halo, <span class="text-orange"><?= htmlspecialchars($user['name']) ?>!</span> 👋</h4>
                        <div style="font-size:0.8rem;color:#94A3B8"><?= htmlspecialchars($user['email']) ?></div>
                        <?php if ($pendingCount > 0): ?>
                        <div class="mt-1">
                            <span class="badge bg-warning text-dark" style="font-size:0.75rem">
                                <i class="fas fa-clock me-1"></i><?= $pendingCount ?> pesanan menunggu konfirmasi
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-auto">
                        <a href="profile.php" class="btn btn-outline-orange btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit Profil
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card-admin orange">
                        <div class="stat-icon orange"><i class="fas fa-receipt"></i></div>
                        <div class="stat-value"><?= $totalOrders ?></div>
                        <div class="stat-label">Total Pesanan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-admin green">
                        <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
                        <div class="stat-value" style="font-size:1.1rem"><?= 'Rp ' . number_format($totalSpent / 1000, 0) ?>K</div>
                        <div class="stat-label">Total Belanja</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-admin blue">
                        <div class="stat-icon blue"><i class="fas fa-heart"></i></div>
                        <div class="stat-value"><?= $wishlistCount ?></div>
                        <div class="stat-label">Wishlist</div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="admin-card-title"><i class="fas fa-receipt"></i>Pesanan Terbaru</div>
                    <a href="orders.php" class="btn btn-sm btn-outline-orange" style="font-size:0.75rem">Lihat Semua</a>
                </div>
                <div class="admin-card-body p-0">
                    <?php if (empty($recentOrders)): ?>
                    <div class="text-center py-4">
                        <div style="font-size:3rem;opacity:0.3">📦</div>
                        <p class="text-muted mt-2">Belum ada pesanan</p>
                        <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange btn-sm">Mulai Belanja</a>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead><tr><th>No. Pesanan</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><span class="order-number"><?= htmlspecialchars($order['order_number']) ?></span></td>
                                    <td style="font-size:0.8rem"><?= getPaymentIcon($order['payment_method']) ?></td>
                                    <td style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($order['total']) ?></td>
                                    <td><?= getStatusBadge($order['status']) ?></td>
                                    <td style="font-size:0.8rem;color:#94A3B8"><?= formatDate($order['created_at']) ?></td>
                                    <td>
                                        <a href="orders.php?id=<?= $order['id'] ?>" class="btn btn-sm" style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3);color:#F97316;border-radius:6px;font-size:0.7rem">Detail</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
