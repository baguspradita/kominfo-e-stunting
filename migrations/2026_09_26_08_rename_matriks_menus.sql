-- =============================================================
-- 2026_09_26_08_rename_matriks_menus.sql
-- Master Data: nama menu disesuaikan sistem stunting.
--  format-datagender      : "Format Data Gender"      -> "Input Matriks Stunting"
--  format-datagenderfix   : "Format Data Gender Lihat"-> "Lihat Matriks Stunting"
-- Hanya rename display (module_id/folder/logika TIDAK berubah).
-- Sekalian daftarkan aksi admin_refKapanewon modul datapilah
-- (sumber daftar wilayah master untuk modal referensi baris).
-- Idempoten / re-runnable.
-- =============================================================

UPDATE modules
SET name = 'Input Matriks Stunting',
    description = 'Input dan koreksi matriks data stunting per wilayah dan tahun'
WHERE module_id = 'format-datagender';

UPDATE modules
SET name = 'Lihat Matriks Stunting',
    description = 'Lihat (read-only) matriks data stunting per wilayah dan tahun'
WHERE module_id = 'format-datagenderfix';

INSERT IGNORE INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('datapilah', 'admin_refKapanewon', 'admin', 'refKapanewon', 'Daftar kapanewon master (ref_kapanewon) untuk referensi baris', 0);

INSERT IGNORE INTO group_has_actions (group_id, module_id, action_id)
VALUES ('admin', 'datapilah', 'admin_refKapanewon');
