-- ============================================================
--  DATABASE SHOPEASE
--  Platform E-Commerce Sederhana Berbasis Web
--  Sesuai dokumen SRS & SDD ShopEase (Kelompok 2 - Kelas E)
--  Target: MySQL 8.0 / MariaDB
-- ============================================================

DROP DATABASE IF EXISTS shopease;
CREATE DATABASE shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease;

-- ------------------------------------------------------------
-- TABEL users
-- ------------------------------------------------------------
CREATE TABLE users (
    id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama           VARCHAR(150) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    peran          ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer',
    nomor_telepon  VARCHAR(20) NULL,
    alamat         TEXT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABEL categories
-- ------------------------------------------------------------
CREATE TABLE categories (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_kategori  VARCHAR(100) NOT NULL,
    slug           VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABEL products
-- ------------------------------------------------------------
CREATE TABLE products (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_seller    BIGINT UNSIGNED NOT NULL,
    id_kategori  INT UNSIGNED NOT NULL,
    nama_produk  VARCHAR(200) NOT NULL,
    harga        DECIMAL(12,2) NOT NULL,
    stok         INT NOT NULL DEFAULT 0,
    deskripsi    TEXT NULL,
    foto         VARCHAR(255) NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_products_seller (id_seller),
    KEY idx_products_kategori (id_kategori),
    KEY idx_products_nama (nama_produk),
    CONSTRAINT fk_products_seller   FOREIGN KEY (id_seller)   REFERENCES users(id)      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_products_kategori FOREIGN KEY (id_kategori) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_products_harga CHECK (harga >= 0),
    CONSTRAINT chk_products_stok  CHECK (stok >= 0)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABEL orders
-- status_pembayaran : 'Pending Payment' | 'Paid' | 'Cancelled'
-- status_pengiriman : 'Belum Dikirim' | 'Shipped' | 'Completed'
-- ------------------------------------------------------------
CREATE TABLE orders (
    id                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_buyer           BIGINT UNSIGNED NOT NULL,
    id_product         BIGINT UNSIGNED NOT NULL,
    total_harga        DECIMAL(12,2) NOT NULL,
    status_pembayaran  VARCHAR(30) NOT NULL DEFAULT 'Pending Payment',
    nomor_resi         VARCHAR(60) NULL,
    status_pengiriman  VARCHAR(30) NOT NULL DEFAULT 'Belum Dikirim',
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_orders_buyer (id_buyer),
    KEY idx_orders_product (id_product),
    CONSTRAINT fk_orders_buyer   FOREIGN KEY (id_buyer)   REFERENCES users(id)    ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_orders_product FOREIGN KEY (id_product) REFERENCES products(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_orders_status_bayar CHECK (status_pembayaran IN ('Pending Payment','Paid','Cancelled')),
    CONSTRAINT chk_orders_status_kirim CHECK (status_pengiriman IN ('Belum Dikirim','Shipped','Completed'))
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABEL reviews (1 order = maksimal 1 review)
-- ------------------------------------------------------------
CREATE TABLE reviews (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_order    BIGINT UNSIGNED NOT NULL,
    id_buyer    BIGINT UNSIGNED NOT NULL,
    rating      TINYINT UNSIGNED NOT NULL,
    komentar    TEXT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reviews_order (id_order),
    KEY idx_reviews_buyer (id_buyer),
    CONSTRAINT fk_reviews_order FOREIGN KEY (id_order) REFERENCES orders(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_reviews_buyer FOREIGN KEY (id_buyer) REFERENCES users(id)  ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- ============================================================
--  DATA AWAL (SEED)
--  Password akun demo (bcrypt):
--    admin@shopease.test  -> admin123
--    seller@shopease.test -> seller123
--    buyer@shopease.test  -> buyer123
-- ============================================================

-- users (1 akun untuk tiap peran)
INSERT INTO users (id, nama, email, password_hash, peran, nomor_telepon, alamat, created_at) VALUES
(1, 'Administrator ShopEase', 'admin@shopease.test', '$2b$12$nFqSQvprDoOWirUBzWUc7.ObYJav8JaDafr14FmkSaDn8yvNEDEKG', 'admin', '081200000001', 'Jl. Terusan Jenderal Sudirman, Cimahi, Jawa Barat', '2026-08-01 08:00:00'),
(2, 'Toko Maju Jaya', 'seller@shopease.test', '$2b$12$25.GyshBIgmC2OYQpfxnUeVaLhgRfM7Wz.zY5VOdgL0E4Ceb4z8ka', 'seller', '081200000002', 'Jl. Braga No. 21, Bandung, Jawa Barat', '2026-08-02 09:00:00'),
(3, 'Muhammad Brawijaya', 'buyer@shopease.test', '$2b$12$GNhqlg2kFw.QUejQHnvKgeSm18Cj0S1M6LV28mWJUEkMKCZRG8Ope', 'buyer', '081200000003', 'Jl. Dipatiukur No. 10, Bandung, Jawa Barat', '2026-08-03 10:00:00');

-- categories (8 data)
INSERT INTO categories (id, nama_kategori, slug) VALUES
(1, 'Elektronik', 'elektronik'),
(2, 'Fashion Pria', 'fashion-pria'),
(3, 'Fashion Wanita', 'fashion-wanita'),
(4, 'Buku & Alat Tulis', 'buku-alat-tulis'),
(5, 'Perlengkapan Rumah', 'perlengkapan-rumah'),
(6, 'Olahraga & Outdoor', 'olahraga-outdoor'),
(7, 'Kesehatan & Kecantikan', 'kesehatan-kecantikan'),
(8, 'Hobi & Koleksi', 'hobi-koleksi');

-- products (20 data, semua milik seller id 2)
INSERT INTO products (id, id_seller, id_kategori, nama_produk, harga, stok, deskripsi, foto, created_at) VALUES
(1, 2, 1, 'Earphone Bluetooth TWS Pro', 185000.00, 40, 'Earphone nirkabel Bluetooth 5.3 dengan casing charging, baterai hingga 24 jam.', 'uploads/products/tws-pro.jpg', '2026-08-10 10:00:00'),
(2, 2, 1, 'Power Bank 10000mAh Fast Charging', 165000.00, 35, 'Power bank slim 10000mAh dengan dukungan fast charging 22.5W.', 'uploads/products/powerbank-10k.jpg', '2026-08-10 10:00:00'),
(3, 2, 1, 'Mouse Wireless Silent Click', 95000.00, 60, 'Mouse nirkabel 2.4GHz dengan klik senyap dan baterai awet.', 'uploads/products/mouse-silent.jpg', '2026-08-10 10:00:00'),
(4, 2, 1, 'Keyboard Mechanical Mini 68 Key', 385000.00, 18, 'Keyboard mechanical kompak 68 tombol dengan hot-swap switch.', 'uploads/products/keyboard-68.jpg', '2026-08-10 10:00:00'),
(5, 2, 1, 'Flashdisk 64GB USB 3.0', 75000.00, 80, 'Flashdisk 64GB kecepatan baca hingga 100MB/s.', 'uploads/products/flashdisk-64.jpg', '2026-08-10 10:00:00'),
(6, 2, 2, 'Kemeja Flanel Lengan Panjang', 135000.00, 45, 'Kemeja flanel bahan katun tebal, nyaman dipakai harian.', 'uploads/products/kemeja-flanel.jpg', '2026-08-10 10:00:00'),
(7, 2, 2, 'Kaos Polos Cotton Combed 30s', 65000.00, 120, 'Kaos polos bahan cotton combed 30s, adem dan tidak mudah melar.', 'uploads/products/kaos-polos.jpg', '2026-08-10 10:00:00'),
(8, 2, 2, 'Celana Chino Slim Fit', 175000.00, 50, 'Celana chino slim fit bahan stretch, tersedia berbagai warna.', 'uploads/products/chino-slim.jpg', '2026-08-10 10:00:00'),
(9, 2, 3, 'Hijab Pashmina Ceruty Babydoll', 45000.00, 150, 'Hijab pashmina ceruty babydoll lembut dan jatuh.', 'uploads/products/pashmina-ceruty.jpg', '2026-08-10 10:00:00'),
(10, 2, 3, 'Dress Midi Floral Casual', 155000.00, 30, 'Dress midi motif floral bahan rayon, cocok untuk acara santai.', 'uploads/products/dress-floral.jpg', '2026-08-10 10:00:00'),
(11, 2, 4, 'Buku Tulis Kampus A4 Isi 100 Lembar', 28000.00, 200, 'Buku tulis A4 sampul keras, kertas 70gsm isi 100 lembar.', 'uploads/products/buku-a4.jpg', '2026-08-10 10:00:00'),
(12, 2, 4, 'Set Pulpen Gel 12 Warna', 39000.00, 90, 'Set 12 pulpen gel warna-warni, tinta halus cepat kering.', 'uploads/products/pulpen-gel.jpg', '2026-08-10 10:00:00'),
(13, 2, 4, 'Buku Algoritma dan Pemrograman', 89000.00, 25, 'Buku pengantar algoritma dan pemrograman untuk mahasiswa.', 'uploads/products/buku-algoritma.jpg', '2026-08-10 10:00:00'),
(14, 2, 5, 'Rak Buku Minimalis 4 Tingkat', 245000.00, 12, 'Rak buku kayu MDF 4 tingkat dengan desain minimalis.', 'uploads/products/rak-buku.jpg', '2026-08-10 10:00:00'),
(15, 2, 5, 'Lampu Belajar LED Rechargeable', 85000.00, 55, 'Lampu meja LED dengan 3 mode cahaya dan baterai isi ulang.', 'uploads/products/lampu-led.jpg', '2026-08-10 10:00:00'),
(16, 2, 5, 'Botol Minum Stainless 750ml', 70000.00, 70, 'Botol minum stainless double wall, tahan panas dan dingin hingga 12 jam.', 'uploads/products/botol-750.jpg', '2026-08-10 10:00:00'),
(17, 2, 6, 'Matras Yoga Anti Slip 6mm', 110000.00, 28, 'Matras yoga bahan TPE anti slip tebal 6mm lengkap tas.', 'uploads/products/matras-yoga.jpg', '2026-08-10 10:00:00'),
(18, 2, 6, 'Tas Ransel Outdoor 35L', 295000.00, 15, 'Tas ransel 35L tahan air dengan rain cover dan punggung ventilasi.', 'uploads/products/ransel-35l.jpg', '2026-08-10 10:00:00'),
(19, 2, 7, 'Sunscreen SPF 50 PA++++ 50ml', 78000.00, 65, 'Tabir surya ringan SPF 50 PA++++, tidak lengket di kulit.', 'uploads/products/sunscreen-50.jpg', '2026-08-10 10:00:00'),
(20, 2, 8, 'Action Figure Chibi Koleksi', 225000.00, 10, 'Action figure chibi edisi koleksi dengan detail cat tangan.', 'uploads/products/figure-chibi.jpg', '2026-08-10 10:00:00');

-- orders (25 data: 20 Completed, 2 Shipped, 1 Paid, 1 Pending Payment, 1 Cancelled)
INSERT INTO orders (id, id_buyer, id_product, total_harga, status_pembayaran, nomor_resi, status_pengiriman, created_at) VALUES
(1, 3, 1, 197000.00, 'Paid', 'JNE-9912037', 'Completed', '2026-09-02 09:15:00'),
(2, 3, 2, 177000.00, 'Paid', 'JNE-9912074', 'Completed', '2026-09-03 10:20:00'),
(3, 3, 3, 205000.00, 'Paid', 'JNT-9912111', 'Completed', '2026-09-05 13:45:00'),
(4, 3, 5, 85000.00, 'Paid', 'SCP-9912148', 'Completed', '2026-09-07 08:30:00'),
(5, 3, 6, 149000.00, 'Paid', 'JNE-9912185', 'Completed', '2026-09-09 15:10:00'),
(6, 3, 7, 213000.00, 'Paid', 'JNT-9912222', 'Completed', '2026-09-11 11:05:00'),
(7, 3, 9, 195000.00, 'Paid', 'SCP-9912259', 'Completed', '2026-09-13 16:40:00'),
(8, 3, 11, 160000.00, 'Paid', 'JNE-9912296', 'Completed', '2026-09-15 09:50:00'),
(9, 3, 12, 90000.00, 'Paid', 'JNT-9912333', 'Completed', '2026-09-17 14:25:00'),
(10, 3, 13, 101000.00, 'Paid', 'JNE-9912370', 'Completed', '2026-09-19 10:00:00'),
(11, 3, 15, 98000.00, 'Paid', 'SCP-9912407', 'Completed', '2026-09-21 19:30:00'),
(12, 3, 16, 156000.00, 'Paid', 'JNT-9912444', 'Completed', '2026-09-23 12:15:00'),
(13, 3, 17, 125000.00, 'Paid', 'JNE-9912481', 'Completed', '2026-09-25 17:45:00'),
(14, 3, 19, 167000.00, 'Paid', 'SCP-9912518', 'Completed', '2026-09-27 08:05:00'),
(15, 3, 4, 402000.00, 'Paid', 'JNE-9912555', 'Completed', '2026-10-01 13:20:00'),
(16, 3, 8, 189000.00, 'Paid', 'JNT-9912592', 'Completed', '2026-10-04 10:35:00'),
(17, 3, 10, 171000.00, 'Paid', 'SCP-9912629', 'Completed', '2026-10-06 15:55:00'),
(18, 3, 14, 280000.00, 'Paid', 'JNE-9912666', 'Completed', '2026-10-08 09:40:00'),
(19, 3, 18, 317000.00, 'Paid', 'JNT-9912703', 'Completed', '2026-10-11 11:50:00'),
(20, 3, 20, 244000.00, 'Paid', 'SCP-9912740', 'Completed', '2026-10-13 14:10:00'),
(21, 3, 2, 177000.00, 'Paid', 'JNE-9912777', 'Shipped', '2026-11-18 10:25:00'),
(22, 3, 7, 145000.00, 'Paid', 'JNT-9912814', 'Shipped', '2026-11-19 13:15:00'),
(23, 3, 4, 402000.00, 'Paid', NULL, 'Belum Dikirim', '2026-11-21 09:05:00'),
(24, 3, 1, 197000.00, 'Pending Payment', NULL, 'Belum Dikirim', '2026-11-22 08:30:00'),
(25, 3, 9, 105000.00, 'Cancelled', NULL, 'Belum Dikirim', '2026-11-10 16:00:00');

-- reviews (20 data, untuk order berstatus Completed)
INSERT INTO reviews (id, id_order, id_buyer, rating, komentar, created_at) VALUES
(1, 1, 3, 5, 'Barang sesuai deskripsi, pengiriman cepat.', DATE_ADD('2026-09-02 12:00:00', INTERVAL 5 DAY)),
(2, 2, 3, 5, 'Kualitas bagus, packing rapi.', DATE_ADD('2026-09-03 12:00:00', INTERVAL 5 DAY)),
(3, 3, 3, 4, 'Mantap, sesuai harapan.', DATE_ADD('2026-09-05 12:00:00', INTERVAL 5 DAY)),
(4, 4, 3, 5, 'Penjual responsif, barang aman sampai.', DATE_ADD('2026-09-07 12:00:00', INTERVAL 5 DAY)),
(5, 5, 3, 4, 'Harga terjangkau dengan kualitas oke.', DATE_ADD('2026-09-09 12:00:00', INTERVAL 5 DAY)),
(6, 6, 3, 5, 'Barang diterima dengan baik, recommended.', DATE_ADD('2026-09-11 12:00:00', INTERVAL 5 DAY)),
(7, 7, 3, 4, 'Pengiriman agak lama tapi barang bagus.', DATE_ADD('2026-09-13 12:00:00', INTERVAL 5 DAY)),
(8, 8, 3, 5, 'Sesuai foto, puas belanja di sini.', DATE_ADD('2026-09-15 12:00:00', INTERVAL 5 DAY)),
(9, 9, 3, 5, 'Bahan nyaman dan tidak mengecewakan.', DATE_ADD('2026-09-17 12:00:00', INTERVAL 5 DAY)),
(10, 10, 3, 5, 'Produk original, terima kasih.', DATE_ADD('2026-09-19 12:00:00', INTERVAL 5 DAY)),
(11, 11, 3, 4, 'Packing aman, barang berfungsi normal.', DATE_ADD('2026-09-21 12:00:00', INTERVAL 5 DAY)),
(12, 12, 3, 5, 'Ukuran pas dan warna sesuai.', DATE_ADD('2026-09-23 12:00:00', INTERVAL 5 DAY)),
(13, 13, 3, 5, 'Sangat membantu untuk kuliah.', DATE_ADD('2026-09-25 12:00:00', INTERVAL 5 DAY)),
(14, 14, 3, 4, 'Kualitas melebihi harga.', DATE_ADD('2026-09-27 12:00:00', INTERVAL 5 DAY)),
(15, 15, 3, 5, 'Cepat sampai, seller ramah.', DATE_ADD('2026-10-01 12:00:00', INTERVAL 5 DAY)),
(16, 16, 3, 5, 'Barang bagus, akan beli lagi.', DATE_ADD('2026-10-04 12:00:00', INTERVAL 5 DAY)),
(17, 17, 3, 3, 'Warna sedikit berbeda tapi masih oke.', DATE_ADD('2026-10-06 12:00:00', INTERVAL 5 DAY)),
(18, 18, 3, 5, 'Barang lengkap dan rapi.', DATE_ADD('2026-10-08 12:00:00', INTERVAL 5 DAY)),
(19, 19, 3, 4, 'Worth it untuk harganya.', DATE_ADD('2026-10-11 12:00:00', INTERVAL 5 DAY)),
(20, 20, 3, 5, 'Detail koleksinya bagus, sangat puas.', DATE_ADD('2026-10-13 12:00:00', INTERVAL 5 DAY));

-- ============================================================
--  QUERY CEK DATA
-- ============================================================
-- SELECT peran, COUNT(*) FROM users GROUP BY peran;
-- SELECT p.nama_produk, c.nama_kategori, p.harga, p.stok
--   FROM products p JOIN categories c ON c.id = p.id_kategori;
-- SELECT o.id, u.nama, p.nama_produk, o.total_harga, o.status_pembayaran, o.status_pengiriman
--   FROM orders o JOIN users u ON u.id=o.id_buyer JOIN products p ON p.id=o.id_product;
-- SELECT p.nama_produk, ROUND(AVG(r.rating),1) AS rata_rata, COUNT(*) AS jumlah
--   FROM reviews r JOIN orders o ON o.id=r.id_order JOIN products p ON p.id=o.id_product
--   GROUP BY p.id;
