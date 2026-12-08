-- F3: Data stunting level kapanewon per tahun (wide per tahun)
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA.kapanewon + penimbangan_2025.kapanewon)

CREATE TABLE IF NOT EXISTS `stunting_kapanewon_tahun` (
  `kapanewon_id` int NOT NULL,
  `tahun` smallint NOT NULL,
  `prevalensi` decimal(5,2) DEFAULT NULL,
  `stunting` int DEFAULT NULL,
  `new_stunting` int DEFAULT NULL,
  `krs_sasaran` int DEFAULT NULL,
  `krs_tidak_berisiko` int DEFAULT NULL,
  `krs` int DEFAULT NULL,
  `penimbangan` decimal(5,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kapanewon_id`, `tahun`),
  KEY `stunting_kapanewon_tahun_tahun_idx` (`tahun`),
  CONSTRAINT `stunting_kapanewon_tahun_kapanewon_fk` FOREIGN KEY (`kapanewon_id`) REFERENCES `ref_kapanewon` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
