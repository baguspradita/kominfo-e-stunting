-- =============================================================
-- 2026_09_26_01_replace_gender_with_stunting.sql
-- Pivot SIMDAGENAK: konten data gender diganti data dashboard stunting.
-- Logika/alur modul lama (FormatData, DataPilah, Verifikasi, Rekap,
-- Capaian, Export) TIDAK diubah; hanya isi tabelnya yang diganti.
--
-- Arah: stunting_* (hasil import F1-F7) -> data_pilah* (matriks modular).
-- Kode dataset tetap: ST91 Kabupaten, ST92 Kapanewon, ST93 Kalurahan,
-- ST94 Determinan, ST95 TPK (prefix 'ST' agar tidak tabrakan dengan
-- kode gender numerik 01-99). Guard idempoten via settings
-- 'stunting_pilah_seed_done' (DELETE destruktif & INSERT hanya jalan
-- sekali; setelah seed, semua kode 'ST%' dikecualikan dari DELETE).
-- =============================================================

-- 0) Sentinel guard re-run
SET @seeded := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_pilah_seed_done');

-- 1) Hapus data gender (hapus & ganti; arsip = basefw-sigas-export.sql + backup harian)
DELETE FROM data_pilah_cell WHERE @seeded = 0 AND (kode_data_pilah IS NULL OR kode_data_pilah NOT LIKE 'ST%');
DELETE FROM data_pilah_verifikasi WHERE @seeded = 0 AND kode_data_pilah NOT LIKE 'ST%';
DELETE FROM data_pilah_kolom WHERE @seeded = 0 AND kode_data_pilah NOT LIKE 'ST%';
DELETE FROM data_pilah_baris WHERE @seeded = 0 AND kode_data_pilah NOT LIKE 'ST%';
DELETE FROM data_pilah WHERE @seeded = 0 AND kode_data_pilah NOT LIKE 'ST%';
DELETE FROM data_per_format WHERE @seeded = 0;
DELETE FROM format_datagender WHERE @seeded = 0;
DELETE FROM mapping_matrix_unit WHERE @seeded = 0;
DELETE FROM indikator_has_sumberdata WHERE @seeded = 0;
DELETE FROM instansi_has_indikator WHERE @seeded = 0;
DELETE FROM instansi_has_sumberdata WHERE @seeded = 0;
DELETE FROM data_capaian_indikator WHERE @seeded = 0;
DELETE FROM data_per_tahun WHERE @seeded = 0;
DELETE FROM capaian_indikator WHERE @seeded = 0;
DELETE FROM ref_indikator WHERE @seeded = 0;
DELETE FROM ref_sub_aspek WHERE @seeded = 0;
DELETE FROM ref_aspek WHERE @seeded = 0;
DELETE FROM ref_kategori WHERE @seeded = 0;
DELETE FROM data_gender_umum WHERE @seeded = 0;
DELETE FROM data_per_instansi WHERE @seeded = 0;

-- 2) Daftar dataset stunting (data_pilah) — pemilik data: Dinas Kesehatan (ref_instansi 8)
INSERT INTO data_pilah (kode_data_pilah, judul_data_pilah, aktif, kode_instansi, instansi, header_baris)
SELECT s.kode, s.judul, 1, '8', 'Dinas Kesehatan', s.header_baris
FROM (
  SELECT 'ST91' AS kode, 'DATA STUNTING KABUPATEN SLEMAN (REKAP)' AS judul, 'Wilayah' AS header_baris
  UNION ALL SELECT 'ST92', 'DATA STUNTING PER KAPANEWON', 'Kapanewon'
  UNION ALL SELECT 'ST93', 'DATA STUNTING PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST94', 'DETERMINAN STUNTING PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST95', 'CAKUPAN PENDAMPINGAN TPK PER KAPANEWON', 'Kapanewon'
) s
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah p WHERE p.kode_data_pilah = s.kode);

-- 3) Definisi kolom metrik (data_pilah_kolom)
INSERT INTO data_pilah_kolom (kode_data_pilah, kode_kolom, nama_kolom, header_kolom, tipe_kolom, aktif)
SELECT s.kode_data_pilah, s.kode_kolom, s.nama_kolom, '', '0', 1
FROM (
  SELECT 'ST91' AS kode_data_pilah, 'ST91.prevalensi' AS kode_kolom, 'Prevalensi (%)' AS nama_kolom
  UNION ALL SELECT 'ST91', 'ST91.total_stunting', 'Total Stunting'
  UNION ALL SELECT 'ST91', 'ST91.total_new_stunting', 'Stunting Baru'
  UNION ALL SELECT 'ST91', 'ST91.total_krs', 'Total KRS'
  UNION ALL SELECT 'ST91', 'ST91.total_krs_sasaran', 'Sasaran KRS'
  UNION ALL SELECT 'ST92', 'ST92.prevalensi', 'Prevalensi (%)'
  UNION ALL SELECT 'ST92', 'ST92.stunting', 'Jumlah Stunting'
  UNION ALL SELECT 'ST92', 'ST92.new_stunting', 'Stunting Baru'
  UNION ALL SELECT 'ST92', 'ST92.krs_sasaran', 'Sasaran KRS'
  UNION ALL SELECT 'ST92', 'ST92.krs_tidak_berisiko', 'KRS Tidak Berisiko'
  UNION ALL SELECT 'ST92', 'ST92.krs', 'Jumlah KRS'
  UNION ALL SELECT 'ST92', 'ST92.penimbangan', 'Cakupan Penimbangan (%)'
  UNION ALL SELECT 'ST93', 'ST93.stunting', 'Jumlah Stunting'
  UNION ALL SELECT 'ST93', 'ST93.stunting_l', 'Stunting L'
  UNION ALL SELECT 'ST93', 'ST93.stunting_p', 'Stunting P'
  UNION ALL SELECT 'ST93', 'ST93.prevalensi', 'Prevalensi (%)'
  UNION ALL SELECT 'ST93', 'ST93.new_stunting', 'Stunting Baru'
  UNION ALL SELECT 'ST93', 'ST93.krs', 'Jumlah KRS'
  UNION ALL SELECT 'ST93', 'ST93.penimbangan', 'Cakupan Penimbangan (%)'
  UNION ALL SELECT 'ST94', 'ST94.stunting', 'Stunting'
  UNION ALL SELECT 'ST94', 'ST94.rokok_ada', 'Rumah Perokok (Ada)'
  UNION ALL SELECT 'ST94', 'ST94.jkn_tidak', 'Tidak Punya JKN'
  UNION ALL SELECT 'ST94', 'ST94.jamban_tidak', 'Jamban Tidak Layak'
  UNION ALL SELECT 'ST94', 'ST94.air_tidak', 'Air Bersih Tidak Layak'
  UNION ALL SELECT 'ST94', 'ST94.cacing_ya', 'Dapat Obat Cacing'
  UNION ALL SELECT 'ST94', 'ST94.imunisasi_tidak', 'Imunisasi Tidak Lengkap'
  UNION ALL SELECT 'ST94', 'ST94.kek_ya', 'KEK Ibu Hamil'
  UNION ALL SELECT 'ST94', 'ST94.penyakit_ada', 'Penyakit Penyerta'
  UNION ALL SELECT 'ST94', 'ST94.ktd_ya', 'KTD'
  UNION ALL SELECT 'ST94', 'ST94.bblr_ya', 'BBLR'
  UNION ALL SELECT 'ST94', 'ST94.prematur_ya', 'Prematur'
  UNION ALL SELECT 'ST94', 'ST94.asupan_inadekuat', 'Asupan Tidak Adekuat'
  UNION ALL SELECT 'ST95', 'ST95.catin', 'Cakupan Catin (%)'
  UNION ALL SELECT 'ST95', 'ST95.bumil', 'Cakupan Bumil (%)'
  UNION ALL SELECT 'ST95', 'ST95.bufas', 'Cakupan Bufas (%)'
  UNION ALL SELECT 'ST95', 'ST95.baduta', 'Cakupan Baduta (%)'
  UNION ALL SELECT 'ST95', 'ST95.balita', 'Cakupan Balita (%)'
) s
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_kolom k WHERE k.kode_kolom = s.kode_kolom);

-- 4) Baris wilayah (data_pilah_baris) — kode_baris = <dataset>.<id wilayah>
INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT 'ST91', 1, 'ST91.1', 'Kabupaten Sleman', 1
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_baris b WHERE b.kode_baris = 'ST91.1');

INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT 'ST92', r.n, CONCAT('ST92.', r.id), r.nama, 1
FROM (
  SELECT id, nama, ROW_NUMBER() OVER (ORDER BY nama) AS n
  FROM ref_kapanewon
) r
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_baris b WHERE b.kode_baris = CONCAT('ST92.', r.id));

INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT 'ST93', r.n, CONCAT('ST93.', r.id), r.nama, 1
FROM (
  SELECT id, nama, ROW_NUMBER() OVER (ORDER BY nama) AS n
  FROM ref_kalurahan
) r
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_baris b WHERE b.kode_baris = CONCAT('ST93.', r.id));

INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT 'ST94', r.n, CONCAT('ST94.', r.id), r.nama, 1
FROM (
  SELECT id, nama, ROW_NUMBER() OVER (ORDER BY nama) AS n
  FROM ref_kalurahan
) r
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_baris b WHERE b.kode_baris = CONCAT('ST94.', r.id));

INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT 'ST95', r.n, CONCAT('ST95.', r.id), r.nama, 1
FROM (
  SELECT id, nama, ROW_NUMBER() OVER (ORDER BY nama) AS n
  FROM ref_kapanewon
) r
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_baris b WHERE b.kode_baris = CONCAT('ST95.', r.id));

-- 5) Sel matriks (data_pilah_cell) — unpivot dari tabel stunting_*
-- 5a. Kabupaten (ST91)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT u.tahun, 'ST91.1', u.kode_kolom, u.val, 'ST91', 0
FROM (
  SELECT tahun, 'ST91.prevalensi' AS kode_kolom, CAST(prevalensi AS DOUBLE) AS val FROM stunting_kabupaten WHERE prevalensi IS NOT NULL
  UNION ALL SELECT tahun, 'ST91.total_stunting', CAST(total_stunting AS DOUBLE) FROM stunting_kabupaten WHERE total_stunting IS NOT NULL
  UNION ALL SELECT tahun, 'ST91.total_new_stunting', CAST(total_new_stunting AS DOUBLE) FROM stunting_kabupaten WHERE total_new_stunting IS NOT NULL
  UNION ALL SELECT tahun, 'ST91.total_krs', CAST(total_krs AS DOUBLE) FROM stunting_kabupaten WHERE total_krs IS NOT NULL
  UNION ALL SELECT tahun, 'ST91.total_krs_sasaran', CAST(total_krs_sasaran AS DOUBLE) FROM stunting_kabupaten WHERE total_krs_sasaran IS NOT NULL
) u
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell c
    WHERE c.kode_data_pilah = 'ST91' AND c.tahun = u.tahun AND c.kode_kolom = u.kode_kolom AND c.kode_baris = 'ST91.1');

-- 5b. Kapanewon (ST92)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT u.tahun, u.kode_baris, u.kode_kolom, u.val, 'ST92', 0
FROM (
  SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id) AS kode_baris, 'ST92.prevalensi' AS kode_kolom, CAST(t.prevalensi AS DOUBLE) AS val FROM stunting_kapanewon_tahun t WHERE t.prevalensi IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.stunting', CAST(t.stunting AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.stunting IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.new_stunting', CAST(t.new_stunting AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.new_stunting IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.krs_sasaran', CAST(t.krs_sasaran AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.krs_sasaran IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.krs_tidak_berisiko', CAST(t.krs_tidak_berisiko AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.krs_tidak_berisiko IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.krs', CAST(t.krs AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.krs IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST92.', t.kapanewon_id), 'ST92.penimbangan', CAST(t.penimbangan AS DOUBLE) FROM stunting_kapanewon_tahun t WHERE t.penimbangan IS NOT NULL
) u
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell c
    WHERE c.kode_data_pilah = 'ST92' AND c.tahun = u.tahun AND c.kode_kolom = u.kode_kolom AND c.kode_baris = u.kode_baris);

-- 5c. Kalurahan (ST93)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT u.tahun, u.kode_baris, u.kode_kolom, u.val, 'ST93', 0
FROM (
  SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id) AS kode_baris, 'ST93.stunting' AS kode_kolom, CAST(t.stunting AS DOUBLE) AS val FROM stunting_kalurahan_tahun t WHERE t.stunting IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.stunting_l', CAST(t.stunting_l AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.stunting_l IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.stunting_p', CAST(t.stunting_p AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.stunting_p IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.prevalensi', CAST(t.prevalensi AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.prevalensi IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.new_stunting', CAST(t.new_stunting AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.new_stunting IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.krs', CAST(t.krs AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.krs IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST93.', t.kalurahan_id), 'ST93.penimbangan', CAST(t.penimbangan AS DOUBLE) FROM stunting_kalurahan_tahun t WHERE t.penimbangan IS NOT NULL
) u
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell c
    WHERE c.kode_data_pilah = 'ST93' AND c.tahun = u.tahun AND c.kode_kolom = u.kode_kolom AND c.kode_baris = u.kode_baris);

-- 5d. Determinan (ST94)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT u.tahun, u.kode_baris, u.kode_kolom, u.val, 'ST94', 0
FROM (
  SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id) AS kode_baris, 'ST94.stunting' AS kode_kolom, CAST(t.stunting AS DOUBLE) AS val FROM stunting_determinan t WHERE t.stunting IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.rokok_ada', CAST(t.rokok_ada AS DOUBLE) FROM stunting_determinan t WHERE t.rokok_ada IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.jkn_tidak', CAST(t.jkn_tidak AS DOUBLE) FROM stunting_determinan t WHERE t.jkn_tidak IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.jamban_tidak', CAST(t.jamban_tidak AS DOUBLE) FROM stunting_determinan t WHERE t.jamban_tidak IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.air_tidak', CAST(t.air_tidak AS DOUBLE) FROM stunting_determinan t WHERE t.air_tidak IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.cacing_ya', CAST(t.cacing_ya AS DOUBLE) FROM stunting_determinan t WHERE t.cacing_ya IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.imunisasi_tidak', CAST(t.imunisasi_tidak AS DOUBLE) FROM stunting_determinan t WHERE t.imunisasi_tidak IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.kek_ya', CAST(t.kek_ya AS DOUBLE) FROM stunting_determinan t WHERE t.kek_ya IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.penyakit_ada', CAST(t.penyakit_ada AS DOUBLE) FROM stunting_determinan t WHERE t.penyakit_ada IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.ktd_ya', CAST(t.ktd_ya AS DOUBLE) FROM stunting_determinan t WHERE t.ktd_ya IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.bblr_ya', CAST(t.bblr_ya AS DOUBLE) FROM stunting_determinan t WHERE t.bblr_ya IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.prematur_ya', CAST(t.prematur_ya AS DOUBLE) FROM stunting_determinan t WHERE t.prematur_ya IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST94.', t.kalurahan_id), 'ST94.asupan_inadekuat', CAST(t.asupan_inadekuat AS DOUBLE) FROM stunting_determinan t WHERE t.asupan_inadekuat IS NOT NULL
) u
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell c
    WHERE c.kode_data_pilah = 'ST94' AND c.tahun = u.tahun AND c.kode_kolom = u.kode_kolom AND c.kode_baris = u.kode_baris);

-- 5e. TPK (ST95)
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT u.tahun, u.kode_baris, u.kode_kolom, u.val, 'ST95', 0
FROM (
  SELECT t.tahun, CONCAT('ST95.', t.kapanewon_id) AS kode_baris, 'ST95.catin' AS kode_kolom, CAST(t.catin AS DOUBLE) AS val FROM stunting_tpk t WHERE t.catin IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST95.', t.kapanewon_id), 'ST95.bumil', CAST(t.bumil AS DOUBLE) FROM stunting_tpk t WHERE t.bumil IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST95.', t.kapanewon_id), 'ST95.bufas', CAST(t.bufas AS DOUBLE) FROM stunting_tpk t WHERE t.bufas IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST95.', t.kapanewon_id), 'ST95.baduta', CAST(t.baduta AS DOUBLE) FROM stunting_tpk t WHERE t.baduta IS NOT NULL
  UNION ALL SELECT t.tahun, CONCAT('ST95.', t.kapanewon_id), 'ST95.balita', CAST(t.balita AS DOUBLE) FROM stunting_tpk t WHERE t.balita IS NOT NULL
) u
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell c
    WHERE c.kode_data_pilah = 'ST95' AND c.tahun = u.tahun AND c.kode_kolom = u.kode_kolom AND c.kode_baris = u.kode_baris);

-- 6) Verifikasi awal (data hasil import dianggap terverifikasi sistem,
--    supaya langsung terbit & mengikuti alur kunci-data modul lama)
INSERT INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by, operator_status)
SELECT c.kode_data_pilah, 0, c.tahun, 1, NOW(), 'system', 2
FROM (
  SELECT DISTINCT kode_data_pilah, tahun FROM data_pilah_cell WHERE kode_data_pilah LIKE 'ST%'
) c
WHERE @seeded = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_verifikasi v
    WHERE v.kode_data_pilah = c.kode_data_pilah AND v.id_instansi = 0 AND v.tahun = c.tahun);

-- 7) Tahun berjalan stunting diaktifkan
UPDATE ref_tahun SET aktif = 1
WHERE @seeded = 0 AND tahun IN (2023, 2024, 2025, 2026);

-- 7b) Atribut wilayah determinan (puskesmas & nama kecamatan warisan sumber)
--     dipindah ke master ref_kalurahan; kolom ber-guard agar idempoten.
SET @addcol := IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ref_kalurahan' AND COLUMN_NAME = 'puskesmas') = 0,
  "ALTER TABLE ref_kalurahan ADD COLUMN puskesmas varchar(8) DEFAULT NULL",
  "SELECT 1");
PREPARE s FROM @addcol; EXECUTE s; DEALLOCATE PREPARE s;

SET @addcol := IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'ref_kalurahan' AND COLUMN_NAME = 'kecamatan_legacy') = 0,
  "ALTER TABLE ref_kalurahan ADD COLUMN kecamatan_legacy varchar(80) DEFAULT NULL",
  "SELECT 1");
PREPARE s FROM @addcol; EXECUTE s; DEALLOCATE PREPARE s;

UPDATE ref_kalurahan k
JOIN (
  SELECT kalurahan_id, MIN(puskesmas) AS puskesmas, MIN(kecamatan_raw) AS kecamatan_raw
  FROM stunting_determinan
  WHERE puskesmas IS NOT NULL OR kecamatan_raw IS NOT NULL
  GROUP BY kalurahan_id
) d ON d.kalurahan_id = k.id
SET k.puskesmas = d.puskesmas, k.kecamatan_legacy = d.kecamatan_raw
WHERE @seeded = 0;

-- 8) Tandai seed selesai (sentinel)
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_pilah_seed_done', '1', 'Guard seed stunting ke data_pilah (2026_09_26_01); jangan diubah agar migration tetap idempoten'
WHERE @seeded = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_pilah_seed_done');
