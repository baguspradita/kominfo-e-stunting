-- F4: Data stunting level kalurahan per tahun (wide per tahun)
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA.kalurahan + penimbangan_2025.kalurahan)

CREATE TABLE IF NOT EXISTS `stunting_kalurahan_tahun` (
  `kalurahan_id` int NOT NULL,
  `tahun` smallint NOT NULL,
  `stunting` int DEFAULT NULL,
  `stunting_l` int DEFAULT NULL,
  `stunting_p` int DEFAULT NULL,
  `prevalensi` decimal(5,2) DEFAULT NULL,
  `new_stunting` int DEFAULT NULL,
  `krs` int DEFAULT NULL,
  `penimbangan` decimal(5,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kalurahan_id`, `tahun`),
  KEY `stunting_kalurahan_tahun_tahun_idx` (`tahun`),
  CONSTRAINT `stunting_kalurahan_tahun_kalurahan_fk` FOREIGN KEY (`kalurahan_id`) REFERENCES `ref_kalurahan` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
