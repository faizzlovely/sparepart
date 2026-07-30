<?php
require_once '../includes/functions.php';
startSession();
requireLogin();

$pdo = getDB();
$id = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT o.*, u.name as customer_name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND (o.user_id = ? OR ? = 1)");
$stmt->execute([$id, $userId, isAdmin() ? 1 : 0]);
$order = $stmt->fetch();

if (!$order) { redirect(BASE_URL . '/customer/orders.php'); }

$itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemStmt->execute([$id]);
$orderItems = $itemStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= htmlspecialchars($order['order_number']) ?> - ARTgarage</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        @media print { body { -webkit-print-color-adjust: exact; } .no-print { display: none !important; } }
        body { font-family: 'Poppins', sans-serif; background: #fff; color: #1a1a2e; margin: 0; }
        .invoice-wrapper { max-width: 800px; margin: 2rem auto; padding: 2rem; background: white; }
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; border-bottom: 3px solid #F97316; padding-bottom: 1rem; }
        .brand-name { font-family: 'Orbitron', sans-serif; font-size: 2rem; font-weight: 900; }
        .brand-name .art { color: #F97316; } .brand-name .gar { color: #1a1a2e; }
        .invoice-title { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; font-weight: 900; color: #F97316; text-align: right; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem; }
        .info-box h6 { font-weight: 700; margin-bottom: 0.5rem; color: #F97316; font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; }
        .info-box p { margin: 0.15rem 0; font-size: 0.85rem; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        thead th { background: #1a1a2e; color: white; padding: 0.75rem 1rem; font-size: 0.8rem; text-align: left; font-family: 'Orbitron', sans-serif; font-size: 0.65rem; letter-spacing: 1px; }
        tbody td { padding: 0.75rem 1rem; border-bottom: 1px solid #e5e7eb; font-size: 0.85rem; }
        tbody tr:last-child td { border-bottom: none; }
        .total-section { border-top: 2px solid #1a1a2e; padding-top: 1rem; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 0.3rem; font-size: 0.85rem; }
        .grand-total { font-size: 1.2rem; font-weight: 900; color: #F97316; border-top: 2px solid #F97316; padding-top: 0.5rem; margin-top: 0.5rem; font-family: 'Orbitron', sans-serif; }
        .status-badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; }
        .status-pending { background: #FEF3C7; color: #D97706; }
        .status-paid { background: #D1FAE5; color: #065F46; }
        .footer-note { text-align: center; color: #6B7280; font-size: 0.75rem; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e5e7eb; }
        .btn-print { background: #F97316; color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-family: 'Orbitron', sans-serif; font-size: 0.8rem; cursor: pointer; font-weight: 700; }
        @media (max-width: 600px) { .info-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="invoice-wrapper">
    <div class="no-print" style="text-align:right;margin-bottom:1rem">
        <button class="btn-print" onclick="window.print()">🖨️ Print / Simpan PDF</button>
        <button onclick="history.back()" style="margin-left:0.5rem;background:#6B7280;color:white;border:none;padding:0.75rem 1rem;border-radius:8px;cursor:pointer">← Kembali</button>
    </div>

    <!-- Header -->
    <div class="invoice-header">
        <div>
            <div class="brand-name"><span class="art">ART</span><span class="gar">garage</span></div>
            <div style="font-size:0.7rem;color:#6B7280;letter-spacing:2px">PERFORMANCE RACING PARTS</div>
            <div style="margin-top:0.5rem;font-size:0.8rem;color:#4B5563">
                <div>Jl. Raya Otomotif No. 99, Jakarta</div>
                <div>info@artgarage.com | +62 812-0000-0000</div>
            </div>
        </div>
        <div style="text-align:right">
            <div class="invoice-title">INVOICE</div>
            <div style="font-family:'Orbitron',sans-serif;font-size:0.9rem;color:#F97316;margin-top:0.25rem"><?= htmlspecialchars($order['order_number']) ?></div>
            <div style="font-size:0.8rem;color:#6B7280;margin-top:0.25rem">Tanggal: <?= formatDate($order['created_at']) ?></div>
            <div class="status-badge <?= $order['payment_status'] === 'paid' ? 'status-paid' : 'status-pending' ?>" style="margin-top:0.5rem">
                <?= $order['payment_status'] === 'paid' ? '✓ LUNAS' : '⏳ BELUM LUNAS' ?>
            </div>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="info-grid">
        <div class="info-box">
            <h6>Tagihan Kepada</h6>
            <p><strong><?= htmlspecialchars($order['customer_name']) ?></strong></p>
            <p><?= htmlspecialchars($order['email']) ?></p>
            <p><?= htmlspecialchars($order['phone'] ?? '-') ?></p>
        </div>
        <div class="info-box">
            <h6>Alamat Pengiriman</h6>
            <p><strong><?= htmlspecialchars($order['shipping_name']) ?></strong></p>
            <p><?= htmlspecialchars($order['shipping_phone']) ?></p>
            <p><?= htmlspecialchars($order['shipping_address']) ?></p>
            <p><?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_province'] ?? '') ?></p>
        </div>
        <div class="info-box">
            <h6>Detail Pembayaran</h6>
            <p>Metode: <strong><?= strtoupper(str_replace('_', ' ', $order['payment_method'])) ?></strong></p>
            <p>Status: <strong><?= strtoupper($order['payment_status']) ?></strong></p>
        </div>
        <div class="info-box">
            <h6>Status Pesanan</h6>
            <p>Status: <strong><?= strtoupper($order['status']) ?></strong></p>
            <p>Dibuat: <?= formatDateTime($order['created_at']) ?></p>
        </div>
    </div>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:45%">Produk</th>
                <th style="width:15%;text-align:center">Qty</th>
                <th style="width:20%;text-align:right">Harga Satuan</th>
                <th style="width:15%;text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td style="text-align:center"><?= $item['quantity'] ?></td>
                <td style="text-align:right"><?= formatRupiah($item['price']) ?></td>
                <td style="text-align:right;font-weight:600"><?= formatRupiah($item['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <div style="display:flex;justify-content:flex-end">
        <div style="min-width:250px">
            <div class="total-row"><span>Subtotal</span><span><?= formatRupiah($order['subtotal']) ?></span></div>
            <div class="total-row"><span>Ongkir</span><span><?= $order['shipping_cost'] == 0 ? 'GRATIS' : formatRupiah($order['shipping_cost']) ?></span></div>
            <div class="total-row grand-total"><span>TOTAL</span><span><?= formatRupiah($order['total']) ?></span></div>
        </div>
    </div>

    <?php if ($order['notes']): ?>
    <div style="margin-top:1rem;padding:0.75rem;background:#FEF3C7;border-radius:8px;font-size:0.85rem">
        <strong>Catatan:</strong> <?= htmlspecialchars($order['notes']) ?>
    </div>
    <?php endif; ?>

    <div class="footer-note">
        <strong>Terima kasih telah berbelanja di ARTgarage!</strong><br>
        Jika ada pertanyaan, hubungi kami di info@artgarage.com atau WhatsApp +62 812-0000-0000<br>
        <em>Dokumen ini dibuat secara otomatis oleh sistem ARTgarage | <?= date('d/m/Y H:i') ?> WIB</em>
    </div>
</div>
</body>
</html>
