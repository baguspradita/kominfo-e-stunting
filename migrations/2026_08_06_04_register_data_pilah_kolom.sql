-- 2026_08_06_04_register_data_pilah_kolom.sql
-- Mendaftarkan aksi admin_* modul data-pilah-kolom ke tabel actions
-- beserta grant untuk grup admin.

-- 1) Aksi baru (prefix admin_)
INSERT INTO actions (module_id, action_id, log) VALUES
('data-pilah-kolom', 'admin_getKodePilah', 1),
('data-pilah-kolom', 'admin_list', 1),
('data-pilah-kolom', 'admin_listPrint', 1),
('data-pilah-kolom', 'admin_add', 1),
('data-pilah-kolom', 'admin_update', 1),
('data-pilah-kolom', 'admin_delete', 1),
('data-pilah-kolom', 'admin_pdf', 1);

-- 2) Grant grup admin
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'data-pilah-kolom' AND action_id LIKE 'admin_%';
