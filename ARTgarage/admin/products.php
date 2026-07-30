<?php
require_once '../includes/functions.php';
startSession();
requireAdmin();

$pdo = getDB();
$action = sanitize($_GET['action'] ?? '');
$id = (int)($_GET['id'] ?? 0);
$message = '';
$errors = [];

// CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formAction = sanitize($_POST['form_action'] ?? '');

    // DELETE
    if ($formAction === 'delete') {
        $delId = (int)($_POST['del_id'] ?? 0);
        if ($delId) {
            $product = $pdo->prepare("SELECT image FROM products WHERE id = ?")->execute([$delId]) ? $pdo->prepare("SELECT image FROM products WHERE id = ?") : null;
            $pdo->prepare("UPDATE products SET is_active = 0 WHERE id = ?")->execute([$delId]);
            $message = 'Produk berhasil dihapus.';
            $action = '';
        }
    }

    // CREATE / UPDATE
    if (in_array($formAction, ['create', 'update'])) {
        $editId      = (int)($_POST['edit_id'] ?? 0);
        $name        = sanitize($_POST['name'] ?? '');
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $brandId     = (int)($_POST['brand_id'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $specs       = sanitize($_POST['specifications'] ?? '');
        $price       = (float)str_replace(['Rp', '.', ','], ['', '', '.'], $_POST['price'] ?? 0);
        $discPrice   = !empty($_POST['discount_price']) ? (float)str_replace(['Rp', '.', ','], ['', '', '.'], $_POST['discount_price']) : null;
        $stock       = (int)($_POST['stock'] ?? 0);
        $weight      = (float)($_POST['weight'] ?? 0);
        $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;

        if (empty($name)) $errors[] = 'Nama produk wajib diisi.';
        if (!$categoryId) $errors[] = 'Kategori wajib dipilih.';
        if (!$brandId) $errors[] = 'Brand wajib dipilih.';
        if ($price <= 0) $errors[] = 'Harga harus lebih dari 0.';

        if (empty($errors)) {
            $slug = generateSlug($name);
            $image = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadedImage = uploadImage($_FILES['image'], 'products');
                if ($uploadedImage) {
                    $image = $uploadedImage;
                } else {
                    $errors[] = 'Gagal upload gambar. Pastikan format JPG/PNG dan ukuran < 5MB.';
                }
            }

            if (empty($errors)) {
                if ($formAction === 'create') {
                    $uniqueSlug = $slug . '-' . time();
                    $stmt = $pdo->prepare("INSERT INTO products (category_id, brand_id, name, slug, description, specifications, price, discount_price, stock, weight, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$categoryId, $brandId, $name, $uniqueSlug, $description, $specs, $price, $discPrice, $stock, $weight, $image, $isFeatured]);
                    $message = 'Produk berhasil ditambahkan!';
                } else {
                    $imgSQL = $image ? ', image = ?' : '';
                    $params = [$categoryId, $brandId, $name, $description, $specs, $price, $discPrice, $stock, $weight, $isFeatured];
                    if ($image) $params[] = $image;
                    $params[] = $editId;
                    $pdo->prepare("UPDATE products SET category_id=?, brand_id=?, name=?, description=?, specifications=?, price=?, discount_price=?, stock=?, weight=?, is_featured=?$imgSQL WHERE id=?")
                        ->execute($params);
                    $message = 'Produk berhasil diperbarui!';
                }
                $action = '';
                $id = 0;
            }
        }
    }
}

// Get edit product
$editProduct = null;
if ($action === 'edit' && $id) {
    $editProduct = $pdo->prepare("SELECT * FROM products WHERE id = ?")->execute([$id]) ? null : null;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $editProduct = $stmt->fetch();
}

// Get all products
$search = sanitize($_GET['q'] ?? '');
$whereSQL = "p.is_active = 1";
$params = [];
if ($search) {
    $whereSQL .= " AND (p.name LIKE ? OR b.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$products = $pdo->prepare("
    SELECT p.*, c.name as category_name, b.name as brand_name
    FROM products p JOIN categories c ON p.category_id = c.id JOIN brands b ON p.brand_id = b.id
    WHERE $whereSQL ORDER BY p.created_at DESC LIMIT 50
");
$products->execute($params);
$products = $products->fetchAll();

$categories = $pdo->query("SELECT * FROM categories WHERE is_active = 1")->fetchAll();
$brands = $pdo->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name")->fetchAll();
$pageTitle = 'Manajemen Produk - ARTgarage Admin';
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
                    <span class="current-page">Produk</span>
                </div>
            </div>
            <div class="topbar-right">
                <a href="?action=add" class="btn btn-orange btn-sm"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
            </div>
        </div>

        <div class="dashboard-content">
            <?php if ($message): ?>
            <div class="alert mb-3" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;color:#6EE7B7">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
            <div class="alert mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;color:#FCA5A5">
                <?php foreach ($errors as $e): ?>
                <div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- FORM ADD/EDIT -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <div class="admin-card-title">
                        <i class="fas <?= $action === 'add' ? 'fa-plus' : 'fa-edit' ?>"></i>
                        <?= $action === 'add' ? 'Tambah Produk Baru' : 'Edit Produk' ?>
                    </div>
                    <a href="products.php" class="btn btn-sm btn-outline-orange">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="hidden" name="form_action" value="<?= $action === 'add' ? 'create' : 'update' ?>">
                        <input type="hidden" name="edit_id" value="<?= $editProduct['id'] ?? 0 ?>">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label-dark">Nama Produk *</label>
                                <input type="text" name="name" class="form-control form-control-dark"
                                       value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-dark">Stok *</label>
                                <input type="number" name="stock" class="form-control form-control-dark"
                                       value="<?= $editProduct['stock'] ?? 0 ?>" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-dark">Kategori *</label>
                                <select name="category_id" class="form-select form-select-dark" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-dark">Brand *</label>
                                <select name="brand_id" class="form-select form-select-dark" required>
                                    <option value="">-- Pilih Brand --</option>
                                    <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>" <?= ($editProduct['brand_id'] ?? '') == $brand['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($brand['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-dark">Harga *</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:rgba(249,115,22,0.1);border-color:#334155;color:#F97316">Rp</span>
                                    <input type="number" name="price" class="form-control form-control-dark"
                                           value="<?= $editProduct['price'] ?? '' ?>" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-dark">Harga Diskon <small class="text-muted">(opsional)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background:rgba(239,68,68,0.1);border-color:#334155;color:#EF4444">Rp</span>
                                    <input type="number" name="discount_price" class="form-control form-control-dark"
                                           value="<?= $editProduct['discount_price'] ?? '' ?>" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-dark">Berat (kg)</label>
                                <input type="number" name="weight" class="form-control form-control-dark"
                                       value="<?= $editProduct['weight'] ?? '' ?>" step="0.01">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-check form-switch ms-2">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured"
                                           <?= ($editProduct['is_featured'] ?? 0) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-light" for="isFeatured">Produk Unggulan</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label-dark">Deskripsi</label>
                                <textarea name="description" class="form-control form-control-dark" rows="3"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label-dark">Spesifikasi <small class="text-muted">(format: Nama: Nilai, satu per baris)</small></label>
                                <textarea name="specifications" class="form-control form-control-dark" rows="4" placeholder="Ukuran: Ring 17&#10;Material: Aluminium Alloy&#10;Berat: 1.8 kg"><?= htmlspecialchars($editProduct['specifications'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label-dark">Foto Produk <?= $action === 'add' ? '*' : '(kosongkan jika tidak diubah)' ?></label>
                                <?php if (!empty($editProduct['image'])): ?>
                                <div class="mb-2">
                                    <img src="<?= getProductImage($editProduct['image']) ?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #334155">
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control form-control-dark"
                                       accept="image/jpeg,image/png,image/webp" <?= $action === 'add' ? 'required' : '' ?>>
                                <small class="text-muted">Format: JPG, PNG, WEBP. Maks: 5MB</small>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-orange px-4">
                                <i class="fas fa-save me-2"></i><?= $action === 'add' ? 'Tambah Produk' : 'Simpan Perubahan' ?>
                            </button>
                            <a href="products.php" class="btn btn-outline-orange">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- PRODUCTS TABLE -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="admin-card-title"><i class="fas fa-box"></i>Daftar Produk (<?= count($products) ?>)</div>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control form-control-dark form-control-sm" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>" style="max-width:200px">
                        <button type="submit" class="btn btn-sm btn-outline-orange">Cari</button>
                    </form>
                </div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Brand</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Rating</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= getProductImage($p['image']) ?>" class="product-thumb" alt="">
                                            <div>
                                                <div style="font-weight:600;font-size:0.85rem"><?= htmlspecialchars($p['name']) ?></div>
                                                <?php if ($p['is_featured']): ?>
                                                <span class="badge" style="background:rgba(249,115,22,0.2);color:#F97316;font-size:0.6rem">UNGGULAN</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-size:0.8rem"><?= htmlspecialchars($p['category_name']) ?></td>
                                    <td style="font-size:0.8rem"><?= htmlspecialchars($p['brand_name']) ?></td>
                                    <td>
                                        <div style="color:#F97316;font-weight:700;font-size:0.85rem"><?= formatRupiah($p['discount_price'] ?? $p['price']) ?></div>
                                        <?php if ($p['discount_price']): ?>
                                        <div style="text-decoration:line-through;color:#475569;font-size:0.75rem"><?= formatRupiah($p['price']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="stock-indicator">
                                            <div class="stock-dot <?= $p['stock'] == 0 ? 'out-stock' : ($p['stock'] <= 5 ? 'low-stock' : 'in-stock') ?>"></div>
                                            <?= $p['stock'] ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="fas fa-star text-warning" style="font-size:0.75rem"></i>
                                            <span style="font-size:0.8rem"><?= number_format($p['rating'], 1) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm" style="background:rgba(6,182,212,0.15);color:#06B6D4;border:1px solid rgba(6,182,212,0.3);border-radius:6px;font-size:0.7rem">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="deleteProduct(<?= $p['id'] ?>, '<?= addslashes(htmlspecialchars($p['name'])) ?>')"
                                                    class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:#EF4444;border:1px solid rgba(239,68,68,0.3);border-radius:6px;font-size:0.7rem">
                                                <i class="fas fa-trash"></i>
                                            </button>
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
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display:none">
    <input type="hidden" name="form_action" value="delete">
    <input type="hidden" name="del_id" id="deleteId">
    <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function deleteProduct(id, name) {
    Swal.fire({
        icon: 'warning',
        title: 'Hapus Produk',
        html: `Hapus produk <strong style="color:#EF4444">${name}</strong>?`,
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#475569',
        background: '#1E293B',
        color: '#FFFFFF',
    }).then(result => {
        if (result.isConfirmed) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
</body>
</html>
