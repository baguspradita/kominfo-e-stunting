-- =============================================================
-- 2026-08-06 01: Migrasi modul Data Pilah (DataPilah)
-- 1. Sinkronkan skema data_pilah, data_pilah_baris, data_pilah_cell
--    dengan tabel SIGAS (rename kolom id -> id_data_pilah*).
--    Tidak ada FK/view/trigger/stored-function yang merujuk kolom
--    `id` lama; FormatData/FormatDatagenderFix yang memakai alias
--    `a.id AS id_data_pilah` diubah bersamaan di file modul.
-- 2. Impor sel & verifikasi yang belum ada di BaseFW: data_pilah_cell
--    basefw (38334) adalah subset SIGAS (38436) -> 102 sel kurang;
--    data_pilah_verifikasi kurang 1 baris (kode 01 tahun 2016).
-- 3. Daftarkan aksi admin_* untuk modul datapilah.
-- =============================================================

-- -------------------------------------------------------------
-- 1. Skema mengikuti SIGAS
-- -------------------------------------------------------------
ALTER TABLE data_pilah
    CHANGE COLUMN id id_data_pilah INT NOT NULL AUTO_INCREMENT;

ALTER TABLE data_pilah_baris
    CHANGE COLUMN id id_data_pilah_baris BIGINT NOT NULL AUTO_INCREMENT;

ALTER TABLE data_pilah_cell
    CHANGE COLUMN id id_data_pilah_cell BIGINT NOT NULL AUTO_INCREMENT;

-- -------------------------------------------------------------
-- 2. Sinkron data dari SIGAS
-- -------------------------------------------------------------
INSERT IGNORE INTO data_pilah_cell (tahun, kode_data_pilah, kode_kolom, kode_baris, val, id_instansi)
SELECT s.tahun, s.kode_data_pilah, s.kode_kolom, s.kode_baris, s.val, IFNULL(s.id_instansi, 0)
FROM sigas.data_pilah_cell s
WHERE NOT EXISTS (
    SELECT 1
    FROM data_pilah_cell b
    WHERE b.kode_data_pilah = s.kode_data_pilah
      AND b.kode_baris = s.kode_baris
      AND b.kode_kolom = s.kode_kolom
      AND b.tahun = s.tahun
      AND IFNULL(b.id_instansi, 0) = IFNULL(s.id_instansi, 0)
);

INSERT IGNORE INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by)
SELECT s.kode_data_pilah, s.id_instansi, s.tahun, s.is_verified, s.verified_at, s.verified_by
FROM sigas.data_pilah_verifikasi s
WHERE NOT EXISTS (
    SELECT 1
    FROM data_pilah_verifikasi b
    WHERE b.kode_data_pilah = s.kode_data_pilah
      AND b.id_instansi = s.id_instansi
      AND b.tahun = s.tahun
);

-- -------------------------------------------------------------
-- 3. Aksi admin_* untuk modul datapilah
-- -------------------------------------------------------------
INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('datapilah', 'admin_list',                'admin', 'list',                'Mengambil daftar data pilah', 1),
('datapilah', 'admin_listPrint',           'admin', 'listPrint',           'Mencetak daftar data pilah', 1),
('datapilah', 'admin_add',                 'admin', 'add',                 'Menambah data pilah', 1),
('datapilah', 'admin_update',              'admin', 'update',              'Memperbarui data pilah', 1),
('datapilah', 'admin_delete',              'admin', 'delete',              'Menghapus data pilah', 1),
('datapilah', 'admin_getDetail',           'admin', 'getDetail',           'Mengambil detail data pilah', 1),
('datapilah', 'admin_listBaris',           'admin', 'listBaris',           'Mengambil daftar baris matriks', 1),
('datapilah', 'admin_addBaris',            'admin', 'addBaris',            'Menambah baris matriks', 1),
('datapilah', 'admin_addKecamatanBps',     'admin', 'addKecamatanBps',     'Mengisi 17 kecamatan BPS', 1),
('datapilah', 'admin_addKecamatanKemendagri', 'admin', 'addKecamatanKemendagri', 'Mengisi 17 kecamatan Kemendagri', 1),
('datapilah', 'admin_deleteBaris',         'admin', 'deleteBaris',         'Menghapus baris matriks', 1),
('datapilah', 'admin_listKolom',           'admin', 'listKolom',           'Mengambil daftar kolom matriks', 1),
('datapilah', 'admin_addKolom',            'admin', 'addKolom',            'Menambah kolom matriks', 1),
('datapilah', 'admin_deleteKolom',         'admin', 'deleteKolom',         'Menghapus kolom matriks', 1),
('datapilah', 'admin_getMatriks',          'admin', 'getMatriks',          'Mengambil data matriks (baris x kolom)', 1),
('datapilah', 'admin_saveCell',            'admin', 'saveCell',            'Menyimpan nilai sel + auto-sum', 1),
('datapilah', 'admin_listTahun',           'admin', 'listTahun',           'Mengambil daftar tahun', 1),
('datapilah', 'admin_generateCodeBaris',   'admin', 'generateCodeBaris',   'Auto generate kode baris', 1),
('datapilah', 'admin_generateCodeKolom',   'admin', 'generateCodeKolom',   'Auto generate kode kolom', 1),
('datapilah', 'admin_pdf',                 'admin', 'pdf',                 'Unduh PDF daftar data pilah', 1),
('datapilah', 'admin_exportPdf',           'admin', 'exportPdf',           'Unduh PDF matriks', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'datapilah', 'admin_list'),
('admin', 'datapilah', 'admin_listPrint'),
('admin', 'datapilah', 'admin_add'),
('admin', 'datapilah', 'admin_update'),
('admin', 'datapilah', 'admin_delete'),
('admin', 'datapilah', 'admin_getDetail'),
('admin', 'datapilah', 'admin_listBaris'),
('admin', 'datapilah', 'admin_addBaris'),
('admin', 'datapilah', 'admin_addKecamatanBps'),
('admin', 'datapilah', 'admin_addKecamatanKemendagri'),
('admin', 'datapilah', 'admin_deleteBaris'),
('admin', 'datapilah', 'admin_listKolom'),
('admin', 'datapilah', 'admin_addKolom'),
('admin', 'datapilah', 'admin_deleteKolom'),
('admin', 'datapilah', 'admin_getMatriks'),
('admin', 'datapilah', 'admin_saveCell'),
('admin', 'datapilah', 'admin_listTahun'),
('admin', 'datapilah', 'admin_generateCodeBaris'),
('admin', 'datapilah', 'admin_generateCodeKolom'),
('admin', 'datapilah', 'admin_pdf'),
('admin', 'datapilah', 'admin_exportPdf');
