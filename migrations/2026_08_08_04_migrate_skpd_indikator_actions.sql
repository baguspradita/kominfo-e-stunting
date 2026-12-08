-- 2026_08_08_04_migrate_skpd_indikator_actions.sql
-- Modul SkpdIndikator: Migrasi aksi ke pola admin_*

DELETE FROM actions WHERE module_id = 'SkpdIndikator';
DELETE FROM group_has_actions WHERE module_id = 'SkpdIndikator';

INSERT INTO modules (module_id, module_name, folder_name) VALUES
('skpd-indikator', 'SKPD Indikator', 'SkpdIndikator');

INSERT INTO actions (module_id, action_id, log) VALUES
('skpd-indikator', 'admin_list', 1),
('skpd-indikator', 'admin_list_terpilih', 1),
('skpd-indikator', 'admin_tambahkan', 1),
('skpd-indikator', 'admin_update', 1),
('skpd-indikator', 'admin_delete', 1),
('skpd-indikator', 'admin_listPrint', 1),
('skpd-indikator', 'admin_pdf', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'skpd-indikator' AND action_id LIKE 'admin_%';
