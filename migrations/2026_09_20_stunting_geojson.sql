-- F7: Batas wilayah (GeoJSON) kapanewon & kalurahan - geometry + properti identitas saja
-- Sumber data: https://slemankab.go.id/dashboard-stunting/ (window.GEOJSON_KAP + window.GEOJSON_KAL)
-- Properti angka (prevalensi_*, stunting_*, krs_*, penimbangan, warna, keterangan) DIBUANG (A7);
-- dirender server-side dari DB pada dashboard publik (F9).

CREATE TABLE IF NOT EXISTS `stunting_geojson` (
  `jenis` enum('kapanewon','kalurahan') NOT NULL,
  `versi_tahun` smallint NOT NULL,
  `content` longtext NOT NULL,
  `jumlah_feature` int NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`jenis`, `versi_tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
