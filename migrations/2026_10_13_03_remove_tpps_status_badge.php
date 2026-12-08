<?php
/**
 * Migration 2026_10_13_03: Hapus tpps_status_badge dari landing_konten
 * Tanggal: 13 Oktober 2026
 *
 * Menghapus badge hijau '8 Aksi Konvergensi Tuntas' dari basis data CMS landing page.
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    if (!isset($pdo) || !$pdo) {
        $pdo = new PDO(
            'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
            DB_DATA_USER,
            DB_DATA_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    $stmt = $pdo->prepare("DELETE FROM landing_konten WHERE kunci = 'tpps_status_badge'");
    $stmt->execute();
    echo "✓ Berhasil menghapus tpps_status_badge dari landing_konten (affected: " . $stmt->rowCount() . ")\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
