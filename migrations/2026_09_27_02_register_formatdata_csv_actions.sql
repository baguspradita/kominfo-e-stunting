-- =============================================================
-- 2026_09_27_02_register_formatdata_csv_actions.sql
-- Daftarkan aksi download template CSV + import CSV untuk modul
-- FormatData (module_id 'format-datagender'). Idempoten.
-- =============================================================

INSERT INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('format-datagender', 'admin_templateCsv',       'admin', 'templateCsv',       'Unduh template CSV matriks (Input Matriks Stunting)', 0),
('format-datagender', 'admin_importDataFormat','admin', 'importDataFormat','Import data matriks dari file CSV (Input Matriks Stunting)', 1)
ON DUPLICATE KEY UPDATE `option` = VALUES(`option`), action = VALUES(action), description = VALUES(description), log = VALUES(log);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id)
SELECT group_id, module_id, action_id
FROM (SELECT 'admin' AS group_id UNION SELECT 'operator') g
CROSS JOIN actions a
WHERE a.module_id = 'format-datagender'
  AND a.action_id IN ('admin_templateCsv', 'admin_importDataFormat');