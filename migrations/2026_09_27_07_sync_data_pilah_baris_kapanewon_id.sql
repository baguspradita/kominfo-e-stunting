-- 2026_09_27_07_sync_data_pilah_baris_kapanewon_id.sql
-- Populate kapanewon_id dan re-index no_urut untuk seluruh data_pilah_baris

UPDATE data_pilah_baris b
JOIN ref_kapanewon k ON LOWER(TRIM(b.nama_baris)) = LOWER(TRIM(k.nama)) COLLATE utf8mb4_unicode_ci
SET b.kapanewon_id = k.id, b.no_urut = k.id;

UPDATE data_pilah_baris b
JOIN ref_kalurahan l ON LOWER(TRIM(b.nama_baris)) = LOWER(TRIM(l.nama)) COLLATE utf8mb4_unicode_ci
SET b.kapanewon_id = l.kapanewon_id;

UPDATE data_pilah_baris b
JOIN ref_kalurahan l ON CAST(SUBSTRING_INDEX(b.kode_baris, '.', -1) AS UNSIGNED) = l.id
SET b.kapanewon_id = l.kapanewon_id
WHERE b.kapanewon_id IS NULL;
