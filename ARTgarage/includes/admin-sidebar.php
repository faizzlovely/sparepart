<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar" id="adminSidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="<?= BASE_URL ?>/admin/" class="d-flex align-items-center text-decoration-none gap-2">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#F97316,#EF4444);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-racing-helmet text-white" style="font-size:0.8rem">🏎</i>
            </div>
            <div class="brand-text">
                <span style="color:#F97316">ART</span><span style="color:white">garage</span>
                <div style="font-size:0.55rem;color:#475569;letter-spacing:2px;font-family:'Montserrat',sans-serif">ADMIN PANEL</div>
            </div>
        </a>
    </div>

    <!-- User -->
    <div class="sidebar-user">
        <img src="<?= getAvatarImage($_SESSION['avatar'] ?? '') ?>" alt="" class="sidebar-avatar">
        <div class="flex-grow-1" style="min-width:0">
            <div class="sidebar-user-name"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section-title">MENU UTAMA</div>

        <a href="<?= BASE_URL ?>/admin/" class="sidebar-link <?= $currentPage === 'index.php' && $currentDir === 'admin' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-section-title mt-2">MANAJEMEN</div>

        <a href="<?= BASE_URL ?>/admin/products.php" class="sidebar-link <?= $currentPage === 'products.php' ? 'active' : '' ?>">
            <i class="fas fa-box"></i>
            <span>Produk</span>
        </a>

        <a href="<?= BASE_URL ?>/admin/categories.php" class="sidebar-link <?= $currentPage === 'categories.php' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i>
            <span>Kategori</span>
        </a>

        <a href="<?= BASE_URL ?>/admin/brands.php" class="sidebar-link <?= $currentPage === 'brands.php' ? 'active' : '' ?>">
            <i class="fas fa-medal"></i>
            <span>Brand</span>
        </a>

        <div class="nav-section-title mt-2">TRANSAKSI</div>

        <a href="<?= BASE_URL ?>/admin/orders.php" class="sidebar-link <?= $currentPage === 'orders.php' ? 'active' : '' ?>">
            <i class="fas fa-receipt"></i>
            <span>Pesanan</span>
            <?php
            $pdo = getDB();
            $pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
            if ($pending > 0): ?>
            <span class="sidebar-badge"><?= $pending ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= BASE_URL ?>/admin/customers.php" class="sidebar-link <?= $currentPage === 'customers.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i>
            <span>Customer</span>
        </a>

        <div class="nav-section-title mt-2">LAINNYA</div>

        <a href="<?= BASE_URL ?>/admin/reviews.php" class="sidebar-link <?= $currentPage === 'reviews.php' ? 'active' : '' ?>">
            <i class="fas fa-star"></i>
            <span>Review</span>
        </a>

        <a href="<?= BASE_URL ?>/admin/reports.php" class="sidebar-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-bar"></i>
            <span>Laporan</span>
        </a>

        <a href="<?= BASE_URL ?>" class="sidebar-link" target="_blank">
            <i class="fas fa-external-link-alt"></i>
            <span>Lihat Toko</span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="sidebar-logout">
        <a href="<?= BASE_URL ?>/auth/logout.php" class="sidebar-link text-danger" style="color:#EF4444 !important">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    const sidebar = document.getElementById('adminSidebar');
    const main = document.querySelector('.dashboard-main');
    sidebar.classList.toggle('collapsed');
    main.style.marginLeft = sidebar.classList.contains('collapsed') ? '70px' : '260px';
});
</script>
