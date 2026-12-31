-- Perbaikan gambar produk Gems.in (idempotent untuk produk ID 1 dan 3).
-- Pastikan file produk-1-05.jpg dan produk-3-01.jpg ada di uploads/produk/.
DELETE FROM `produk_gambar` WHERE `produk_id` IN (1, 3);
INSERT INTO `produk_gambar` (`nama_gambar`, `produk_id`) VALUES
('produk-1-05.jpg', 1),
('produk-3-01.jpg', 3);
