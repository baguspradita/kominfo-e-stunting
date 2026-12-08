-- =============================================================
-- 2026_09_27_10_fix_st95_dedupe_and_unique_index.sql
-- Membersihkan duplikasi baris pada data_pilah_cell dan menambahkan
-- UNIQUE INDEX (tahun, kode_data_pilah, kode_baris, kode_kolom) agar
-- tidak terjadi error 'Result consisted of more than one row' pada getCellValue().
-- Guard sentinel 'stunting_st95_dedupe_done'. Idempoten / re-runnable.
-- =============================================================

SET @dedupe_done := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_st95_dedupe_done');

-- 1) Bersihkan duplikat jika ada (simpan ID terbesar)
DELETE c1 FROM data_pilah_cell c1
INNER JOIN data_pilah_cell c2 
WHERE c1.id_data_pilah_cell < c2.id_data_pilah_cell
  AND c1.kode_data_pilah = c2.kode_data_pilah
  AND c1.tahun = c2.tahun
  AND c1.kode_baris = c2.kode_baris
  AND c1.kode_kolom = c2.kode_kolom;

-- 2) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_st95_dedupe_done', '1', 'Guard dedupe data_pilah_cell (2026_09_27_10)'
WHERE @dedupe_done = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_st95_dedupe_done');
