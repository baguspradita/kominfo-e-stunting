-- 2026_08_06_07_register_verifikasi_data_matrix.sql
-- Mendaftarkan aksi admin_* modul verifikasi-data-matrix ke tabel actions
-- beserta grant untuk grup admin.
-- Catatan: aksi lama ACTION_* / PUBLIC_* dari seed 2026_08_04_06 tidak
-- diproses service.php (hanya option admin) sehingga dibiarkan apa adanya.

-- 1) Aksi baru (prefix admin_)
INSERT INTO actions (module_id, action_id, log) VALUES
('verifikasi-data-matrix', 'admin_list', 1),
('verifikasi-data-matrix', 'admin_instansi', 1),
('verifikasi-data-matrix', 'admin_tahun', 1),
('verifikasi-data-matrix', 'admin_getDataFormat', 1),
('verifikasi-data-matrix', 'admin_getVerifStatus', 1),
('verifikasi-data-matrix', 'admin_toggleVerif', 1),
('verifikasi-data-matrix', 'admin_updateDataFormat', 1);

-- 2) Grant grup admin
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'verifikasi-data-matrix' AND action_id LIKE 'admin_%';
