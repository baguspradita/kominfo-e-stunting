-- 2026_08_08_02_sync_hitung_rumus.sql
-- Modul 24 Hitung Rumus: sinkronkan skema & data pendukung dari SIGAS
-- (capaian_indikator, data_capaian_indikator, data_per_tahun, operasi_math_query),
-- lalu daftarkan aksi admin_* modul hitung-rumus + grant grup admin.
-- Catatan: tabel source SIGAS dibaca silang (cross-database) memakai nama `sigas`.

-- 1) ALTER capaian_indikator: tambah kolom skema SIGAS (operasi_math/json_rumus/canvas sudah ada)
ALTER TABLE capaian_indikator
  ADD COLUMN indikator varchar(255) NULL AFTER kode_indikator,
  ADD COLUMN id_urusan int(11) NULL AFTER indikator,
  ADD COLUMN nilai_data double NULL AFTER id_urusan,
  ADD COLUMN keterangan varchar(255) NULL AFTER nilai_data,
  ADD COLUMN update_date datetime NULL AFTER keterangan,
  ADD COLUMN input_date datetime NULL AFTER update_date,
  ADD COLUMN user_update varchar(100) NULL AFTER input_date,
  ADD COLUMN user_input varchar(100) NULL AFTER user_update,
  ADD COLUMN operasi_math_query text NULL AFTER canvas,
  ADD COLUMN satuan varchar(100) NULL AFTER operasi_math_query,
  ADD COLUMN level int(11) NULL AFTER satuan,
  ADD COLUMN canvas2 text NULL AFTER canvas;

-- 2) Sync capaian_indikator dari SIGAS (kode_indikator 02.x/08.x; 52 baris)
UPDATE capaian_indikator c
INNER JOIN sigas.capaian_indikator s ON s.kode_indikator = c.kode_indikator
SET c.indikator        = s.indikator,
    c.id_urusan        = s.id_urusan,
    c.nilai_data       = s.nilai_data,
    c.keterangan       = s.keterangan,
    c.update_date      = s.update_date,
    c.input_date       = s.input_date,
    c.user_update      = s.user_update,
    c.user_input       = s.user_input,
    c.operasi_math     = s.operasi_math,
    c.operasi_math_query = s.operasi_math_query,
    c.json_rumus       = s.json_rumus,
    c.satuan           = s.satuan,
    c.level            = s.level,
    c.canvas           = s.canvas,
    c.canvas2          = s.canvas2;

-- 3) ALTER data_capaian_indikator: tambah kolom keterangan + audit (skema SIGAS)
ALTER TABLE data_capaian_indikator
  ADD COLUMN keterangan varchar(255) NULL AFTER data_fix,
  ADD COLUMN user_input varchar(100) NULL AFTER keterangan,
  ADD COLUMN user_update varchar(100) NULL AFTER user_input,
  ADD COLUMN tgl_input datetime NULL AFTER user_update,
  ADD COLUMN tgl_update datetime NULL AFTER tgl_input;

-- 4) Sync data_capaian_indikator dari SIGAS (keterangan + audit) via kode_indikator
UPDATE data_capaian_indikator d
INNER JOIN sigas.data_capaian_indikator s ON s.bulan = d.bulan AND s.tahun = d.tahun
INNER JOIN sigas.capaian_indikator c ON c.id_capaian = s.id_capaian_indikator
SET d.keterangan  = s.keterangan,
    d.user_input  = s.user_input,
    d.user_update = s.user_update,
    d.tgl_input   = s.tgl_input,
    d.tgl_update  = s.tgl_update
WHERE c.kode_indikator = d.kode_indikator;

-- 5) Impor data_per_tahun kode 00253+ (72 titik: 6 kode x 12 bulan, tahun 2016)
--    mapping id_sumber_data (SIGAS) -> kode_sumberdata (via ref_sumberdata)
DELETE FROM data_per_tahun WHERE kode_sumberdata IN ('00253','00254','00255','00256','00288','00289');
INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
SELECT d.tahun, d.data, r.kode_sumberdata, d.bulan, d.lock_data, d.keterangan
FROM sigas.data_per_tahun d
INNER JOIN sigas.ref_sumberdata r ON r.id_sumberdata = d.id_sumber_data
WHERE r.kode_sumberdata IN ('00253','00254','00255','00256','00288','00289');

-- 6) Rewrite operasi_math_query ke skema basefw:
--    pola SIGAS "select b.data from ref_sumberdata a ... inner join data_per_tahun b on a.id_sumberdata=b.id_sumber_data WHERE a.kode_sumberdata=..."
--    -> pola basefw "select data from data_per_tahun WHERE kode_sumberdata=... and tahun=(paramtahun+N) and bulan=parambulan"
UPDATE capaian_indikator
SET operasi_math_query = REGEXP_REPLACE(
    REGEXP_REPLACE(
        REGEXP_REPLACE(operasi_math_query,
            '(?s)select b\\.data from ref_sumberdata a.*?inner join data_per_tahun b on a\\.id_sumberdata\\s*=\\s*b\\.id_sumber_data\\s*WHERE a\\.kode_sumberdata=',
            'select data from data_per_tahun WHERE kode_sumberdata='),
        ' b\\.tahun=', ' tahun='),
    ' b\\.bulan=', ' bulan=')
WHERE operasi_math_query IS NOT NULL AND operasi_math_query <> '';

-- 7) Aksi baru (prefix admin_) untuk modul hitung-rumus
INSERT INTO actions (module_id, action_id, log) VALUES
('hitung-rumus', 'admin_list', 1),
('hitung-rumus', 'admin_listIndikator', 1),
('hitung-rumus', 'admin_listSimbol', 1),
('hitung-rumus', 'admin_sumberList', 1),
('hitung-rumus', 'admin_addSbData', 1),
('hitung-rumus', 'admin_delete', 1),
('hitung-rumus', 'admin_updateTahunRelatif', 1),
('hitung-rumus', 'admin_simpanDataCapaian', 1),
('hitung-rumus', 'admin_updateIndikator', 1);

-- 8) Grant grup admin (pola rekap_matrik: SELECT dari actions)
INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions WHERE module_id = 'hitung-rumus' AND action_id LIKE 'admin_%';
