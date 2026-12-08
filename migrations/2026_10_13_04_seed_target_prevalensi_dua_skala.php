<?php
/**
 * Migrasi & Seeding: Target Prevalensi Stunting (2 Skala: Nasional & Sleman)
 * Kategori: statistik di tabel landing_konten
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $pdo = new PDO(
        'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
        DB_DATA_USER,
        DB_DATA_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $items = [
        [
            'kunci' => 'stat_target_nasional_angka',
            'nilai' => '0,00%',
            'label' => 'Target Prevalensi Nasional (Angka)',
            'kategori' => 'statistik',
            'keterangan' => 'Angka target prevalensi stunting skala nasional'
        ],
        [
            'kunci' => 'stat_target_nasional_label',
            'nilai' => 'Target Nasional',
            'label' => 'Label Target Nasional',
            'kategori' => 'statistik',
            'keterangan' => 'Label judul target nasional'
        ],
        [
            'kunci' => 'stat_target_nasional_sub',
            'nilai' => 'Target Prevalensi Nasional',
            'label' => 'Sub-Keterangan Target Nasional',
            'kategori' => 'statistik',
            'keterangan' => 'Sub-keterangan penjelasan target skala nasional'
        ],
        [
            'kunci' => 'stat_target_prevalensi',
            'nilai' => '0,00%',
            'label' => 'Target Prevalensi Stunting Sleman',
            'kategori' => 'statistik',
            'keterangan' => 'Angka target prevalensi stunting Kabupaten Sleman'
        ],
        [
            'kunci' => 'stat_target_label',
            'nilai' => 'Target Sleman 2025',
            'label' => 'Label Target Sleman',
            'kategori' => 'statistik',
            'keterangan' => 'Label judul target Kabupaten Sleman'
        ],
        [
            'kunci' => 'stat_target_sleman_sub',
            'nilai' => 'Target Penurunan Stunting Sleman',
            'label' => 'Sub-Keterangan Target Sleman',
            'kategori' => 'statistik',
            'keterangan' => 'Sub-keterangan penjelasan target Kabupaten Sleman'
        ]
    ];

    $stmt = $pdo->prepare("
        INSERT INTO landing_konten (kunci, nilai, label, kategori, keterangan)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            nilai = VALUES(nilai),
            label = VALUES(label),
            kategori = VALUES(kategori),
            keterangan = VALUES(keterangan)
    ");

    foreach ($items as $item) {
        $stmt->execute([
            $item['kunci'],
            $item['nilai'],
            $item['label'],
            $item['kategori'],
            $item['keterangan']
        ]);
        echo "[OK] Disimpan: {$item['kunci']} => {$item['nilai']}\n";
    }

    echo "\n[SELESAI] Migrasi dan seeding 2 skala target prevalensi berhasil.\n";

} catch (Exception $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
