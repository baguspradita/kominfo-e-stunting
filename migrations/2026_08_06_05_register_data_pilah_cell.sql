-- 2026_08_06_05_register_data_pilah_cell.sql
-- Mendaftarkan aksi admin_* modul data-pilah-cell ke tabel actions
-- beserta grant untuk grup admin.

-- 1) Aksi baru (prefix admin_)
INSERT INTO actions (module_id, action_id, log) VALUES
('data-pilah-cell', 'admin_getKodePilah', 1),
('data-pilah-cell', 'admin_getKodeKolom', 1),
('data-pilah-cell', 'admin_getKodeBaris', 1),
('data-pilah-cell', 'admin_list', 1),
('data-pilah-cell', 'admin_listPrint', 1),
('data-pilah-cell', 'admin_add', 1),
('data-pilah-cell', 'admin_update', 1),
('data-pilah-cell', 'admin_delete', 1),
('data-pilah-cell', 'admin_pdf', 1);

-- 2) Grant grup admin
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'data-pilah-cell' AND action_id LIKE 'admin_%';
