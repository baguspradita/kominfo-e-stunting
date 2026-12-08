-- Seed modules dari SIGAS ke BaseFW
-- mapping: 
-- module_id -> module_id
-- nama_module -> name
-- deskripsi -> description
-- aktif -> active
INSERT IGNORE INTO modules (module_id, module, name, description, active)
SELECT module_id, module_id, nama_module, deskripsi, aktif
FROM sigas.modules A;

-- Seed actions dari SIGAS ke BaseFW
-- mapping: 
-- module_id -> module_id
-- action_id -> action_id
-- nama_action -> description (tidak ada nama aksi terpisah di basefw, hanya description)
-- aktif -> log (mapping aktif ke log untuk sementara)
INSERT IGNORE INTO actions (module_id, action_id, description, log)
SELECT module_id, action_id, nama_action, aktif
FROM sigas.actions A;
