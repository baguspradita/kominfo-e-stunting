-- 2026_08_06_06_register_entrydatapilah.sql
-- Mendaftarkan aksi admin_* modul entrydatapilah ke tabel actions
-- beserta grant untuk grup admin.

-- 1) Aksi baru (prefix admin_)
INSERT INTO actions (module_id, action_id, log) VALUES
('entrydatapilah', 'admin_groupList', 1),
('entrydatapilah', 'admin_dataList', 1),
('entrydatapilah', 'admin_saveData', 1);

-- 2) Grant grup admin
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'entrydatapilah' AND action_id LIKE 'admin_%';
