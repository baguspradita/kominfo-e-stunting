<?php
/**
 * Migrasi Database: Penambahan Kolom Semester pada Tabel data_pilah_cell & data_pilah_verifikasi
 * 
 * Tanggal: 14 Oktober 2026
 * Deskripsi:
 * 1. Menambahkan kolom `semester` TINYINT NOT NULL DEFAULT 1 AFTER `tahun` pada `data_pilah_cell`.
 * 2. Memperbarui nilai semester pada data eksisting `data_pilah_cell`:
 *    - Tahun 2026: set semester = 1
 *    - Tahun 2021 s/d 2025: set semester = 2
 * 3. Menyesuaikan index unik pada `data_pilah_cell` menjadi `uq_cell (kode_data_pilah, kode_kolom, kode_baris, tahun, semester)`.
 * 4. Menambahkan kolom `semester` TINYINT NOT NULL DEFAULT 1 AFTER `tahun` pada `data_pilah_verifikasi`.
 * 5. Memperbarui nilai semester pada data eksisting `data_pilah_verifikasi`:
 *    - Tahun 2026: set semester = 1
 *    - Tahun 2021 s/d 2025: set semester = 2
 * 6. Menyesuaikan unique key pada `data_pilah_verifikasi` menjadi `uq_verifikasi (kode_data_pilah, tahun, semester)`.
 * 7. Memasang guard sentinel `add_semester_to_cells_and_verifikasi_done` di tabel `settings`.
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $pdo = new PDO(
        'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
        DB_DATA_USER,
        DB_DATA_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "====================================================================\n";
    echo "Memulai migrasi kolom semester ke data_pilah_cell & verifikasi...\n";
    echo "====================================================================\n";

    // 0. Cek guard sentinel di settings
    $checkGuard = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE nama_setting = 'add_semester_to_cells_and_verifikasi_done'");
    $checkGuard->execute();
    if ((int)$checkGuard->fetchColumn() > 0) {
        echo "INFO: Migrasi add_semester_to_cells_and_verifikasi_done sudah pernah dieksekusi. Melewati.\n";
        exit(0);
    }

    // -------------------------------------------------------------
    // BAGIAN 1: data_pilah_cell
    // -------------------------------------------------------------
    echo "\n--- [1/2] Memproses tabel data_pilah_cell ---\n";

    // 1.1 Cek kolom semester
    $checkColCell = $pdo->query("SHOW COLUMNS FROM data_pilah_cell LIKE 'semester'")->fetchAll();
    if (empty($checkColCell)) {
        $pdo->exec("ALTER TABLE data_pilah_cell ADD COLUMN semester TINYINT NOT NULL DEFAULT 1 AFTER tahun");
        echo "✓ Kolom `semester` berhasil ditambahkan pada data_pilah_cell.\n";
    } else {
        echo "✓ Kolom `semester` sudah ada pada data_pilah_cell.\n";
    }

    // 1.2 Update nilai semester eksisting
    $stmtCell2026 = $pdo->prepare("UPDATE data_pilah_cell SET semester = 1 WHERE tahun = 2026");
    $stmtCell2026->execute();
    echo "✓ Update data_pilah_cell tahun 2026 -> semester = 1 (" . $stmtCell2026->rowCount() . " baris).\n";

    $stmtCellPrev = $pdo->prepare("UPDATE data_pilah_cell SET semester = 2 WHERE tahun IN (2021, 2022, 2023, 2024, 2025)");
    $stmtCellPrev->execute();
    echo "✓ Update data_pilah_cell tahun 2021-2025 -> semester = 2 (" . $stmtCellPrev->rowCount() . " baris).\n";

    // 1.3 Update unique index
    // Hapus uk_cell_unique lama jika ada
    $checkOldIdx = $pdo->query("SHOW INDEX FROM data_pilah_cell WHERE Key_name = 'uk_cell_unique'")->fetchAll();
    if (!empty($checkOldIdx)) {
        $pdo->exec("ALTER TABLE data_pilah_cell DROP INDEX uk_cell_unique");
        echo "✓ Index lama `uk_cell_unique` pada data_pilah_cell dihapus.\n";
    }

    // Hapus uq_cell jika sudah ada (idempotent)
    $checkUqCell = $pdo->query("SHOW INDEX FROM data_pilah_cell WHERE Key_name = 'uq_cell'")->fetchAll();
    if (empty($checkUqCell)) {
        $pdo->exec("ALTER TABLE data_pilah_cell ADD UNIQUE KEY uq_cell (kode_data_pilah, kode_kolom, kode_baris, tahun, semester)");
        echo "✓ Unique key `uq_cell (kode_data_pilah, kode_kolom, kode_baris, tahun, semester)` berhasil ditambahkan.\n";
    } else {
        echo "✓ Unique key `uq_cell` sudah ada pada data_pilah_cell.\n";
    }

    // Update idx_cell_lookup jika ada
    $checkLookup = $pdo->query("SHOW INDEX FROM data_pilah_cell WHERE Key_name = 'idx_cell_lookup'")->fetchAll();
    if (!empty($checkLookup)) {
        $pdo->exec("ALTER TABLE data_pilah_cell DROP INDEX idx_cell_lookup, ADD KEY idx_cell_lookup (tahun, semester, kode_baris, kode_kolom)");
        echo "✓ Index `idx_cell_lookup` diperbarui dengan kolom semester.\n";
    }

    // -------------------------------------------------------------
    // BAGIAN 2: data_pilah_verifikasi
    // -------------------------------------------------------------
    echo "\n--- [2/2] Memproses tabel data_pilah_verifikasi ---\n";

    // 2.1 Cek kolom semester
    $checkColVerif = $pdo->query("SHOW COLUMNS FROM data_pilah_verifikasi LIKE 'semester'")->fetchAll();
    if (empty($checkColVerif)) {
        $pdo->exec("ALTER TABLE data_pilah_verifikasi ADD COLUMN semester TINYINT NOT NULL DEFAULT 1 AFTER tahun");
        echo "✓ Kolom `semester` berhasil ditambahkan pada data_pilah_verifikasi.\n";
    } else {
        echo "✓ Kolom `semester` sudah ada pada data_pilah_verifikasi.\n";
    }

    // 2.2 Update nilai semester eksisting
    $stmtVerif2026 = $pdo->prepare("UPDATE data_pilah_verifikasi SET semester = 1 WHERE tahun = 2026");
    $stmtVerif2026->execute();
    echo "✓ Update data_pilah_verifikasi tahun 2026 -> semester = 1 (" . $stmtVerif2026->rowCount() . " baris).\n";

    $stmtVerifPrev = $pdo->prepare("UPDATE data_pilah_verifikasi SET semester = 2 WHERE tahun IN (2021, 2022, 2023, 2024, 2025)");
    $stmtVerifPrev->execute();
    echo "✓ Update data_pilah_verifikasi tahun 2021-2025 -> semester = 2 (" . $stmtVerifPrev->rowCount() . " baris).\n";

    // 2.3 Update unique key
    $checkOldVerifIdx = $pdo->query("SHOW INDEX FROM data_pilah_verifikasi WHERE Key_name = 'idx_verif_matriks'")->fetchAll();
    if (!empty($checkOldVerifIdx)) {
        $pdo->exec("ALTER TABLE data_pilah_verifikasi DROP INDEX idx_verif_matriks");
        echo "✓ Index lama `idx_verif_matriks` pada data_pilah_verifikasi dihapus.\n";
    }

    $checkUqVerif = $pdo->query("SHOW INDEX FROM data_pilah_verifikasi WHERE Key_name = 'uq_verifikasi'")->fetchAll();
    if (empty($checkUqVerif)) {
        $pdo->exec("ALTER TABLE data_pilah_verifikasi ADD UNIQUE KEY uq_verifikasi (kode_data_pilah, tahun, semester)");
        echo "✓ Unique key `uq_verifikasi (kode_data_pilah, tahun, semester)` berhasil ditambahkan.\n";
    } else {
        echo "✓ Unique key `uq_verifikasi` sudah ada pada data_pilah_verifikasi.\n";
    }

    // -------------------------------------------------------------
    // BAGIAN 3: Pasang guard sentinel
    // -------------------------------------------------------------
    $insGuard = $pdo->prepare("
        INSERT INTO settings (nama_setting, nilai_setting, keterangan, Tanggal_Input)
        VALUES ('add_semester_to_cells_and_verifikasi_done', '1', 'Guard penambahan kolom semester pada data_pilah_cell dan data_pilah_verifikasi', NOW())
        ON DUPLICATE KEY UPDATE nilai_setting = VALUES(nilai_setting), Tanggal_Updata = NOW()
    ");
    $insGuard->execute();
    echo "\n✓ Guard sentinel `add_semester_to_cells_and_verifikasi_done` berhasil dicatat di settings.\n";

    echo "====================================================================\n";
    echo "=== SUKSES: Migrasi kolom semester cells & verifikasi selesai. ===\n";
    echo "====================================================================\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
