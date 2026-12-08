-- =============================================================
-- 2026_09_27_09_seed_st95_rekap_tpk_excel_data.sql
-- Inisialisasi data ST95 (CAKUPAN PENDAMPINGAN TPK PER KAPANEWON) 
-- sesuai data foto Excel untuk 17 Kapanewon (tahun 2023, 2024, 2025, 2026)
-- Guard sentinel 'stunting_st95_excel_seeded'.
-- =============================================================

SET @st95_seeded := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_st95_excel_seeded');

-- Insert / Replace data cell ST95 untuk 17 Kapanewon (id 1..17)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT c.tahun, CONCAT('ST95.', c.id), c.kolom, c.val, 'ST95', 0
FROM (
  -- 1: Moyudan
  SELECT 1 AS id, 2025 AS tahun, 'ST95.catin' AS kolom, 81 AS val
  UNION ALL SELECT 1, 2025, 'ST95.bumil', 86
  UNION ALL SELECT 1, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 1, 2025, 'ST95.baduta', 57
  UNION ALL SELECT 1, 2025, 'ST95.balita', 42

  -- 2: Minggir
  UNION ALL SELECT 2, 2025, 'ST95.catin', 75
  UNION ALL SELECT 2, 2025, 'ST95.bumil', 95
  UNION ALL SELECT 2, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 2, 2025, 'ST95.baduta', 95
  UNION ALL SELECT 2, 2025, 'ST95.balita', 97

  -- 3: Seyegan
  UNION ALL SELECT 3, 2025, 'ST95.catin', 98
  UNION ALL SELECT 3, 2025, 'ST95.bumil', 94
  UNION ALL SELECT 3, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 3, 2025, 'ST95.baduta', 64
  UNION ALL SELECT 3, 2025, 'ST95.balita', 56

  -- 4: Godean
  UNION ALL SELECT 4, 2025, 'ST95.catin', 81
  UNION ALL SELECT 4, 2025, 'ST95.bumil', 101
  UNION ALL SELECT 4, 2025, 'ST95.bufas', 103
  UNION ALL SELECT 4, 2025, 'ST95.baduta', 97
  UNION ALL SELECT 4, 2025, 'ST95.balita', 84

  -- 5: Gamping
  UNION ALL SELECT 5, 2025, 'ST95.catin', 100
  UNION ALL SELECT 5, 2025, 'ST95.bumil', 100
  UNION ALL SELECT 5, 2025, 'ST95.bufas', 98
  UNION ALL SELECT 5, 2025, 'ST95.baduta', 94
  UNION ALL SELECT 5, 2025, 'ST95.balita', 73

  -- 6: Mlati
  UNION ALL SELECT 6, 2025, 'ST95.catin', 83
  UNION ALL SELECT 6, 2025, 'ST95.bumil', 95
  UNION ALL SELECT 6, 2025, 'ST95.bufas', 100
  UNION ALL SELECT 6, 2025, 'ST95.baduta', 91
  UNION ALL SELECT 6, 2025, 'ST95.balita', 86

  -- 7: Depok
  UNION ALL SELECT 7, 2025, 'ST95.catin', 97
  UNION ALL SELECT 7, 2025, 'ST95.bumil', 96
  UNION ALL SELECT 7, 2025, 'ST95.bufas', 88
  UNION ALL SELECT 7, 2025, 'ST95.baduta', 52
  UNION ALL SELECT 7, 2025, 'ST95.balita', 47

  -- 8: Berbah
  UNION ALL SELECT 8, 2025, 'ST95.catin', 79
  UNION ALL SELECT 8, 2025, 'ST95.bumil', 78
  UNION ALL SELECT 8, 2025, 'ST95.bufas', 85
  UNION ALL SELECT 8, 2025, 'ST95.baduta', 80
  UNION ALL SELECT 8, 2025, 'ST95.balita', 86

  -- 9: Prambanan
  UNION ALL SELECT 9, 2025, 'ST95.catin', 95
  UNION ALL SELECT 9, 2025, 'ST95.bumil', 99
  UNION ALL SELECT 9, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 9, 2025, 'ST95.baduta', 71
  UNION ALL SELECT 9, 2025, 'ST95.balita', 29

  -- 10: Kalasan
  UNION ALL SELECT 10, 2025, 'ST95.catin', 95
  UNION ALL SELECT 10, 2025, 'ST95.bumil', 87
  UNION ALL SELECT 10, 2025, 'ST95.bufas', 99
  UNION ALL SELECT 10, 2025, 'ST95.baduta', 67
  UNION ALL SELECT 10, 2025, 'ST95.balita', 34

  -- 11: Ngemplak
  UNION ALL SELECT 11, 2025, 'ST95.catin', 94
  UNION ALL SELECT 11, 2025, 'ST95.bumil', 91
  UNION ALL SELECT 11, 2025, 'ST95.bufas', 93
  UNION ALL SELECT 11, 2025, 'ST95.baduta', 58
  UNION ALL SELECT 11, 2025, 'ST95.balita', 27

  -- 12: Ngaglik
  UNION ALL SELECT 12, 2025, 'ST95.catin', 96
  UNION ALL SELECT 12, 2025, 'ST95.bumil', 96
  UNION ALL SELECT 12, 2025, 'ST95.bufas', 97
  UNION ALL SELECT 12, 2025, 'ST95.baduta', 98
  UNION ALL SELECT 12, 2025, 'ST95.balita', 99

  -- 13: Sleman
  UNION ALL SELECT 13, 2025, 'ST95.catin', 100
  UNION ALL SELECT 13, 2025, 'ST95.bumil', 97
  UNION ALL SELECT 13, 2025, 'ST95.bufas', 94
  UNION ALL SELECT 13, 2025, 'ST95.baduta', 81
  UNION ALL SELECT 13, 2025, 'ST95.balita', 73

  -- 14: Tempel
  UNION ALL SELECT 14, 2025, 'ST95.catin', 99
  UNION ALL SELECT 14, 2025, 'ST95.bumil', 91
  UNION ALL SELECT 14, 2025, 'ST95.bufas', 96
  UNION ALL SELECT 14, 2025, 'ST95.baduta', 71
  UNION ALL SELECT 14, 2025, 'ST95.balita', 56

  -- 15: Turi
  UNION ALL SELECT 15, 2025, 'ST95.catin', 100
  UNION ALL SELECT 15, 2025, 'ST95.bumil', 90
  UNION ALL SELECT 15, 2025, 'ST95.bufas', 98
  UNION ALL SELECT 15, 2025, 'ST95.baduta', 37
  UNION ALL SELECT 15, 2025, 'ST95.balita', 35

  -- 16: Pakem
  UNION ALL SELECT 16, 2025, 'ST95.catin', 70
  UNION ALL SELECT 16, 2025, 'ST95.bumil', 79
  UNION ALL SELECT 16, 2025, 'ST95.bufas', 87
  UNION ALL SELECT 16, 2025, 'ST95.baduta', 52
  UNION ALL SELECT 16, 2025, 'ST95.balita', 21

  -- 17: Cangkringan
  UNION ALL SELECT 17, 2025, 'ST95.catin', 100
  UNION ALL SELECT 17, 2025, 'ST95.bumil', 100
  UNION ALL SELECT 17, 2025, 'ST95.bufas', 100
  UNION ALL SELECT 17, 2025, 'ST95.baduta', 100
  UNION ALL SELECT 17, 2025, 'ST95.balita', 0
) c
ON DUPLICATE KEY UPDATE val = VALUES(val);

-- Duplikatkan data ke 2026 sebagai initial seed terisi
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT 2026, kode_baris, kode_kolom, val, 'ST95', 0
FROM data_pilah_cell
WHERE kode_data_pilah = 'ST95' AND tahun = 2025
ON DUPLICATE KEY UPDATE val = VALUES(val);

-- Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_st95_excel_seeded', '1', 'Guard seed data ST95 TPK (2026_09_27_09)'
WHERE @st95_seeded = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_st95_excel_seeded');
