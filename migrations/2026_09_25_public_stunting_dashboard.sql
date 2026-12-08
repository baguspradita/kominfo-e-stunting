-- Dashboard Stunting versi publik (halaman tanpa login)

INSERT INTO settings (nama_setting, nilai_setting, keterangan)
SELECT 'public_stunting_enabled', '1', 'Aktifkan halaman Dashboard Stunting publik (URL /stunting-dashboard dan /stunting-data.php). Isi 0 untuk menyembunyikan.'
WHERE NOT EXISTS (
    SELECT 1 FROM settings WHERE nama_setting = 'public_stunting_enabled'
);
