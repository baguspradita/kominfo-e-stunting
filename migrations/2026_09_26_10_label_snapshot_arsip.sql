-- =============================================================
-- 2026_09_26_10_label_snapshot_arsip.sql
-- Dashboard kini membaca LIVE dari matriks (StuntingViewData reader
-- matriks, 2026_09_26). Modul stunting-publikasi berganti fungsi jadi
-- penyimpan SNAPSHOT/arsip tabel stunting_* (opsional). Label menu &
-- deskripsi disesuaikan; module_id, folder, aksi TIDAK berubah.
-- Idempoten.
-- =============================================================

UPDATE modules
SET name = 'Snapshot Stunting (Arsip)',
    description = 'Simpan snapshot matriks ke tabel arsip stunting_*; dashboard membaca live dari matriks',
    iconcls = 'save', icon = 'save'
WHERE module_id = 'stunting-publikasi';
