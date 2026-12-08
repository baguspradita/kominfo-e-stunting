<?php
/**
 * Migrasi & Agregasi: Penyelarasan Kolom ST97 DATA KB PASCA KEGUGURAN PER KAPANEWON
 * Menyederhanakan 12 sub-kolom menjadi 8 kolom utama datar (flat 1 baris)
 * agar identik dengan tabel Dashboard Stunting Publik (Halaman 8).
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $pdo = new PDO(
        'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
        DB_DATA_USER,
        DB_DATA_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "=== MEMULAI MIGRASI PENYELARASAN 8 KOLOM MATRIKS ST97 ===\n";

    // 0. Cek guard sentinel di settings
    $checkGuard = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE nama_setting = 'simplify_st97_kb_keguguran_done'");
    $checkGuard->execute();
    if ((int)$checkGuard->fetchColumn() > 0) {
        echo "INFO: Migrasi simplify_st97_kb_keguguran_done sudah pernah dieksekusi sebelumnya. Melewati.\n";
        exit(0);
    }

    $pdo->beginTransaction();

    // 1. Ambil seluruh data cell eksisting untuk ST97
    $stmtCell = $pdo->prepare("
        SELECT tahun, kode_baris, kode_kolom, val, id_instansi
        FROM data_pilah_cell
        WHERE kode_data_pilah = 'ST97'
        ORDER BY tahun ASC, kode_baris ASC
    ");
    $stmtCell->execute();
    $existingCells = $stmtCell->fetchAll(PDO::FETCH_ASSOC);

    echo "Jumlah cell eksisting ST97: " . count($existingCells) . "\n";

    // Petakan cell per tahun dan per kode_baris
    $dataByYearRow = [];
    $instansiByYearRow = [];

    foreach ($existingCells as $cell) {
        $th = (int)$cell['tahun'];
        $baris = $cell['kode_baris'];
        $colKey = str_replace('ST97.', '', $cell['kode_kolom']);
        $val = $cell['val'];

        if (!isset($dataByYearRow[$th])) {
            $dataByYearRow[$th] = [];
            $instansiByYearRow[$th] = [];
        }
        if (!isset($dataByYearRow[$th][$baris])) {
            $dataByYearRow[$th][$baris] = [];
            $instansiByYearRow[$th][$baris] = !empty($cell['id_instansi']) ? $cell['id_instansi'] : 8;
        }

        $dataByYearRow[$th][$baris][$colKey] = $val !== null ? (float)$val : null;
    }

    // 2. Agregasi ke 8 kolom utama
    $aggregatedRows = [];
    $newColKeys = ['total', 'suntikan', 'pil', 'kondom', 'implan', 'iud', 'vasektomi', 'tubektomi'];

    foreach ($dataByYearRow as $th => $rows) {
        foreach ($rows as $baris => $vals) {
            $idInstansi = $instansiByYearRow[$th][$baris] ?? 8;

            // Agregasi:
            // total: dari total
            // suntikan: suntik_1bln + suntik_3komb + suntik_3prog
            // pil: pil_komb + pil_prog
            // kondom: dari kondom
            // implan: implan_1 + implan_2
            // iud: dari iud
            // vasektomi: dari vasektomi
            // tubektomi: dari tubektomi
            $aggValues = [
                'total'     => isset($vals['total']) ? (float)$vals['total'] : 0,
                'suntikan'  => (float)($vals['suntik_1bln'] ?? 0) + (float)($vals['suntik_3komb'] ?? 0) + (float)($vals['suntik_3prog'] ?? 0),
                'pil'       => (float)($vals['pil_komb'] ?? 0) + (float)($vals['pil_prog'] ?? 0),
                'kondom'    => isset($vals['kondom']) ? (float)$vals['kondom'] : 0,
                'implan'    => (float)($vals['implan_1'] ?? 0) + (float)($vals['implan_2'] ?? 0),
                'iud'       => isset($vals['iud']) ? (float)$vals['iud'] : 0,
                'vasektomi' => isset($vals['vasektomi']) ? (float)$vals['vasektomi'] : 0,
                'tubektomi' => isset($vals['tubektomi']) ? (float)$vals['tubektomi'] : 0,
            ];

            foreach ($newColKeys as $nk) {
                $aggregatedRows[] = [
                    'tahun'         => $th,
                    'kode_baris'    => $baris,
                    'kode_kolom'    => 'ST97.' . $nk,
                    'val'           => $aggValues[$nk],
                    'id_instansi'   => $idInstansi
                ];
            }
        }
    }

    echo "Jumlah cell baru hasil agregasi (8 kolom): " . count($aggregatedRows) . "\n";

    // 3. Hapus cell lama ST97 di data_pilah_cell
    $delCells = $pdo->prepare("DELETE FROM data_pilah_cell WHERE kode_data_pilah = 'ST97'");
    $delCells->execute();
    echo "Cell lama ST97 berhasil dihapus.\n";

    // 4. Perbarui kolom di data_pilah_kolom untuk ST97
    $delKolom = $pdo->prepare("DELETE FROM data_pilah_kolom WHERE kode_data_pilah = 'ST97'");
    $delKolom->execute();
    echo "Definisi 12 kolom lama ST97 di data_pilah_kolom berhasil dihapus.\n";

    // Masukkan 8 kolom baru datar (flat header)
    $newColsDef = [
        ['kode' => 'ST97.total',     'nama' => 'JUMLAH PESERTA'],
        ['kode' => 'ST97.suntikan',  'nama' => 'SUNTIKAN'],
        ['kode' => 'ST97.pil',       'nama' => 'PIL'],
        ['kode' => 'ST97.kondom',    'nama' => 'KONDOM'],
        ['kode' => 'ST97.implan',    'nama' => 'IMPLAN'],
        ['kode' => 'ST97.iud',       'nama' => 'IUD'],
        ['kode' => 'ST97.vasektomi', 'nama' => 'VASEKTOMI'],
        ['kode' => 'ST97.tubektomi', 'nama' => 'TUBEKTOMI'],
    ];

    $insKolom = $pdo->prepare("
        INSERT INTO data_pilah_kolom (kode_data_pilah, kode_kolom, nama_kolom, header_kolom, tipe_kolom, aktif)
        VALUES ('ST97', :kode_kolom, :nama_kolom, '', 'biasa', 1)
    ");

    foreach ($newColsDef as $nc) {
        $insKolom->execute([
            ':kode_kolom' => $nc['kode'],
            ':nama_kolom' => $nc['nama'],
        ]);
        echo "  - Kolom dibuat: {$nc['kode']} ({$nc['nama']})\n";
    }

    // 5. Masukkan cell-cell baru ke data_pilah_cell
    $insCell = $pdo->prepare("
        INSERT INTO data_pilah_cell (tahun, kode_baris, kode_kolom, val, kode_data_pilah, id_instansi)
        VALUES (:tahun, :kode_baris, :kode_kolom, :val, 'ST97', :id_instansi)
    ");

    foreach ($aggregatedRows as $ar) {
        $insCell->execute([
            ':tahun'       => $ar['tahun'],
            ':kode_baris'  => $ar['kode_baris'],
            ':kode_kolom'  => $ar['kode_kolom'],
            ':val'         => $ar['val'],
            ':id_instansi' => $ar['id_instansi'],
        ]);
    }
    echo "Berhasil memasukkan " . count($aggregatedRows) . " sel baru ke data_pilah_cell.\n";

    // 6. Pasang guard sentinel
    $insGuard = $pdo->prepare("
        INSERT INTO settings (nama_setting, nilai_setting, keterangan)
        VALUES ('simplify_st97_kb_keguguran_done', '1', 'Guard penyelarasan 8 kolom matriks ST97 KB Pasca Keguguran')
    ");
    $insGuard->execute();

    $pdo->commit();
    echo "=== SUKSES: Migrasi penyelarasan 8 kolom ST97 selesai. ===\n";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
