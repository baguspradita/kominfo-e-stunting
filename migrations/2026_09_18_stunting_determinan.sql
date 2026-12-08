-- F5: Faktor determinan stunting per kalurahan per tahun
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA.determinan.{2024,2025})

CREATE TABLE IF NOT EXISTS `stunting_determinan` (
  `kalurahan_id` int NOT NULL,
  `tahun` smallint NOT NULL,
  `kapanewon_id` int DEFAULT NULL,
  `kecamatan_raw` varchar(80) DEFAULT NULL,
  `puskesmas` varchar(8) DEFAULT NULL,
  `stunting` int DEFAULT NULL,
  `rokok_ada` int DEFAULT NULL,
  `jkn_tidak` int DEFAULT NULL,
  `jamban_tidak` int DEFAULT NULL,
  `air_tidak` int DEFAULT NULL,
  `cacing_ya` int DEFAULT NULL,
  `imunisasi_tidak` int DEFAULT NULL,
  `kek_ya` int DEFAULT NULL,
  `penyakit_ada` int DEFAULT NULL,
  `ktd_ya` int DEFAULT NULL,
  `bblr_ya` int DEFAULT NULL,
  `prematur_ya` int DEFAULT NULL,
  `asupan_inadekuat` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kalurahan_id`, `tahun`),
  KEY `stunting_determinan_tahun_idx` (`tahun`),
  KEY `stunting_determinan_kapanewon_idx` (`kapanewon_id`),
  CONSTRAINT `stunting_determinan_kalurahan_fk` FOREIGN KEY (`kalurahan_id`) REFERENCES `ref_kalurahan` (`id`),
  CONSTRAINT `stunting_determinan_kapanewon_fk` FOREIGN KEY (`kapanewon_id`) REFERENCES `ref_kapanewon` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
