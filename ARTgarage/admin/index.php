<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$stats = getDashboardStats();
$pdo = getDB();

// Monthly sales for chart (last 6 months)
$monthlySales = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month,
           DATE_FORMAT(created_at, '%b %Y') as label,
           COUNT(*) as orders,
           COALESCE(SUM(total), 0) as revenue
    FROM orders
    WHERE payment_status = 'paid'
      AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
")->fetchAll();

// Recent orders
$recentOrders = $pdo->query("
    SELECT o.*, u.name as customer_name
    FROM orders o JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC LIMIT 5
")->fetchAll();

$pageTitle = 'Dashboard Admin - ARTgarage';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <!-- SIDEBAR -->
    <?php include '../includes/admin-sidebar.php'; ?>

    <!-- MAIN -->
    <div class="dashboard-main">
        <!-- TOPBAR -->
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb">
                    <i class="fas fa-tachometer-alt me-1 text-orange"></i>
                    <span class="current-page">Dashboard</span>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-date"><?= date('d M Y, H:i') ?></div>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-sm" style="border:1px solid #EF4444;color:#EF4444;border-radius:8px;font-size:0.75rem">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="dashboard-content">
            <!-- Welcome -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h4 style="font-family:'Orbitron',sans-serif;margin:0">Selamat Datang, <span class="text-orange"><?= htmlspecialchars($_SESSION['name']) ?></span> 👋</h4>
                    <small class="text-muted">Kelola toko ARTgarage Performance Racing Parts</small>
                </div>
                <div>
                    <a href="<?= BASE_URL ?>/admin/products.php?action=add" class="btn btn-orange btn-sm">
                        <i class="fas fa-plus me-1"></i>Tambah Produk
                    </a>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="stat-card-admin orange">
                        <div class="stat-icon orange"><i class="fas fa-box"></i></div>
                        <div class="stat-value"><?= number_format($stats['total_products']) ?></div>
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-trend up"><i class="fas fa-arrow-up me-1"></i>Aktif</div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card-admin blue">
                        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                        <div class="stat-value"><?= number_format($stats['total_customers']) ?></div>
                        <div class="stat-label">Total Customer</div>
                        <div class="stat-trend up"><i class="fas fa-user-plus me-1"></i>Customer</div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card-admin green">
                        <div class="stat-icon green"><i class="fas fa-shopping-bag"></i></div>
                        <div class="stat-value"><?= number_format($stats['total_orders']) ?></div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-trend <?= $stats['pending_orders'] > 0 ? 'down' : 'up' ?>">
                            <i class="fas fa-clock me-1"></i><?= $stats['pending_orders'] ?> Pending
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="stat-card-admin purple">
                        <div class="stat-icon purple"><i class="fas fa-dollar-sign"></i></div>
                        <div class="stat-value" style="font-size:1.2rem"><?= 'Rp ' . number_format($stats['total_revenue'] / 1000000, 1) ?>M</div>
                        <div class="stat-label">Total Pendapatan</div>
                        <div class="stat-trend up"><i class="fas fa-chart-line me-1"></i>Revenue</div>
                    </div>
                </div>
            </div>

            <!-- CHARTS -->
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-line"></i>Penjualan Bulanan</div>
                        <canvas id="salesChart" height="260"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-pie"></i>Status Pesanan</div>
                        <canvas id="orderChart" height="260"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bottom Row -->
            <div class="row g-3">
                <!-- Recent Orders -->
                <div class="col-lg-8">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-receipt"></i>Pesanan Terbaru</div>
                            <a href="<?= BASE_URL ?>/admin/orders.php" class="btn btn-sm btn-outline-orange" style="font-size:0.75rem">Lihat Semua</a>
                        </div>
                        <div class="admin-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-dark-custom mb-0">
                                    <thead>
                                        <tr>
                                            <th>No. Pesanan</th>
                                            <th>Customer</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td><span class="order-number"><?= htmlspecialchars($order['order_number']) ?></span></td>
                                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                            <td style="color:#F97316;font-weight:700"><?= formatRupiah($order['total']) ?></td>
                                            <td><?= getStatusBadge($order['status']) ?></td>
                                            <td><?= formatDate($order['created_at']) ?></td>
                                            <td>
                                                <a href="<?= BASE_URL ?>/admin/orders.php?id=<?= $order['id'] ?>" class="btn btn-sm" style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3);color:#F97316;border-radius:6px;font-size:0.7rem">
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
                </div>

                <!-- Low Stock & Top Products -->
                <div class="col-lg-4">
                    <!-- Top Products -->
                    <div class="admin-card mb-3">
                        <div class="admin-card-header">
                            <div class="admin-card-title"><i class="fas fa-trophy"></i>Produk Terlaris</div>
                        </div>
                        <div class="admin-card-body">
                            <?php foreach ($stats['top_products'] as $i => $tp): ?>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span style="width:22px;height:22px;background:<?= $i === 0 ? '#F97316' : ($i === 1 ? '#94A3B8' : '#78350F') ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:900;flex-shrink:0"><?= $i+1 ?></span>
                                <div class="flex-grow-1 text-truncate" style="font-size:0.8rem"><?= htmlspecialchars($tp['name']) ?></div>
                                <span style="color:#F97316;font-size:0.75rem;font-weight:700;white-space:nowrap"><?= $tp['sold_count'] ?>x</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Low Stock -->
                    <?php if (!empty($stats['low_stock'])): ?>
                    <div class="admin-card" style="border-color:rgba(239,68,68,0.3)">
                        <div class="admin-card-header" style="background:rgba(239,68,68,0.08)">
                            <div class="admin-card-title" style="color:#EF4444"><i class="fas fa-exclamation-triangle"></i>Stok Menipis</div>
                        </div>
                        <div class="admin-card-body">
                            <?php foreach ($stats['low_stock'] as $ls): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div style="font-size:0.8rem;max-width:70%" class="text-truncate"><?= htmlspecialchars($ls['name']) ?></div>
                                <span class="badge bg-danger"><?= $ls['stock'] ?> sisa</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Sidebar toggle
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('collapsed');
    document.querySelector('.dashboard-main').style.marginLeft =
        document.querySelector('.sidebar').classList.contains('collapsed') ? '70px' : '260px';
});

// Sales Chart
const salesCtx = document.getElementById('salesChart')?.getContext('2d');
if (salesCtx) {
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($monthlySales, 'label')) ?: '["Jan","Feb","Mar","Apr","May","Jun"]' ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode(array_column($monthlySales, 'revenue')) ?: '[0,0,0,0,0,0]' ?>,
                borderColor: '#F97316',
                backgroundColor: 'rgba(249,115,22,0.1)',
                borderWidth: 2.5,
                pointBackgroundColor: '#F97316',
                pointRadius: 5,
                tension: 0.4,
                fill: true,
            }, {
                label: 'Pesanan',
                data: <?= json_encode(array_column($monthlySales, 'orders')) ?: '[0,0,0,0,0,0]' ?>,
                borderColor: '#EF4444',
                backgroundColor: 'rgba(239,68,68,0.05)',
                borderWidth: 2,
                pointBackgroundColor: '#EF4444',
                pointRadius: 4,
                tension: 0.4,
                fill: false,
                yAxisID: 'y2',
            }]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { labels: { color: '#94A3B8', font: { size: 11 } } }
            },
            scales: {
                x: { ticks: { color: '#475569' }, grid: { color: 'rgba(51,65,85,0.5)' } },
                y: { ticks: { color: '#475569', callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'M' }, grid: { color: 'rgba(51,65,85,0.5)' } },
                y2: { position: 'right', ticks: { color: '#475569' }, grid: { display: false } }
            }
        }
    });
}

// Order status chart
const orderCtx = document.getElementById('orderChart')?.getContext('2d');
if (orderCtx) {
    new Chart(orderCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Dikonfirmasi', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'],
            datasets: [{
                data: [
                    <?= $stats['total_orders'] > 0 ? (int)$stats['pending_orders'] : 1 ?>,
                    <?php
                    $s = $pdo->query("SELECT status, COUNT(*) as c FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
                    echo ($s['confirmed'] ?? 0) . ',' . ($s['processing'] ?? 0) . ',' . ($s['shipped'] ?? 0) . ',' . ($s['delivered'] ?? 1) . ',' . ($s['cancelled'] ?? 0);
                    ?>
                ],
                backgroundColor: ['#FBBF24','#06B6D4','#3B82F6','#8B5CF6','#10B981','#EF4444'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#94A3B8', font: { size: 10 }, padding: 8 } }
            },
            cutout: '65%'
        }
    });
}
</script>
</body>
</html>
