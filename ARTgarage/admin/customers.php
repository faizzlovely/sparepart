<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();
$message = '';
$search = sanitize($_GET['q'] ?? '');

// Toggle active status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $custId = (int)($_POST['cust_id'] ?? 0);
    $toggle = (int)($_POST['is_active'] ?? 0);
    if ($custId) {
        $pdo->prepare("UPDATE users SET is_active = ? WHERE id = ? AND role = 'customer'")->execute([$toggle, $custId]);
        $message = 'Status customer diperbarui.';
    }
}

$params = ['customer'];
$whereSQL = "role = ?";
if ($search) {
    $whereSQL .= " AND (name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$customers = $pdo->prepare("SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count, (SELECT COALESCE(SUM(total),0) FROM orders WHERE user_id = u.id AND payment_status='paid') as total_spent FROM users u WHERE $whereSQL ORDER BY u.created_at DESC");
$customers->execute($params);
$customers = $customers->fetchAll();
$pageTitle = 'Manajemen Customer - ARTgarage Admin';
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
                <div class="topbar-breadcrumb">
                    <a href="<?= BASE_URL ?>/admin/" style="color:#94A3B8;text-decoration:none">Dashboard</a>
                    <span class="mx-2" style="color:#334155">/</span>
                    <span class="current-page">Customer</span>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="admin-card-title"><i class="fas fa-users"></i>Daftar Customer (<?= count($customers) ?>)</div>
                    <form method="GET">
                        <div class="d-flex gap-2">
                            <input type="text" name="q" class="form-control form-control-dark form-control-sm" placeholder="Cari customer..." value="<?= htmlspecialchars($search) ?>" style="max-width:200px">
                            <button class="btn btn-sm btn-outline-orange">Cari</button>
                        </div>
                    </form>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Pesanan</th>
                                    <th>Total Belanja</th>
                                    <th>Status</th>
                                    <th>Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $c): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= getAvatarImage($c['avatar']) ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid #334155">
                                            <div class="fw-semibold" style="font-size:0.85rem"><?= htmlspecialchars($c['name']) ?></div>
                                        </div>
                                    </td>
                                    <td style="font-size:0.8rem;color:#94A3B8"><?= htmlspecialchars($c['email']) ?></td>
                                    <td style="font-size:0.8rem"><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge" style="background:rgba(249,115,22,0.15);color:#F97316;font-size:0.75rem"><?= $c['order_count'] ?> pesanan</span>
                                    </td>
                                    <td style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($c['total_spent']) ?></td>
                                    <td>
                                        <?php if ($c['is_active']): ?>
                                        <span class="badge bg-success" style="font-size:0.7rem">Aktif</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary" style="font-size:0.7rem">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-size:0.75rem;color:#475569"><?= formatDate($c['created_at']) ?></td>
                                    <td>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="cust_id" value="<?= $c['id'] ?>">
                                            <input type="hidden" name="is_active" value="<?= $c['is_active'] ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm <?= $c['is_active'] ? 'btn-outline-orange' : '' ?>"
                                                    style="font-size:0.7rem;border-radius:6px;<?= !$c['is_active'] ? 'border:1px solid #10B981;color:#10B981;background:rgba(16,185,129,0.1)' : '' ?>">
                                                <?= $c['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </td>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
