-- =============================================================
-- 2026_09_26_04_fix_capaian_hitung_rumus_actions.sql
-- Dump basefw-stunting tidak memuat aksi admin_* modul capaian-indikator
-- & hitung-rumus (hasil migration 2026_08_08_02/_03 pada DB lama).
-- Daftarkan ulang secara idempoten agar Capaian Indikator + Hitung Rumus
-- berjalan pada konten stunting.
-- =============================================================

INSERT IGNORE INTO actions (module_id, action_id, log) VALUES
('capaian-indikator', 'admin_list', 1),
('capaian-indikator', 'admin_listPrint', 1),
('capaian-indikator', 'admin_tahun', 1),
('capaian-indikator', 'admin_getUrusan', 1),
('capaian-indikator', 'admin_add', 1),
('capaian-indikator', 'admin_update', 1),
('capaian-indikator', 'admin_delete', 1),
('capaian-indikator', 'admin_listViewDataBulan', 1),
('capaian-indikator', 'admin_pdf', 1),
('hitung-rumus', 'admin_list', 1),
('hitung-rumus', 'admin_listIndikator', 1),
('hitung-rumus', 'admin_listSimbol', 1),
('hitung-rumus', 'admin_sumberList', 1),
('hitung-rumus', 'admin_addSbData', 1),
('hitung-rumus', 'admin_delete', 1),
('hitung-rumus', 'admin_updateTahunRelatif', 1),
('hitung-rumus', 'admin_simpanDataCapaian', 1),
('hitung-rumus', 'admin_updateIndikator', 1);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', a.module_id, a.action_id FROM actions a
WHERE a.module_id IN ('capaian-indikator', 'hitung-rumus') AND a.action_id LIKE 'admin_%';

INSERT IGNORE INTO group_has_modules (group_id, module_id)
SELECT 'admin', m.module_id FROM modules m WHERE m.module_id IN ('capaian-indikator', 'hitung-rumus');

-- Tampilkan kembali alur Sistem Indikator yang relevan dgn konten stunting
-- (kategori->aspek->subaspek->indikator, sumber data, capaian, rumus).
-- Modul khusus gender lama tetap tersembunyi: data-per-instansi,
-- data-umum-pertahun, data-urusan.
UPDATE modules SET onmenu = 1
WHERE module_id IN ('kategori', 'aspek', 'sub-aspek', 'indikator', 'SumberData',
                    'instansi-sumberdata', 'capaian-indikator', 'hitung-rumus')
  AND active = 1;
