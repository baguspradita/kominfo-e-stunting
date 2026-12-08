-- Migration: 2026_08_04_06_seed_unique_modules.sql
-- Purpose: Seed only unique business modules from SIGAS that don't conflict with BaseFW

-- Seed modules dari SIGAS ke BaseFW
INSERT IGNORE INTO modules (module_id, module, name, description, active, onmenu, onview)
SELECT module_id, module, name, description, active, onmenu, onview
FROM sigas.modules
WHERE module_id IN (
    'aspek', 'capaian-indikator', 'data-per-instansi', 'data-pilah-baris', 
    'data-pilah-cell', 'data-pilah-kolom', 'data-umum-pertahun', 'data-urusan', 
    'datapilah', 'entrydatapilah', 'export-excel', 'format-datagender', 
    'format-datagenderfix', 'hitung-rumus', 'indikator', 'instansi-sumberdata', 
    'kategori', 'rekap-matrik', 'settingstahun', 'skpd-has-indikator', 
    'sub-aspek', 'sumber-data', 'tambah-kolom', 'user-instansi', 
    'userunit', 'verifikasi-data-matrix'
);

-- Seed actions
INSERT IGNORE INTO actions (module_id, action_id, description, log)
SELECT module_id, action_id, description, log
FROM sigas.actions
WHERE module_id IN (
    'aspek', 'capaian-indikator', 'data-per-instansi', 'data-pilah-baris', 
    'data-pilah-cell', 'data-pilah-kolom', 'data-umum-pertahun', 'data-urusan', 
    'datapilah', 'entrydatapilah', 'export-excel', 'format-datagender', 
    'format-datagenderfix', 'hitung-rumus', 'indikator', 'instansi-sumberdata', 
    'kategori', 'rekap-matrik', 'settingstahun', 'skpd-has-indikator', 
    'sub-aspek', 'sumber-data', 'tambah-kolom', 'user-instansi', 
    'userunit', 'verifikasi-data-matrix'
);