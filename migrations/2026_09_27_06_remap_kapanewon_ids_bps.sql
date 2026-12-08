-- 2026_09_27_06_remap_kapanewon_ids_bps.sql
-- Remap ID ref_kapanewon (dan semua referensi kapanewon_id) ke urutan BPS 1 s.d. 17:
-- 1: Moyudan, 2: Minggir, 3: Seyegan, 4: Godean, 5: Gamping, 6: Mlati, 7: Depok, 8: Berbah,
-- 9: Prambanan, 10: Kalasan, 11: Ngemplak, 12: Ngaglik, 13: Sleman, 14: Tempel, 15: Turi, 16: Pakem, 17: Cangkringan

SET FOREIGN_KEY_CHECKS = 0;

-- 1) Tambahkan offset +100 untuk menghindari bentrok PK/UK saat remapping
UPDATE ref_kapanewon SET id = id + 100;
UPDATE ref_kalurahan SET kapanewon_id = kapanewon_id + 100 WHERE kapanewon_id > 0;
UPDATE data_pilah_baris SET kapanewon_id = kapanewon_id + 100 WHERE kapanewon_id > 0;
UPDATE stunting_determinan SET kapanewon_id = kapanewon_id + 100 WHERE kapanewon_id > 0;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = kapanewon_id + 100 WHERE kapanewon_id > 0;
UPDATE stunting_tpk SET kapanewon_id = kapanewon_id + 100 WHERE kapanewon_id > 0;

-- 2) Update ke ID baru 1 s.d. 17
-- Moyudan (109 -> 1)
UPDATE ref_kapanewon SET id = 1 WHERE id = 109;
UPDATE ref_kalurahan SET kapanewon_id = 1 WHERE kapanewon_id = 109;
UPDATE data_pilah_baris SET kapanewon_id = 1 WHERE kapanewon_id = 109;
UPDATE stunting_determinan SET kapanewon_id = 1 WHERE kapanewon_id = 109;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 1 WHERE kapanewon_id = 109;
UPDATE stunting_tpk SET kapanewon_id = 1 WHERE kapanewon_id = 109;

-- Minggir (107 -> 2)
UPDATE ref_kapanewon SET id = 2 WHERE id = 107;
UPDATE ref_kalurahan SET kapanewon_id = 2 WHERE kapanewon_id = 107;
UPDATE data_pilah_baris SET kapanewon_id = 2 WHERE kapanewon_id = 107;
UPDATE stunting_determinan SET kapanewon_id = 2 WHERE kapanewon_id = 107;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 2 WHERE kapanewon_id = 107;
UPDATE stunting_tpk SET kapanewon_id = 2 WHERE kapanewon_id = 107;

-- Seyegan (114 -> 3)
UPDATE ref_kapanewon SET id = 3 WHERE id = 114;
UPDATE ref_kalurahan SET kapanewon_id = 3 WHERE kapanewon_id = 114;
UPDATE data_pilah_baris SET kapanewon_id = 3 WHERE kapanewon_id = 114;
UPDATE stunting_determinan SET kapanewon_id = 3 WHERE kapanewon_id = 114;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 3 WHERE kapanewon_id = 114;
UPDATE stunting_tpk SET kapanewon_id = 3 WHERE kapanewon_id = 114;

-- Godean (105 -> 4)
UPDATE ref_kapanewon SET id = 4 WHERE id = 105;
UPDATE ref_kalurahan SET kapanewon_id = 4 WHERE kapanewon_id = 105;
UPDATE data_pilah_baris SET kapanewon_id = 4 WHERE kapanewon_id = 105;
UPDATE stunting_determinan SET kapanewon_id = 4 WHERE kapanewon_id = 105;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 4 WHERE kapanewon_id = 105;
UPDATE stunting_tpk SET kapanewon_id = 4 WHERE kapanewon_id = 105;

-- Gamping (104 -> 5)
UPDATE ref_kapanewon SET id = 5 WHERE id = 104;
UPDATE ref_kalurahan SET kapanewon_id = 5 WHERE kapanewon_id = 104;
UPDATE data_pilah_baris SET kapanewon_id = 5 WHERE kapanewon_id = 104;
UPDATE stunting_determinan SET kapanewon_id = 5 WHERE kapanewon_id = 104;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 5 WHERE kapanewon_id = 104;
UPDATE stunting_tpk SET kapanewon_id = 5 WHERE kapanewon_id = 104;

-- Mlati (108 -> 6)
UPDATE ref_kapanewon SET id = 6 WHERE id = 108;
UPDATE ref_kalurahan SET kapanewon_id = 6 WHERE kapanewon_id = 108;
UPDATE data_pilah_baris SET kapanewon_id = 6 WHERE kapanewon_id = 108;
UPDATE stunting_determinan SET kapanewon_id = 6 WHERE kapanewon_id = 108;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 6 WHERE kapanewon_id = 108;
UPDATE stunting_tpk SET kapanewon_id = 6 WHERE kapanewon_id = 108;

-- Depok (103 -> 7)
UPDATE ref_kapanewon SET id = 7 WHERE id = 103;
UPDATE ref_kalurahan SET kapanewon_id = 7 WHERE kapanewon_id = 103;
UPDATE data_pilah_baris SET kapanewon_id = 7 WHERE kapanewon_id = 103;
UPDATE stunting_determinan SET kapanewon_id = 7 WHERE kapanewon_id = 103;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 7 WHERE kapanewon_id = 103;
UPDATE stunting_tpk SET kapanewon_id = 7 WHERE kapanewon_id = 103;

-- Berbah (101 -> 8)
UPDATE ref_kapanewon SET id = 8 WHERE id = 101;
UPDATE ref_kalurahan SET kapanewon_id = 8 WHERE kapanewon_id = 101;
UPDATE data_pilah_baris SET kapanewon_id = 8 WHERE kapanewon_id = 101;
UPDATE stunting_determinan SET kapanewon_id = 8 WHERE kapanewon_id = 101;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 8 WHERE kapanewon_id = 101;
UPDATE stunting_tpk SET kapanewon_id = 8 WHERE kapanewon_id = 101;

-- Prambanan (113 -> 9)
UPDATE ref_kapanewon SET id = 9 WHERE id = 113;
UPDATE ref_kalurahan SET kapanewon_id = 9 WHERE kapanewon_id = 113;
UPDATE data_pilah_baris SET kapanewon_id = 9 WHERE kapanewon_id = 113;
UPDATE stunting_determinan SET kapanewon_id = 9 WHERE kapanewon_id = 113;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 9 WHERE kapanewon_id = 113;
UPDATE stunting_tpk SET kapanewon_id = 9 WHERE kapanewon_id = 113;

-- Kalasan (106 -> 10)
UPDATE ref_kapanewon SET id = 10 WHERE id = 106;
UPDATE ref_kalurahan SET kapanewon_id = 10 WHERE kapanewon_id = 106;
UPDATE data_pilah_baris SET kapanewon_id = 10 WHERE kapanewon_id = 106;
UPDATE stunting_determinan SET kapanewon_id = 10 WHERE kapanewon_id = 106;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 10 WHERE kapanewon_id = 106;
UPDATE stunting_tpk SET kapanewon_id = 10 WHERE kapanewon_id = 106;

-- Ngemplak (111 -> 11)
UPDATE ref_kapanewon SET id = 11 WHERE id = 111;
UPDATE ref_kalurahan SET kapanewon_id = 11 WHERE kapanewon_id = 111;
UPDATE data_pilah_baris SET kapanewon_id = 11 WHERE kapanewon_id = 111;
UPDATE stunting_determinan SET kapanewon_id = 11 WHERE kapanewon_id = 111;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 11 WHERE kapanewon_id = 111;
UPDATE stunting_tpk SET kapanewon_id = 11 WHERE kapanewon_id = 111;

-- Ngaglik (110 -> 12)
UPDATE ref_kapanewon SET id = 12 WHERE id = 110;
UPDATE ref_kalurahan SET kapanewon_id = 12 WHERE kapanewon_id = 110;
UPDATE data_pilah_baris SET kapanewon_id = 12 WHERE kapanewon_id = 110;
UPDATE stunting_determinan SET kapanewon_id = 12 WHERE kapanewon_id = 110;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 12 WHERE kapanewon_id = 110;
UPDATE stunting_tpk SET kapanewon_id = 12 WHERE kapanewon_id = 110;

-- Sleman (115 -> 13)
UPDATE ref_kapanewon SET id = 13 WHERE id = 115;
UPDATE ref_kalurahan SET kapanewon_id = 13 WHERE kapanewon_id = 115;
UPDATE data_pilah_baris SET kapanewon_id = 13 WHERE kapanewon_id = 115;
UPDATE stunting_determinan SET kapanewon_id = 13 WHERE kapanewon_id = 115;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 13 WHERE kapanewon_id = 115;
UPDATE stunting_tpk SET kapanewon_id = 13 WHERE kapanewon_id = 115;

-- Tempel (116 -> 14)
UPDATE ref_kapanewon SET id = 14 WHERE id = 116;
UPDATE ref_kalurahan SET kapanewon_id = 14 WHERE kapanewon_id = 116;
UPDATE data_pilah_baris SET kapanewon_id = 14 WHERE kapanewon_id = 116;
UPDATE stunting_determinan SET kapanewon_id = 14 WHERE kapanewon_id = 116;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 14 WHERE kapanewon_id = 116;
UPDATE stunting_tpk SET kapanewon_id = 14 WHERE kapanewon_id = 116;

-- Turi (117 -> 15)
UPDATE ref_kapanewon SET id = 15 WHERE id = 117;
UPDATE ref_kalurahan SET kapanewon_id = 15 WHERE kapanewon_id = 117;
UPDATE data_pilah_baris SET kapanewon_id = 15 WHERE kapanewon_id = 117;
UPDATE stunting_determinan SET kapanewon_id = 15 WHERE kapanewon_id = 117;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 15 WHERE kapanewon_id = 117;
UPDATE stunting_tpk SET kapanewon_id = 15 WHERE kapanewon_id = 117;

-- Pakem (112 -> 16)
UPDATE ref_kapanewon SET id = 16 WHERE id = 112;
UPDATE ref_kalurahan SET kapanewon_id = 16 WHERE kapanewon_id = 112;
UPDATE data_pilah_baris SET kapanewon_id = 16 WHERE kapanewon_id = 112;
UPDATE stunting_determinan SET kapanewon_id = 16 WHERE kapanewon_id = 112;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 16 WHERE kapanewon_id = 112;
UPDATE stunting_tpk SET kapanewon_id = 16 WHERE kapanewon_id = 112;

-- Cangkringan (102 -> 17)
UPDATE ref_kapanewon SET id = 17 WHERE id = 102;
UPDATE ref_kalurahan SET kapanewon_id = 17 WHERE kapanewon_id = 102;
UPDATE data_pilah_baris SET kapanewon_id = 17 WHERE kapanewon_id = 102;
UPDATE stunting_determinan SET kapanewon_id = 17 WHERE kapanewon_id = 102;
UPDATE stunting_kapanewon_tahun SET kapanewon_id = 17 WHERE kapanewon_id = 102;
UPDATE stunting_tpk SET kapanewon_id = 17 WHERE kapanewon_id = 102;

SET FOREIGN_KEY_CHECKS = 1;
