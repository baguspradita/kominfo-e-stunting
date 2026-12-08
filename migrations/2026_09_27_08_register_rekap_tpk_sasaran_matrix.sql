-- =============================================================
-- 2026_09_27_08_register_rekap_tpk_sasaran_matrix.sql
-- Registrasi matriks REKAP PENDAMPINGAN DAN SASARAN OLEH TPK per Kapanewon (ST95)
-- agar nama matriks di "Input Matriks Stunting" (`FormatData`) persis 
-- "REKAP PENDAMPINGAN DAN SASARAN OLEH TPK" (sebelumnya: CAKUPAN PENDAMPINGAN TPK PER KAPANEWON).
-- Guard sentinel 'stunting_rekap_tpk_matrix_done'. Idempoten / re-runnable.
-- =============================================================

SET @rekap_tpk := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_rekap_tpk_matrix_done');

-- 1) Kembalikan judul_data_pilah ST95 dan update ST926
UPDATE data_pilah
SET judul_data_pilah = 'CAKUPAN PENDAMPINGAN TPK PER KAPANEWON'
WHERE kode_data_pilah = 'ST95';

UPDATE data_pilah
SET judul_data_pilah = 'REKAP PENDAMPINGAN DAN SASARAN OLEH TPK'
WHERE kode_data_pilah = 'ST926';

-- 2) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_rekap_tpk_matrix_done', '1', 'Guard matriks ST95 Rekap TPK (2026_09_27_08)'
WHERE @rekap_tpk = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_rekap_tpk_matrix_done');
