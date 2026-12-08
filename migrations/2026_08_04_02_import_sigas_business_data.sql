-- Migration: 2026_08_04_02_import_sigas_business_data.sql
-- Purpose: Import data from SIGAS database to BaseFW business tables

-- 1. Import Master Ref (Kategori, Aspek, SubAspek, Indikator)
INSERT IGNORE INTO ref_kategori (kode_kategori, nama_kategori)
SELECT kode_kategori, kategori FROM sigas.ref_kategori A;

INSERT IGNORE INTO ref_aspek (kode_kategori, kode_aspek, nama_aspek)
SELECT kode_kategori, kode_aspek, aspek FROM sigas.ref_aspek A;

INSERT IGNORE INTO ref_sub_aspek (kode_aspek, kode_sub_aspek, nama_sub_aspek)
SELECT kode_aspek, kode_sub_aspek, sub_aspek FROM sigas.ref_sub_aspek A;

INSERT IGNORE INTO ref_indikator (kode_sub_aspek, kode_indikator, nama_indikator)
SELECT kode_sub_aspek, kode_indikator, indikator FROM sigas.ref_indikator A;

-- 2. Import Master Instansi (Rename logis `reff_unit_kerja` -> `ref_instansi`)
INSERT IGNORE INTO ref_instansi (id_instansi, nama_instansi)
SELECT id_instansi, nama_instansi FROM sigas.reff_unit_kerja A;

-- 3. Import Data Pilah (Matrix)
INSERT IGNORE INTO data_pilah (kode_data_pilah, nama_data_pilah)
SELECT kode_data_pilah, judul_data_pilah FROM sigas.data_pilah A;

INSERT IGNORE INTO data_pilah_baris (kode_data_pilah, kode_baris, nama_baris)
SELECT kode_data_pilah, kode_baris, nama_baris FROM sigas.data_pilah_baris A;

INSERT IGNORE INTO data_pilah_kolom (kode_data_pilah, kode_kolom, header_kolom, nama_kolom, aktif)
SELECT kode_data_pilah, kode_kolom, header_kolom, nama_kolom, aktif FROM sigas.data_pilah_kolom A;

INSERT IGNORE INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val)
SELECT tahun, kode_baris, kode_kolom, val FROM sigas.data_pilah_cell A;

-- 4. Import Capaian
INSERT IGNORE INTO capaian_indikator (kode_indikator, operasi_math, json_rumus, canvas)
SELECT kode_indikator, operasi_math, json_rumus, canvas FROM sigas.capaian_indikator A;

INSERT IGNORE INTO data_capaian_indikator (kode_indikator, bulan, tahun, data, data_fix)
SELECT B.kode_indikator, A.bulan, A.tahun, A.data_rumus, A.data_fix 
FROM sigas.data_capaian_indikator A
JOIN sigas.capaian_indikator B ON A.id_capaian_indikator = B.id_capaian;
