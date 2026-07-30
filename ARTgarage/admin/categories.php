<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();
$message = '';
$errors = [];
$action = sanitize($_GET['action'] ?? '');
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction = sanitize($_POST['form_action'] ?? '');

    if ($formAction === 'delete') {
        $delId = (int)($_POST['del_id'] ?? 0);
        if ($delId) {
            $pdo->prepare("UPDATE categories SET is_active = 0 WHERE id = ?")->execute([$delId]);
            $message = 'Kategori berhasil dihapus.';
            $action = '';
        }
    }

    if (in_array($formAction, ['create', 'update'])) {
        $editId = (int)($_POST['edit_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $desc = sanitize($_POST['description'] ?? '');

        if (empty($name)) { $errors[] = 'Nama kategori wajib diisi.'; }

        if (empty($errors)) {
            $slug = generateSlug($name) . '-' . time();
            if ($formAction === 'create') {
                $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)")->execute([$name, $slug, $desc]);
                $message = 'Kategori berhasil ditambahkan!';
            } else {
                $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?")->execute([$name, $desc, $editId]);
                $message = 'Kategori berhasil diperbarui!';
            }
            $action = '';
        }
    }
}

$editCat = null;
if ($action === 'edit' && $id) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE id = ?"); $s->execute([$id]); $editCat = $s->fetch();
}

$categories = $pdo->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1 WHERE c.is_active = 1 GROUP BY c.id ORDER BY c.name")->fetchAll();
$pageTitle = 'Kategori - ARTgarage Admin';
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
                <div class="topbar-breadcrumb"><span class="current-page">Kategori</span></div>
            </div>
            <div class="topbar-right">
                <a href="?action=add" class="btn btn-orange btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
            </div>
        </div>
        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
            <div class="alert mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;color:#FCA5A5">
                <?php foreach ($errors as $e): ?><div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <div class="admin-card-title"><i class="fas fa-tags"></i><?= $action === 'add' ? 'Tambah Kategori' : 'Edit Kategori' ?></div>
                    <a href="categories.php" class="btn btn-sm btn-outline-orange">Kembali</a>
                </div>
                <div class="admin-card-body">
                    <form method="POST">
                        <input type="hidden" name="form_action" value="<?= $action === 'add' ? 'create' : 'update' ?>">
                        <input type="hidden" name="edit_id" value="<?= $editCat['id'] ?? 0 ?>">
                        <div class="mb-3">
                            <label class="form-label-dark">Nama Kategori *</label>
                            <input type="text" name="name" class="form-control form-control-dark" value="<?= htmlspecialchars($editCat['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-dark">Deskripsi</label>
                            <textarea name="description" class="form-control form-control-dark" rows="3"><?= htmlspecialchars($editCat['description'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-orange"><?= $action === 'add' ? 'Tambah' : 'Simpan' ?></button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="admin-card">
                <div class="admin-card-header"><div class="admin-card-title"><i class="fas fa-tags"></i>Daftar Kategori</div></div>
                <div class="admin-card-body p-0">
                    <table class="table table-dark-custom mb-0">
                        <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Produk</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach ($categories as $i => $cat): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($cat['name']) ?></td>
                                <td style="font-size:0.8rem;color:#94A3B8"><?= htmlspecialchars(substr($cat['description'] ?? '', 0, 60)) ?>...</td>
                                <td><span class="badge" style="background:rgba(249,115,22,0.15);color:#F97316"><?= $cat['product_count'] ?></span></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="?action=edit&id=<?= $cat['id'] ?>" class="btn btn-sm" style="background:rgba(6,182,212,0.15);color:#06B6D4;border:1px solid rgba(6,182,212,0.3);border-radius:6px;font-size:0.7rem"><i class="fas fa-edit"></i></a>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            <input type="hidden" name="form_action" value="delete">
                                            <input type="hidden" name="del_id" value="<?= $cat['id'] ?>">
                                            <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:#EF4444;border:1px solid rgba(239,68,68,0.3);border-radius:6px;font-size:0.7rem"><i class="fas fa-trash"></i></button>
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
