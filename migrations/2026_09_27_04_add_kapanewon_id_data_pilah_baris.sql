-- =====================================================================
-- 2026_09_27_04_add_kapanewon_id_data_pilah_baris
-- =====================================================================
-- Relasi eksplisit baris (kalurahan) -> kapanewon.
-- Diisi dari ref_kalurahan.kapanewon_id saat tombol "Isi 86 Kalurahan
-- Sleman (BPS)" dijalankan, sehingga kalurahan berelasi dengan kapanewon
-- dan user tidak perlu memasukkan kapanewon + kalurahan manual.
-- =====================================================================

ALTER TABLE data_pilah_baris
    ADD COLUMN kapanewon_id INT NULL DEFAULT NULL AFTER kode_data_pilah;
