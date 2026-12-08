-- =============================================================
-- 2026_09_26_05_register_stunting_wilayah.sql
-- Modul StuntingWilayah (menu 035;Stunting/): master ref_kapanewon &
-- ref_kalurahan + utilitas sinkronisasi baris matriks ST9x.
-- Idempoten (re-runnable), pola sama 2026_09_26_02.
-- =============================================================

INSERT INTO modules (module_id, module, name, description, menu, iconcls, icon, active, onmenu, onview)
SELECT 'stunting-wilayah', 'StuntingWilayah', 'Master Wilayah Stunting',
       'Kelola kapanewon & kalurahan acuan data stunting dan baris matriksnya',
       '035;Stunting/', 'map', 'map', 1, 1, 'tabpanel'
WHERE NOT EXISTS (SELECT 1 FROM modules WHERE module_id = 'stunting-wilayah');

UPDATE modules
SET menu = '035;Stunting/', iconcls = 'map', icon = 'map', active = 1, onmenu = 1, onview = 'tabpanel'
WHERE module_id = 'stunting-wilayah';

DELETE FROM actions WHERE module_id = 'stunting-wilayah';
INSERT INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('stunting-wilayah', 'admin_kapList',      'admin', 'kapList',      'Daftar kapanewon beserta jumlah kalurahan dan sel matriks', 0),
('stunting-wilayah', 'admin_kapAdd',       'admin', 'kapAdd',       'Tambah kapanewon', 1),
('stunting-wilayah', 'admin_kapUpdate',    'admin', 'kapUpdate',    'Ubah nama kapanewon (nama_key readonly)', 1),
('stunting-wilayah', 'admin_kapDelete',    'admin', 'kapDelete',    'Hapus kapanewon (guard bila masih punya data)', 1),
('stunting-wilayah', 'admin_kalList',      'admin', 'kalList',      'Daftar kalurahan (filter kapanewon) beserta jumlah sel matriks', 0),
('stunting-wilayah', 'admin_kalAdd',       'admin', 'kalAdd',       'Tambah kalurahan', 1),
('stunting-wilayah', 'admin_kalUpdate',    'admin', 'kalUpdate',    'Ubah kalurahan (nama_key readonly)', 1),
('stunting-wilayah', 'admin_kalDelete',    'admin', 'kalDelete',    'Hapus kalurahan (guard bila masih punya data)', 1),
('stunting-wilayah', 'admin_getKapanewon', 'admin', 'getKapanewon', 'Dropdown kapanewon', 0),
('stunting-wilayah', 'admin_syncBaris',    'admin', 'syncBaris',    'Tambahkan baris matriks ST92/ST93/ST94/ST95 untuk wilayah baru', 1);

DELETE FROM group_has_actions WHERE module_id = 'stunting-wilayah';
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'stunting-wilayah';

DELETE FROM group_has_modules WHERE module_id = 'stunting-wilayah';
INSERT INTO group_has_modules (group_id, module_id) VALUES ('admin', 'stunting-wilayah');
