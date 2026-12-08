<?php
/**
 * Migrasi Database: Sinkronisasi Kolom sumber_data pada Tabel data_pilah
 * 
 * Tanggal: 14 Oktober 2026
 * Deskripsi:
 * Mengisi kolom sumber_data dari kolom instansi untuk data_pilah yang kolom sumber_data nya masih NULL atau kosong.
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $pdo = new PDO(
        'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
        DB_DATA_USER,
        DB_DATA_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "========================================================\n";
    echo "Memulai migrasi sinkronisasi sumber_data pada data_pilah...\n";
    echo "========================================================\n";

    $sql = "UPDATE data_pilah 
            SET sumber_data = instansi 
            WHERE (sumber_data IS NULL OR TRIM(sumber_data) = '') 
              AND instansi IS NOT NULL 
              AND TRIM(instansi) != ''";

    $affected = $pdo->exec($sql);
    echo "Sukses. Baris yang disinkronkan: " . $affected . "\n";
    echo "========================================================\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
