-- 2026_08_10_01_deactivate_skpd_has_indikator.sql
-- Modul lama `skpd-has-indikator` (SkpeHasIndikator, "SKPD Has Indikator") diimpor dari seed SIGAS
-- tetapi TIDAK memiliki folder modul di basefw (modules/SkpeHasIndikator tidak ada) sehingga
-- klik di sidebar selalu gagal load. Modul yang dipakai adalah `skpd-indikator` (SkpdIndikator).
-- Langkah: nonaktifkan + sembunyikan dari menu (reversible, tidak menghapus registrasi/aksi).
UPDATE modules SET active = 0, onmenu = 0 WHERE module_id = 'skpd-has-indikator';
