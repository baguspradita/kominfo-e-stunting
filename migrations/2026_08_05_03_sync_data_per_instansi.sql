-- =============================================================
-- 2026-08-05 03: Migrasi modul Data Per Instansi (DataPerInstansi)
-- 1. Sinkronkan skema `data_per_instansi` dengan tabel SIGAS.
-- 2. Daftarkan aksi admin_* untuk modul data-per-instansi.
-- =============================================================

-- -------------------------------------------------------------
-- 1. Skema data_per_instansi mengikuti SIGAS
--    (tabel kosong, aman untuk alter).
--    Kolom `data` (temp) dihapus; `id` -> `id_data_per_instansi`.
-- -------------------------------------------------------------
ALTER TABLE data_per_instansi
    CHANGE COLUMN id id_data_per_instansi INT NOT NULL AUTO_INCREMENT,
    ADD COLUMN deskripsi TEXT NULL AFTER id_data_per_instansi,
    MODIFY COLUMN id_instansi VARCHAR(50) NOT NULL,
    ADD COLUMN jenis_data VARCHAR(255) NULL AFTER id_instansi,
    ADD COLUMN user_input VARCHAR(255) NULL AFTER jenis_data,
    ADD COLUMN user_update VARCHAR(255) NULL AFTER user_input,
    ADD COLUMN tgl_input DATETIME NULL AFTER user_update,
    ADD COLUMN tgl_update DATETIME NULL AFTER tgl_input,
    DROP COLUMN data;

-- -------------------------------------------------------------
-- 1b. Impor data SIGAS (1 baris). id_instansi=369 tidak ada di
--     ref_instansi (orphan) -> tetap diimpor, nama instansi kosong.
-- -------------------------------------------------------------
INSERT IGNORE INTO data_per_instansi
    (id_data_per_instansi, deskripsi, id_instansi, jenis_data, user_input, tgl_input)
SELECT d.id_data_per_instansi, d.deskripsi, d.id_instansi, d.jenis_data, d.user_input, d.tgl_input
FROM sigas.data_per_instansi d;

-- -------------------------------------------------------------
-- 2. Aksi admin_* untuk modul data-per-instansi
-- -------------------------------------------------------------
INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('data-per-instansi', 'admin_list',          'admin', 'list',          'Mengambil daftar data per instansi', 1),
('data-per-instansi', 'admin_add',           'admin', 'add',           'Menambah data per instansi', 1),
('data-per-instansi', 'admin_update',        'admin', 'update',        'Memperbarui data per instansi', 1),
('data-per-instansi', 'admin_delete',        'admin', 'delete',        'Menghapus data per instansi', 1),
('data-per-instansi', 'admin_getListInstansi','admin','getListInstansi','Mengambil daftar instansi', 1),
('data-per-instansi', 'admin_listPrint',     'admin', 'listPrint',     'Mencetak daftar data per instansi', 1),
('data-per-instansi', 'admin_pdf',           'admin', 'pdf',           'Unduh PDF data per instansi', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'data-per-instansi', 'admin_list'),
('admin', 'data-per-instansi', 'admin_add'),
('admin', 'data-per-instansi', 'admin_update'),
('admin', 'data-per-instansi', 'admin_delete'),
('admin', 'data-per-instansi', 'admin_getListInstansi'),
('admin', 'data-per-instansi', 'admin_listPrint'),
('admin', 'data-per-instansi', 'admin_pdf');
