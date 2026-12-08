-- =============================================================
-- 2026_09_26_09_split_stunting_matrices.sql
-- Pecah matriks wide ST92 (kapanewon) & ST93 (kalurahan) menjadi
-- dataset per metrik agar daftar matriks mengikuti panel
-- "DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN":
--   ST921 Jumlah Anak Stunting Per Kapanewon           (stunting)
--   ST922 Prevalensi Stunting (%) Per Kapanewon        (prevalensi)
--   ST923 Anak Stunting Baru Per Kapanewon             (new_stunting)
--   ST924 Keluarga Risiko Stunting (KRS) Per Kapanewon (krs, krs_sasaran, krs_tidak_berisiko)
--   ST925 Cakupan Penimbangan Balita Posyandu (D/S) (%) Per Kapanewon (penimbangan)
--   ST931..ST935 versi "Per Kalurahan" (stunting+L/P, prevalensi,
--         new_stunting, krs, penimbangan)
-- ST91/ST94/ST95 tetap. Sel & verifikasi diturunkan dari data lama
-- (konservasi angka, tanpa input ulang); ST92/ST93 lama DIHAPUS
-- setelah split. Guard sentinel 'stunting_matrix_split_done'.
-- =============================================================

SET @split := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_matrix_split_done');

-- 1) Dataset baru (data_pilah)
INSERT INTO data_pilah (kode_data_pilah, judul_data_pilah, aktif, kode_instansi, instansi, header_baris)
SELECT s.kode, s.judul, 1, '8', 'Dinas Kesehatan', s.hdr
FROM (
  SELECT 'ST921' AS kode, 'JUMLAH ANAK STUNTING PER KAPANEWON' AS judul, 'Kapanewon' AS hdr
  UNION ALL SELECT 'ST922', 'PREVALENSI STUNTING (%) PER KAPANEWON', 'Kapanewon'
  UNION ALL SELECT 'ST923', 'ANAK STUNTING BARU PER KAPANEWON', 'Kapanewon'
  UNION ALL SELECT 'ST924', 'KELUARGA RISIKO STUNTING (KRS) PER KAPANEWON', 'Kapanewon'
  UNION ALL SELECT 'ST925', 'CAKUPAN PENIMBANGAN BALITA POSYANDU (D/S) (%) PER KAPANEWON', 'Kapanewon'
  UNION ALL SELECT 'ST931', 'JUMLAH ANAK STUNTING PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST932', 'PREVALENSI STUNTING (%) PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST933', 'ANAK STUNTING BARU PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST934', 'KELUARGA RISIKO STUNTING (KRS) PER KALURAHAN', 'Kalurahan'
  UNION ALL SELECT 'ST935', 'CAKUPAN PENIMBANGAN BALITA POSYANDU (D/S) (%) PER KALURAHAN', 'Kalurahan'
) s
WHERE @split = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah p WHERE p.kode_data_pilah = s.kode);

-- 2) Definisi kolom metrik per dataset baru
INSERT INTO data_pilah_kolom (kode_data_pilah, kode_kolom, nama_kolom, header_kolom, tipe_kolom, aktif)
SELECT s.ds, s.kolom, s.nama, '', '0', 1
FROM (
  SELECT 'ST921' AS ds, 'ST921.stunting' AS kolom, 'Jumlah Anak Stunting' AS nama
  UNION ALL SELECT 'ST922', 'ST922.prevalensi', 'Prevalensi Stunting (%)'
  UNION ALL SELECT 'ST923', 'ST923.new_stunting', 'Anak Stunting Baru'
  UNION ALL SELECT 'ST924', 'ST924.krs', 'Keluarga Risiko Stunting (KRS)'
  UNION ALL SELECT 'ST924', 'ST924.krs_sasaran', 'Sasaran KRS'
  UNION ALL SELECT 'ST924', 'ST924.krs_tidak_berisiko', 'KRS Tidak Berisiko'
  UNION ALL SELECT 'ST925', 'ST925.penimbangan', 'Cakupan Penimbangan Balita Posyandu (D/S) (%)'
  UNION ALL SELECT 'ST931', 'ST931.stunting', 'Jumlah Anak Stunting'
  UNION ALL SELECT 'ST931', 'ST931.stunting_l', 'Anak Stunting L'
  UNION ALL SELECT 'ST931', 'ST931.stunting_p', 'Anak Stunting P'
  UNION ALL SELECT 'ST932', 'ST932.prevalensi', 'Prevalensi Stunting (%)'
  UNION ALL SELECT 'ST933', 'ST933.new_stunting', 'Anak Stunting Baru'
  UNION ALL SELECT 'ST934', 'ST934.krs', 'Keluarga Risiko Stunting (KRS)'
  UNION ALL SELECT 'ST935', 'ST935.penimbangan', 'Cakupan Penimbangan Balita Posyandu (D/S) (%)'
) s
WHERE @split = 0
  AND NOT EXISTS (SELECT 1 FROM data_pilah_kolom k WHERE k.kode_kolom = s.kolom);

-- 3) Baris wilayah tiap dataset baru (turunan baris ST92/ST93 lama, id sama)
INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
SELECT m.ds, b.no_urut, CONCAT(m.ds, '.', SUBSTRING_INDEX(b.kode_baris, '.', -1)), b.nama_baris, 1
FROM (
  SELECT 'ST921' AS ds, 'ST92' AS src
  UNION ALL SELECT 'ST922', 'ST92'
  UNION ALL SELECT 'ST923', 'ST92'
  UNION ALL SELECT 'ST924', 'ST92'
  UNION ALL SELECT 'ST925', 'ST92'
  UNION ALL SELECT 'ST931', 'ST93'
  UNION ALL SELECT 'ST932', 'ST93'
  UNION ALL SELECT 'ST933', 'ST93'
  UNION ALL SELECT 'ST934', 'ST93'
  UNION ALL SELECT 'ST935', 'ST93'
) m
JOIN (SELECT kode_data_pilah, no_urut, kode_baris, nama_baris FROM data_pilah_baris WHERE kode_data_pilah IN ('ST92', 'ST93')) b
  ON b.kode_data_pilah = m.src
WHERE @split = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_baris x
    WHERE x.kode_baris = CONCAT(m.ds, '.', SUBSTRING_INDEX(b.kode_baris, '.', -1)));

-- 4) Sel: pindahkan per kolom lama ke dataset/kolom baru
INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
SELECT c.tahun,
       CONCAT(m.ds, '.', SUBSTRING_INDEX(c.kode_baris, '.', -1)),
       m.kolom, c.val, m.ds, 0
FROM (
  SELECT 'ST921' AS ds, 'ST921.stunting' AS kolom, 'ST92.stunting' AS old_kolom
  UNION ALL SELECT 'ST922', 'ST922.prevalensi', 'ST92.prevalensi'
  UNION ALL SELECT 'ST923', 'ST923.new_stunting', 'ST92.new_stunting'
  UNION ALL SELECT 'ST924', 'ST924.krs', 'ST92.krs'
  UNION ALL SELECT 'ST924', 'ST924.krs_sasaran', 'ST92.krs_sasaran'
  UNION ALL SELECT 'ST924', 'ST924.krs_tidak_berisiko', 'ST92.krs_tidak_berisiko'
  UNION ALL SELECT 'ST925', 'ST925.penimbangan', 'ST92.penimbangan'
  UNION ALL SELECT 'ST931', 'ST931.stunting', 'ST93.stunting'
  UNION ALL SELECT 'ST931', 'ST931.stunting_l', 'ST93.stunting_l'
  UNION ALL SELECT 'ST931', 'ST931.stunting_p', 'ST93.stunting_p'
  UNION ALL SELECT 'ST932', 'ST932.prevalensi', 'ST93.prevalensi'
  UNION ALL SELECT 'ST933', 'ST933.new_stunting', 'ST93.new_stunting'
  UNION ALL SELECT 'ST934', 'ST934.krs', 'ST93.krs'
  UNION ALL SELECT 'ST935', 'ST935.penimbangan', 'ST93.penimbangan'
) m
JOIN (SELECT tahun, kode_baris, kode_kolom, val FROM data_pilah_cell WHERE kode_data_pilah IN ('ST92', 'ST93')) c
  ON c.kode_kolom = m.old_kolom
WHERE @split = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_cell x
    WHERE x.kode_data_pilah = m.ds AND x.tahun = c.tahun
      AND x.kode_kolom = m.kolom
      AND x.kode_baris = CONCAT(m.ds, '.', SUBSTRING_INDEX(c.kode_baris, '.', -1)));

-- 5) Verifikasi: salin tahun terverifikasi ST92/ST93 ke tiap dataset anggotanya
INSERT INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by, operator_status)
SELECT DISTINCT m.ds, v.id_instansi, v.tahun, 1, v.verified_at, 'system', v.operator_status
FROM (
  SELECT 'ST921' AS ds, 'ST92' AS src
  UNION ALL SELECT 'ST922', 'ST92'
  UNION ALL SELECT 'ST923', 'ST92'
  UNION ALL SELECT 'ST924', 'ST92'
  UNION ALL SELECT 'ST925', 'ST92'
  UNION ALL SELECT 'ST931', 'ST93'
  UNION ALL SELECT 'ST932', 'ST93'
  UNION ALL SELECT 'ST933', 'ST93'
  UNION ALL SELECT 'ST934', 'ST93'
  UNION ALL SELECT 'ST935', 'ST93'
) m
JOIN (SELECT kode_data_pilah, id_instansi, tahun, verified_at, operator_status FROM data_pilah_verifikasi WHERE kode_data_pilah IN ('ST92', 'ST93')) v
  ON v.kode_data_pilah = m.src
WHERE @split = 0
  AND NOT EXISTS (
    SELECT 1 FROM data_pilah_verifikasi x
    WHERE x.kode_data_pilah = m.ds AND x.tahun = v.tahun);

-- 6) Hapus matriks wide lama ST92/ST93 (setelah split; hanya jalan sekali)
DELETE c FROM data_pilah_cell c
WHERE @split = 0 AND c.kode_data_pilah IN ('ST92', 'ST93');
DELETE v FROM data_pilah_verifikasi v
WHERE @split = 0 AND v.kode_data_pilah IN ('ST92', 'ST93');
DELETE k FROM data_pilah_kolom k
WHERE @split = 0 AND k.kode_data_pilah IN ('ST92', 'ST93');
DELETE b FROM data_pilah_baris b
WHERE @split = 0 AND b.kode_data_pilah IN ('ST92', 'ST93');
DELETE p FROM data_pilah p
WHERE @split = 0 AND p.kode_data_pilah IN ('ST92', 'ST93');

-- 7) Sentinel selesai
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'stunting_matrix_split_done', '1', 'Guard split ST92/ST93 -> ST92x/ST93x (2026_09_26_09); jangan diubah agar migration tetap idempoten'
WHERE @split = 0
  AND NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'stunting_matrix_split_done');
