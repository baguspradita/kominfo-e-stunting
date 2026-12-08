-- 2026_08_08_03_register_capaian_indikator.sql
-- Modul 23 Capaian Indikator: daftarkan aksi admin_* (modul manual, bukan CRUD Generator)
-- dan beri grant ke grup admin. Aksi lama ACTION_* dibiarkan (tidak diproses service.php).

INSERT INTO actions (module_id, action_id, log) VALUES
('capaian-indikator', 'admin_list', 1),
('capaian-indikator', 'admin_listPrint', 1),
('capaian-indikator', 'admin_tahun', 1),
('capaian-indikator', 'admin_getUrusan', 1),
('capaian-indikator', 'admin_add', 1),
('capaian-indikator', 'admin_update', 1),
('capaian-indikator', 'admin_delete', 1),
('capaian-indikator', 'admin_listViewDataBulan', 1),
('capaian-indikator', 'admin_pdf', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'capaian-indikator' AND action_id LIKE 'admin_%';
