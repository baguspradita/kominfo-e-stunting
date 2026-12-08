-- =============================================================
-- 2026_09_26_02_register_stunting_publikasi.sql
-- Modul StuntingPublikasi (menu 035;Stunting/): publish pilah->stunting_*
-- dan kelola versi geojson dashboard. Idempoten (re-runnable).
-- =============================================================

INSERT INTO modules (module_id, module, name, description, menu, iconcls, icon, active, onmenu, onview)
SELECT 'stunting-publikasi', 'StuntingPublikasi', 'Publikasi Stunting',
       'Terbitkan matriks stunting ke dashboard dan kelola peta geojson',
       '035;Stunting/', 'upload', 'upload', 1, 1, 'tabpanel'
WHERE NOT EXISTS (SELECT 1 FROM modules WHERE module_id = 'stunting-publikasi');

UPDATE modules
SET menu = '035;Stunting/', iconcls = 'upload', icon = 'upload', active = 1, onmenu = 1, onview = 'tabpanel'
WHERE module_id = 'stunting-publikasi';

DELETE FROM actions WHERE module_id = 'stunting-publikasi';
INSERT INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('stunting-publikasi', 'admin_status',       'admin', 'status',       'Status dataset stunting dan versi geojson', 0),
('stunting-publikasi', 'admin_publish',      'admin', 'publish',      'Terbitkan matriks ST91-ST95 ke tabel dashboard', 1),
('stunting-publikasi', 'admin_uploadGeojson','admin', 'uploadGeojson','Upload geojson kapanewon/kalurahan', 1),
('stunting-publikasi', 'admin_deleteGeojson','admin', 'deleteGeojson','Hapus versi geojson lama', 1);

DELETE FROM group_has_actions WHERE module_id = 'stunting-publikasi';
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'stunting-publikasi';

DELETE FROM group_has_modules WHERE module_id = 'stunting-publikasi';
INSERT INTO group_has_modules (group_id, module_id) VALUES ('admin', 'stunting-publikasi');
