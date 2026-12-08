-- 2026_08_08_01_register_rekap_matrik.sql
-- Mendaftarkan aksi admin_list modul rekap-matrik ke tabel actions
-- beserta grant untuk grup admin.
-- Catatan: aksi lama rekap_list dari seed 2026_08_04_06 tidak diproses
-- service.php (hanya option admin) sehingga dibiarkan apa adanya.

-- 1) Aksi baru (prefix admin_)
INSERT INTO actions (module_id, action_id, log) VALUES
('rekap-matrik', 'admin_list', 1);

-- 2) Grant grup admin
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'rekap-matrik' AND action_id LIKE 'admin_%';
