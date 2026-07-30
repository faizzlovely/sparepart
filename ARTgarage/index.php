<?php
require_once 'includes/functions.php';
startSession();
$pageTitle = 'ARTgarage - Performance Racing Parts | Velg & Knalpot Racing Premium';

$featuredProducts = getFeaturedProducts(8);
$pdo = getDB();

// Get categories with product count
$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
    GROUP BY c.id
")->fetchAll();

// Get brands
$brands = $pdo->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name")->fetchAll();

// Get testimonials (approved reviews with user info)
$testimonials = $pdo->query("
    SELECT r.*, u.name as user_name, u.avatar, p.name as product_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    WHERE r.is_approved = 1
    ORDER BY r.created_at DESC
    LIMIT 6
")->fetchAll();

include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero-section">
    <div class="hero-grid-bg"></div>
    <div class="wheel-bg-decor large"></div>
    <div class="wheel-bg-decor medium"></div>

    <div class="container position-relative">
        <div class="row align-items-center min-vh-100 py-5">
            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="hero-eyebrow">
                    <i class="fas fa-flag-checkered me-1"></i>
                    #1 Sparepart Racing Premium
                </div>

                <h1 class="hero-title hero-title-anim">
                    <span class="art-text">ART</span><span class="garage-text">garage</span>
                </h1>
                <div class="hero-subtitle hero-sub-anim">
                    Performance Racing Parts
                </div>
                <p class="hero-desc hero-sub-anim delay-1">
                    Temukan Velg Racing dan Knalpot Racing berkualitas premium dengan harga terbaik untuk kendaraan Anda. Produk original bergaransi untuk pecinta modifikasi sejati.
                </p>

                <div class="hero-cta-anim d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-hero btn-hero-primary rgb-btn">
                        <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                    </a>
                    <a href="products.php" class="btn btn-hero btn-hero-outline">
                        <i class="fas fa-th-large me-2"></i>Lihat Produk
                    </a>
                </div>

                <div class="hero-stats mt-5">
                    <div class="hero-stat-item">
                        <div class="hero-stat-number" data-counter="500" data-suffix="+">0+</div>
                        <div class="hero-stat-label">Produk</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number" data-counter="2000" data-suffix="+">0+</div>
                        <div class="hero-stat-label">Pelanggan</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number" data-counter="50" data-suffix="+">0+</div>
                        <div class="hero-stat-label">Brand</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number" data-counter="99" data-suffix="%">0%</div>
                        <div class="hero-stat-label">Kepuasan</div>
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center">
                <div class="hero-visual">
                    <div class="hero-glow-ring"></div>
                    <div class="hero-wheel-anim">
                        <!-- SVG Velg Animated -->
                        <svg viewBox="0 0 300 300" width="100%" height="100%">
                            <defs>
                                <filter id="glow">
                                    <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                                    <feMerge>
                                        <feMergeNode in="coloredBlur"/>
                                        <feMergeNode in="SourceGraphic"/>
                                    </feMerge>
                                </filter>
                                <radialGradient id="wheelGrad" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#F97316" stop-opacity="0.6"/>
                                    <stop offset="100%" stop-color="#EF4444" stop-opacity="0"/>
                                </radialGradient>
                            </defs>

                            <!-- Outer glow -->
                            <circle cx="150" cy="150" r="145" fill="url(#wheelGrad)" opacity="0.3"/>

                            <!-- Tire -->
                            <circle cx="150" cy="150" r="140" fill="none" stroke="#1E293B" stroke-width="22"/>
                            <circle cx="150" cy="150" r="140" fill="none" stroke="#F97316" stroke-width="2" filter="url(#glow)"/>
                            <circle cx="150" cy="150" r="129" fill="none" stroke="#334155" stroke-width="2"/>

                            <!-- Rim -->
                            <circle cx="150" cy="150" r="118" fill="#1E293B"/>
                            <circle cx="150" cy="150" r="118" fill="none" stroke="#F97316" stroke-width="1.5" filter="url(#glow)"/>

                            <!-- Spokes (7 spokes) -->
                            <?php for($i = 0; $i < 7; $i++): ?>
                            <?php $angle = $i * (360/7); ?>
                            <g transform="rotate(<?= $angle ?>, 150, 150)">
                                <path d="M150,150 L155,35 L145,35 Z" fill="#F97316" opacity="0.9" filter="url(#glow)"/>
                                <path d="M150,150 L158,45 L142,45 Z" fill="#EF4444" opacity="0.5"/>
                            </g>
                            <?php endfor; ?>

                            <!-- Inner rim rings -->
                            <circle cx="150" cy="150" r="90" fill="none" stroke="#334155" stroke-width="2"/>
                            <circle cx="150" cy="150" r="70" fill="none" stroke="#F97316" stroke-width="1" filter="url(#glow)"/>
                            <circle cx="150" cy="150" r="55" fill="#F97316" opacity="0.1"/>

                            <!-- Center hub -->
                            <circle cx="150" cy="150" r="30" fill="linear-gradient(135deg, #F97316, #EF4444)"/>
                            <circle cx="150" cy="150" r="30" fill="#1E293B" stroke="#F97316" stroke-width="2" filter="url(#glow)"/>
                            <circle cx="150" cy="150" r="18" fill="#F97316" opacity="0.3"/>
                            <circle cx="150" cy="150" r="10" fill="#F97316" filter="url(#glow)"/>

                            <!-- Hub bolts -->
                            <?php for($i = 0; $i < 5; $i++): ?>
                            <?php $angle = $i * 72; $bx = 150 + 20 * cos(deg2rad($angle)); $by = 150 + 20 * sin(deg2rad($angle)); ?>
                            <circle cx="<?= $bx ?>" cy="<?= $by ?>" r="3" fill="#F97316" filter="url(#glow)"/>
                            <?php endfor; ?>

                            <!-- Rotation animation -->
                            <animateTransform
                                attributeName="transform"
                                type="rotate"
                                from="0 150 150"
                                to="360 150 150"
                                dur="8s"
                                repeatCount="indefinite"/>
                        </svg>
                    </div>

                    <!-- Floating badges -->
                    <div class="position-absolute" style="top: 10%; right: -20px;">
                        <div class="glass-card px-3 py-2 text-center float-anim" style="min-width:120px">
                            <div style="font-size:1.5rem">🏆</div>
                            <div class="text-orange" style="font-size:0.7rem;font-weight:700;font-family:'Orbitron',sans-serif">ORIGINAL</div>
                            <div style="font-size:0.6rem;color:#94A3B8">Bergaransi Resmi</div>
                        </div>
                    </div>
                    <div class="position-absolute" style="bottom: 15%; left: -30px;">
                        <div class="glass-card px-3 py-2 text-center float-anim float-anim-delay-2" style="min-width:110px">
                            <div style="font-size:1.5rem">⚡</div>
                            <div class="text-orange" style="font-size:0.7rem;font-weight:700;font-family:'Orbitron',sans-serif">RACING</div>
                            <div style="font-size:0.6rem;color:#94A3B8">Performance Grade</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <span>Scroll</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- ============================================================
     PROMO BANNER TICKER
     ============================================================ -->
<div class="promo-banner py-0">
    <div class="promo-ticker">
        <div class="promo-item"><span class="badge">HOT</span>🔥 Diskon Velg Racing Hingga 30%</div>
        <div class="promo-item">⚡ Separator</div>
        <div class="promo-item"><span class="badge">SALE</span>🏁 Knalpot R9 Misano Full System - Original Bergaransi</div>
        <div class="promo-item">⚡ Separator</div>
        <div class="promo-item"><span class="badge">FREE</span>🚚 Gratis Ongkir Jabodetabek Min. Rp 500.000</div>
        <div class="promo-item">⚡ Separator</div>
        <div class="promo-item"><span class="badge">NEW</span>✨ Akrapovic GP Series - Stok Terbatas!</div>
        <div class="promo-item">⚡ Separator</div>
        <div class="promo-item"><span class="badge">HOT</span>💎 Velg V Rossi Ring 17 Carbon Look - Premium Edition</div>
        <div class="promo-item">⚡ Separator</div>
    </div>
</div>

<!-- ============================================================
     KATEGORI SECTION
     ============================================================ -->
<section class="py-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-eyebrow">Kategori Produk</div>
            <h2 class="section-title">Temukan Kategori <span>Favorit Anda</span></h2>
            <p class="section-desc">Kami menyediakan berbagai produk racing premium untuk memenuhi kebutuhan modifikasi kendaraan Anda</p>
        </div>

        <div class="row g-4 stagger-children">
            <?php foreach ($categories as $cat): ?>
            <div class="col-lg-4 col-md-6">
                <a href="products.php?category=<?= urlencode($cat['slug']) ?>" class="category-card text-decoration-none" data-aos="fade-up">
                    <div class="category-icon">
                        <?php if ($cat['slug'] === 'velg-racing'): ?>
                        <i class="fas fa-circle-notch"></i>
                        <?php elseif ($cat['slug'] === 'knalpot-racing'): ?>
                        <i class="fas fa-fire"></i>
                        <?php else: ?>
                        <i class="fas fa-tools"></i>
                        <?php endif; ?>
                    </div>
                    <div class="category-name"><?= htmlspecialchars($cat['name']) ?></div>
                    <div class="category-count"><?= $cat['product_count'] ?> Produk Tersedia</div>
                    <p class="text-muted mt-2 mb-0" style="font-size:0.8rem"><?= htmlspecialchars($cat['description'] ?? '') ?></p>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     PRODUK UNGGULAN
     ============================================================ -->
<section class="py-section" style="background: linear-gradient(135deg, rgba(30,41,59,0.5), transparent)">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-eyebrow">Produk Unggulan</div>
            <h2 class="section-title">Pilihan <span>Terlaris</span></h2>
            <p class="section-desc">Produk racing paling populer pilihan ribuan pelanggan setia ARTgarage</p>
        </div>

        <!-- Filter Tabs -->
        <div class="d-flex gap-2 justify-content-center flex-wrap mb-4" data-aos="fade-up">
            <button class="btn btn-sm btn-orange filter-btn active" data-filter="all">Semua</button>
            <?php foreach ($categories as $cat): ?>
            <button class="btn btn-sm btn-outline-orange filter-btn" data-filter="<?= $cat['slug'] ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="productsGrid">
            <?php foreach ($featuredProducts as $i => $product): ?>
            <?php
                $price = $product['discount_price'] ?? $product['price'];
                $hasDiscount = !empty($product['discount_price']);
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6 product-item" data-category="<?= htmlspecialchars($product['category_name'] ?? '') ?>" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="<?= getProductImage($product['image']) ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             loading="lazy"
                             onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">

                        <?php if ($hasDiscount): ?>
                        <span class="product-badge badge-sale">SALE</span>
                        <?php elseif ($product['is_featured']): ?>
                        <span class="product-badge badge-hot">HOT</span>
                        <?php endif; ?>

                        <?php if ($product['stock'] <= 5 && $product['stock'] > 0): ?>
                        <span class="product-badge badge-hot" style="top:auto;bottom:0.75rem;left:0.75rem">Stok Menipis</span>
                        <?php endif; ?>

                        <!-- Overlay Actions -->
                        <div class="product-actions-overlay">
                            <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn-action" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn-wishlist btn-action <?= isInWishlist($product['id']) ? 'active' : '' ?>"
                                    data-product-id="<?= $product['id'] ?>"
                                    data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                    title="Wishlist">
                                <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart"></i>
                            </button>
                        </div>
                    </div>

                    <div class="product-card-body">
                        <div class="product-brand-tag"><?= htmlspecialchars($product['brand_name']) ?></div>
                        <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="product-rating">
                            <?= renderStars($product['rating']) ?>
                            <span class="rating-count">(<?= $product['reviews_count'] ?>)</span>
                            <span class="ms-auto text-muted" style="font-size:0.7rem"><?= $product['sold_count'] ?> terjual</span>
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
                                <i class="fas fa-exclamation-triangle me-1"></i>Stok tersisa <?= $product['stock'] ?>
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
                            <i class="fas fa-cart-plus me-1"></i>Beli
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

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="products.php" class="btn btn-outline-orange btn-lg px-5 rgb-btn">
                <i class="fas fa-th me-2"></i>Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     STATS SECTION
     ============================================================ -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-card">
                    <div class="stat-number" data-counter="500" data-suffix="+">0+</div>
                    <div class="stat-label"><i class="fas fa-box me-2 text-orange"></i>Produk Racing</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number" data-counter="2500" data-suffix="+">0+</div>
                    <div class="stat-label"><i class="fas fa-users me-2 text-orange"></i>Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-number" data-counter="50" data-suffix="+">0+</div>
                    <div class="stat-label"><i class="fas fa-medal me-2 text-orange"></i>Brand Premium</div>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-number" data-counter="5" data-suffix=" Tahun">0</div>
                    <div class="stat-label"><i class="fas fa-calendar me-2 text-orange"></i>Pengalaman</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     BRAND SECTION
     ============================================================ -->
<section class="py-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-eyebrow">Brand Partner</div>
            <h2 class="section-title">Brand <span>Premium</span> Kami</h2>
        </div>
        <div class="row g-3 stagger-children">
            <?php foreach ($brands as $brand): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="products.php?brand=<?= urlencode($brand['slug']) ?>" class="brand-logo-card d-block text-decoration-none" data-aos="zoom-in">
                    <i class="fas fa-star text-orange mb-2 d-block"></i>
                    <?= htmlspecialchars($brand['name']) ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     WHY CHOOSE US
     ============================================================ -->
<section class="py-section" style="background: rgba(30,41,59,0.3)">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-eyebrow">Keunggulan</div>
            <h2 class="section-title">Mengapa Pilih <span>ARTgarage</span>?</h2>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['icon'=>'fa-shield-alt','color'=>'text-orange','title'=>'Produk Original','desc'=>'100% produk original bergaransi resmi dari brand terpercaya.'],
                ['icon'=>'fa-shipping-fast','color'=>'text-info','title'=>'Pengiriman Cepat','desc'=>'Gratis ongkir Jabodetabek. Pengiriman ke seluruh Indonesia.'],
                ['icon'=>'fa-headset','color'=>'text-success','title'=>'CS 24/7','desc'=>'Tim kami siap membantu Anda 24 jam sehari, 7 hari seminggu.'],
                ['icon'=>'fa-undo','color'=>'text-warning','title'=>'Garansi Return','desc'=>'Tidak puas? Kami siap terima pengembalian barang dalam 7 hari.'],
                ['icon'=>'fa-percent','color'=>'text-danger','title'=>'Harga Terbaik','desc'=>'Harga kompetitif dengan kualitas premium yang tidak perlu diragukan.'],
                ['icon'=>'fa-certificate','color'=>'text-purple','title'=>'Komunitas Racing','desc'=>'Bergabung dengan ribuan anggota komunitas racing kami.'],
            ];
            foreach ($features as $i => $feat):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="glass-card p-4 h-100 card-lift">
                    <div class="mb-3">
                        <i class="fas <?= $feat['icon'] ?> fa-2x <?= $feat['color'] ?>"></i>
                    </div>
                    <h5 class="mb-2" style="font-family:'Orbitron',sans-serif;font-size:0.9rem"><?= $feat['title'] ?></h5>
                    <p class="text-muted mb-0" style="font-size:0.85rem"><?= $feat['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     TESTIMONI
     ============================================================ -->
<?php if (!empty($testimonials)): ?>
<section class="py-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-eyebrow">Testimoni</div>
            <h2 class="section-title">Kata <span>Pelanggan</span> Kami</h2>
            <p class="section-desc">Ribuan pelanggan telah mempercayai ARTgarage sebagai pilihan utama kebutuhan racing mereka</p>
        </div>

        <div class="row g-4">
            <?php foreach ($testimonials as $i => $t): ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="testimonial-card h-100">
                    <div class="d-flex align-items-center gap-3 mb-1rem">
                        <img src="<?= getAvatarImage($t['avatar']) ?>"
                             alt="<?= htmlspecialchars($t['user_name']) ?>"
                             class="testimonial-avatar"
                             onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'">
                        <div>
                            <div class="testimonial-name"><?= htmlspecialchars($t['user_name']) ?></div>
                            <div class="testimonial-role">
                                <?= renderStars($t['rating']) ?>
                            </div>
                        </div>
                    </div>
                    <p class="testimonial-text mt-3">"<?= htmlspecialchars($t['comment']) ?>"</p>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-box me-1 text-orange"></i><?= htmlspecialchars($t['product_name']) ?>
                    </small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     CTA SECTION
     ============================================================ -->
<section class="py-section">
    <div class="container">
        <div class="glass-card p-5 text-center position-relative overflow-hidden" data-aos="zoom-in" style="border-color:rgba(249,115,22,0.4)">
            <div style="position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(249,115,22,0.08),transparent 70%);pointer-events:none"></div>
            <div class="section-eyebrow justify-content-center mb-3">
                <i class="fas fa-fire me-1"></i>Bergabung Sekarang
            </div>
            <h2 class="section-title mb-3">Siap Upgrade Kendaraan Anda?</h2>
            <p class="text-muted mb-4 mx-auto" style="max-width:500px">Daftar sekarang dan dapatkan akses ke ribuan produk racing premium dengan harga eksklusif member.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <?php if (!isLoggedIn()): ?>
                <a href="auth/register.php" class="btn btn-hero btn-hero-primary rgb-btn px-5">
                    <i class="fas fa-user-plus me-2"></i>Daftar Gratis
                </a>
                <a href="products.php" class="btn btn-hero btn-hero-outline px-5">
                    <i class="fas fa-th-large me-2"></i>Lihat Produk
                </a>
                <?php else: ?>
                <a href="products.php" class="btn btn-hero btn-hero-primary rgb-btn px-5">
                    <i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Product Filter
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active', 'btn-orange'));
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.add('btn-outline-orange'));
        btn.classList.add('active', 'btn-orange');
        btn.classList.remove('btn-outline-orange');

        const filter = btn.dataset.filter;
        document.querySelectorAll('.product-item').forEach(item => {
            if (filter === 'all' || item.dataset.category.toLowerCase().includes(filter.replace(/-/g, ' '))) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>
