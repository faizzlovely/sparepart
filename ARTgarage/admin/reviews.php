git remote add origin
git remote add origin
<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reviewId = (int)($_POST['review_id'] ?? 0);
    $action = sanitize($_POST['action'] ?? '');
    if ($reviewId) {
        if ($action === 'approve') {
            $pdo->prepare("UPDATE reviews SET is_approved = 1 WHERE id = ?")->execute([$reviewId]);
            $message = 'Review disetujui.';
        } elseif ($action === 'reject') {
            $pdo->prepare("UPDATE reviews SET is_approved = 0 WHERE id = ?")->execute([$reviewId]);
            $message = 'Review ditolak.';
        } elseif ($action === 'delete') {
            $pdo->prepare("DELETE FROM reviews WHERE id = ?")->execute([$reviewId]);
            $message = 'Review dihapus.';
        }
    }
}

$reviews = $pdo->query("
    SELECT r.*, u.name as user_name, p.name as product_name
    FROM reviews r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id
    ORDER BY r.created_at DESC
")->fetchAll();
$pageTitle = 'Kelola Review - ARTgarage Admin';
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
                <div class="topbar-breadcrumb"><span class="current-page">Kelola Review</span></div>
            </div>
        </div>
        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <div class="admin-card">
                <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-star"></i>Semua Review (<?= count($reviews) ?>)</div></div>
                <div class="admin-card-body p-0">
                    <table class="table table-dark-custom mb-0">
                        <thead><tr><th>Customer</th><th>Produk</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($reviews as $r): ?>
                            <tr>
                                <td style="font-size:0.85rem;font-weight:600"><?= htmlspecialchars($r['user_name']) ?></td>
                                <td style="font-size:0.8rem;color:#94A3B8"><?= htmlspecialchars(substr($r['product_name'], 0, 30)) ?></td>
                                <td><?= renderStars($r['rating']) ?></td>
                                <td style="font-size:0.8rem;max-width:200px"><?= htmlspecialchars(substr($r['comment'], 0, 80)) ?><?= strlen($r['comment']) > 80 ? '...' : '' ?></td>
                                <td>
                                    <?php if ($r['is_approved']): ?>
                                    <span class="badge bg-success" style="font-size:0.7rem">Disetujui</span>
                                    <?php else: ?>
                                    <span class="badge bg-warning text-dark" style="font-size:0.7rem">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:0.75rem;color:#475569"><?= formatDate($r['created_at']) ?></td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <?php if (!$r['is_approved']): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button class="btn btn-sm" style="background:rgba(16,185,129,0.15);color:#10B981;border:1px solid rgba(16,185,129,0.3);border-radius:6px;font-size:0.7rem;padding:0.2rem 0.5rem">Setujui</button>
                                        </form>
                                        <?php else: ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button class="btn btn-sm" style="background:rgba(251,191,36,0.15);color:#FBBF24;border:1px solid rgba(251,191,36,0.3);border-radius:6px;font-size:0.7rem;padding:0.2rem 0.5rem">Tolak</button>
                                        </form>
                                        <?php endif; ?>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Hapus review?')">
                                            <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:#EF4444;border:1px solid rgba(239,68,68,0.3);border-radius:6px;font-size:0.7rem;padding:0.2rem 0.5rem">Hapus</button>
                                        </form>
                                    </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
