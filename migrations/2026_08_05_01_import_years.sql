-- Patch: 2026_08_05_01_import_years.sql
-- Purpose: Import ref_tahun from SIGAS to BaseFW

INSERT IGNORE INTO ref_tahun (tahun, aktif)
SELECT tahun, IF(aktif=1, 'Y', 'N') 
FROM sigas.ref_tahun;