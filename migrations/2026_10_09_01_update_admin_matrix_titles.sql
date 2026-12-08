-- =============================================================
-- 2026_10_09_01_update_admin_matrix_titles.sql
-- Update judul matriks data stunting pada tabel data_pilah agar sesuai
-- dengan terminologi terbaru:
--   - ST95 : CAKUPAN PENDAMPINGAN KRS OLEH TPK PER KAPANEWON
--   - ST926: FAKTOR RESIKO STUNTING PER KAPANEWON
--   - ST96 : DATA KB PASCA PERSALINAN PER KAPANEWON
-- Guard sentinel 'stunting_matrix_titles_20261009_done'. Idempoten / re-runnable.
-- =============================================================

UPDATE data_pilah
SET judul_data_pilah = 'CAKUPAN PENDAMPINGAN KRS OLEH TPK PER KAPANEWON'
WHERE kode_data_pilah = 'ST95';

UPDATE data_pilah
SET judul_data_pilah = 'FAKTOR RESIKO STUNTING PER KAPANEWON'
WHERE kode_data_pilah = 'ST926';

UPDATE data_pilah
SET judul_data_pilah = 'DATA KB PASCA PERSALINAN PER KAPANEWON'
WHERE kode_data_pilah = 'ST96';

INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_matrix_titles_20261009_done', '1', 'Guard update judul matriks ST95, ST926, ST96 (2026_10_09_01)'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_matrix_titles_20261009_done');
