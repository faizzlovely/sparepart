<?php
startSession();
$cartCount = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-glass" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand brand-logo" href="<?= BASE_URL ?>">
            <span class="brand-art">ART</span><span class="brand-garage">garage</span>
            <small class="d-block brand-tagline">Performance Racing Parts</small>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'products.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/products.php">
                        <i class="fas fa-cog me-1"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'promo.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/promo.php">
                        <i class="fas fa-tag me-1"></i>Promo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/about.php">
                        <i class="fas fa-info-circle me-1"></i>Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'location.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/location.php">
                        <i class="fas fa-map-marker-alt me-1"></i>Lokasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-hover <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/contact.php">
                        <i class="fas fa-envelope me-1"></i>Kontak
                    </a>
                </li>
            </ul>

            <!-- Right Side Actions -->
            <div class="d-flex align-items-center gap-2">
                <!-- Search -->
                <div class="search-wrapper d-none d-lg-flex">
                    <input type="text" class="form-control search-input" id="navSearchInput" placeholder="Cari produk...">
                    <i class="fas fa-search search-icon"></i>
                    <div id="searchResults" class="search-dropdown"></div>
                </div>

                <!-- Dark Mode -->
                <button class="btn btn-icon-circle" id="darkModeToggle" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </button>

                <!-- Cart -->
                <a href="<?= BASE_URL ?>/cart.php" class="btn btn-icon-circle position-relative" title="Keranjang">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($cartCount > 0): ?>
                    <span class="badge-cart" id="cartBadge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>

                <!-- User Menu -->
                <?php if (isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="btn btn-user dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="<?= getAvatarImage($_SESSION['avatar'] ?? '') ?>" class="avatar-sm" alt="Avatar">
                        <span class="d-none d-lg-inline ms-1"><?= htmlspecialchars($_SESSION['name'] ?? '') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-glass dropdown-menu-end">
                        <?php if (isAdmin()): ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/"><i class="fas fa-tachometer-alt me-2 text-warning"></i>Dashboard Admin</a></li>
                        <?php else: ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/customer/dashboard.php"><i class="fas fa-user me-2 text-info"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/customer/orders.php"><i class="fas fa-box me-2 text-success"></i>Pesanan Saya</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/customer/wishlist.php"><i class="fas fa-heart me-2 text-danger"></i>Wishlist</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/customer/profile.php"><i class="fas fa-cog me-2 text-warning"></i>Profil</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-outline-orange btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i>Masuk
                </a>
                <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-orange btn-sm rgb-btn">
                    <i class="fas fa-user-plus me-1"></i>Daftar
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Search Results Dropdown -->
    <div class="container d-lg-none mt-2 pb-2">
        <div class="search-wrapper">
            <input type="text" class="form-control search-input" id="mobileSearchInput" placeholder="Cari produk racing...">
            <i class="fas fa-search search-icon"></i>
            <div id="mobileSearchResults" class="search-dropdown"></div>
        </div>
    </div>
</nav>
