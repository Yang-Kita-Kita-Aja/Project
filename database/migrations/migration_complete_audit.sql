-- GEMES.IN | AUDIT & PERTEMUAN 12 - SAFE DATABASE MIGRATION
-- Target: database dbpwb (Laragon / MySQL)
-- Lakukan EXPORT / backup database dbpwb terlebih dahulu.
-- Jalankan file ini satu kali di phpMyAdmin > dbpwb > SQL.
-- File ini tidak menghapus pesanan, pelanggan, pembayaran, atau pengiriman.

USE `dbpwb`;

-- 1. Lengkapi kategori yang dipakai produk ID 1 (Gamis) dan ID 3 (Rugby Polo).
INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`)
SELECT 2, 'Pakaian Wanita', 'Kategori pakaian wanita'
WHERE NOT EXISTS (SELECT 1 FROM `kategori` WHERE `id_kategori` = 2);

INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`)
SELECT 3, 'Pakaian Pria', 'Kategori pakaian pria'
WHERE NOT EXISTS (SELECT 1 FROM `kategori` WHERE `id_kategori` = 3);

-- 2. Sediakan tabel Ongkir untuk menu administrator jika belum tersedia.
CREATE TABLE IF NOT EXISTS `ongkir2422500012` (
    `id_ongkir012` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_ekspedisi012` VARCHAR(50) NOT NULL,
    `jenis_layanan012` VARCHAR(50) NOT NULL,
    `tarif_per_kg012` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `status012` ENUM('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_ongkir012`),
    KEY `idx_ongkir_status012` (`status012`),
    KEY `idx_ongkir_ekspedisi012` (`nama_ekspedisi012`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tambahkan snapshot harga ke setiap item pesanan jika belum tersedia.
SET @has_harga_satuan := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pesanan_produk'
      AND COLUMN_NAME = 'harga_satuan'
);
SET @ddl := IF(
    @has_harga_satuan = 0,
    'ALTER TABLE `pesanan_produk` ADD COLUMN `harga_satuan` INT(11) NULL DEFAULT NULL AFTER `jumlah`',
    'SELECT ''Kolom harga_satuan sudah tersedia'' AS info'
);
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Lengkapi histori lama dengan harga katalog yang tersedia saat migrasi.
UPDATE `pesanan_produk` pp
INNER JOIN `produk` p ON p.`id_produk` = pp.`produk_id`
SET pp.`harga_satuan` = p.`harga`
WHERE pp.`harga_satuan` IS NULL;

-- 4. Perbaiki foto Gamis Kekinian dan Rugby Polo tanpa mengubah data produk.
DELETE FROM `produk_gambar`
WHERE `produk_id` = 1
  AND (`nama_gambar` IS NULL OR `nama_gambar` <> 'produk-1-05.jpg');
INSERT INTO `produk_gambar` (`nama_gambar`, `produk_id`)
SELECT 'produk-1-05.jpg', 1
WHERE NOT EXISTS (
    SELECT 1 FROM `produk_gambar`
    WHERE `produk_id` = 1 AND `nama_gambar` = 'produk-1-05.jpg'
);

DELETE FROM `produk_gambar`
WHERE `produk_id` = 3
  AND (`nama_gambar` IS NULL OR `nama_gambar` <> 'produk-3-01.jpg');
INSERT INTO `produk_gambar` (`nama_gambar`, `produk_id`)
SELECT 'produk-3-01.jpg', 3
WHERE NOT EXISTS (
    SELECT 1 FROM `produk_gambar`
    WHERE `produk_id` = 3 AND `nama_gambar` = 'produk-3-01.jpg'
);

-- Verifikasi: kategori, gambar untuk dua produk, dan detail pesanan.
SELECT 'kategori' AS pemeriksaan, COUNT(*) AS jumlah
FROM `kategori` WHERE `id_kategori` IN (2,3,5,6)
UNION ALL
SELECT 'gambar Gamis/Rugby', COUNT(*)
FROM `produk_gambar` WHERE `produk_id` IN (1,3)
UNION ALL
SELECT 'detail pesanan', COUNT(*)
FROM `pesanan_produk`;

-- 5. Keep sufficient room for modern password_hash() values.
ALTER TABLE `pelanggan` MODIFY `password` VARCHAR(255) NOT NULL;
ALTER TABLE `administrator` MODIFY `password` VARCHAR(255) NOT NULL;

