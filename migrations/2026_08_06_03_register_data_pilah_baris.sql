-- =============================================================
-- 2026-08-06 03: Daftarkan aksi admin_* untuk modul DataPilahBaris
-- (data-pilah-baris). Aksi lama ACTION_* tetap ada namun tidak
-- diproses service.php (hanya option 'admin' + action 'admin_*').
-- =============================================================

INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('data-pilah-baris', 'admin_list',          'admin', 'list',          'Mengambil daftar baris data pilah', 1),
('data-pilah-baris', 'admin_listPrint',     'admin', 'listPrint',     'Mencetak daftar baris data pilah', 1),
('data-pilah-baris', 'admin_add',           'admin', 'add',           'Menambah baris data pilah', 1),
('data-pilah-baris', 'admin_update',        'admin', 'update',        'Memperbarui baris data pilah', 1),
('data-pilah-baris', 'admin_delete',        'admin', 'delete',        'Menghapus baris data pilah', 1),
('data-pilah-baris', 'admin_getKodePilah',  'admin', 'getKodePilah',  'Mengambil daftar kode data pilah untuk dropdown', 1),
('data-pilah-baris', 'admin_pdf',           'admin', 'pdf',           'Unduh PDF daftar baris data pilah', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id) VALUES
('admin', 'data-pilah-baris', 'admin_list'),
('admin', 'data-pilah-baris', 'admin_listPrint'),
('admin', 'data-pilah-baris', 'admin_add'),
('admin', 'data-pilah-baris', 'admin_update'),
('admin', 'data-pilah-baris', 'admin_delete'),
('admin', 'data-pilah-baris', 'admin_getKodePilah'),
('admin', 'data-pilah-baris', 'admin_pdf');
