<?php
require_once 'includes/functions.php';
startSession();
requireLogin();

$cartItems = getCartItems();
$cartTotal = getCartTotal();
$shippingCost = $cartTotal >= 500000 ? 0 : 25000;
$grandTotal = $cartTotal + $shippingCost;
$pageTitle = 'Keranjang Belanja - ARTgarage';
include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Home</a></li>
            <li class="breadcrumb-item active">Keranjang</li>
        </ol></nav>
        <h1 class="page-title"><i class="fas fa-shopping-cart me-2 text-orange"></i>Keranjang Belanja</h1>
    </div>
</div>

<div class="container py-4">
    <?php if (empty($cartItems)): ?>
    <div class="text-center py-5">
        <div style="font-size:6rem;opacity:0.2">🛒</div>
        <h3 class="mt-3" style="font-family:'Orbitron',sans-serif">Keranjang Kosong</h3>
        <p class="text-muted">Belum ada produk di keranjang Anda. Yuk, mulai belanja!</p>
        <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange mt-3 px-5">
            <i class="fas fa-shopping-bag me-2"></i>Mulai Belanja
        </a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0" style="font-family:'Orbitron',sans-serif;font-size:0.9rem">
                    <i class="fas fa-box me-2 text-orange"></i><?= count($cartItems) ?> Item
                </h5>
                <form method="POST" action="ajax/cart.php" id="clearCartForm">
                    <input type="hidden" name="action" value="clear">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>">
                    <button type="button" class="btn btn-sm" style="border:1px solid #EF4444;color:#EF4444;border-radius:8px;font-size:0.8rem"
                            onclick="clearCart()">
                        <i class="fas fa-trash me-1"></i>Kosongkan Keranjang
                    </button>
                </form>
            </div>

            <?php foreach ($cartItems as $item): ?>
            <?php $itemPrice = $item['discount_price'] ?? $item['price']; ?>
            <div class="cart-item" data-cart-row="<?= $item['id'] ?>">
                <img src="<?= getProductImage($item['image']) ?>"
                     alt="<?= htmlspecialchars($item['name']) ?>"
                     class="cart-item-img"
                     onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">

                <div class="cart-item-info flex-grow-1">
                    <div class="cart-item-brand"><?= htmlspecialchars($item['brand_name']) ?></div>
                    <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="cart-item-price"><?= formatRupiah($itemPrice) ?></div>
                    <?php if (!empty($item['discount_price'])): ?>
                    <small class="text-muted text-decoration-line-through"><?= formatRupiah($item['price']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="d-flex flex-column align-items-end gap-2">
                    <div class="qty-control">
                        <button type="button" class="qty-btn minus">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" class="qty-input" value="<?= $item['quantity'] ?>"
                               min="1" max="<?= $item['stock'] ?>"
                               data-cart-id="<?= $item['id'] ?>">
                        <button type="button" class="qty-btn plus">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="item-subtotal fw-bold text-orange" style="font-family:'Orbitron',sans-serif;font-size:0.9rem">
                        <?= formatRupiah($itemPrice * $item['quantity']) ?>
                    </div>
                    <button class="btn-remove-cart btn btn-sm" style="color:#EF4444;background:transparent;border:none;font-size:0.8rem;padding:0"
                            data-cart-id="<?= $item['id'] ?>">
                        <i class="fas fa-times me-1"></i>Hapus
                    </button>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="mt-3">
                <a href="<?= BASE_URL ?>/products.php" class="btn btn-outline-orange btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Lanjut Belanja
                </a>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <div class="cart-summary-title">
                    <i class="fas fa-receipt me-2 text-orange"></i>Ringkasan Pesanan
                </div>

                <div class="summary-row">
                    <span>Subtotal (<?= count($cartItems) ?> item)</span>
                    <span id="cartTotal"><?= formatRupiah($cartTotal) ?></span>
                </div>
                <div class="summary-row">
                    <span>Ongkir</span>
                    <span class="<?= $shippingCost == 0 ? 'text-success' : '' ?>">
                        <?= $shippingCost == 0 ? 'GRATIS' : formatRupiah($shippingCost) ?>
                    </span>
                </div>
                <?php if ($shippingCost > 0): ?>
                <div class="summary-row" style="font-size:0.75rem;color:#F97316">
                    <span><i class="fas fa-info-circle me-1"></i>Belanja Rp 500.000 untuk gratis ongkir</span>
                </div>
                <?php endif; ?>

                <div class="summary-total">
                    <span>Total</span>
                    <span class="summary-total-amount" id="summaryTotal"><?= formatRupiah($grandTotal) ?></span>
                </div>

                <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-orange w-100 mt-3 py-3 rgb-btn"
                   style="font-family:'Orbitron',sans-serif;font-size:0.85rem;letter-spacing:1px">
                    <i class="fas fa-lock me-2"></i>CHECKOUT SEKARANG
                </a>

                <!-- Payment icons -->
                <div class="mt-3 text-center">
                    <small class="text-muted d-block mb-2" style="font-size:0.7rem">Metode Pembayaran</small>
                    <div class="payment-icons justify-content-center">
                        <span class="payment-badge">QRIS</span>
                        <span class="payment-badge">Dana</span>
                        <span class="payment-badge">OVO</span>
                        <span class="payment-badge">GoPay</span>
                        <span class="payment-badge">Bank</span>
                    </div>
                </div>

                <!-- Guarantee -->
                <div class="mt-3 text-center glass-card p-2">
                    <small style="font-size:0.75rem;color:#94A3B8">
                        <i class="fas fa-shield-alt text-success me-1"></i>Pembelian 100% Aman & Terjamin
                    </small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function clearCart() {
    if (window.ArtAlert) {
        ArtAlert.confirm('Kosongkan Keranjang', 'Hapus semua item dari keranjang?', 'Ya, Kosongkan', 'Batal').then(result => {
            if (result.isConfirmed) {
                fetch('<?= BASE_URL ?>/ajax/cart.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'action=clear&csrf_token=<?= generateCSRF() ?>'
                }).then(() => location.reload());
            }
        });
    }
}
</script>
