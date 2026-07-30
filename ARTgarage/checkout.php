<?php
require_once 'includes/functions.php';
startSession();
requireLogin();

$cartItems = getCartItems();
if (empty($cartItems)) { redirect(BASE_URL . '/cart.php'); }

$pdo = getDB();
$cartTotal = getCartTotal();
$shippingCost = $cartTotal >= 500000 ? 0 : 25000;
$grandTotal = $cartTotal + $shippingCost;

// Get user info
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$_SESSION['user_id']]);
$user = $user->fetch();

$errors = [];
$orderSuccess = false;
$orderNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token tidak valid.';
    } else {
        $shippingName    = sanitize($_POST['shipping_name'] ?? '');
        $shippingPhone   = sanitize($_POST['shipping_phone'] ?? '');
        $shippingAddress = sanitize($_POST['shipping_address'] ?? '');
        $shippingCity    = sanitize($_POST['shipping_city'] ?? '');
        $shippingProv    = sanitize($_POST['shipping_province'] ?? '');
        $paymentMethod   = sanitize($_POST['payment_method'] ?? '');
        $notes           = sanitize($_POST['notes'] ?? '');

        $validPayments = ['qris', 'dana', 'ovo', 'gopay', 'transfer_bank'];

        if (empty($shippingName)) $errors[] = 'Nama penerima wajib diisi.';
        if (empty($shippingPhone)) $errors[] = 'Nomor telepon wajib diisi.';
        if (empty($shippingAddress)) $errors[] = 'Alamat lengkap wajib diisi.';
        if (empty($shippingCity)) $errors[] = 'Kota wajib diisi.';
        if (!in_array($paymentMethod, $validPayments)) $errors[] = 'Metode pembayaran tidak valid.';

        if (empty($errors)) {
            $orderNumber = generateOrderNumber();

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO orders (user_id, order_number, status, payment_method, payment_status,
                        subtotal, shipping_cost, total, shipping_name, shipping_phone,
                        shipping_address, shipping_city, shipping_province, notes)
                    VALUES (?, ?, 'pending', ?, 'unpaid', ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $_SESSION['user_id'], $orderNumber, $paymentMethod,
                    $cartTotal, $shippingCost, $grandTotal,
                    $shippingName, $shippingPhone, $shippingAddress, $shippingCity, $shippingProv, $notes
                ]);
                $orderId = $pdo->lastInsertId();

                foreach ($cartItems as $item) {
                    $itemPrice = $item['discount_price'] ?? $item['price'];
                    $itemStmt = $pdo->prepare("
                        INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, price, subtotal)
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    $itemStmt->execute([
                        $orderId, $item['product_id'], $item['name'], $item['image'],
                        $item['quantity'], $itemPrice, $itemPrice * $item['quantity']
                    ]);

                    // Update stock
                    $pdo->prepare("UPDATE products SET stock = stock - ?, sold_count = sold_count + ? WHERE id = ? AND stock >= ?")
                        ->execute([$item['quantity'], $item['quantity'], $item['product_id'], $item['quantity']]);
                }

                // Clear cart
                $pdo->prepare("DELETE FROM carts WHERE user_id = ?")->execute([$_SESSION['user_id']]);

                $pdo->commit();
                $orderSuccess = true;
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Terjadi kesalahan saat memproses pesanan. Coba lagi.';
            }
        }
    }
}

$csrfToken = generateCSRF();
$pageTitle = 'Checkout - ARTgarage';
include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/cart.php">Keranjang</a></li>
            <li class="breadcrumb-item active">Checkout</li>
        </ol></nav>
        <h1 class="page-title"><i class="fas fa-lock me-2 text-orange"></i>Checkout</h1>
    </div>
</div>

<div class="container py-4">
    <?php if (!empty($errors)): ?>
    <div class="alert mb-3" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;color:#FCA5A5">
        <?php foreach ($errors as $err): ?>
        <div><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($err) ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" id="checkoutForm">
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

        <div class="row g-4">
            <!-- Shipping Info -->
            <div class="col-lg-7">
                <div class="glass-card p-4 mb-4">
                    <h5 style="font-family:'Orbitron',sans-serif;color:#F97316;font-size:0.9rem;letter-spacing:1px;margin-bottom:1.25rem">
                        <i class="fas fa-map-marker-alt me-2"></i>ALAMAT PENGIRIMAN
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-dark">Nama Penerima *</label>
                            <input type="text" name="shipping_name" class="form-control form-control-dark"
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">Nomor Telepon *</label>
                            <input type="tel" name="shipping_phone" class="form-control form-control-dark"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-dark">Alamat Lengkap *</label>
                            <textarea name="shipping_address" class="form-control form-control-dark" rows="2" required><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">Kota *</label>
                            <input type="text" name="shipping_city" class="form-control form-control-dark"
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-dark">Provinsi</label>
                            <input type="text" name="shipping_province" class="form-control form-control-dark"
                                   value="<?= htmlspecialchars($user['province'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label-dark">Catatan (opsional)</label>
                            <textarea name="notes" class="form-control form-control-dark" rows="2" placeholder="Instruksi khusus untuk pengiriman..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="glass-card p-4">
                    <h5 style="font-family:'Orbitron',sans-serif;color:#F97316;font-size:0.9rem;letter-spacing:1px;margin-bottom:1.25rem">
                        <i class="fas fa-credit-card me-2"></i>METODE PEMBAYARAN
                    </h5>

                    <?php
                    $payments = [
                        'qris'          => ['icon' => 'fa-qrcode', 'label' => 'QRIS', 'desc' => 'Bayar menggunakan kode QR dari semua e-wallet'],
                        'dana'          => ['icon' => 'fa-wallet', 'label' => 'Dana', 'desc' => 'Bayar menggunakan saldo Dana Anda'],
                        'ovo'           => ['icon' => 'fa-wallet', 'label' => 'OVO', 'desc' => 'Bayar menggunakan saldo OVO Anda'],
                        'gopay'         => ['icon' => 'fa-wallet', 'label' => 'GoPay', 'desc' => 'Bayar menggunakan saldo GoPay Anda'],
                        'transfer_bank' => ['icon' => 'fa-university', 'label' => 'Transfer Bank', 'desc' => 'Transfer ke rekening BCA / Mandiri / BRI'],
                    ];
                    ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($payments as $method => $info): ?>
                        <label class="payment-option" for="pay_<?= $method ?>">
                            <input type="radio" name="payment_method" id="pay_<?= $method ?>" value="<?= $method ?>" class="d-none" required>
                            <div class="payment-card d-flex align-items-center gap-3 p-3 rounded-3" style="border:1px solid #334155;cursor:pointer;transition:all 0.2s">
                                <i class="fas <?= $info['icon'] ?> fa-lg text-orange"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:0.9rem"><?= $info['label'] ?></div>
                                    <div style="font-size:0.75rem;color:#94A3B8"><?= $info['desc'] ?></div>
                                </div>
                                <i class="fas fa-check-circle ms-auto" style="color:#10B981;display:none" class="check-icon"></i>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="cart-summary" style="position:sticky;top:90px">
                    <div class="cart-summary-title">
                        <i class="fas fa-receipt me-2 text-orange"></i>Ringkasan Pesanan
                    </div>

                    <!-- Items -->
                    <div class="mb-3" style="max-height:250px;overflow-y:auto">
                        <?php foreach ($cartItems as $item): ?>
                        <?php $itemPrice = $item['discount_price'] ?? $item['price']; ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="<?= getProductImage($item['image']) ?>" style="width:45px;height:45px;object-fit:cover;border-radius:8px" onerror="this.src='<?= BASE_URL ?>/assets/images/no-product.png'">
                            <div class="flex-grow-1" style="min-width:0">
                                <div style="font-size:0.8rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($item['name']) ?></div>
                                <div style="font-size:0.75rem;color:#94A3B8">x<?= $item['quantity'] ?></div>
                            </div>
                            <div style="font-size:0.8rem;color:#F97316;font-weight:700;white-space:nowrap"><?= formatRupiah($itemPrice * $item['quantity']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-row"><span>Subtotal</span><span><?= formatRupiah($cartTotal) ?></span></div>
                    <div class="summary-row">
                        <span>Ongkir</span>
                        <span class="<?= $shippingCost == 0 ? 'text-success' : '' ?>"><?= $shippingCost == 0 ? 'GRATIS 🎉' : formatRupiah($shippingCost) ?></span>
                    </div>
                    <div class="summary-total">
                        <span>TOTAL</span>
                        <span class="summary-total-amount"><?= formatRupiah($grandTotal) ?></span>
                    </div>

                    <button type="submit" class="btn btn-orange w-100 mt-4 py-3 rgb-btn" id="placeOrderBtn"
                            style="font-family:'Orbitron',sans-serif;font-size:0.85rem;letter-spacing:1px">
                        <i class="fas fa-check-circle me-2"></i>BUAT PESANAN
                    </button>

                    <p class="text-center mt-2" style="font-size:0.7rem;color:#475569">
                        <i class="fas fa-shield-alt me-1"></i>Transaksi aman & terenkripsi
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

<script>
// Payment card selection highlight
document.querySelectorAll('.payment-option input').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.payment-card').forEach(card => {
            card.style.borderColor = '#334155';
            card.style.background = 'transparent';
            card.querySelector('.fa-check-circle').style.display = 'none';
        });
        const card = radio.closest('.payment-option').querySelector('.payment-card');
        card.style.borderColor = '#F97316';
        card.style.background = 'rgba(249,115,22,0.05)';
        card.querySelector('.fa-check-circle').style.display = 'block';
    });
});

<?php if ($orderSuccess): ?>
// Show order success SweetAlert
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        ArtAlert.orderSuccess('<?= addslashes($orderNumber) ?>').then(result => {
            if (result.isConfirmed) {
                window.location.href = '<?= BASE_URL ?>/customer/orders.php';
            } else {
                window.location.href = '<?= BASE_URL ?>/products.php';
            }
        });
    }, 500);
});
<?php endif; ?>

// Form submit loading
document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
    const paymentSelected = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentSelected) {
        e.preventDefault();
        ArtAlert.warning('Pilih Pembayaran', 'Silakan pilih metode pembayaran terlebih dahulu.');
        return;
    }
    const btn = document.getElementById('placeOrderBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>MEMPROSES...';
    btn.disabled = true;
});
</script>
