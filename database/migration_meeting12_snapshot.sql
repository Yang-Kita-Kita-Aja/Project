-- Pertemuan 12: simpan harga produk pada saat checkout.
-- Jalankan SATU KALI pada database dbpwb setelah melakukan backup.
USE `dbpwb`;

ALTER TABLE `pesanan_produk`
  ADD COLUMN `harga_satuan` INT(11) NULL DEFAULT NULL AFTER `jumlah`;

-- Isi harga untuk histori lama berdasarkan harga katalog saat migrasi.
UPDATE `pesanan_produk` pp
INNER JOIN `produk` p ON p.`id_produk` = pp.`produk_id`
SET pp.`harga_satuan` = p.`harga`
WHERE pp.`harga_satuan` IS NULL;

