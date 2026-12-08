-- F1: Tabel referensi wilayah stunting (kapanewon & kalurahan)
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA + window.GEOJSON_KAL)

CREATE TABLE IF NOT EXISTS `ref_kapanewon` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(60) NOT NULL,
  `nama_key` varchar(60) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ref_kapanewon_nama_unique` (`nama`),
  UNIQUE KEY `ref_kapanewon_nama_key_unique` (`nama_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ref_kalurahan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(80) NOT NULL,
  `nama_key` varchar(80) NOT NULL,
  `kapanewon_id` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ref_kalurahan_nama_key_unique` (`nama_key`),
  KEY `ref_kalurahan_kapanewon_idx` (`kapanewon_id`),
  CONSTRAINT `ref_kalurahan_kapanewon_fk` FOREIGN KEY (`kapanewon_id`) REFERENCES `ref_kapanewon` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
