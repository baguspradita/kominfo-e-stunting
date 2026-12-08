-- =====================================================================
-- 2026_09_27_03: Isi otomatis 86 Kalurahan Sleman (standar BPS)
-- =====================================================================
-- Data baris diisi dari ref_kalurahan (master wilayah BPS) sehingga user
-- tak perlu memasukkan Kapanewon maupun Kalurahan secara manual.
--
-- Agar tiap kalurahan berelasi eksplisit dengan kapanewon-nya (sesuai
-- ref_kalurahan.kapanewon_id), tambahkan kolom relasi pada data_pilah_baris.
-- =====================================================================

ALTER TABLE data_pilah_baris
    ADD COLUMN kapanewon_id INT NULL DEFAULT NULL
    AFTER kode_data_pilah;
