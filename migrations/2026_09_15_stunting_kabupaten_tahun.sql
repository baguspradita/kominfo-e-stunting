-- F2: Rekap data stunting level kabupaten per tahun
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA.kabupaten)

CREATE TABLE IF NOT EXISTS `stunting_kabupaten` (
  `tahun` smallint NOT NULL,
  `nama` varchar(80) NOT NULL DEFAULT 'Kabupaten Sleman',
  `prevalensi` decimal(5,2) DEFAULT NULL,
  `total_stunting` int DEFAULT NULL,
  `total_new_stunting` int DEFAULT NULL,
  `total_krs` int DEFAULT NULL,
  `total_krs_sasaran` int DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
