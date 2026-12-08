-- =============================================================
-- 2026_09_26_06_hide_export_excel_menu.sql
-- Sembunyikan menu "Export Excel" (modul export-excel) dari folder
-- sidebar 010;Master Data/ sesuai permintaan. Modul TETAP aktif
-- (aksi admin_* tetap bisa dipanggil programatik); reversible.
-- =============================================================

UPDATE modules SET onmenu = 0
WHERE module_id = 'export-excel' AND menu = '010;Master Data/';
