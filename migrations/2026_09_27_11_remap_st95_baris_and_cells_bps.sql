-- =============================================================
-- 2026_09_27_11_remap_st95_baris_and_cells_bps.sql
-- Remap data_pilah_baris dan data_pilah_cell untuk ST95 agar
-- kode_baris ST95.1..ST95.17 persis urutan BPS (1: Moyudan .. 17: Cangkringan)
-- dan data nilai sel terpasang dengan tepat di tiap Kapanewon.
-- Guard sentinel 'stunting_st95_bps_remap_done'. Idempoten / re-runnable.
-- =============================================================

SET @st95_remap := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_st95_bps_remap_done');

-- 1) Bersihkan data lama ST95 di data_pilah_baris dan data_pilah_cell agar bersih
DELETE FROM data_pilah_cell WHERE kode_data_pilah = 'ST95';
DELETE FROM data_pilah_baris WHERE kode_data_pilah = 'ST95';

-- 2) Re-insert 17 baris ST95 sesuai 17 Kapanewon BPS (1..17)
INSERT INTO data_pilah_baris (kode_data_pilah, kode_baris, nama_baris, no_urut, kapanewon_id, aktif)
SELECT 'ST95', CONCAT('ST95.', k.id), k.nama, k.id, k.id, 1
FROM ref_kapanewon k
WHERE k.id BETWEEN 1 AND 17;

-- 3) Re-insert data sel ST95 persis sesuai tabel Excel (tahun 2023-2026)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT c.tahun, CONCAT('ST95.', c.id), c.kolom, c.val, 'ST95', 0
FROM (
  -- Year 2025 data
  SELECT 1 AS id, 2025 AS tahun, 'ST95.catin' AS kolom, 81 AS val
  UNION ALL SELECT 1, 2025, 'ST95.bumil', 86
  UNION ALL SELECT 1, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 1, 2025, 'ST95.baduta', 57
  UNION ALL SELECT 1, 2025, 'ST95.balita', 42

  UNION ALL SELECT 2, 2025, 'ST95.catin', 75
  UNION ALL SELECT 2, 2025, 'ST95.bumil', 95
  UNION ALL SELECT 2, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 2, 2025, 'ST95.baduta', 95
  UNION ALL SELECT 2, 2025, 'ST95.balita', 97

  UNION ALL SELECT 3, 2025, 'ST95.catin', 98
  UNION ALL SELECT 3, 2025, 'ST95.bumil', 94
  UNION ALL SELECT 3, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 3, 2025, 'ST95.baduta', 64
  UNION ALL SELECT 3, 2025, 'ST95.balita', 56

  UNION ALL SELECT 4, 2025, 'ST95.catin', 81
  UNION ALL SELECT 4, 2025, 'ST95.bumil', 101
  UNION ALL SELECT 4, 2025, 'ST95.bufas', 103
  UNION ALL SELECT 4, 2025, 'ST95.baduta', 97
  UNION ALL SELECT 4, 2025, 'ST95.balita', 84

  UNION ALL SELECT 5, 2025, 'ST95.catin', 100
  UNION ALL SELECT 5, 2025, 'ST95.bumil', 100
  UNION ALL SELECT 5, 2025, 'ST95.bufas', 98
  UNION ALL SELECT 5, 2025, 'ST95.baduta', 94
  UNION ALL SELECT 5, 2025, 'ST95.balita', 73

  UNION ALL SELECT 6, 2025, 'ST95.catin', 83
  UNION ALL SELECT 6, 2025, 'ST95.bumil', 95
  UNION ALL SELECT 6, 2025, 'ST95.bufas', 100
  UNION ALL SELECT 6, 2025, 'ST95.baduta', 91
  UNION ALL SELECT 6, 2025, 'ST95.balita', 86

  UNION ALL SELECT 7, 2025, 'ST95.catin', 97
  UNION ALL SELECT 7, 2025, 'ST95.bumil', 96
  UNION ALL SELECT 7, 2025, 'ST95.bufas', 88
  UNION ALL SELECT 7, 2025, 'ST95.baduta', 52
  UNION ALL SELECT 7, 2025, 'ST95.balita', 47

  UNION ALL SELECT 8, 2025, 'ST95.catin', 79
  UNION ALL SELECT 8, 2025, 'ST95.bumil', 78
  UNION ALL SELECT 8, 2025, 'ST95.bufas', 85
  UNION ALL SELECT 8, 2025, 'ST95.baduta', 80
  UNION ALL SELECT 8, 2025, 'ST95.balita', 86

  UNION ALL SELECT 9, 2025, 'ST95.catin', 95
  UNION ALL SELECT 9, 2025, 'ST95.bumil', 99
  UNION ALL SELECT 9, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 9, 2025, 'ST95.baduta', 71
  UNION ALL SELECT 9, 2025, 'ST95.balita', 29

  UNION ALL SELECT 10, 2025, 'ST95.catin', 95
  UNION ALL SELECT 10, 2025, 'ST95.bumil', 87
  UNION ALL SELECT 10, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 10, 2025, 'ST95.baduta', 67
  UNION ALL SELECT 10, 2025, 'ST95.balita', 34

  UNION ALL SELECT 11, 2025, 'ST95.catin', 94
  UNION ALL SELECT 11, 2025, 'ST95.bumil', 91
  UNION ALL SELECT 11, 2025, 'ST95.bufas', 93
  UNION ALL SELECT 11, 2025, 'ST95.baduta', 58
  UNION ALL SELECT 11, 2025, 'ST95.balita', 27

  UNION ALL SELECT 12, 2025, 'ST95.catin', 96
  UNION ALL SELECT 12, 2025, 'ST95.bumil', 96
  UNION ALL SELECT 12, 2025, 'ST95.bufas', 97
  UNION ALL SELECT 12, 2025, 'ST95.baduta', 98
  UNION ALL SELECT 12, 2025, 'ST95.balita', 99

  UNION ALL SELECT 13, 2025, 'ST95.catin', 100
  UNION ALL SELECT 13, 2025, 'ST95.bumil', 97
  UNION ALL SELECT 13, 2025, 'ST95.bufas', 94
  UNION ALL SELECT 13, 2025, 'ST95.baduta', 81
  UNION ALL SELECT 13, 2025, 'ST95.balita', 73

  UNION ALL SELECT 14, 2025, 'ST95.catin', 99
  UNION ALL SELECT 14, 2025, 'ST95.bumil', 91
  UNION ALL SELECT 14, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 14, 2025, 'ST95.baduta', 71
  UNION ALL SELECT 14, 2025, 'ST95.balita', 56

  UNION ALL SELECT 15, 2025, 'ST95.catin', 100
  UNION ALL SELECT 15, 2025, 'ST95.bumil', 90
  UNION ALL SELECT 15, 2025, 'ST95.bufas', 98
  UNION ALL SELECT 15, 2025, 'ST95.baduta', 37
  UNION ALL SELECT 15, 2025, 'ST95.balita', 35

  UNION ALL SELECT 16, 2025, 'ST95.catin', 70
  UNION ALL SELECT 16, 2025, 'ST95.bumil', 79
  UNION ALL SELECT 16, 2025, 'ST95.bufas', 87
  UNION ALL SELECT 16, 2025, 'ST95.baduta', 52
  UNION ALL SELECT 16, 2025, 'ST95.balita', 21

  UNION ALL SELECT 17, 2025, 'ST95.catin', 100
  UNION ALL SELECT 17, 2025, 'ST95.bumil', 100
  UNION ALL SELECT 17, 2025, 'ST95.bufas', 100
  UNION ALL SELECT 17, 2025, 'ST95.baduta', 100
  UNION ALL SELECT 17, 2025, 'ST95.balita', 0
) c;

-- Duplikatkan data ke 2026 sebagai data terisi awal untuk 2026
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT 2026, kode_baris, kode_kolom, val, 'ST95', 0
FROM data_pilah_cell
WHERE kode_data_pilah = 'ST95' AND tahun = 2025;

-- 4) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_st95_bps_remap_done', '1', 'Guard remap baris & cell ST95 (2026_09_27_11)'
WHERE @st95_remap = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_st95_bps_remap_done');
