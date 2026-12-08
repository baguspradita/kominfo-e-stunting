-- =============================================================
-- 2026_09_27_01_stunting_sasaran_matrix.sql
-- Registrasi matriks SASARAN RESIKO STUNTING per Kapanewon (ST926)
-- agar muncul di panel "Input Matriks Stunting" (filter Kapanewon):
--   data_pilah        : ST926 (header_baris='Kapanewon')
--   data_pilah_kolom  : bumil_kek, bumil_anemia, bblr (%)
--   data_pilah_baris  : 17 kapanewon (id ref_kapanewon 1..17)
--   data_pilah_cell   : 17 x 3 kolom x 3 tahun (2023, 2024, 2025) -- snapshot
--   data_pilah_verifikasi : 2023, 2024, 2025 verified
-- Guard sentinel 'stunting_sasaran_matrix_done'. Idempoten / re-runnable.
-- =============================================================

SET @sasaran := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_sasaran_matrix_done');

-- 1) Dataset baru (data_pilah)
INSERT INTO data_pilah (kode_data_pilah, judul_data_pilah, aktif, kode_instansi, instansi, header_baris)
SELECT 'ST926', 'SASARAN RESIKO STUNTING PER KAPANEWON', 1, '8', 'Dinas Kesehatan', 'Kapanewon'
WHERE @sasaran = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah p WHERE p.kode_data_pilah = 'ST926');

-- 2) Definisi kolom metrik
INSERT INTO data_pilah_kolom (kode_data_pilah, kode_kolom, header_kolom, nama_kolom, aktif, tipe_kolom)
SELECT s.ds, s.kolom, '', s.nama, 1, '0'
FROM (
  SELECT 'ST926' AS ds, 'ST926.bumil_kek' AS kolom, 'Bumil KEK (%)' AS nama
  UNION ALL SELECT 'ST926', 'ST926.bumil_anemia', 'Bumil Anemia (%)'
  UNION ALL SELECT 'ST926', 'ST926.bblr', 'BBLR (%)'
) s
WHERE @sasaran = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_kolom k WHERE k.kode_kolom = s.kolom);

-- 3) Baris wilayah (17 kapanewon, id ref_kapanewon 1..17)
INSERT INTO data_pilah_baris (kode_data_pilah, kode_baris, nama_baris, no_urut, aktif)
SELECT 'ST926', CONCAT('ST926.', k.id), k.nama, k.id, 1
FROM ref_kapanewon k
WHERE @sasaran = 0
  AND k.id BETWEEN 1 AND 17
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_baris x
    WHERE x.kode_baris = CONCAT('ST926.', k.id));

-- 4) Sel data snapshot 2023-2025 (17 kapanewon x 3 kolom x 3 tahun)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT c.tahun, CONCAT('ST926.', c.id), c.kolom, c.val, 'ST926', 0
FROM (
  -- Berbah (1)
  SELECT 1 AS id, 2023 AS tahun, 'ST926.bumil_kek' AS kolom, 13.93 AS val
  UNION ALL SELECT 1, 2023, 'ST926.bumil_anemia', 16.95
  UNION ALL SELECT 1, 2023, 'ST926.bblr', 12.30
  UNION ALL SELECT 1, 2024, 'ST926.bumil_kek', 20.96
  UNION ALL SELECT 1, 2024, 'ST926.bumil_anemia', 21.45
  UNION ALL SELECT 1, 2024, 'ST926.bblr', 9.64
  UNION ALL SELECT 1, 2025, 'ST926.bumil_kek', 13.87
  UNION ALL SELECT 1, 2025, 'ST926.bumil_anemia', 21.80
  UNION ALL SELECT 1, 2025, 'ST926.bblr', 7.53
  -- Cangkringan (2)
  UNION ALL SELECT 2, 2023, 'ST926.bumil_kek', 10.88
  UNION ALL SELECT 2, 2023, 'ST926.bumil_anemia', 11.80
  UNION ALL SELECT 2, 2023, 'ST926.bblr', 11.29
  UNION ALL SELECT 2, 2024, 'ST926.bumil_kek', 17.55
  UNION ALL SELECT 2, 2024, 'ST926.bumil_anemia', 10.97
  UNION ALL SELECT 2, 2024, 'ST926.bblr', 7.48
  UNION ALL SELECT 2, 2025, 'ST926.bumil_kek', 13.56
  UNION ALL SELECT 2, 2025, 'ST926.bumil_anemia', 22.08
  UNION ALL SELECT 2, 2025, 'ST926.bblr', 5.96
  -- Depok (3)
  UNION ALL SELECT 3, 2023, 'ST926.bumil_kek', 13.40
  UNION ALL SELECT 3, 2023, 'ST926.bumil_anemia', 11.48
  UNION ALL SELECT 3, 2023, 'ST926.bblr', 6.64
  UNION ALL SELECT 3, 2024, 'ST926.bumil_kek', 11.89
  UNION ALL SELECT 3, 2024, 'ST926.bumil_anemia', 11.40
  UNION ALL SELECT 3, 2024, 'ST926.bblr', 6.15
  UNION ALL SELECT 3, 2025, 'ST926.bumil_kek', 9.41
  UNION ALL SELECT 3, 2025, 'ST926.bumil_anemia', 16.79
  UNION ALL SELECT 3, 2025, 'ST926.bblr', 5.28
  -- Gamping (4)
  UNION ALL SELECT 4, 2023, 'ST926.bumil_kek', 10.34
  UNION ALL SELECT 4, 2023, 'ST926.bumil_anemia', 9.51
  UNION ALL SELECT 4, 2023, 'ST926.bblr', 6.51
  UNION ALL SELECT 4, 2024, 'ST926.bumil_kek', 14.13
  UNION ALL SELECT 4, 2024, 'ST926.bumil_anemia', 6.43
  UNION ALL SELECT 4, 2024, 'ST926.bblr', 8.37
  UNION ALL SELECT 4, 2025, 'ST926.bumil_kek', 10.62
  UNION ALL SELECT 4, 2025, 'ST926.bumil_anemia', 11.39
  UNION ALL SELECT 4, 2025, 'ST926.bblr', 7.97
  -- Godean (5)
  UNION ALL SELECT 5, 2023, 'ST926.bumil_kek', 8.86
  UNION ALL SELECT 5, 2023, 'ST926.bumil_anemia', 10.73
  UNION ALL SELECT 5, 2023, 'ST926.bblr', 10.01
  UNION ALL SELECT 5, 2024, 'ST926.bumil_kek', 12.10
  UNION ALL SELECT 5, 2024, 'ST926.bumil_anemia', 5.43
  UNION ALL SELECT 5, 2024, 'ST926.bblr', 4.54
  UNION ALL SELECT 5, 2025, 'ST926.bumil_kek', 7.49
  UNION ALL SELECT 5, 2025, 'ST926.bumil_anemia', 16.97
  UNION ALL SELECT 5, 2025, 'ST926.bblr', 6.09
  -- Kalasan (6)
  UNION ALL SELECT 6, 2023, 'ST926.bumil_kek', 5.83
  UNION ALL SELECT 6, 2023, 'ST926.bumil_anemia', 10.28
  UNION ALL SELECT 6, 2023, 'ST926.bblr', 5.42
  UNION ALL SELECT 6, 2024, 'ST926.bumil_kek', 10.50
  UNION ALL SELECT 6, 2024, 'ST926.bumil_anemia', 5.94
  UNION ALL SELECT 6, 2024, 'ST926.bblr', 6.98
  UNION ALL SELECT 6, 2025, 'ST926.bumil_kek', 9.99
  UNION ALL SELECT 6, 2025, 'ST926.bumil_anemia', 16.20
  UNION ALL SELECT 6, 2025, 'ST926.bblr', 7.38
  -- Minggir (7)
  UNION ALL SELECT 7, 2023, 'ST926.bumil_kek', 14.83
  UNION ALL SELECT 7, 2023, 'ST926.bumil_anemia', 18.62
  UNION ALL SELECT 7, 2023, 'ST926.bblr', 8.71
  UNION ALL SELECT 7, 2024, 'ST926.bumil_kek', 12.79
  UNION ALL SELECT 7, 2024, 'ST926.bumil_anemia', 13.56
  UNION ALL SELECT 7, 2024, 'ST926.bblr', 5.96
  UNION ALL SELECT 7, 2025, 'ST926.bumil_kek', 20.89
  UNION ALL SELECT 7, 2025, 'ST926.bumil_anemia', 33.21
  UNION ALL SELECT 7, 2025, 'ST926.bblr', 10.53
  -- Mlati (8)
  UNION ALL SELECT 8, 2023, 'ST926.bumil_kek', 10.09
  UNION ALL SELECT 8, 2023, 'ST926.bumil_anemia', 14.79
  UNION ALL SELECT 8, 2023, 'ST926.bblr', 6.26
  UNION ALL SELECT 8, 2024, 'ST926.bumil_kek', 9.50
  UNION ALL SELECT 8, 2024, 'ST926.bumil_anemia', 12.44
  UNION ALL SELECT 8, 2024, 'ST926.bblr', 6.69
  UNION ALL SELECT 8, 2025, 'ST926.bumil_kek', 9.09
  UNION ALL SELECT 8, 2025, 'ST926.bumil_anemia', 19.15
  UNION ALL SELECT 8, 2025, 'ST926.bblr', 7.05
  -- Moyudan (9)
  UNION ALL SELECT 9, 2023, 'ST926.bumil_kek', 15.19
  UNION ALL SELECT 9, 2023, 'ST926.bumil_anemia', 11.46
  UNION ALL SELECT 9, 2023, 'ST926.bblr', 7.72
  UNION ALL SELECT 9, 2024, 'ST926.bumil_kek', 12.32
  UNION ALL SELECT 9, 2024, 'ST926.bumil_anemia', 8.07
  UNION ALL SELECT 9, 2024, 'ST926.bblr', 13.23
  UNION ALL SELECT 9, 2025, 'ST926.bumil_kek', 17.31
  UNION ALL SELECT 9, 2025, 'ST926.bumil_anemia', 14.90
  UNION ALL SELECT 9, 2025, 'ST926.bblr', 6.75
  -- Ngaglik (10)
  UNION ALL SELECT 10, 2023, 'ST926.bumil_kek', 12.15
  UNION ALL SELECT 10, 2023, 'ST926.bumil_anemia', 4.07
  UNION ALL SELECT 10, 2023, 'ST926.bblr', 7.54
  UNION ALL SELECT 10, 2024, 'ST926.bumil_kek', 10.61
  UNION ALL SELECT 10, 2024, 'ST926.bumil_anemia', 7.36
  UNION ALL SELECT 10, 2024, 'ST926.bblr', 6.10
  UNION ALL SELECT 10, 2025, 'ST926.bumil_kek', 7.65
  UNION ALL SELECT 10, 2025, 'ST926.bumil_anemia', 15.61
  UNION ALL SELECT 10, 2025, 'ST926.bblr', 3.44
  -- Ngemplak (11)
  UNION ALL SELECT 11, 2023, 'ST926.bumil_kek', 12.27
  UNION ALL SELECT 11, 2023, 'ST926.bumil_anemia', 3.91
  UNION ALL SELECT 11, 2023, 'ST926.bblr', 7.01
  UNION ALL SELECT 11, 2024, 'ST926.bumil_kek', 11.51
  UNION ALL SELECT 11, 2024, 'ST926.bumil_anemia', 5.29
  UNION ALL SELECT 11, 2024, 'ST926.bblr', 8.72
  UNION ALL SELECT 11, 2025, 'ST926.bumil_kek', 8.375
  UNION ALL SELECT 11, 2025, 'ST926.bumil_anemia', 27.03
  UNION ALL SELECT 11, 2025, 'ST926.bblr', 6.45
  -- Pakem (12)
  UNION ALL SELECT 12, 2023, 'ST926.bumil_kek', 17.06
  UNION ALL SELECT 12, 2023, 'ST926.bumil_anemia', 9.75
  UNION ALL SELECT 12, 2023, 'ST926.bblr', 5.96
  UNION ALL SELECT 12, 2024, 'ST926.bumil_kek', 20.32
  UNION ALL SELECT 12, 2024, 'ST926.bumil_anemia', 7.89
  UNION ALL SELECT 12, 2024, 'ST926.bblr', 10.80
  UNION ALL SELECT 12, 2025, 'ST926.bumil_kek', 20.52
  UNION ALL SELECT 12, 2025, 'ST926.bumil_anemia', 17.97
  UNION ALL SELECT 12, 2025, 'ST926.bblr', 10.19
  -- Prambanan (13)
  UNION ALL SELECT 13, 2023, 'ST926.bumil_kek', 20.58
  UNION ALL SELECT 13, 2023, 'ST926.bumil_anemia', 8.56
  UNION ALL SELECT 13, 2023, 'ST926.bblr', 4.37
  UNION ALL SELECT 13, 2024, 'ST926.bumil_kek', 21.56
  UNION ALL SELECT 13, 2024, 'ST926.bumil_anemia', 15.29
  UNION ALL SELECT 13, 2024, 'ST926.bblr', 5.67
  UNION ALL SELECT 13, 2025, 'ST926.bumil_kek', 15.24
  UNION ALL SELECT 13, 2025, 'ST926.bumil_anemia', 17.54
  UNION ALL SELECT 13, 2025, 'ST926.bblr', 4.49
  -- Seyegan (14)
  UNION ALL SELECT 14, 2023, 'ST926.bumil_kek', 8.86
  UNION ALL SELECT 14, 2023, 'ST926.bumil_anemia', 5.41
  UNION ALL SELECT 14, 2023, 'ST926.bblr', 10.30
  UNION ALL SELECT 14, 2024, 'ST926.bumil_kek', 12.07
  UNION ALL SELECT 14, 2024, 'ST926.bumil_anemia', 9.49
  UNION ALL SELECT 14, 2024, 'ST926.bblr', 11.29
  UNION ALL SELECT 14, 2025, 'ST926.bumil_kek', 12.34
  UNION ALL SELECT 14, 2025, 'ST926.bumil_anemia', 12.61
  UNION ALL SELECT 14, 2025, 'ST926.bblr', 6.11
  -- Sleman (15)
  UNION ALL SELECT 15, 2023, 'ST926.bumil_kek', 8.39
  UNION ALL SELECT 15, 2023, 'ST926.bumil_anemia', 11.16
  UNION ALL SELECT 15, 2023, 'ST926.bblr', 8.79
  UNION ALL SELECT 15, 2024, 'ST926.bumil_kek', 6.76
  UNION ALL SELECT 15, 2024, 'ST926.bumil_anemia', 5.98
  UNION ALL SELECT 15, 2024, 'ST926.bblr', 5.80
  UNION ALL SELECT 15, 2025, 'ST926.bumil_kek', 6.13
  UNION ALL SELECT 15, 2025, 'ST926.bumil_anemia', 5.49
  UNION ALL SELECT 15, 2025, 'ST926.bblr', 2.90
  -- Tempel (16)
  UNION ALL SELECT 16, 2023, 'ST926.bumil_kek', 13.93
  UNION ALL SELECT 16, 2023, 'ST926.bumil_anemia', 8.14
  UNION ALL SELECT 16, 2023, 'ST926.bblr', 11.10
  UNION ALL SELECT 16, 2024, 'ST926.bumil_kek', 11.95
  UNION ALL SELECT 16, 2024, 'ST926.bumil_anemia', 12.63
  UNION ALL SELECT 16, 2024, 'ST926.bblr', 6.44
  UNION ALL SELECT 16, 2025, 'ST926.bumil_kek', 13.20
  UNION ALL SELECT 16, 2025, 'ST926.bumil_anemia', 11.86
  UNION ALL SELECT 16, 2025, 'ST926.bblr', 6.65
  -- Turi (17)
  UNION ALL SELECT 17, 2023, 'ST926.bumil_kek', 11.62
  UNION ALL SELECT 17, 2023, 'ST926.bumil_anemia', 3.21
  UNION ALL SELECT 17, 2023, 'ST926.bblr', 13.23
  UNION ALL SELECT 17, 2024, 'ST926.bumil_kek', 14.63
  UNION ALL SELECT 17, 2024, 'ST926.bumil_anemia', 4.96
  UNION ALL SELECT 17, 2024, 'ST926.bblr', 8.93
  UNION ALL SELECT 17, 2025, 'ST926.bumil_kek', 13.16
  UNION ALL SELECT 17, 2025, 'ST926.bumil_anemia', 21.59
  UNION ALL SELECT 17, 2025, 'ST926.bblr', 9.58
) c
WHERE @sasaran = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell x
    WHERE x.kode_data_pilah = 'ST926' AND x.tahun = c.tahun
      AND x.kode_kolom = c.kolom
      AND x.kode_baris = CONCAT('ST926.', c.id));

-- 5) Verifikasi tahun 2023-2025
INSERT INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by, operator_status)
SELECT 'ST926', 0, v.tahun, 1, NOW(), 'system', 2
FROM (
  SELECT 2023 AS tahun
  UNION ALL SELECT 2024
  UNION ALL SELECT 2025
) v
WHERE @sasaran = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_verifikasi x
    WHERE x.kode_data_pilah = 'ST926' AND x.tahun = v.tahun);

-- 6) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_sasaran_matrix_done', '1', 'Guard matriks ST926 Sasaran Resiko Stunting (2026_09_27_01); jangan diubah agar migration tetap idempoten'
WHERE @sasaran = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_sasaran_matrix_done');