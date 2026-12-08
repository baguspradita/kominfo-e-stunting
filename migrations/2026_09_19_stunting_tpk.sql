-- F6: Cakupan pendampingan TPK per kapanewon per tahun
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.STUNTING_DATA.tpk_2026)

CREATE TABLE IF NOT EXISTS `stunting_tpk` (
  `kapanewon_id` int NOT NULL,
  `tahun` smallint NOT NULL,
  `catin` decimal(5,1) DEFAULT NULL,
  `bumil` decimal(5,1) DEFAULT NULL,
  `bufas` decimal(5,1) DEFAULT NULL,
  `baduta` decimal(5,1) DEFAULT NULL,
  `balita` decimal(5,1) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`kapanewon_id`, `tahun`),
  KEY `stunting_tpk_tahun_idx` (`tahun`),
  CONSTRAINT `stunting_tpk_kapanewon_fk` FOREIGN KEY (`kapanewon_id`) REFERENCES `ref_kapanewon` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
