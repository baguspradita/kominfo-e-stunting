-- =============================================================
-- 2026_09_27_12_set_st95_data_only_for_2026.sql
-- Mengeset data ST95 (CAKUPAN PENDAMPINGAN TPK PER KAPANEWON)
-- khusus untuk tahun 2026 saja sesuai tabel Excel.
-- Guard sentinel 'stunting_st95_2026_only_done'. Idempoten / re-runnable.
-- =============================================================

SET @st95_2026 := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_st95_2026_only_done');

-- 1) Bersihkan data ST95 untuk tahun selain 2026 agar hanya ada di tahun 2026
DELETE FROM data_pilah_cell WHERE kode_data_pilah = 'ST95' AND tahun != 2026;

-- 2) Re-insert data sel ST95 persis sesuai tabel Excel khusus tahun 2026
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT 2026, CONCAT('ST95.', c.id), c.kolom, c.val, 'ST95', 0
FROM (
  -- 1: Moyudan
  SELECT 1 AS id, 'ST95.catin' AS kolom, 81 AS val
  UNION ALL SELECT 1, 'ST95.bumil', 86
  UNION ALL SELECT 1, 'ST95.bufas', 96
  UNION ALL SELECT 1, 'ST95.baduta', 57
  UNION ALL SELECT 1, 'ST95.balita', 42

  -- 2: Minggir
  UNION ALL SELECT 2, 'ST95.catin', 75
  UNION ALL SELECT 2, 'ST95.bumil', 95
  UNION ALL SELECT 2, 'ST95.bufas', 96
  UNION ALL SELECT 2, 'ST95.baduta', 95
  UNION ALL SELECT 2, 'ST95.balita', 97

  -- 3: Seyegan
  UNION ALL SELECT 3, 'ST95.catin', 98
  UNION ALL SELECT 3, 'ST95.bumil', 94
  UNION ALL SELECT 3, 'ST95.bufas', 99
  UNION ALL SELECT 3, 'ST95.baduta', 64
  UNION ALL SELECT 3, 'ST95.balita', 56

  -- 4: Godean
  UNION ALL SELECT 4, 'ST95.catin', 81
  UNION ALL SELECT 4, 'ST95.bumil', 101
  UNION ALL SELECT 4, 'ST95.bufas', 103
  UNION ALL SELECT 4, 'ST95.baduta', 97
  UNION ALL SELECT 4, 'ST95.balita', 84

  -- 5: Gamping
  UNION ALL SELECT 5, 'ST95.catin', 100
  UNION ALL SELECT 5, 'ST95.bumil', 100
  UNION ALL SELECT 5, 'ST95.bufas', 98
  UNION ALL SELECT 5, 'ST95.baduta', 94
  UNION ALL SELECT 5, 'ST95.balita', 73

  -- 6: Mlati
  UNION ALL SELECT 6, 'ST95.catin', 83
  UNION ALL SELECT 6, 'ST95.bumil', 95
  UNION ALL SELECT 6, 'ST95.bufas', 100
  UNION ALL SELECT 6, 'ST95.baduta', 91
  UNION ALL SELECT 6, 'ST95.balita', 86

  -- 7: Depok
  UNION ALL SELECT 7, 'ST95.catin', 97
  UNION ALL SELECT 7, 'ST95.bumil', 96
  UNION ALL SELECT 7, 'ST95.bufas', 88
  UNION ALL SELECT 7, 'ST95.baduta', 52
  UNION ALL SELECT 7, 'ST95.balita', 47

  -- 8: Berbah
  UNION ALL SELECT 8, 'ST95.catin', 79
  UNION ALL SELECT 8, 'ST95.bumil', 78
  UNION ALL SELECT 8, 'ST95.bufas', 85
  UNION ALL SELECT 8, 'ST95.baduta', 80
  UNION ALL SELECT 8, 'ST95.balita', 86

  -- 9: Prambanan
  UNION ALL SELECT 9, 'ST95.catin', 95
  UNION ALL SELECT 9, 'ST95.bumil', 99
  UNION ALL SELECT 9, 'ST95.bufas', 99
  UNION ALL SELECT 9, 'ST95.baduta', 71
  UNION ALL SELECT 9, 'ST95.balita', 29

  -- 10: Kalasan
  UNION ALL SELECT 10, 'ST95.catin', 95
  UNION ALL SELECT 10, 'ST95.bumil', 87
  UNION ALL SELECT 10, 'ST95.bufas', 99
  UNION ALL SELECT 10, 'ST95.baduta', 67
  UNION ALL SELECT 10, 'ST95.balita', 34

  -- 11: Ngemplak
  UNION ALL SELECT 11, 'ST95.catin', 94
  UNION ALL SELECT 11, 'ST95.bumil', 91
  UNION ALL SELECT 11, 'ST95.bufas', 93
  UNION ALL SELECT 11, 'ST95.baduta', 58
  UNION ALL SELECT 11, 'ST95.balita', 27

  -- 12: Ngaglik
  UNION ALL SELECT 12, 'ST95.catin', 96
  UNION ALL SELECT 12, 'ST95.bumil', 96
  UNION ALL SELECT 12, 'ST95.bufas', 97
  UNION ALL SELECT 12, 'ST95.baduta', 98
  UNION ALL SELECT 12, 'ST95.balita', 99

  -- 13: Sleman
  UNION ALL SELECT 13, 'ST95.catin', 100
  UNION ALL SELECT 13, 'ST95.bumil', 97
  UNION ALL SELECT 13, 'ST95.bufas', 94
  UNION ALL SELECT 13, 'ST95.baduta', 81
  UNION ALL SELECT 13, 'ST95.balita', 73

  -- 14: Tempel
  UNION ALL SELECT 14, 'ST95.catin', 99
  UNION ALL SELECT 14, 'ST95.bumil', 91
  UNION ALL SELECT 14, 'ST95.bufas', 96
  UNION ALL SELECT 14, 'ST95.baduta', 71
  UNION ALL SELECT 14, 'ST95.balita', 56

  -- 15: Turi
  UNION ALL SELECT 15, 'ST95.catin', 100
  UNION ALL SELECT 15, 'ST95.bumil', 90
  UNION ALL SELECT 15, 'ST95.bufas', 98
  UNION ALL SELECT 15, 'ST95.baduta', 37
  UNION ALL SELECT 15, 'ST95.balita', 35

  -- 16: Pakem
  UNION ALL SELECT 16, 'ST95.catin', 70
  UNION ALL SELECT 16, 'ST95.bumil', 79
  UNION ALL SELECT 16, 'ST95.bufas', 87
  UNION ALL SELECT 16, 'ST95.baduta', 52
  UNION ALL SELECT 16, 'ST95.balita', 21

  -- 17: Cangkringan
  UNION ALL SELECT 17, 'ST95.catin', 100
  UNION ALL SELECT 17, 'ST95.bumil', 100
  UNION ALL SELECT 17, 'ST95.bufas', 100
  UNION ALL SELECT 17, 'ST95.baduta', 100
  UNION ALL SELECT 17, 'ST95.balita', 0
) c
ON DUPLICATE KEY UPDATE val = VALUES(val);

-- 3) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_st95_2026_only_done', '1', 'Guard ST95 khusus 2026 (2026_09_27_12)'
WHERE @st95_2026 = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_st95_2026_only_done');
