-- Register missing admin_* actions for datapilah module
INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('datapilah', 'admin_refKapanewonFull', 'admin', 'refKapanewonFull', 'Mengambil daftar ref_kapanewon id dan nama', 1),
('datapilah', 'admin_refKapanewon',     'admin', 'refKapanewon',     'Mengambil nama-nama ref_kapanewon', 1),
('datapilah', 'admin_listAll',           'admin', 'listAll',           'Mengambil seluruh daftar data pilah', 1),
('datapilah', 'admin_instansi',          'admin', 'instansi',          'Mengambil daftar instansi', 1),
('datapilah', 'admin_listHeaderKolom',   'admin', 'listHeaderKolom',   'Mengambil daftar header kolom', 1),
('datapilah', 'admin_listKolomByHeader', 'admin', 'listKolomByHeader', 'Mengambil daftar kolom berdasarkan header', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT DISTINCT ga.group_id, 'datapilah', act.action_id
FROM actions act
CROSS JOIN (
    SELECT DISTINCT group_id 
    FROM group_has_actions 
    WHERE module_id = 'datapilah'
) ga
WHERE act.module_id = 'datapilah'
  AND act.action_id IN (
    'admin_refKapanewonFull',
    'admin_refKapanewon',
    'admin_listAll',
    'admin_instansi',
    'admin_listHeaderKolom',
    'admin_listKolomByHeader'
  )
  AND NOT EXISTS (
    SELECT 1 FROM group_has_actions ga2
    WHERE ga2.group_id = ga.group_id
      AND ga2.module_id = 'datapilah'
      AND ga2.action_id = act.action_id
  );
