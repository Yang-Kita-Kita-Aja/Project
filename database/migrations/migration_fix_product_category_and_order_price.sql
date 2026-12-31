-- Gemes.in - perbaikan database untuk tiga error yang ditemukan saat uji browser.
-- Jalankan pada database dbpwb setelah melakukan Export/backup.
-- Aman dijalankan ulang.

-- Produk ID 1 dan 3 menunjuk kategori 2 dan 3, tetapi data kategori seed lama
-- hanya berisi ID 5 dan 6. Tambahkan kategori yang hilang tanpa mengubah kategori lain.
INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`)
SELECT 2, 'Pakaian Wanita', 'Kategori pakaian wanita'
WHERE NOT EXISTS (SELECT 1 FROM `kategori` WHERE `id_kategori` = 2);

INSERT INTO `kategori` (`id_kategori`, `nama`, `deskripsi`)
SELECT 3, 'Pakaian Pria', 'Kategori pakaian pria'
WHERE NOT EXISTS (SELECT 1 FROM `kategori` WHERE `id_kategori` = 3);

-- Tambahkan harga_satuan hanya jika kolom belum tersedia (MySQL/MariaDB).
SET @has_harga_satuan := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'pesanan_produk'
      AND COLUMN_NAME = 'harga_satuan'
);
SET @ddl := IF(
    @has_harga_satuan = 0,
    'ALTER TABLE `pesanan_produk` ADD COLUMN `harga_satuan` INT NULL DEFAULT NULL AFTER `jumlah`',
    'SELECT ''Kolom harga_satuan sudah tersedia'' AS info'
);
PREPARE stmt FROM @ddl;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Untuk pesanan lama, isi harga snapshot dari harga produk saat ini bila masih NULL.
UPDATE `pesanan_produk` pp
INNER JOIN `produk` p ON p.`id_produk` = pp.`produk_id`
SET pp.`harga_satuan` = p.`harga`
WHERE pp.`harga_satuan` IS NULL;
