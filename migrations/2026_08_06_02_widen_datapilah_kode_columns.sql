-- =============================================================
-- 2026-08-06 02: Data Pilah — samakan lebar kolom kode dgn SIGAS
-- SIGAS memakai varchar(255) untuk semua kolom kode; BaseFW masih
-- varchar(50)/varchar(100) pada data_pilah, data_pilah_baris, dan
-- data_pilah_kolom (data_pilah_cell sudah varchar(255)). Diperlebar
-- agar skema identik SIGAS dan impor data kode panjang tidak overflow.
-- Charset tetap utf8mb4 (BaseFW) — sengaja berbeda dari latin1 SIGAS.
-- =============================================================

ALTER TABLE data_pilah
    MODIFY COLUMN kode_data_pilah varchar(255) NOT NULL;

ALTER TABLE data_pilah_baris
    MODIFY COLUMN kode_data_pilah varchar(255) NOT NULL,
    MODIFY COLUMN kode_baris varchar(255) NOT NULL;

ALTER TABLE data_pilah_cell
    MODIFY COLUMN kode_baris varchar(255) NOT NULL,
    MODIFY COLUMN kode_kolom varchar(255) NOT NULL;

ALTER TABLE data_pilah_kolom
    MODIFY COLUMN kode_data_pilah varchar(255) NOT NULL,
    MODIFY COLUMN kode_kolom varchar(255) NOT NULL,
    MODIFY COLUMN header_kolom varchar(255) NOT NULL;
