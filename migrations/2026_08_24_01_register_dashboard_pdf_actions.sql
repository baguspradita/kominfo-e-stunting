-- 2026_08_24_01_register_dashboard_pdf_actions.sql
-- Modul Dashboard: mendaftarkan aksi dashboard_pdf dan dashboard_uploadPdf ke tabel actions
-- beserta grant untuk grup admin.

INSERT INTO actions (module_id, action_id, log) VALUES
('dashboard', 'dashboard_pdf', 0),
('dashboard', 'dashboard_uploadPdf', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'dashboard' AND action_id IN ('dashboard_pdf', 'dashboard_uploadPdf');

INSERT IGNORE INTO group_has_modules (group_id, module_id) VALUES ('admin', 'dashboard');