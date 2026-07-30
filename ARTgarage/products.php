<?php
require_once 'includes/functions.php';
startSession();
$pageTitle = 'Produk Racing - ARTgarage';

$pdo = getDB();

// Filters
$categorySlug = sanitize($_GET['category'] ?? '');
$brandSlug    = sanitize($_GET['brand'] ?? '');
$search       = sanitize($_GET['q'] ?? '');
$sort         = sanitize($_GET['sort'] ?? 'newest');
$minPrice     = (int)($_GET['min_price'] ?? 0);
$maxPrice     = (int)($_GET['max_price'] ?? 99999999);
$featured     = isset($_GET['featured']) ? 1 : null;
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 12;
$offset       = ($page - 1) * $perPage;

// Build query
$where = ["p.is_active = 1"];
$params = [];

if ($categorySlug) {
    $where[] = "c.slug = ?";
    $params[] = $categorySlug;
}
if ($brandSlug) {
    $where[] = "b.slug = ?";
    $params[] = $brandSlug;
}
if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ? OR b.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($minPrice > 0) {
    $where[] = "COALESCE(p.discount_price, p.price) >= ?";
    $params[] = $minPrice;
}
if ($maxPrice < 99999999) {
    $where[] = "COALESCE(p.discount_price, p.price) <= ?";
    $params[] = $maxPrice;
}
if ($featured !== null) {
    $where[] = "p.is_featured = ?";
    $params[] = $featured;
}

$whereSQL = implode(' AND ', $where);

$sortOptions = [
    'newest'     => 'p.created_at DESC',
    'oldest'     => 'p.created_at ASC',
    'price_asc'  => 'COALESCE(p.discount_price, p.price) ASC',
    'price_desc' => 'COALESCE(p.discount_price, p.price) DESC',
    'rating'     => 'p.rating DESC',
    'popular'    => 'p.sold_count DESC',
];
$orderBy = $sortOptions[$sort] ?? 'p.created_at DESC';

// Count
$countStmt = $pdo->prepare("
    SELECT COUNT(*) FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN brands b ON p.brand_id = b.id
    WHERE $whereSQL
");
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

// Products
$productsStmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug,
           b.name as brand_name, b.slug as brand_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN brands b ON p.brand_id = b.id
    WHERE $whereSQL
    ORDER BY $orderBy
    LIMIT $perPage OFFSET $offset
");
$productsStmt->execute($params);
$products = $productsStmt->fetchAll();

// Sidebar data
$categories = $pdo->query("SELECT c.*, COUNT(p.id) as cnt FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.is_active=1 GROUP BY c.id")->fetchAll();
$brands = $pdo->query("SELECT b.*, COUNT(p.id) as cnt FROM brands b LEFT JOIN products p ON b.id = p.brand_id AND p.is_active=1 GROUP BY b.id ORDER BY b.name")->fetchAll();

include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>"><i class="fas fa-home"></i></a></li>
                <li class="breadcrumb-item active">Produk</li>
                <?php if ($categorySlug): ?>
                <li class="breadcrumb-item active"><?= htmlspecialchars($categorySlug) ?></li>
                <?php endif; ?>
            </ol>
        </nav>
        <h1 class="page-title">
            <?php if ($search): ?>
            Hasil Pencarian: "<span class="text-orange"><?= htmlspecialchars($search) ?></span>"
            <?php elseif ($categorySlug): ?>
            <span class="text-orange"><?= ucwords(str_replace('-', ' ', $categorySlug)) ?></span>
            <?php else: ?>
            Semua <span class="text-orange">Produk Racing</span>
            <?php endif; ?>
        </h1>
        <p class="text-muted mt-1"><i class="fas fa-box me-2 text-orange"></i><?= number_format($totalProducts) ?> produk ditemukan</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Sidebar Filter -->
        <div class="col-lg-3">
            <div class="glass-card p-3 mb-3" style="position:sticky;top:90px">
                <h6 class="text-orange fw-bold mb-3" style="font-family:'Orbitron',sans-serif;font-size:0.8rem;letter-spacing:2px">
                    <i class="fas fa-filter me-2"></i>FILTER PRODUK
                </h6>

                <form id="filterForm" method="GET" action="">
                    <?php if ($search): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
                    <?php endif; ?>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <div class="fw-semibold text-light mb-2" style="font-size:0.8rem">Kategori</div>
                        <div class="d-flex flex-column gap-1">
                            <a href="products.php<?= $search ? '?q='.urlencode($search) : '' ?>"
                               class="filter-link <?= !$categorySlug ? 'active' : '' ?>">
                                <i class="fas fa-circle-dot me-2 text-orange" style="font-size:0.5rem"></i>Semua Kategori
                                <span class="ms-auto text-muted"><?= array_sum(array_column($categories, 'cnt')) ?></span>
                            </a>
                            <?php foreach ($categories as $cat): ?>
                            <a href="products.php?category=<?= urlencode($cat['slug']) ?><?= $search ? '&q='.urlencode($search) : '' ?>"
                               class="filter-link <?= $categorySlug === $cat['slug'] ? 'active' : '' ?>">
                                <i class="fas fa-circle-dot me-2 text-orange" style="font-size:0.5rem"></i>
                                <?= htmlspecialchars($cat['name']) ?>
                                <span class="ms-auto text-muted"><?= $cat['cnt'] ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Brand -->
                    <div class="mb-3">
                        <div class="fw-semibold text-light mb-2" style="font-size:0.8rem">Brand</div>
                        <div class="d-flex flex-column gap-1" style="max-height:180px;overflow-y:auto">
                            <?php foreach ($brands as $brand): ?>
                            <?php if ($brand['cnt'] > 0): ?>
                            <a href="products.php?brand=<?= urlencode($brand['slug']) ?><?= $categorySlug ? '&category='.urlencode($categorySlug) : '' ?>"
                               class="filter-link <?= $brandSlug === $brand['slug'] ? 'active' : '' ?>">
                                <i class="fas fa-tag me-2 text-orange" style="font-size:0.6rem"></i>
                                <?= htmlspecialchars($brand['name']) ?>
                                <span class="ms-auto text-muted"><?= $brand['cnt'] ?></span>
                            </a>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <div class="fw-semibold text-light mb-2" style="font-size:0.8rem">Rentang Harga</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-dark form-control-sm"
                                       placeholder="Min" value="<?= $minPrice ?: '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-dark form-control-sm"
                                       placeholder="Max" value="<?= ($maxPrice < 99999999) ? $maxPrice : '' ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-orange btn-sm w-100 mt-2">
                            <i class="fas fa-search me-1"></i>Terapkan
                        </button>
                    </div>

                    <!-- Sort -->
                    <div class="mb-3">
                        <div class="fw-semibold text-light mb-2" style="font-size:0.8rem">Urutkan</div>
                        <select name="sort" class="form-select form-select-dark form-select-sm" onchange="this.form.submit()">
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Terpopuler</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                            <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Rating Terbaik</option>
                        </select>
                    </div>

                    <?php if ($categorySlug): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($categorySlug) ?>">
                    <?php endif; ?>
                    <?php if ($brandSlug): ?>
                    <input type="hidden" name="brand" value="<?= htmlspecialchars($brandSlug) ?>">
                    <?php endif; ?>

                    <?php if ($categorySlug || $brandSlug || $minPrice || $maxPrice < 99999999): ?>
                    <a href="products.php" class="btn btn-sm w-100" style="border:1px solid #EF4444;color:#EF4444;border-radius:8px">
                        <i class="fas fa-times me-1"></i>Reset Filter
                    </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <!-- Toolbar -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div style="font-size:0.85rem;color:#94A3B8">
                    Menampilkan <strong class="text-white"><?= count($products) ?></strong> dari <strong class="text-white"><?= $totalProducts ?></strong> produk
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-icon-circle view-toggle active" data-view="grid" title="Grid View">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="btn btn-icon-circle view-toggle" data-view="list" title="List View">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>

            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <div style="font-size:5rem;opacity:0.3">🔍</div>
                <h4 class="mt-3" style="font-family:'Orbitron',sans-serif">Produk Tidak Ditemukan</h4>
                <p class="text-muted">Coba ubah filter atau kata kunci pencarian Anda</p>
                <a href="products.php" class="btn btn-orange mt-2">Lihat Semua Produk</a>
            </div>
            <?php else: ?>

            <!-- Skeleton loading hint (shown briefly before products) -->
            <div class="row g-3" id="productsContainer">
                <?php foreach ($products as $i => $product): ?>
                <?php
                    $price = $product['discount_price'] ?? $product['price'];
                    $hasDiscount = !empty($product['discount_price']);
                    $discount = $hasDiscount ? round((1 - $product['discount_price'] / $product['price']) * 100) : 0;
                ?>
                <div class="col-md-6 col-xl-4 product-col" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                    <div class="product-card h-100">
                        <div class="product-card-img">
                            <img src="<?= getProductImage($product['image']) ?>"
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 loading="lazy"
                                 onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">

                            <?php if ($hasDiscount): ?>
                            <span class="product-badge badge-sale">-<?= $discount ?>%</span>
                            <?php elseif ($product['is_featured']): ?>
                            <span class="product-badge badge-hot"><i class="fas fa-fire me-1"></i>HOT</span>
                            <?php endif; ?>

                            <div class="product-actions-overlay">
                                <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn-action" title="Detail"><i class="fas fa-eye"></i></a>
                                <button class="btn-wishlist btn-action <?= isInWishlist($product['id']) ? 'active' : '' ?>"
                                        data-product-id="<?= $product['id'] ?>"
                                        data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                        title="Wishlist">
                                    <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-card-body">
                            <div class="product-brand-tag"><?= htmlspecialchars($product['brand_name']) ?> &bull; <?= htmlspecialchars($product['category_name']) ?></div>
                            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                            <div class="product-rating">
                                <?= renderStars($product['rating']) ?>
                                <span class="rating-count">(<?= $product['reviews_count'] ?>)</span>
                            </div>
                            <div class="product-price-wrap">
                                <div class="product-price"><?= formatRupiah($price) ?></div>
                                <?php if ($hasDiscount): ?>
                                <div class="product-price-original"><?= formatRupiah($product['price']) ?></div>
                                <?php endif; ?>
                                <div class="product-stock <?= $product['stock'] <= 5 ? 'low-stock' : '' ?>">
                                    <?php if ($product['stock'] == 0): ?>
                                    <i class="fas fa-times-circle me-1"></i>Stok Habis
                                    <?php elseif ($product['stock'] <= 5): ?>
                                    <i class="fas fa-exclamation-triangle me-1"></i>Sisa <?= $product['stock'] ?>
                                    <?php else: ?>
                                    <i class="fas fa-check-circle me-1 text-success"></i>Stok: <?= $product['stock'] ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="product-card-footer">
                            <?php if ($product['stock'] > 0): ?>
                            <button class="btn-add-cart"
                                    data-product-id="<?= $product['id'] ?>"
                                    data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                    <?php if (!isLoggedIn()): ?>data-require-login="true"<?php endif; ?>>
                                <i class="fas fa-cart-plus me-1"></i>Tambah
                            </button>
                            <?php else: ?>
                            <button class="btn-add-cart" disabled style="background:rgba(100,116,139,0.3);cursor:not-allowed">
                                <i class="fas fa-ban me-1"></i>Habis
                            </button>
                            <?php endif; ?>
                            <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn-detail">
                                <i class="fas fa-info"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-4 d-flex justify-content-center" aria-label="Pagination">
                <ul class="pagination" style="gap:0.25rem">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link page-link-dark" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link page-link-dark" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link page-link-dark" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<style>
.filter-link {
    display: flex; align-items: center;
    padding: 0.4rem 0.6rem;
    color: #94A3B8;
    text-decoration: none;
    font-size: 0.8rem;
    border-radius: 6px;
    transition: all 0.2s;
}
.filter-link:hover, .filter-link.active { color: #F97316; background: rgba(249,115,22,0.08); }
.form-control-dark, .form-select-dark {
    background: rgba(255,255,255,0.05) !important;
    border: 1px solid #334155 !important;
    color: white !important;
    border-radius: 8px;
}
.page-link-dark {
    background: #1E293B;
    border-color: #334155;
    color: #94A3B8;
    border-radius: 8px !important;
    padding: 0.5rem 0.85rem;
    font-size: 0.85rem;
}
.page-item.active .page-link-dark { background: #F97316; border-color: #F97316; color: white; }
.page-link-dark:hover { background: rgba(249,115,22,0.15); color: #F97316; }
</style>

<script>
// View toggle (grid/list)
document.querySelectorAll('.view-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.view-toggle').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const container = document.getElementById('productsContainer');
        if (btn.dataset.view === 'list') {
            container.className = 'row g-3 list-view';
            document.querySelectorAll('.product-col').forEach(col => {
                col.className = 'col-12 product-col';
            });
        } else {
            document.querySelectorAll('.product-col').forEach(col => {
                col.className = 'col-md-6 col-xl-4 product-col';
            });
        }
    });
});
</script>
