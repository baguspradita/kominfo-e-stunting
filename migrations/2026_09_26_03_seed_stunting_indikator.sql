-- =============================================================
-- 2026_09_26_03_seed_stunting_indikator.sql
-- Sistem indikator (Kategori->Aspek->SubAspek->Indikator) + Capaian
-- diisi konten stunting, mengikuti alur modul lama. Data bulan per
-- sumber memakai angka matriks ST9x (snapshot = bulan 12/kumulatif),
-- hanya untuk tahun yang TERVERIFIKASI, sehingga tetap sinkron dengan
-- publish dashboard.
--
-- Sumber rumus: capaian_indikator (json_rumus/operasi_math_query) TIDAK
-- diisi otomatis — admin menyusun rumus lewat modul HitungRumus seperti
-- semula; seed menyiapkan bahan bakunya (sumber data + indikator).
-- Idempoten: DELETE by kode_sumberdata/kode prefix lalu INSERT ulang
-- setiap run (boleh dijalankan berkala utk refresh angka).
-- =============================================================

-- 1) Sumber data stunting (dipakai dropdown Sumber Data & modul HitungRumus)
DELETE FROM data_per_tahun WHERE kode_sumberdata IN ('STKAP01','STKAP02','STKAP03','STKAP04','STKAP05','STKAP06','STKAP07','STKAL01','STKAL02','STKAB01','STKAB02','STKAB03','STKAB04','STKAB05','STTPK01','STTPK02','STTPK03','STTPK04','STTPK05');
DELETE FROM sumber_data WHERE kode_sumberdata LIKE 'ST%';

INSERT INTO sumber_data (kode_sumberdata, nama_sumberdata) VALUES
('STKAP01', 'Jumlah Balita Stunting per Kapanewon'),
('STKAP02', 'Jumlah Kasus Stunting Baru per Kapanewon'),
('STKAP03', 'Jumlah KRS (Keluarga Risiko Stunting) per Kapanewon'),
('STKAP04', 'Sasaran KRS per Kapanewon'),
('STKAP05', 'KRS Tidak Berisiko per Kapanewon'),
('STKAP06', 'Cakupan Penimbangan Balita (%) per Kapanewon'),
('STKAP07', 'Prevalensi Stunting (%) per Kapanewon'),
('STKAL01', 'Jumlah Balita Stunting per Kalurahan'),
('STKAL02', 'Cakupan Penimbangan Balita (%) per Kalurahan'),
('STKAB01', 'Prevalensi Stunting Kabupaten (%)'),
('STKAB02', 'Total Balita Stunting Kabupaten'),
('STKAB03', 'Total Kasus Stunting Baru Kabupaten'),
('STKAB04', 'Total KRS Kabupaten'),
('STKAB05', 'Sasaran KRS Kabupaten'),
('STTPK01', 'Cakupan Pendampingan TPK Calon Pengantin (%)'),
('STTPK02', 'Cakupan Pendampingan TPK Ibu Hamil (%)'),
('STTPK03', 'Cakupan Pendampingan TPK Ibu Nifas (%)'),
('STTPK04', 'Cakupan Pendampingan TPK Baduta (%)'),
('STTPK05', 'Cakupan Pendampingan TPK Balita (%)');

-- 2) data_per_tahun dari matriks ST9x (tahun terverifikasi saja; bulan 12 = angka tahunan)
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP01', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.stunting';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP02', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.new_stunting';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP03', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.krs';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP04', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.krs_sasaran';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP05', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.krs_tidak_berisiko';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP06', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.penimbangan';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAP07', 12, 1, 'Snapshot tahunan dari matriks ST92 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST92' AND c.kode_kolom = 'ST92.prevalensi';

INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, SUM(c.val), 'STKAL01', 12, 1, 'Agregat kalurahan dari matriks ST93 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST93' AND c.kode_kolom = 'ST93.stunting' GROUP BY c.tahun;
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 2), 'STKAL02', 12, 1, 'Agregat kalurahan dari matriks ST93 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST93' AND c.kode_kolom = 'ST93.penimbangan' GROUP BY c.tahun;

INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAB01', 12, 1, 'Snapshot tahunan dari matriks ST91 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST91' AND c.kode_kolom = 'ST91.prevalensi';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAB02', 12, 1, 'Snapshot tahunan dari matriks ST91 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST91' AND c.kode_kolom = 'ST91.total_stunting';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAB03', 12, 1, 'Snapshot tahunan dari matriks ST91 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST91' AND c.kode_kolom = 'ST91.total_new_stunting';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAB04', 12, 1, 'Snapshot tahunan dari matriks ST91 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST91' AND c.kode_kolom = 'ST91.total_krs';
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, c.val, 'STKAB05', 12, 1, 'Snapshot tahunan dari matriks ST91 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST91' AND c.kode_kolom = 'ST91.total_krs_sasaran';

INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 1), 'STTPK01', 12, 1, 'Rata-rata kapanewon dari matriks ST95 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST95' AND c.kode_kolom = 'ST95.catin' GROUP BY c.tahun;
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 1), 'STTPK02', 12, 1, 'Rata-rata kapanewon dari matriks ST95 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST95' AND c.kode_kolom = 'ST95.bumil' GROUP BY c.tahun;
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 1), 'STTPK03', 12, 1, 'Rata-rata kapanewon dari matriks ST95 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST95' AND c.kode_kolom = 'ST95.bufas' GROUP BY c.tahun;
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 1), 'STTPK04', 12, 1, 'Rata-rata kapanewon dari matriks ST95 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST95' AND c.kode_kolom = 'ST95.baduta' GROUP BY c.tahun;
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT c.tahun, ROUND(AVG(c.val), 1), 'STTPK05', 12, 1, 'Rata-rata kapanewon dari matriks ST95 (publish dashboard)'
FROM data_pilah_cell c
  JOIN data_pilah_verifikasi v ON v.kode_data_pilah = c.kode_data_pilah AND v.tahun = c.tahun AND v.is_verified = 1
WHERE c.kode_data_pilah = 'ST95' AND c.kode_kolom = 'ST95.balita' GROUP BY c.tahun;

-- 3) Hierarki indikator (ref_kategori -> ref_aspek -> ref_sub_aspek -> ref_indikator)
DELETE FROM ref_indikator WHERE kode_kategori = '09';
DELETE FROM ref_sub_aspek WHERE kode_aspek LIKE '09.%';
DELETE FROM ref_aspek WHERE kode_kategori = '09';
DELETE FROM ref_kategori WHERE kode_kategori = '09';

INSERT INTO ref_kategori (kode_kategori, nama_kategori) VALUES
('09', 'Penurunan Stunting');

INSERT INTO ref_aspek (kode_kategori, kode_aspek, nama_aspek) VALUES
('09', '09.01', 'Status Gizi Balita'),
('09', '09.02', 'Determinan Stunting'),
('09', '09.03', 'Intervensi & Pendampingan');

INSERT INTO ref_sub_aspek (kode_kategori, kode_aspek, kode_sub_aspek, sub_aspek) VALUES
('09', '09.01', '09.01.01', 'Prevalensi & Penemuan Kasus'),
('09', '09.01', '09.01.02', 'Keluarga Risiko Stunting (KRS)'),
('09', '09.02', '09.02.01', 'Perilaku & Lingkungan'),
('09', '09.02', '09.02.02', 'Kesehatan Ibu & Anak'),
('09', '09.02', '09.02.03', 'Kondisi Klinis Bayi'),
('09', '09.03', '09.03.01', 'Cakupan Penimbangan'),
('09', '09.03', '09.03.02', 'Pendampingan TPK');

INSERT INTO ref_indikator (kode_kategori, kode_aspek, kode_sub_aspek, kode_indikator, nama_indikator, satuan) VALUES
('09', '09.01', '09.01.01', '01', 'Prevalensi Stunting Kabupaten', '%'),
('09', '09.01', '09.01.01', '02', 'Jumlah Balita Stunting', 'anak'),
('09', '09.01', '09.01.01', '03', 'Jumlah Kasus Stunting Baru', 'anak'),
('09', '09.01', '09.01.02', '04', 'Jumlah KRS', 'KK'),
('09', '09.01', '09.01.02', '05', 'Sasaran KRS', 'KK'),
('09', '09.02', '09.02.01', '06', 'Rumah Tangga Perokok', 'KK'),
('09', '09.02', '09.02.01', '07', 'Warga Tidak Punya JKN', 'jiwa'),
('09', '09.02', '09.02.01', '08', 'Rumah Tanpa Jamban Layak', 'KK'),
('09', '09.02', '09.02.01', '09', 'Rumah Tanpa Air Bersih Layak', 'KK'),
('09', '09.02', '09.02.02', '10', 'Balita Dapat Obat Cacing', 'anak'),
('09', '09.02', '09.02.02', '11', 'Imunisasi Tidak Lengkap', 'anak'),
('09', '09.02', '09.02.02', '12', 'Ibu Hamil KEK', 'ibu'),
('09', '09.02', '09.02.02', '13', 'Penyakit Penyerta', 'kasus'),
('09', '09.02', '09.02.03', '14', 'Kecelakaan Kerja pada Ibu Hamil (KTD)', 'kasus'),
('09', '09.02', '09.02.03', '15', 'Bayi BBLR', 'bayi'),
('09', '09.02', '09.02.03', '16', 'Bayi Prematur', 'bayi'),
('09', '09.02', '09.02.03', '17', 'Balita Asupan Tidak Adekuat', 'anak'),
('09', '09.03', '09.03.01', '18', 'Cakupan Penimbangan Balita', '%'),
('09', '09.03', '09.03.01', '19', 'Prevalensi Stunting Kapanewon', '%'),
('09', '09.03', '09.03.02', '20', 'Cakupan Pendampingan TPK Calon Pengantin', '%'),
('09', '09.03', '09.03.02', '21', 'Cakupan Pendampingan TPK Ibu Hamil', '%'),
('09', '09.03', '09.03.02', '22', 'Cakupan Pendampingan TPK Ibu Nifas', '%'),
('09', '09.03', '09.03.02', '23', 'Cakupan Pendampingan TPK Baduta', '%'),
('09', '09.03', '09.03.02', '24', 'Cakupan Pendampingan TPK Balita', '%');

-- 4) Capaian indikator (tabel kerja modul Capaian Indikator & Hitung Rumus)
DELETE FROM data_capaian_indikator WHERE kode_indikator LIKE '09.%';
DELETE FROM capaian_indikator WHERE kode_indikator LIKE '09.%';

INSERT INTO capaian_indikator (kode_indikator, indikator, satuan, level, input_date, user_input)
SELECT CONCAT(a.kode_sub_aspek, '.', i.kode_indikator), i.nama_indikator, i.satuan,
       3, NOW(), 'system'
FROM ref_indikator i
JOIN ref_sub_aspek a ON a.kode_sub_aspek = i.kode_sub_aspek
WHERE i.kode_kategori = '09';
