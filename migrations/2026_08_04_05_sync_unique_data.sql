-- Prosedur Patch Sinkronisasi Data Unik dari SIGAS
-- Mengatasi duplikasi kode_sub_aspek dan kode_indikator dengan mengambil record pertama

-- 1. Sync ref_sub_aspek (Unik)
INSERT IGNORE INTO ref_sub_aspek (kode_aspek, kode_sub_aspek, nama_sub_aspek)
SELECT kode_aspek, kode_sub_aspek, MAX(sub_aspek) -- Ambil record terakhir jika duplikat
FROM sigas.ref_sub_aspek
GROUP BY kode_sub_aspek;

-- 2. Sync ref_indikator (Unik)
INSERT IGNORE INTO ref_indikator (kode_sub_aspek, kode_indikator, nama_indikator)
SELECT kode_sub_aspek, kode_indikator, MAX(indikator) -- Ambil record terakhir jika duplikat
FROM sigas.ref_indikator
GROUP BY kode_indikator;

-- 3. Sync data_capaian_indikator (Unik)
-- Menggunakan id_capaian sebagai pembeda agar mapping id 1:1 bisa masuk
INSERT IGNORE INTO data_capaian_indikator (kode_indikator, bulan, tahun, data, data_fix)
SELECT B.kode_indikator, A.bulan, A.tahun, A.data_rumus, A.data_fix 
FROM sigas.data_capaian_indikator A
JOIN sigas.capaian_indikator B ON A.id_capaian_indikator = B.id_capaian
ON DUPLICATE KEY UPDATE data=VALUES(data), data_fix=VALUES(data_fix);
