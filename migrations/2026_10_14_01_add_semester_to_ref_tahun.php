<?php
/**
 * Migrasi Database: Penambahan Kolom Semester pada Tabel ref_tahun
 * 
 * Tanggal: 14 Oktober 2026
 * Deskripsi:
 * 1. Menambahkan kolom `semester` TINYINT(1) NOT NULL DEFAULT 2 AFTER `tahun`.
 * 2. Menghapus unique index lama pada kolom `tahun`.
 * 3. Menambahkan unique key pada kombinasi `(tahun, semester)`.
 * 4. Memperbarui data eksisting:
 *    - Tahun 2026: set semester = 1
 *    - Tahun 2021 s/d 2025: set semester = 2
 * 5. Memasang guard sentinel `add_semester_to_ref_tahun_done` di tabel `settings`.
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
    echo "Memulai migrasi penambahan kolom semester ke ref_tahun...\n";
    echo "========================================================\n";

    // 0. Cek guard sentinel di settings
    $checkGuard = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE nama_setting = 'add_semester_to_ref_tahun_done'");
    $checkGuard->execute();
    if ((int)$checkGuard->fetchColumn() > 0) {
        echo "INFO: Migrasi add_semester_to_ref_tahun_done sudah pernah dieksekusi sebelumnya. Melewati.\n";
        exit(0);
    }

    // 1. Periksa dan tambahkan kolom semester jika belum ada
    $checkCol = $pdo->query("SHOW COLUMNS FROM ref_tahun LIKE 'semester'")->fetchAll();
    if (empty($checkCol)) {
        $pdo->exec("ALTER TABLE ref_tahun ADD COLUMN semester TINYINT(1) NOT NULL DEFAULT 2 AFTER tahun");
        echo "✓ Kolom `semester` (TINYINT(1) NOT NULL DEFAULT 2) berhasil ditambahkan setelah `tahun`.\n";
    } else {
        echo "✓ Kolom `semester` sudah ada di tabel ref_tahun.\n";
    }

    // 2. Periksa dan hapus index lama pada kolom `tahun` jika ada
    $checkIdxTahun = $pdo->query("SHOW INDEX FROM ref_tahun WHERE Key_name = 'tahun'")->fetchAll();
    if (!empty($checkIdxTahun)) {
        $pdo->exec("ALTER TABLE ref_tahun DROP INDEX tahun");
        echo "✓ Unique index lama `tahun` berhasil dihapus.\n";
    } else {
        echo "✓ Unique index lama `tahun` tidak ditemukan (sudah dihapus/tidak ada).\n";
    }

    // 3. Periksa dan tambahkan unique key uq_tahun_semester jika belum ada
    $checkIdxUq = $pdo->query("SHOW INDEX FROM ref_tahun WHERE Key_name = 'uq_tahun_semester'")->fetchAll();
    if (empty($checkIdxUq)) {
        $pdo->exec("ALTER TABLE ref_tahun ADD UNIQUE KEY uq_tahun_semester (tahun, semester)");
        echo "✓ Unique key `uq_tahun_semester (tahun, semester)` berhasil ditambahkan.\n";
    } else {
        echo "✓ Unique key `uq_tahun_semester` sudah ada.\n";
    }

    // 4. Update data eksisting sesuai aturan Dinkes
    $stmtUpd2026 = $pdo->prepare("UPDATE ref_tahun SET semester = 1 WHERE tahun = '2026'");
    $stmtUpd2026->execute();
    echo "✓ Data tahun 2026 diset semester = 1.\n";

    $stmtUpdPrev = $pdo->prepare("UPDATE ref_tahun SET semester = 2 WHERE tahun IN ('2021', '2022', '2023', '2024', '2025')");
    $stmtUpdPrev->execute();
    echo "✓ Data tahun 2021-2025 diset semester = 2.\n";

    // 5. Pasang guard sentinel
    $insGuard = $pdo->prepare("
        INSERT INTO settings (nama_setting, nilai_setting, keterangan, Tanggal_Input)
        VALUES ('add_semester_to_ref_tahun_done', '1', 'Guard penambahan kolom semester pada tabel ref_tahun', NOW())
        ON DUPLICATE KEY UPDATE nilai_setting = VALUES(nilai_setting), Tanggal_Updata = NOW()
    ");
    $insGuard->execute();
    echo "✓ Guard sentinel `add_semester_to_ref_tahun_done` berhasil dicatat di settings.\n";

    echo "========================================================\n";
    echo "=== SUKSES: Migrasi kolom semester ref_tahun selesai. ===\n";
    echo "========================================================\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
