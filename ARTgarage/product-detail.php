<?php
require_once 'includes/functions.php';
startSession();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect(BASE_URL . '/products.php'); }

$product = getProductById($id);
if (!$product) { redirect(BASE_URL . '/products.php'); }

$reviews = getProductReviews($id);
$inWishlist = isInWishlist($id);
$price = $product['discount_price'] ?? $product['price'];
$hasDiscount = !empty($product['discount_price']);
$discount = $hasDiscount ? round((1 - $product['discount_price'] / $product['price']) * 100) : 0;

// Related products
$pdo = getDB();
$related = $pdo->prepare("
    SELECT p.*, b.name as brand_name FROM products p
    JOIN brands b ON p.brand_id = b.id
    WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
    ORDER BY RAND() LIMIT 4
");
$related->execute([$product['category_id'], $id]);
$relatedProducts = $related->fetchAll();

$pageTitle = htmlspecialchars($product['name']) . ' - ARTgarage';
include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>"><i class="fas fa-home"></i></a></li>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/products.php">Produk</a></li>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/products.php?category=<?= urlencode($product['category_slug'] ?? '') ?>"><?= htmlspecialchars($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Product Image -->
        <div class="col-lg-5">
            <div class="glass-card p-3 mb-3 text-center" style="position:sticky;top:90px">
                <img src="<?= getProductImage($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     class="img-fluid rounded-3"
                     style="max-height:400px;object-fit:contain;width:100%"
                     id="mainProductImg"
                     onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">

                <?php if ($hasDiscount): ?>
                <div class="position-absolute top-0 start-0 m-3">
                    <span class="badge bg-danger fs-6 px-3 py-2">-<?= $discount ?>%</span>
                </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button class="btn btn-icon-circle btn-wishlist <?= $inWishlist ? 'active' : '' ?>"
                            data-product-id="<?= $product['id'] ?>"
                            data-product-name="<?= htmlspecialchars($product['name']) ?>"
                            id="wishlistBtn" title="Tambah Wishlist">
                        <i class="<?= $inWishlist ? 'fas' : 'far' ?> fa-heart"></i>
                    </button>
                    <a href="https://wa.me/628120000000?text=Halo+ARTgarage%2C+saya+tertarik+dengan+produk+<?= urlencode($product['name']) ?>"
                       class="btn btn-icon-circle" target="_blank" title="Tanya WA">
                        <i class="fab fa-whatsapp text-success"></i>
                    </a>
                    <button class="btn btn-icon-circle" onclick="shareProduct()" title="Bagikan">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-7">
            <div class="mb-1">
                <span class="badge" style="background:rgba(249,115,22,0.15);color:#F97316;border:1px solid rgba(249,115,22,0.3);font-size:0.7rem">
                    <?= htmlspecialchars($product['brand_name']) ?>
                </span>
                <span class="badge ms-1" style="background:rgba(30,41,59,0.8);color:#94A3B8;border:1px solid #334155;font-size:0.7rem">
                    <?= htmlspecialchars($product['category_name']) ?>
                </span>
            </div>

            <h1 style="font-family:'Orbitron',sans-serif;font-size:clamp(1.2rem,3vw,1.8rem);font-weight:800;color:white;line-height:1.2;margin-bottom:0.75rem">
                <?= htmlspecialchars($product['name']) ?>
            </h1>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="d-flex align-items-center gap-1">
                    <?= renderStars($product['rating']) ?>
                    <span class="text-muted ms-1" style="font-size:0.8rem"><?= number_format($product['rating'], 1) ?> (<?= $product['reviews_count'] ?> ulasan)</span>
                </div>
                <div class="vr" style="border-color:#334155"></div>
                <span class="text-muted" style="font-size:0.8rem"><i class="fas fa-shopping-bag me-1 text-orange"></i><?= number_format($product['sold_count']) ?> terjual</span>
            </div>

            <!-- Price -->
            <div class="glass-card p-3 mb-3">
                <div style="font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:900;color:#F97316">
                    <?= formatRupiah($price) ?>
                </div>
                <?php if ($hasDiscount): ?>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="text-muted text-decoration-line-through"><?= formatRupiah($product['price']) ?></span>
                    <span class="badge bg-danger">Hemat <?= formatRupiah($product['price'] - $product['discount_price']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Stock -->
            <div class="d-flex align-items-center gap-2 mb-3">
                <?php if ($product['stock'] == 0): ?>
                <span class="badge bg-danger px-3 py-2"><i class="fas fa-times-circle me-1"></i>Stok Habis</span>
                <?php elseif ($product['stock'] <= 5): ?>
                <span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-exclamation-triangle me-1"></i>Sisa <?= $product['stock'] ?> item</span>
                <?php else: ?>
                <span class="badge bg-success px-3 py-2"><i class="fas fa-check-circle me-1"></i>Tersedia: <?= $product['stock'] ?> item</span>
                <?php endif; ?>
            </div>

            <!-- Quantity & Add to Cart -->
            <?php if ($product['stock'] > 0): ?>
            <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                <div>
                    <label class="form-label-dark">Jumlah:</label>
                    <div class="qty-control">
                        <button type="button" class="qty-btn minus" data-action="detail-minus">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="detailQty" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" style="width:50px">
                        <button type="button" class="qty-btn plus" data-action="detail-plus">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <button class="btn btn-hero btn-hero-primary rgb-btn px-4"
                        id="addToCartBtn"
                        data-product-id="<?= $product['id'] ?>"
                        data-product-name="<?= htmlspecialchars($product['name']) ?>"
                        <?php if (!isLoggedIn()): ?>data-require-login="true"<?php endif; ?>>
                    <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                </button>
                <?php if (isLoggedIn()): ?>
                <a href="cart.php" class="btn btn-hero btn-hero-outline px-4">
                    <i class="fas fa-bolt me-2"></i>Beli Sekarang
                </a>
                <?php else: ?>
                <a href="auth/login.php" class="btn btn-hero btn-hero-outline px-4">
                    <i class="fas fa-sign-in-alt me-2"></i>Login untuk Beli
                </a>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <button class="btn btn-hero btn-hero-outline px-5" disabled>
                <i class="fas fa-ban me-2"></i>Stok Habis
            </button>
            <?php endif; ?>

            <!-- Deskripsi -->
            <div class="mt-4">
                <ul class="nav nav-tabs" style="border-bottom-color:#334155" id="productTabs">
                    <li class="nav-item">
                        <button class="nav-link active tab-dark" data-bs-toggle="tab" data-bs-target="#desc">Deskripsi</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link tab-dark" data-bs-toggle="tab" data-bs-target="#spec">Spesifikasi</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link tab-dark" data-bs-toggle="tab" data-bs-target="#reviews-tab">
                            Ulasan <span class="badge bg-orange ms-1"><?= count($reviews) ?></span>
                        </button>
                    </li>
                </ul>
                <div class="tab-content pt-3">
                    <div class="tab-pane fade show active" id="desc">
                        <p style="color:#CBD5E1;line-height:1.7;font-size:0.9rem">
                            <?= nl2br(htmlspecialchars($product['description'] ?? 'Tidak ada deskripsi.')) ?>
                        </p>
                    </div>
                    <div class="tab-pane fade" id="spec">
                        <?php if (!empty($product['specifications'])): ?>
                        <div class="glass-card p-3">
                            <?php
                            $specs = explode("\n", $product['specifications']);
                            foreach ($specs as $spec) {
                                $spec = trim($spec);
                                if (empty($spec)) continue;
                                $parts = explode(':', $spec, 2);
                                ?>
                                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #334155;font-size:0.85rem">
                                    <span class="text-muted"><?= htmlspecialchars(trim($parts[0])) ?></span>
                                    <span class="fw-semibold text-end"><?= htmlspecialchars(trim($parts[1] ?? '')) ?></span>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">Belum ada spesifikasi.</p>
                        <?php endif; ?>
                    </div>
                    <div class="tab-pane fade" id="reviews-tab">
                        <?php if (empty($reviews)): ?>
                        <div class="text-center py-3">
                            <i class="fas fa-star fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
                        </div>
                        <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($reviews as $review): ?>
                            <div class="glass-card p-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img src="<?= getAvatarImage($review['avatar']) ?>" class="avatar-sm" alt="">
                                    <div>
                                        <div class="fw-semibold" style="font-size:0.85rem"><?= htmlspecialchars($review['user_name']) ?></div>
                                        <div style="font-size:0.7rem;color:#94A3B8"><?= timeAgo($review['created_at']) ?></div>
                                    </div>
                                    <div class="ms-auto"><?= renderStars($review['rating']) ?></div>
                                </div>
                                <p style="color:#CBD5E1;font-size:0.85rem;margin:0;font-style:italic">
                                    "<?= htmlspecialchars($review['comment']) ?>"
                                </p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Form Review -->
                        <?php if (isLoggedIn() && isCustomer()): ?>
                        <div class="glass-card p-3 mt-3">
                            <h6 style="font-family:'Orbitron',sans-serif;font-size:0.8rem;color:#F97316">Tulis Ulasan</h6>
                            <form id="reviewForm">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                                <div class="mb-2">
                                    <label class="form-label-dark">Rating:</label>
                                    <div class="star-rating">
                                        <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" class="d-none">
                                        <label for="star<?= $i ?>" class="star-label" style="cursor:pointer;font-size:1.5rem;color:#334155">★</label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <textarea name="comment" class="form-control form-control-dark" rows="3" placeholder="Ceritakan pengalaman Anda dengan produk ini..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-orange btn-sm">
                                    <i class="fas fa-paper-plane me-1"></i>Kirim Ulasan
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-5">
        <div class="section-header text-start mb-4">
            <div class="section-eyebrow justify-content-start">Produk Terkait</div>
            <h3 class="section-title" style="font-size:1.5rem">Anda Mungkin <span>Suka</span></h3>
        </div>
        <div class="row g-3">
            <?php foreach ($relatedProducts as $rp): ?>
            <div class="col-md-6 col-lg-3">
                <div class="product-card">
                    <div class="product-card-img" style="height:160px">
                        <img src="<?= getProductImage($rp['image']) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" loading="lazy" onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">
                    </div>
                    <div class="product-card-body">
                        <div class="product-brand-tag"><?= htmlspecialchars($rp['brand_name']) ?></div>
                        <div class="product-name" style="-webkit-line-clamp:1"><?= htmlspecialchars($rp['name']) ?></div>
                        <div class="product-price"><?= formatRupiah($rp['discount_price'] ?? $rp['price']) ?></div>
                    </div>
                    <div class="product-card-footer">
                        <a href="product-detail.php?id=<?= $rp['id'] ?>" class="btn-detail flex-fill text-center">
                            <i class="fas fa-eye me-1"></i>Lihat
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<style>
.tab-dark {
    background: transparent !important;
    border: none !important;
    border-bottom: 2px solid transparent !important;
    color: #94A3B8 !important;
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    font-size: 0.85rem;
}
.tab-dark.active {
    color: #F97316 !important;
    border-bottom-color: #F97316 !important;
}
.tab-dark:hover { color: #F97316 !important; }
.bg-orange { background: #F97316; }

.star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; }
.star-label { color: #334155; transition: color 0.2s; font-size: 1.5rem; }
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label { color: #F97316; }
</style>

<script>
// Quantity controls on detail page
document.querySelector('[data-action="detail-plus"]')?.addEventListener('click', () => {
    const input = document.getElementById('detailQty');
    const max = parseInt(input.max);
    if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
});
document.querySelector('[data-action="detail-minus"]')?.addEventListener('click', () => {
    const input = document.getElementById('detailQty');
    if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
});

// Add to cart with quantity
document.getElementById('addToCartBtn')?.addEventListener('click', function() {
    const qty = document.getElementById('detailQty')?.value || 1;
    this.dataset.qty = qty;
});

// Share product
function shareProduct() {
    if (navigator.share) {
        navigator.share({
            title: '<?= addslashes(htmlspecialchars($product['name'])) ?>',
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href);
        if (window.ArtAlert) ArtAlert.toast('success', 'Link disalin ke clipboard!');
    }
}

// Review form
document.getElementById('reviewForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const rating = formData.get('rating');
    if (!rating) {
        if (window.ArtAlert) ArtAlert.warning('Rating Kosong', 'Pilih rating bintang terlebih dahulu.');
        return;
    }
    try {
        const res = await fetch('<?= BASE_URL ?>/ajax/review.php', {
            method: 'POST',
            body: new URLSearchParams(formData)
        });
        const data = await res.json();
        if (data.success) {
            ArtAlert.success('Terima Kasih!', 'Ulasan Anda berhasil dikirim.');
            this.reset();
        } else {
            ArtAlert.error('Gagal', data.message || 'Gagal mengirim ulasan.');
        }
    } catch {
        ArtAlert.error('Error', 'Terjadi kesalahan.');
    }
});
</script>
