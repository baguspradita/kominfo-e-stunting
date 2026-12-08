INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('datapilah', 'admin_addKalurahanBps', 'admin', 'addKalurahanBps', 'Isi 86 Kalurahan Sleman BPS', 1);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT DISTINCT ga.group_id, 'datapilah', 'admin_addKalurahanBps'
FROM group_has_actions ga
WHERE ga.module_id = 'datapilah'
  AND ga.action_id = 'admin_addKecamatanBps'
  AND NOT EXISTS (
      SELECT 1 FROM group_has_actions ga2
      WHERE ga2.group_id = ga.group_id
        AND ga2.module_id = 'datapilah'
        AND ga2.action_id = 'admin_addKalurahanBps'
  );
