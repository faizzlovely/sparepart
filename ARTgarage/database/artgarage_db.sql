-- ============================================================
-- ARTgarage Performance Racing Parts
-- Database: artgarage_db
-- Version: 1.0.0
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Create and use database
CREATE DATABASE IF NOT EXISTS `artgarage_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `artgarage_db`;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `province` VARCHAR(100) DEFAULT NULL,
  `postal_code` VARCHAR(10) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'default-avatar.png',
  `role` ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE `categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: brands
-- ============================================================
CREATE TABLE `brands` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: products
-- ============================================================
CREATE TABLE `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) NOT NULL,
  `brand_id` INT(11) NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `specifications` TEXT DEFAULT NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `discount_price` DECIMAL(15,2) DEFAULT NULL,
  `stock` INT(11) NOT NULL DEFAULT 0,
  `weight` DECIMAL(8,2) DEFAULT NULL COMMENT 'in kg',
  `image` VARCHAR(255) DEFAULT NULL,
  `rating` DECIMAL(3,2) DEFAULT 0.00,
  `reviews_count` INT(11) DEFAULT 0,
  `sold_count` INT(11) DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`),
  KEY `idx_brand` (`brand_id`),
  KEY `idx_featured` (`is_featured`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_product_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: carts
-- ============================================================
CREATE TABLE `carts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `session_id` VARCHAR(100) DEFAULT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` INT(11) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_session_id` (`session_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: wishlists
-- ============================================================
CREATE TABLE `wishlists` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: orders
-- ============================================================
CREATE TABLE `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `status` ENUM('pending','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` ENUM('qris','dana','ovo','gopay','transfer_bank') NOT NULL,
  `payment_status` ENUM('unpaid','paid','failed','refunded') NOT NULL DEFAULT 'unpaid',
  `subtotal` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `shipping_name` VARCHAR(100) DEFAULT NULL,
  `shipping_phone` VARCHAR(20) DEFAULT NULL,
  `shipping_address` TEXT DEFAULT NULL,
  `shipping_city` VARCHAR(100) DEFAULT NULL,
  `shipping_province` VARCHAR(100) DEFAULT NULL,
  `shipping_postal` VARCHAR(10) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `confirmed_at` TIMESTAMP NULL DEFAULT NULL,
  `shipped_at` TIMESTAMP NULL DEFAULT NULL,
  `delivered_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: order_items
-- ============================================================
CREATE TABLE `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `product_image` VARCHAR(255) DEFAULT NULL,
  `quantity` INT(11) NOT NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: reviews
-- ============================================================
CREATE TABLE `reviews` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `order_id` INT(11) DEFAULT NULL,
  `rating` TINYINT(1) NOT NULL DEFAULT 5,
  `comment` TEXT DEFAULT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_id` (`product_id`),
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: promos
-- ============================================================
CREATE TABLE `promos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `discount_percent` DECIMAL(5,2) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- INSERT DEFAULT DATA
-- ============================================================

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `role`) VALUES
('Administrator', 'admin@artgarage.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+62812-0000-0000', 'admin');

-- Sample customers (password: customer123)
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `address`, `city`, `province`, `role`) VALUES
('Rizky Pratama', 'rizky@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'Jl. Sudirman No. 12', 'Jakarta', 'DKI Jakarta', 'customer'),
('Dian Rahayu', 'dian@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567891', 'Jl. Gatot Subroto No. 5', 'Bandung', 'Jawa Barat', 'customer'),
('Fajar Hidayat', 'fajar@gmail.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'Jl. Ahmad Yani No. 8', 'Surabaya', 'Jawa Timur', 'customer');

-- Categories
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Velg Racing', 'velg-racing', 'Velg racing premium untuk motor dan mobil dengan desain sporty dan material berkualitas tinggi'),
('Knalpot Racing', 'knalpot-racing', 'Knalpot racing original dengan performa tinggi, suara merdu, dan material stainless premium'),
('Aksesoris Racing', 'aksesoris-racing', 'Berbagai aksesoris racing untuk mempercantik dan meningkatkan performa kendaraan Anda');

-- Brands
INSERT INTO `brands` (`name`, `slug`, `description`) VALUES
('RCB', 'rcb', 'Racing Boy - Brand velg racing terpercaya dengan kualitas premium'),
('TK Racing', 'tk-racing', 'TK Racing - Produsen velg racing lokal berkualitas internasional'),
('V Rossi', 'v-rossi', 'V Rossi - Velg racing berdesain elegan dan sporty'),
('Daytona', 'daytona', 'Daytona - Spesialis velg dan aksesoris racing'),
('R9', 'r9', 'R9 - Produsen knalpot racing terbaik di kelasnya'),
('Proliner', 'proliner', 'Proliner - Knalpot racing dengan teknologi terkini'),
('Akrapovic', 'akrapovic', 'Akrapovic - Brand knalpot racing premium internasional'),
('ARTgarage', 'artgarage', 'ARTgarage - Produk eksklusif in-house brand');

-- Products - Velg Racing
INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `description`, `specifications`, `price`, `discount_price`, `stock`, `weight`, `rating`, `reviews_count`, `sold_count`, `is_featured`) VALUES
(1, 1, 'RCB Ring 17 Spoke 7 Black Gold', 'rcb-ring-17-spoke-7-black-gold', 'Velg RCB Ring 17 dengan desain spoke 7 premium. Material aluminium alloy berkualitas tinggi dengan finishing hitam gold yang elegan. Cocok untuk motor sport 150-250cc.', 'Ukuran: Ring 17\nMaterial: Aluminium Alloy\nFinishing: Black Gold Anodized\nBerat: 1.8 kg/pcs\nCompatible: Motor 150-250cc', 1850000.00, 1499000.00, 15, 1.80, 4.80, 45, 120, 1),
(1, 1, 'RCB Ring 14 Classic Silver', 'rcb-ring-14-classic-silver', 'Velg RCB Ring 14 dengan tampilan klasik silver. Sangat cocok untuk motor bebek dan matic. Material CNC precision dengan kualitas terjamin.', 'Ukuran: Ring 14\nMaterial: Aluminium CNC\nFinishing: Silver Polish\nBerat: 1.5 kg/pcs\nCompatible: Motor Matic/Bebek', 1250000.00, 999000.00, 20, 1.50, 4.60, 32, 89, 1),
(1, 2, 'TK Racing Ring 17 Double Disc', 'tk-racing-ring-17-double-disc', 'Velg TK Racing Ring 17 dirancang khusus untuk penggunaan double disc brake. Desain modern dengan spoke model Y memberikan tampilan racing yang agresif.', 'Ukuran: Ring 17\nMaterial: Forged Aluminium\nFinishing: Matte Black\nBerat: 2.0 kg/pcs\nCompatible: Motor Sport 150-300cc', 2200000.00, NULL, 8, 2.00, 4.70, 28, 76, 1),
(1, 3, 'V Rossi Ring 17 Carbon Look', 'v-rossi-ring-17-carbon-look', 'Velg V Rossi Ring 17 dengan finishing carbon look yang premium. Terinspirasi dari desain motor MotoGP dengan kekuatan material yang luar biasa.', 'Ukuran: Ring 17\nMaterial: Aluminium Alloy Premium\nFinishing: Carbon Look\nBerat: 1.9 kg/pcs\nCompatible: Motor Sport 200-400cc', 2750000.00, 2299000.00, 5, 1.90, 4.90, 67, 145, 1),
(1, 4, 'Daytona Ring 14 Gold Edition', 'daytona-ring-14-gold-edition', 'Velg Daytona Ring 14 Gold Edition dengan desain eksklusif. Finishing gold anodized memberikan kesan mewah dan premium pada kendaraan Anda.', 'Ukuran: Ring 14\nMaterial: Aluminium T6\nFinishing: Gold Anodized\nBerat: 1.6 kg/pcs\nCompatible: Motor Matic/Bebek', 1450000.00, 1199000.00, 12, 1.60, 4.50, 25, 58, 0);

-- Products - Knalpot Racing
INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `description`, `specifications`, `price`, `discount_price`, `stock`, `weight`, `rating`, `reviews_count`, `sold_count`, `is_featured`) VALUES
(2, 5, 'R9 Misano Full System Stainless', 'r9-misano-full-system-stainless', 'Knalpot R9 Misano Full System dengan material stainless steel premium. Meningkatkan performa mesin 15-20% dengan suara yang merdu dan berkarakter racing.', 'Tipe: Full System\nMaterial: Stainless Steel 304\nDiameter Pipa: 28mm\nBerat: 2.5 kg\nCompatible: Motor 150-250cc\nSertifikasi: SNI', 2500000.00, 1999000.00, 10, 2.50, 4.90, 89, 210, 1),
(2, 5, 'R9 Alpha Racing Slip On', 'r9-alpha-racing-slip-on', 'Knalpot R9 Alpha Slip On dengan desain compact dan performa tinggi. Mudah dipasang tanpa modifikasi tambahan. Suara racing yang disesuaikan untuk jalan raya.', 'Tipe: Slip On\nMaterial: Stainless 201\nDiameter: 22mm\nBerat: 1.8 kg\nCompatible: Motor 110-150cc', 1350000.00, 999000.00, 18, 1.80, 4.70, 54, 167, 1),
(2, 6, 'Proliner TR1 Racing Exhaust', 'proliner-tr1-racing-exhaust', 'Knalpot Proliner TR1 dengan teknologi chamber khusus racing. Desain aerodynamic dengan finishing titanium look yang premium dan elegan.', 'Tipe: Full System\nMaterial: Stainless + Titanium Coating\nDiameter: 30mm\nBerat: 2.8 kg\nCompatible: Motor 200-400cc', 3200000.00, 2799000.00, 7, 2.80, 4.80, 42, 98, 1),
(2, 6, 'Proliner GP Street Racing', 'proliner-gp-street-racing', 'Knalpot Proliner GP dirancang untuk penggunaan street racing. Dilengkapi db killer untuk pemakaian normal dan bisa dilepas untuk performa maksimal.', 'Tipe: Slip On DB Killer\nMaterial: Carbon Fiber + Stainless\nDiameter: 25mm\nBerat: 1.5 kg\nCompatible: Motor 150-300cc', 2100000.00, NULL, 9, 1.50, 4.65, 38, 87, 0),
(2, 7, 'Akrapovic GP Series Premium', 'akrapovic-gp-series-premium', 'Knalpot Akrapovic GP Series - produk knalpot racing premium kelas dunia. Material titanium grade 5 dengan teknologi terdepan. Pilihan para profesional.', 'Tipe: Full System Racing\nMaterial: Titanium Grade 5\nDiameter: 32mm\nBerat: 1.2 kg\nCompatible: Motor 300-1000cc\nOrigin: Slovenia', 8500000.00, 7999000.00, 3, 1.20, 5.00, 125, 89, 1);

-- Products - Aksesoris Racing
INSERT INTO `products` (`category_id`, `brand_id`, `name`, `slug`, `description`, `specifications`, `price`, `discount_price`, `stock`, `weight`, `rating`, `reviews_count`, `sold_count`, `is_featured`) VALUES
(3, 8, 'ARTgarage Racing Grip Red', 'artgarage-racing-grip-red', 'Hand grip racing ARTgarage dengan material rubber premium anti-slip. Desain ergonomis untuk kenyamanan maksimal saat berkendara. Tersedia dalam berbagai warna.', 'Material: Racing Rubber\nWarna: Merah Racing\nCompatible: Universal\nPanjang: 120mm', 125000.00, 99000.00, 50, 0.20, 4.50, 22, 145, 0),
(3, 8, 'ARTgarage LED Speedometer Digital', 'artgarage-led-speedometer-digital', 'Speedometer digital LED ARTgarage dengan tampilan futuristik. Dilengkapi dengan odometer, trip meter, dan indikator bahan bakar digital.', 'Tipe: Digital LCD\nDisplay: Multi Function\nVoltage: 12V DC\nCompatible: Universal Motor', 385000.00, 299000.00, 25, 0.30, 4.60, 18, 67, 1),
(3, 8, 'ARTgarage Racing Mirror Chrome', 'artgarage-racing-mirror-chrome', 'Spion racing ARTgarage dengan finishing chrome premium. Desain aerodinamis mengurangi hambatan angin dan memberikan tampilan sporty pada motor Anda.', 'Material: Aluminium Chrome\nUkuran: 10cm\nThread: M10 x 1.25\nCompatible: Universal Motor', 175000.00, 145000.00, 35, 0.40, 4.40, 15, 89, 0);

-- Promos
INSERT INTO `promos` (`title`, `description`, `discount_percent`, `is_active`, `start_date`, `end_date`) VALUES
('Diskon Velg Racing Hingga 30%', 'Dapatkan diskon besar-besaran untuk semua produk velg racing pilihan. Stok terbatas!', 30.00, 1, '2026-06-01', '2026-06-30'),
('Knalpot Racing Original R9', 'Promo spesial knalpot R9 original dengan garansi resmi 1 tahun. Free pemasangan!', 20.00, 1, '2026-06-01', '2026-06-30'),
('Gratis Ongkir Jabodetabek', 'Gratis ongkos kirim untuk seluruh area Jabodetabek minimum pembelian Rp 500.000', 0.00, 1, '2026-06-01', '2026-07-31');

-- Sample Reviews
INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`, `is_approved`) VALUES
(1, 2, 5, 'Velg RCB Ring 17 ini keren banget! Kualitas premium, finishing rapi dan halus. Pas dipasang langsung cakep. Recommended!', 1),
(1, 3, 5, 'Udah 3 bulan pakai velg RCB ini, ga ada masalah sama sekali. Material kokoh, ga gampang bengkok. Worth it!', 1),
(6, 2, 5, 'Knalpot R9 Misano ini suaranya mantap jiwa! Power naik berasa banget. Finishing stainless rapi dan ga berkarat.', 1),
(10, 4, 5, 'Akrapovic GP Series ini beda kelas! Emang harga mahal tapi kualitasnya bener-bener premium. Ringan dan power up drastis!', 1),
(4, 3, 4, 'Velg V Rossi carbon look ini stylish banget. Cuma agak susah perawatannya biar tetap kinclong. Overall bagus!', 1);

-- Sample Orders
INSERT INTO `orders` (`user_id`, `order_number`, `status`, `payment_method`, `payment_status`, `subtotal`, `shipping_cost`, `total`, `shipping_name`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_province`) VALUES
(2, 'ORD-ART-0001', 'delivered', 'qris', 'paid', 3498000.00, 25000.00, 3523000.00, 'Rizky Pratama', '081234567890', 'Jl. Sudirman No. 12', 'Jakarta', 'DKI Jakarta'),
(3, 'ORD-ART-0002', 'confirmed', 'dana', 'paid', 1998000.00, 0.00, 1998000.00, 'Dian Rahayu', '081234567891', 'Jl. Gatot Subroto No. 5', 'Bandung', 'Jawa Barat'),
(4, 'ORD-ART-0003', 'pending', 'transfer_bank', 'unpaid', 8298000.00, 50000.00, 8348000.00, 'Fajar Hidayat', '081234567892', 'Jl. Ahmad Yani No. 8', 'Surabaya', 'Jawa Timur');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 6, 'R9 Misano Full System Stainless', 1, 1999000.00, 1999000.00),
(1, 1, 'RCB Ring 17 Spoke 7 Black Gold', 1, 1499000.00, 1499000.00),
(2, 7, 'R9 Alpha Racing Slip On', 2, 999000.00, 1998000.00),
(3, 10, 'Akrapovic GP Series Premium', 1, 7999000.00, 7999000.00),
(3, 12, 'ARTgarage LED Speedometer Digital', 1, 299000.00, 299000.00);

COMMIT;

-- ============================================================
-- DEFAULT PASSWORDS NOTE:
-- Admin:    admin@artgarage.com    | password: admin123
-- Customer: rizky@gmail.com        | password: password
-- Customer: dian@gmail.com         | password: password
-- Customer: fajar@gmail.com        | password: password
-- ============================================================
