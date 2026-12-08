-- =============================================================
-- 2026-08-05 05: Migrasi modul Tambah Kolom (TambahKolom)
-- 1. Sinkronkan skema `data_pilah_kolom` dengan tabel SIGAS.
--    (data sudah sinkron: 786 baris, sama persis dengan SIGAS)
-- 2. Daftarkan aksi admin_* untuk modul tambah-kolom.
-- =============================================================

-- -------------------------------------------------------------
-- 1. Skema data_pilah_kolom mengikuti SIGAS
--    - id -> id_data_pilah_kolom (diubah nama)
--    - tambah jml_l, jml_p, jml_lp (vestigial SIGAS, semua NULL)
--    - hapus urutan (kolom lokal tidak dipakai kode mana pun)
-- -------------------------------------------------------------
ALTER TABLE data_pilah_kolom
    CHANGE COLUMN id id_data_pilah_kolom INT NOT NULL AUTO_INCREMENT,
    ADD COLUMN jml_l DOUBLE NULL AFTER kode_kolom,
    ADD COLUMN jml_p DOUBLE NULL AFTER jml_l,
    ADD COLUMN jml_lp DOUBLE NULL AFTER jml_p,
    DROP COLUMN urutan;

-- -------------------------------------------------------------
-- 2. Aksi admin_* untuk modul tambah-kolom
-- -------------------------------------------------------------
INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('tambah-kolom', 'admin_list',       'admin', 'list',       'Mengambil daftar kolom data pilah', 1),
('tambah-kolom', 'admin_listPrint',  'admin', 'listPrint',  'Mencetak daftar kolom data pilah', 1),
('tambah-kolom', 'admin_add',        'admin', 'add',        'Menambah kolom data pilah', 1),
('tambah-kolom', 'admin_update',     'admin', 'update',     'Memperbarui kolom data pilah', 1),
('tambah-kolom', 'admin_delete',     'admin', 'delete',     'Menghapus kolom data pilah', 1),
('tambah-kolom', 'admin_pdf',        'admin', 'pdf',        'Unduh PDF kolom data pilah', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'tambah-kolom', 'admin_list'),
('admin', 'tambah-kolom', 'admin_listPrint'),
('admin', 'tambah-kolom', 'admin_add'),
('admin', 'tambah-kolom', 'admin_update'),
('admin', 'tambah-kolom', 'admin_delete'),
('admin', 'tambah-kolom', 'admin_pdf');
