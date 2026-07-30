<?php
require_once __DIR__ . '/../includes/functions.php';
startSession();
$cartCount = getCartCount();
$csrfToken = generateCSRF();
$pageTitle = $pageTitle ?? 'ARTgarage - Performance Racing Parts';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ARTgarage - Toko Sparepart Otomotif Racing Premium. Velg Racing, Knalpot Racing, Aksesoris Racing berkualitas tinggi.">
    <meta name="keywords" content="velg racing, knalpot racing, sparepart motor, modifikasi motor, RCB, R9, Akrapovic">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animation.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

    <input type="hidden" id="base_url" value="<?= BASE_URL ?>">
    <input type="hidden" id="csrf_token" value="<?= $csrfToken ?>">
</head>
<body class="bg-dark-custom">

<!-- Loading Screen -->
<div id="loading-screen">
    <div class="loading-content">
        <div class="wheel-spinner">
            <svg viewBox="0 0 100 100" width="100" height="100">
                <circle cx="50" cy="50" r="45" fill="none" stroke="#F97316" stroke-width="4" stroke-dasharray="8 4"/>
                <circle cx="50" cy="50" r="30" fill="none" stroke="#EF4444" stroke-width="3" stroke-dasharray="6 3"/>
                <circle cx="50" cy="50" r="15" fill="none" stroke="#F97316" stroke-width="2"/>
                <line x1="50" y1="5" x2="50" y2="95" stroke="#F97316" stroke-width="2"/>
                <line x1="5" y1="50" x2="95" y2="50" stroke="#F97316" stroke-width="2"/>
                <line x1="18" y1="18" x2="82" y2="82" stroke="#EF4444" stroke-width="1.5"/>
                <line x1="82" y1="18" x2="18" y2="82" stroke="#EF4444" stroke-width="1.5"/>
                <circle cx="50" cy="50" r="6" fill="#F97316"/>
            </svg>
        </div>
        <div class="loading-brand">
            <span class="brand-art">ART</span><span class="brand-garage">garage</span>
        </div>
        <div class="loading-tagline">Performance Racing Parts</div>
        <div class="loading-bar"><div class="loading-fill"></div></div>
    </div>
</div>

<!-- Particle Background -->
<div id="particles-bg"></div>
