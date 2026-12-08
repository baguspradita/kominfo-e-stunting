-- 2026_08_08_05_register_export_excel.sql
-- Modul ExportExcel: mendaftarkan aksi admin_* ke tabel actions
-- beserta grant untuk grup admin.
-- Catatan: baris modul (modules) sudah ada dari seed 2026_08_04_06
-- (module_id='export-excel', module='ExportExcel', active=1, onmenu=1).

INSERT INTO actions (module_id, action_id, log) VALUES
('export-excel', 'admin_list', 1),
('export-excel', 'admin_getDinas', 1),
('export-excel', 'admin_getTahun', 1),
('export-excel', 'admin_excel', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'export-excel' AND action_id LIKE 'admin_%';

INSERT IGNORE INTO group_has_modules (group_id, module_id) VALUES ('admin', 'export-excel');
