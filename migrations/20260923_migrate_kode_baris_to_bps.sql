-- ============================================================================
-- Migration: 20260923_migrate_kode_baris_to_bps.sql
-- Description: Standardisasi kode wilayah Kapanewon dan Kalurahan pada
--              data_pilah_baris dan data_pilah_cell ke format kode BPS resmi.
--
-- Format target:
--   - Kabupaten (ST91): ST91.3404
--   - Kapanewon (ST921..ST926, ST95): ST92x.3404xxx (7 digit BPS)
--   - Kalurahan (ST931..ST935, ST94): ST93x.3404xxxxxx / ST94.3404xxxxxx (10 digit BPS)
--
-- Transaksional & Atomik.
-- ============================================================================

START TRANSACTION;

-- 1. Buat tabel pemetaan sementara
DROP TEMPORARY TABLE IF EXISTS tmp_baris_map;
CREATE TEMPORARY TABLE tmp_baris_map (
    id_data_pilah_baris BIGINT PRIMARY KEY,
    kode_data_pilah VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    old_kode_baris VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    new_kode_baris VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    new_kapanewon_id INT NOT NULL,
    KEY idx_lookup (kode_data_pilah, old_kode_baris)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Pemetaan ST91 (Kabupaten Sleman -> 3404)
INSERT INTO tmp_baris_map (id_data_pilah_baris, kode_data_pilah, old_kode_baris, new_kode_baris, new_kapanewon_id)
SELECT b.id_data_pilah_baris, b.kode_data_pilah, b.kode_baris, CONCAT(b.kode_data_pilah, '.3404'), COALESCE(b.kapanewon_id, 1)
FROM data_pilah_baris b
WHERE b.kode_data_pilah = 'ST91';

-- 3. Pemetaan Kapanewon (ST921, ST922, ST923, ST924, ST925, ST926, ST95)
INSERT INTO tmp_baris_map (id_data_pilah_baris, kode_data_pilah, old_kode_baris, new_kode_baris, new_kapanewon_id)
SELECT b.id_data_pilah_baris, b.kode_data_pilah, b.kode_baris, CONCAT(b.kode_data_pilah, '.', k.kode_bps), k.id
FROM data_pilah_baris b
JOIN ref_kapanewon k ON (b.kapanewon_id = k.id OR LOWER(TRIM(b.nama_baris)) = LOWER(TRIM(k.nama)) COLLATE utf8mb4_unicode_ci)
WHERE b.kode_data_pilah IN ('ST921', 'ST922', 'ST923', 'ST924', 'ST925', 'ST926', 'ST95');

-- 4. Pemetaan Kalurahan (ST931, ST932, ST933, ST934, ST935, ST94)
INSERT INTO tmp_baris_map (id_data_pilah_baris, kode_data_pilah, old_kode_baris, new_kode_baris, new_kapanewon_id)
SELECT b.id_data_pilah_baris, b.kode_data_pilah, b.kode_baris, CONCAT(b.kode_data_pilah, '.', l.kode_bps), l.kapanewon_id
FROM data_pilah_baris b
JOIN ref_kalurahan l ON (
    LOWER(REPLACE(b.nama_baris, ' ', '')) = LOWER(REPLACE(l.nama, ' ', '')) COLLATE utf8mb4_unicode_ci
    OR LOWER(TRIM(b.nama_baris)) = LOWER(TRIM(l.nama)) COLLATE utf8mb4_unicode_ci
)
WHERE b.kode_data_pilah IN ('ST931', 'ST932', 'ST933', 'ST934', 'ST935', 'ST94');

-- 5. Update data_pilah_cell terlebih dahulu
UPDATE data_pilah_cell c
JOIN tmp_baris_map m ON c.kode_data_pilah = m.kode_data_pilah AND c.kode_baris = m.old_kode_baris
SET c.kode_baris = m.new_kode_baris;

-- 6. Update data_pilah_baris (kode_baris dan kapanewon_id)
UPDATE data_pilah_baris b
JOIN tmp_baris_map m ON b.id_data_pilah_baris = m.id_data_pilah_baris
SET b.kode_baris = m.new_kode_baris,
    b.kapanewon_id = m.new_kapanewon_id;

-- 7. Bersihkan tabel temporary
DROP TEMPORARY TABLE IF EXISTS tmp_baris_map;

COMMIT;
