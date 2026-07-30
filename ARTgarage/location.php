<?php
require_once 'includes/functions.php';
startSession();
$pageTitle = 'Lokasi Toko - ARTgarage';
include 'includes/header.php';
?>

<?php include 'includes/navbar.php'; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Home</a></li>
            <li class="breadcrumb-item active">Lokasi</li>
        </ol></nav>
        <h1 class="page-title"><i class="fas fa-map-marker-alt me-2 text-orange"></i>Lokasi Toko</h1>
        <p class="text-muted">Kunjungi kami langsung dan lihat koleksi racing terbaik</p>
    </div>
</div>

<section class="py-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <!-- Map -->
            <div class="col-lg-7">
                <div class="glass-card overflow-hidden h-100" style="min-height:450px">
                    <div class="p-3 border-bottom" style="border-color:#334155 !important">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px;height:10px;background:#10B981;border-radius:50%;animation:pulse 1.5s infinite"></div>
                            <span class="fw-bold text-orange" style="font-family:'Orbitron',sans-serif;font-size:0.8rem">LIVE LOCATION</span>
                        </div>
                    </div>
                    <!-- Google Maps Embed - Ganti YOUR_API_KEY dan koordinat sesuai kebutuhan -->
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4!2d106.82!3d-6.18!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTAnNDguOCJTIDEwNsKwNDknMTIuMCJF!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid"
                        width="100%"
                        height="420"
                        style="border:0;filter:invert(90%) hue-rotate(180deg) saturate(0.8)"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="ARTgarage Location">
                    </iframe>
                </div>
            </div>

            <!-- Store Info -->
            <div class="col-lg-5">
                <div class="d-flex flex-column gap-3 h-100">
                    <!-- Store Card -->
                    <div class="glass-card p-4 flex-grow-1" style="border-color:rgba(249,115,22,0.4)">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div style="width:60px;height:60px;background:linear-gradient(135deg,#F97316,#EF4444);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem">
                                🏎️
                            </div>
                            <div>
                                <h4 style="font-family:'Orbitron',sans-serif;color:#F97316;margin:0;font-size:1.1rem">ARTgarage</h4>
                                <div style="font-size:0.75rem;color:#94A3B8;letter-spacing:2px">Performance Racing Parts</div>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex gap-3 align-items-start">
                                <div style="width:36px;height:36px;background:rgba(249,115,22,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-map-marker-alt text-orange"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1" style="font-size:0.85rem">Alamat</div>
                                    <div style="font-size:0.85rem;color:#CBD5E1;line-height:1.5">
                                        Jl. Raya Otomotif No. 99<br>
                                        Jakarta Selatan, 12345<br>
                                        DKI Jakarta, Indonesia
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-start">
                                <div style="width:36px;height:36px;background:rgba(37,211,102,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fab fa-whatsapp" style="color:#25D366"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1" style="font-size:0.85rem">WhatsApp</div>
                                    <a href="https://wa.me/628120000000" target="_blank" style="color:#25D366;text-decoration:none;font-size:0.85rem">
                                        +62 812-0000-0000
                                    </a>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-start">
                                <div style="width:36px;height:36px;background:rgba(249,115,22,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-envelope text-orange"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1" style="font-size:0.85rem">Email</div>
                                    <a href="mailto:info@artgarage.com" style="color:#F97316;text-decoration:none;font-size:0.85rem">info@artgarage.com</a>
                                </div>
                            </div>

                            <div class="d-flex gap-3 align-items-start">
                                <div style="width:36px;height:36px;background:rgba(6,182,212,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fas fa-clock text-info"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1" style="font-size:0.85rem">Jam Operasional</div>
                                    <div style="font-size:0.85rem;color:#CBD5E1">
                                        <div class="d-flex justify-content-between">
                                            <span>Senin - Minggu</span>
                                            <span class="text-success fw-bold ms-3">08.00 - 22.00 WIB</span>
                                        </div>
                                        <div class="mt-1">
                                            <span class="badge bg-success" style="font-size:0.65rem">
                                                <i class="fas fa-circle me-1" style="font-size:0.5rem"></i>Buka Sekarang
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="d-flex flex-column gap-2">
                        <a href="https://wa.me/628120000000?text=Halo+ARTgarage%2C+saya+ingin+berkunjung+ke+toko" target="_blank"
                           class="btn py-3" style="background:linear-gradient(135deg,#25D366,#128C7E);color:white;border-radius:12px;font-family:'Montserrat',sans-serif;font-weight:700">
                            <i class="fab fa-whatsapp me-2 fa-lg"></i>Chat di WhatsApp
                        </a>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=-6.18,106.82" target="_blank"
                           class="btn btn-outline-orange py-3" style="border-radius:12px;font-family:'Montserrat',sans-serif;font-weight:700">
                            <i class="fas fa-directions me-2"></i>Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info Cards -->
        <div class="row g-3 mt-2">
            <div class="col-md-4" data-aos="fade-up">
                <div class="glass-card p-3 text-center">
                    <i class="fas fa-parking fa-2x text-orange mb-2"></i>
                    <div class="fw-bold mb-1" style="font-size:0.9rem">Parkir Gratis</div>
                    <div style="font-size:0.8rem;color:#94A3B8">Area parkir luas untuk motor dan mobil</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="glass-card p-3 text-center">
                    <i class="fas fa-tools fa-2x text-info mb-2"></i>
                    <div class="fw-bold mb-1" style="font-size:0.9rem">Workshop On-Site</div>
                    <div style="font-size:0.8rem;color:#94A3B8">Pemasangan produk di tempat tersedia</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card p-3 text-center">
                    <i class="fas fa-coffee fa-2x text-warning mb-2"></i>
                    <div class="fw-bold mb-1" style="font-size:0.9rem">Lounge Area</div>
                    <div style="font-size:0.8rem;color:#94A3B8">Ruang tunggu nyaman dengan WiFi gratis</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
