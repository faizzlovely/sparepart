<?php
require_once '../includes/functions.php';
startSession();
requireCustomer();

$pdo = getDB();
$userId = $_SESSION['user_id'];

$wishlists = $pdo->prepare("
    SELECT w.*, p.name, p.price, p.discount_price, p.image, p.stock, p.rating, p.reviews_count,
           b.name as brand_name
    FROM wishlists w
    JOIN products p ON w.product_id = p.id
    JOIN brands b ON p.brand_id = b.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
");
$wishlists->execute([$userId]);
$wishlists = $wishlists->fetchAll();
$pageTitle = 'Wishlist - ARTgarage';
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dashboard.css">
    <input type="hidden" id="base_url" value="<?= BASE_URL ?>">
    <input type="hidden" id="csrf_token" value="<?= generateCSRF() ?>">
</head>
<body class="bg-dark-custom">
<div class="dashboard-wrapper">
    <?php include '../includes/customer-sidebar.php'; ?>
    <div class="dashboard-main">
        <div class="dashboard-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-breadcrumb"><span class="current-page">Wishlist (<?= count($wishlists) ?>)</span></div>
            </div>
        </div>
        <div class="dashboard-content">
            <?php if (empty($wishlists)): ?>
            <div class="text-center py-5">
                <div style="font-size:5rem;opacity:0.2">❤️</div>
                <h4 class="mt-3" style="font-family:'Orbitron',sans-serif">Wishlist Kosong</h4>
                <p class="text-muted">Tambahkan produk favorit Anda ke wishlist</p>
                <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange mt-2">Jelajahi Produk</a>
            </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($wishlists as $w): ?>
                <?php $price = $w['discount_price'] ?? $w['price']; ?>
                <div class="col-md-6 col-xl-4" id="wishlist-<?= $w['product_id'] ?>">
                    <div class="product-card">
                        <div class="product-card-img" style="height:180px">
                            <img src="<?= getProductImage($w['image']) ?>" alt="<?= htmlspecialchars($w['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">
                        </div>
                        <div class="product-card-body">
                            <div class="product-brand-tag"><?= htmlspecialchars($w['brand_name']) ?></div>
                            <div class="product-name"><?= htmlspecialchars($w['name']) ?></div>
                            <div class="product-rating"><?= renderStars($w['rating']) ?> <span class="rating-count">(<?= $w['reviews_count'] ?>)</span></div>
                            <div class="product-price"><?= formatRupiah($price) ?></div>
                            <?php if ($w['discount_price']): ?>
                            <div class="product-price-original"><?= formatRupiah($w['price']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-footer">
                            <button class="btn-add-cart flex-fill"
                                    data-product-id="<?= $w['product_id'] ?>"
                                    data-product-name="<?= htmlspecialchars($w['name']) ?>"
                                    <?= $w['stock'] <= 0 ? 'disabled' : '' ?>>
                                <i class="fas fa-cart-plus me-1"></i>Beli
                            </button>
                            <a href="<?= BASE_URL ?>/product-detail.php?id=<?= $w['product_id'] ?>" class="btn-detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn-action btn-wishlist active"
                                    data-product-id="<?= $w['product_id'] ?>"
                                    data-product-name="<?= htmlspecialchars($w['name']) ?>"
                                    onclick="removeWishlist(<?= $w['product_id'] ?>, '<?= htmlspecialchars($w['product_id']) ?>')"
                                    title="Hapus dari wishlist">
                                <i class="fas fa-heart text-danger"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>/assets/js/sweetalert.js"></script>
<script src="<?= BASE_URL ?>/assets/js/rgb-button.js"></script>
<script src="<?= BASE_URL ?>/assets/js/cart.js"></script>
<script>
function removeWishlist(productId, cardId) {
    ArtAlert.confirm('Hapus Wishlist', 'Hapus produk ini dari wishlist?', 'Ya, Hapus', 'Batal').then(result => {
        if (result.isConfirmed) {
            const csrfToken = document.getElementById('csrf_token')?.value || '';
            fetch('<?= BASE_URL ?>/ajax/wishlist.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=remove&product_id=${productId}&csrf_token=${encodeURIComponent(csrfToken)}`
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    const card = document.getElementById(`wishlist-${productId}`);
                    if (card) {
                        card.style.transition = 'all 0.3s';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.8)';
                        setTimeout(() => card.remove(), 300);
                    }
                    ArtAlert.toast('success', 'Dihapus dari wishlist');
                }
            });
        }
    });
}
</script>
</body>
</html>
