-- =============================================================
-- 2026-08-05 04: Migrasi modul Data Gender Per Tahun
--                (DataUmumPertahun)
-- 1. Sinkronkan skema `data_gender_umum` dengan tabel SIGAS.
-- 2. Daftarkan aksi admin_* untuk modul data-umum-pertahun.
-- =============================================================

-- -------------------------------------------------------------
-- 1. Skema data_gender_umum mengikuti SIGAS
--    (tabel kosong, aman untuk alter).
-- -------------------------------------------------------------
ALTER TABLE data_gender_umum
    CHANGE COLUMN id id_data_gender INT NOT NULL AUTO_INCREMENT,
    CHANGE COLUMN kode_data id_data_per_instansi INT NULL,
    MODIFY COLUMN tahun INT NULL,
    CHANGE COLUMN nilai l INT NULL,
    ADD COLUMN p INT NULL AFTER l,
    ADD COLUMN user_input VARCHAR(200) NULL AFTER p,
    ADD COLUMN user_update VARCHAR(200) NULL AFTER user_input,
    ADD COLUMN tgl_input DATETIME NULL DEFAULT CURRENT_TIMESTAMP AFTER user_update,
    ADD COLUMN tgl_update DATETIME NULL AFTER tgl_input;

-- -------------------------------------------------------------
-- 2. Aksi admin_* untuk modul data-umum-pertahun
-- -------------------------------------------------------------
INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('data-umum-pertahun', 'admin_list',       'admin', 'list',       'Mengambil daftar data gender per tahun', 1),
('data-umum-pertahun', 'admin_listPrint',  'admin', 'listPrint',  'Mencetak daftar data gender per tahun', 1),
('data-umum-pertahun', 'admin_add',        'admin', 'add',        'Menambah data gender per tahun', 1),
('data-umum-pertahun', 'admin_update',     'admin', 'update',     'Memperbarui data gender per tahun', 1),
('data-umum-pertahun', 'admin_delete',     'admin', 'delete',     'Menghapus data gender per tahun', 1),
('data-umum-pertahun', 'admin_pdf',        'admin', 'pdf',        'Unduh PDF data gender per tahun', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'data-umum-pertahun', 'admin_list'),
('admin', 'data-umum-pertahun', 'admin_listPrint'),
('admin', 'data-umum-pertahun', 'admin_add'),
('admin', 'data-umum-pertahun', 'admin_update'),
('admin', 'data-umum-pertahun', 'admin_delete'),
('admin', 'data-umum-pertahun', 'admin_pdf');
