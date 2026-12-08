-- 2a. Sync Matrix Data
INSERT IGNORE INTO data_pilah_verifikasi (kode_data_pilah, tahun, status_verifikasi)
SELECT kode_data_pilah, tahun, 'Y' FROM sigas.data_pilah_verifikasi;

-- 2b. Sync Format & Instansi
INSERT IGNORE INTO data_per_format (kode_format, tahun, file_path)
SELECT kode_format, tahun, file_path FROM sigas.data_per_format;

INSERT IGNORE INTO data_per_instansi (id_instansi, data)
SELECT id_instansi, data FROM sigas.data_per_instansi;

-- 2c. Sync Data Per Tahun
INSERT IGNORE INTO data_per_tahun (kode_sumberdata, tahun, bulan, data)
SELECT id_sumber_data, tahun, bulan, data FROM sigas.data_per_tahun;