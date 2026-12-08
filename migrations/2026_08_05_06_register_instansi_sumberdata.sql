-- =============================================================
-- 2026-08-05 06: Migrasi modul Mapping Sumber Data Instansi
-- (InstansiSumberdata, module_id: instansi-sumberdata)
-- Modul sudah terdaftar (modules + group_has_modules) dari seed,
-- tapi aksinya masih ACTION_* (option/action NULL) yang tidak
-- diproses service.php. Daftarkan aksi admin_* yang dipakai UI:
--  - list / list2  : daftar sumber data tersedia & terpilih
--  - tambahkan     : INSERT instansi_has_sumberdata
--  - update        : UPDATE instansi_has_sumberdata
--  - delete        : DELETE instansi_has_sumberdata
--  - getListInstansi: dropdown instansi (ref_instansi)
--  - listPrint/pdf : cetak daftar terpilih
-- Tabel sumber data memakai `sumber_data` (padanan ref_sumberdata
-- SIGAS, 572 baris sudah sinkron). instansi_has_sumberdata basefw
-- memakai kolom id_instansi (bukan kode_instansi SIGAS yang berisi
-- kode SOTK eksternal -> data SIGAS 13 baris tidak diimpor).
-- =============================================================

INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('instansi-sumberdata', 'admin_list',          'admin', 'list',          'Mengambil daftar sumber data tersedia', 1),
('instansi-sumberdata', 'admin_list2',         'admin', 'list2',         'Mengambil daftar sumber data terpilih', 1),
('instansi-sumberdata', 'admin_listPrint',     'admin', 'listPrint',     'Mencetak daftar sumber data terpilih', 1),
('instansi-sumberdata', 'admin_tambahkan',     'admin', 'tambahkan',     'Menetapkan sumber data ke instansi', 1),
('instansi-sumberdata', 'admin_update',        'admin', 'update',        'Memperbarui penetapan sumber data', 1),
('instansi-sumberdata', 'admin_delete',        'admin', 'delete',        'Menghapus penetapan sumber data dari instansi', 1),
('instansi-sumberdata', 'admin_pdf',           'admin', 'pdf',           'Unduh PDF sumber data terpilih', 1),
('instansi-sumberdata', 'admin_getListInstansi','admin', 'getListInstansi', 'Mengambil daftar instansi', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'instansi-sumberdata', 'admin_list'),
('admin', 'instansi-sumberdata', 'admin_list2'),
('admin', 'instansi-sumberdata', 'admin_listPrint'),
('admin', 'instansi-sumberdata', 'admin_tambahkan'),
('admin', 'instansi-sumberdata', 'admin_update'),
('admin', 'instansi-sumberdata', 'admin_delete'),
('admin', 'instansi-sumberdata', 'admin_pdf'),
('admin', 'instansi-sumberdata', 'admin_getListInstansi');
