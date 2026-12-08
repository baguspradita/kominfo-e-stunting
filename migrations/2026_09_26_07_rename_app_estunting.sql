-- =============================================================
-- 2026_09_26_07_rename_app_estunting.sql
-- Ubah nama sistem menjadi "e-stunting" (dulu: SIMDAGENAK / Base FW).
-- Idempoten (UPDATE; INSERT bila baris belum ada).
-- =============================================================

UPDATE settings SET nilai_setting = 'e-stunting' WHERE nama_setting = 'app_name';
UPDATE settings SET nilai_setting = 'e-stunting' WHERE nama_setting = 'app_title';

INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'app_name', 'e-stunting', 'Nama sistem'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'app_name');

INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'app_title', 'e-stunting', 'Judul sistem'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE nama_setting = 'app_title');
