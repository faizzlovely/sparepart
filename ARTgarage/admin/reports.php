<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();

$year = (int)($_GET['year'] ?? date('Y'));
$month = (int)($_GET['month'] ?? 0);

// Monthly report
$monthlyData = $pdo->prepare("
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') as period,
        DATE_FORMAT(created_at, '%M %Y') as label,
        COUNT(*) as orders,
        COUNT(CASE WHEN payment_status = 'paid' THEN 1 END) as paid_orders,
        COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN total END), 0) as revenue
    FROM orders
    WHERE YEAR(created_at) = ?
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY period ASC
");
$monthlyData->execute([$year]);
$monthlyData = $monthlyData->fetchAll();

// Top products report
$topProducts = $pdo->query("
    SELECT p.name, p.image, b.name as brand, SUM(oi.quantity) as qty_sold,
           SUM(oi.subtotal) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN brands b ON p.brand_id = b.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid'
    GROUP BY p.id ORDER BY qty_sold DESC LIMIT 10
")->fetchAll();

// Category breakdown
$categoryRevenue = $pdo->query("
    SELECT c.name, SUM(oi.subtotal) as revenue, COUNT(oi.id) as items_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid'
    GROUP BY c.id ORDER BY revenue DESC
")->fetchAll();

$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pageTitle = 'Laporan Penjualan - ARTgarage Admin';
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
    <?php include '../includes/admin-sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb"><span class="current-page">Laporan Penjualan</span></div>
            </div>
            <div class="topbar-right">
                <form method="GET" class="d-flex gap-2">
                    <select name="year" class="form-select form-select-dark form-select-sm" style="max-width:100px">
                        <?php for ($y = date('Y'); $y >= 2023; $y--): ?>
                        <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    <button class="btn btn-sm btn-orange">Filter</button>
                </form>
            </div>
        </div>
        <div class="dashboard-content">
            <!-- Summary Stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card-admin orange">
                        <div class="stat-icon orange"><i class="fas fa-dollar-sign"></i></div>
                        <div class="stat-value" style="font-size:1.3rem"><?= 'Rp ' . number_format($totalRevenue/1000000, 1) ?>M</div>
                        <div class="stat-label">Total Pendapatan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-admin blue">
                        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
                        <div class="stat-value"><?= number_format($totalOrders) ?></div>
                        <div class="stat-label">Total Pesanan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card-admin green">
                        <div class="stat-icon green"><i class="fas fa-chart-line"></i></div>
                        <div class="stat-value" style="font-size:1.3rem">
                            <?= $totalOrders > 0 ? 'Rp ' . number_format(($totalRevenue / $totalOrders) / 1000, 0) . 'K' : 'Rp 0' ?>
                        </div>
                        <div class="stat-label">Rata-rata per Pesanan</div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-bar"></i>Pendapatan Bulanan <?= $year ?></div>
                        <canvas id="monthlyChart" height="250"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-pie"></i>Pendapatan per Kategori</div>
                        <canvas id="categoryChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Tables -->
            <div class="row g-3">
                <!-- Monthly breakdown table -->
                <div class="col-lg-6">
                    <div class="admin-card">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-calendar"></i>Data Bulanan <?= $year ?></div></div>
                        <div class="admin-card-body p-0">
                            <table class="table table-dark-custom mb-0">
                                <thead><tr><th>Periode</th><th>Pesanan</th><th>Lunas</th><th>Pendapatan</th></tr></thead>
                                <tbody>
                                    <?php foreach ($monthlyData as $m): ?>
                                    <tr>
                                        <td style="font-size:0.85rem"><?= htmlspecialchars($m['label']) ?></td>
                                        <td><?= $m['orders'] ?></td>
                                        <td><span class="badge bg-success"><?= $m['paid_orders'] ?></span></td>
                                        <td style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($m['revenue']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($monthlyData)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Top products -->
                <div class="col-lg-6">
                    <div class="admin-card">
                        <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-trophy"></i>Produk Terlaris</div></div>
                        <div class="admin-card-body p-0">
                            <table class="table table-dark-custom mb-0">
                                <thead><tr><th>#</th><th>Produk</th><th>Brand</th><th>Terjual</th><th>Revenue</th></tr></thead>
                                <tbody>
                                    <?php foreach ($topProducts as $i => $tp): ?>
                                    <tr>
                                        <td>
                                            <span style="width:24px;height:24px;background:<?= $i < 3 ? '#F97316' : '#475569' ?>;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:900"><?= $i+1 ?></span>
                                        </td>
                                        <td style="font-size:0.8rem;max-width:150px" class="text-truncate"><?= htmlspecialchars($tp['name']) ?></td>
                                        <td style="font-size:0.75rem;color:#94A3B8"><?= htmlspecialchars($tp['brand']) ?></td>
                                        <td><span class="badge" style="background:rgba(249,115,22,0.15);color:#F97316"><?= $tp['qty_sold'] ?>x</span></td>
                                        <td style="color:#10B981;font-size:0.8rem;font-weight:700"><?= formatRupiah($tp['revenue']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const monthlyCtx = document.getElementById('monthlyChart')?.getContext('2d');
if (monthlyCtx) {
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($monthlyData, 'label') ?: ['Jan','Feb','Mar','Apr','May','Jun']) ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?= json_encode(array_column($monthlyData, 'revenue') ?: [0]) ?>,
                backgroundColor: 'rgba(249,115,22,0.7)',
                borderColor: '#F97316',
                borderWidth: 2,
                borderRadius: 8,
            }, {
                label: 'Pesanan',
                data: <?= json_encode(array_column($monthlyData, 'orders') ?: [0]) ?>,
                backgroundColor: 'rgba(239,68,68,0.5)',
                borderColor: '#EF4444',
                borderWidth: 2,
                borderRadius: 8,
                yAxisID: 'y2',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#94A3B8', font: { size: 11 } } } },
            scales: {
                x: { ticks: { color: '#475569' }, grid: { color: 'rgba(51,65,85,0.5)' } },
                y: { ticks: { color: '#475569', callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'M' }, grid: { color: 'rgba(51,65,85,0.5)' } },
                y2: { position: 'right', ticks: { color: '#475569' }, grid: { display: false } }
            }
        }
    });
}

const catCtx = document.getElementById('categoryChart')?.getContext('2d');
if (catCtx) {
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($categoryRevenue, 'name') ?: ['Velg Racing', 'Knalpot', 'Aksesoris']) ?>,
            datasets: [{
                data: <?= json_encode(array_column($categoryRevenue, 'revenue') ?: [1, 1, 1]) ?>,
                backgroundColor: ['#F97316', '#EF4444', '#FBBF24', '#10B981', '#8B5CF6'],
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#94A3B8', font: { size: 10 }, padding: 8 } }
            },
            cutout: '60%'
        }
    });
}
</script>
</body>
</html>
