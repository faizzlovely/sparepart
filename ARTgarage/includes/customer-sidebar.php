<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$pdo = getDB();
$cartCount = getCartCount();
$wishlistCount = $pdo->prepare("SELECT COUNT(*) FROM wishlists WHERE user_id = ?");
$wishlistCount->execute([$_SESSION['user_id']]);
$wishlistCount = $wishlistCount->fetchColumn();
?>
<div class="sidebar" id="customerSidebar">
    <div class="sidebar-brand">
        <a href="<?= BASE_URL ?>/" class="d-flex align-items-center text-decoration-none gap-2">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#F97316,#EF4444);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem">🏎</div>
            <div class="brand-text">
                <span style="color:#F97316">ART</span><span style="color:white">garage</span>
                <div style="font-size:0.55rem;color:#475569;letter-spacing:2px;font-family:'Montserrat',sans-serif">MY ACCOUNT</div>
            </div>
        </a>
    </div>

    <div class="sidebar-user">
        <img src="<?= getAvatarImage($_SESSION['avatar'] ?? '') ?>" alt="" class="sidebar-avatar" onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'">
        <div class="flex-grow-1" style="min-width:0">
            <div class="sidebar-user-name"><?= htmlspecialchars($_SESSION['name'] ?? '') ?></div>
            <div class="sidebar-user-role">Customer</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-title">AKUN SAYA</div>

        <a href="<?= BASE_URL ?>/customer/dashboard.php" class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i><span>Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>/customer/profile.php" class="sidebar-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user-edit"></i><span>Edit Profil</span>
        </a>
        <a href="<?= BASE_URL ?>/customer/orders.php" class="sidebar-link <?= $currentPage === 'orders.php' ? 'active' : '' ?>">
            <i class="fas fa-receipt"></i><span>Pesanan Saya</span>
        </a>
        <a href="<?= BASE_URL ?>/customer/wishlist.php" class="sidebar-link <?= $currentPage === 'wishlist.php' ? 'active' : '' ?>">
            <i class="fas fa-heart"></i><span>Wishlist</span>
            <?php if ($wishlistCount > 0): ?>
            <span class="sidebar-badge" style="background:#EF4444"><?= $wishlistCount ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-title mt-2">BELANJA</div>
        <a href="<?= BASE_URL ?>/products.php" class="sidebar-link">
            <i class="fas fa-th-large"></i><span>Produk</span>
        </a>
        <a href="<?= BASE_URL ?>/cart.php" class="sidebar-link">
            <i class="fas fa-shopping-cart"></i><span>Keranjang</span>
            <?php if ($cartCount > 0): ?>
            <span class="sidebar-badge"><?= $cartCount ?></span>
            <?php endif; ?>
        </a>
    </nav>

    <div class="sidebar-logout">
        <a href="<?= BASE_URL ?>/auth/logout.php" class="sidebar-link" style="color:#EF4444 !important">
            <i class="fas fa-sign-out-alt"></i><span>Logout</span>
        </a>
    </div>
</div>

<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    const sidebar = document.getElementById('customerSidebar');
    const main = document.querySelector('.dashboard-main');
    sidebar.classList.toggle('collapsed');
    main.style.marginLeft = sidebar.classList.contains('collapsed') ? '70px' : '260px';
});
</script>
