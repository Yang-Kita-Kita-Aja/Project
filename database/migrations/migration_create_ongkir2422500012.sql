-- Migration: create Ongkir table required by the Admin Ongkir module.
-- Database target: dbpwb
-- Safe to run more than once: table is created only when it does not exist.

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
