<!-- Footer -->
<footer class="footer-dark mt-auto">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand mb-3">
                        <span class="brand-art-lg">ART</span><span class="brand-garage-lg">garage</span>
                        <p class="text-orange-light fw-semibold">Performance Racing Parts</p>
                    </div>
                    <p class="text-muted-light">Toko sparepart otomotif racing premium terpercaya. Velg Racing, Knalpot Racing, dan Aksesoris Racing berkualitas tinggi untuk pecinta modifikasi kendaraan.</p>
                    <div class="footer-socials mt-3">
                        <a href="#" class="social-btn instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn tiktok" title="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-btn youtube" title="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="https://wa.me/628120000000" class="social-btn whatsapp" title="WhatsApp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-title">Menu</h6>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right me-1 text-orange"></i>Home</a></li>
                        <li><a href="<?= BASE_URL ?>/products.php"><i class="fas fa-chevron-right me-1 text-orange"></i>Produk</a></li>
                        <li><a href="<?= BASE_URL ?>/promo.php"><i class="fas fa-chevron-right me-1 text-orange"></i>Promo</a></li>
                        <li><a href="<?= BASE_URL ?>/about.php"><i class="fas fa-chevron-right me-1 text-orange"></i>Tentang</a></li>
                        <li><a href="<?= BASE_URL ?>/location.php"><i class="fas fa-chevron-right me-1 text-orange"></i>Lokasi</a></li>
                        <li><a href="<?= BASE_URL ?>/contact.php"><i class="fas fa-chevron-right me-1 text-orange"></i>Kontak</a></li>
                    </ul>
                </div>

                <!-- Kategori -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-title">Kategori</h6>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/products.php?category=velg-racing"><i class="fas fa-circle-dot me-1 text-orange"></i>Velg Racing</a></li>
                        <li><a href="<?= BASE_URL ?>/products.php?category=knalpot-racing"><i class="fas fa-circle-dot me-1 text-orange"></i>Knalpot Racing</a></li>
                        <li><a href="<?= BASE_URL ?>/products.php?category=aksesoris-racing"><i class="fas fa-circle-dot me-1 text-orange"></i>Aksesoris</a></li>
                        <li><a href="<?= BASE_URL ?>/products.php?featured=1"><i class="fas fa-circle-dot me-1 text-orange"></i>Terlaris</a></li>
                        <li><a href="<?= BASE_URL ?>/products.php?discount=1"><i class="fas fa-circle-dot me-1 text-orange"></i>Promo</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-title">Hubungi Kami</h6>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt text-orange"></i>
                            <span>Jl. Raya Otomotif No. 99, Jakarta, Indonesia</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-whatsapp text-success"></i>
                            <a href="https://wa.me/628120000000" target="_blank">+62 812-0000-0000</a>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope text-orange"></i>
                            <a href="mailto:info@artgarage.com">info@artgarage.com</a>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock text-orange"></i>
                            <span>Senin - Minggu: 08.00 - 22.00 WIB</span>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="mt-3">
                        <small class="text-muted">Metode Pembayaran:</small>
                        <div class="payment-icons mt-2">
                            <span class="payment-badge">QRIS</span>
                            <span class="payment-badge">Dana</span>
                            <span class="payment-badge">OVO</span>
                            <span class="payment-badge">GoPay</span>
                            <span class="payment-badge">Transfer</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <small class="text-muted">&copy; <?= date('Y') ?> ARTgarage Performance Racing Parts. All Rights Reserved.</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-muted">Designed with <span class="text-danger">&#9829;</span> for Racing Enthusiasts</small>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" class="btn-back-top" title="Kembali ke atas">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/sweetalert.js"></script>
<script src="<?= BASE_URL ?>/assets/js/rgb-button.js"></script>
<script src="<?= BASE_URL ?>/assets/js/cart.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
