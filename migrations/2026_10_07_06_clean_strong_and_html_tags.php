<?php
/**
 * Migration: Bersihkan Tag <strong> dan Markup HTML Lainnya pada Tabel landing_konten
 * 
 * Target Kunci:
 * - klinis_penyebab_desc: hapus <strong> dan </strong>
 * - klinis_gejala_desc: hapus <strong>, </strong>, dan decode entitas &lt; menjadi <
 * - hpk_section_subtitle: ubah <strong>...</strong> menjadi Markdown **...**
 * - klinis_dampak_pendek_desc: buang markup <div class="impact-pill"> dan <i>...</i>
 * - klinis_dampak_panjang_desc: buang markup <div class="impact-pill"> dan <i>...</i>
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

    $targetUpdates = [
        'klinis_penyebab_desc' => [
            'label'       => 'Klinis: Poin Faktor Penyebab',
            'keterangan'  => 'Butir rincian penyebab gizi kronis (satu butir per baris, format Judul: Penjelasan)',
            'clean_value' => "Asupan Nutrisi Tidak Adekuat: Rendahnya konsumsi protein hewani, zat besi, zinc, dan mikronutrien penting dalam jangka waktu panjang.\nPola Asuh Kurang Optimal: Keterbatasan wawasan praktik Pemberian Makan Bayi dan Anak (PMBA) serta inisiasi menyusu dini.\nSanitasi & Air Bersih Terbatas: Lingkungan rumah tanpa jamban sehat memicu kontaminasi bakteri fekal.\nInfeksi Berulang: Balita sering mengalami diare kronis, cacingan, atau ISPA sehingga zat gizi terserap hilang."
        ],
        'klinis_gejala_desc' => [
            'label'       => 'Klinis: Poin Tanda & Gejala',
            'keterangan'  => 'Butir karakteristik klinis anak stunting (satu butir per baris, format Judul: Penjelasan)',
            'clean_value' => "Tinggi/Panjang Badan: Berada di bawah garis merah (< -2 Standar Deviasi kurva pertumbuhan WHO).\nErupsi Gigi Terlambat: Waktu tumbuh gigi susu balita lebih lambat dibandingkan tolok ukur usia.\nPerkembangan Motorik Tertinggal: Terlambat berguling, duduk, merangkak, hingga berjalan dibanding kurva KMS.\nTanda Wajah: Wajah anak tampak lebih muda dibanding anak seusianya secara kronologis.\nKapasitas Fokus Rendah: Daya ingat, daya konsentrasi, dan respons stimulus lingkungan cenderung pasif."
        ],
        'hpk_section_subtitle' => [
            'label'       => 'Sub-Judul Seksi 1.000 HPK',
            'keterangan'  => 'Penjelasan urgensi periode 1.000 HPK (gunakan **teks tebal**)',
            'clean_value' => "1.000 HPK adalah masa sejak pembuahan janin dalam kandungan hingga anak berusia 2 tahun. Kerusakan otak dan organ akibat kekurangan nutrisi pada periode ini bersifat **permanen dan tidak dapat diperbaiki (irreversible)**."
        ],
        'klinis_dampak_pendek_desc' => [
            'label'       => 'Klinis: Poin Dampak Pendek',
            'keterangan'  => 'Poin dampak langsung balita (satu butir per baris, tanpa tag HTML)',
            'clean_value' => "Daya tahan tubuh rendah sehingga anak gampang sakit dan lambat sembuh.\nHambatan pembentukan miliaran sinaps sel saraf otak.\nGangguan metabolisme glukosa dan pembentukan massa otot tubuh."
        ],
        'klinis_dampak_panjang_desc' => [
            'label'       => 'Klinis: Poin Dampak Panjang',
            'keterangan'  => 'Poin dampak permanen jangka panjang (satu butir per baris, tanpa tag HTML)',
            'clean_value' => "Penurunan kapasitas intelektual (IQ) dan daya saing produktivitas kerja di masa depan.\nPostur tubuh tidak optimal yang membatasi peluang profesi tertentu.\nKerentanan tinggi terhadap penyakit degeneratif (diabetes, obesitas sentral, penyakit jantung, stroke)."
        ]
    ];

    $selectStmt = $pdo->prepare("SELECT nilai, keterangan FROM landing_konten WHERE kunci = ?");
    $updateStmt = $pdo->prepare("UPDATE landing_konten SET nilai = :nilai, keterangan = :keterangan WHERE kunci = :kunci");

    echo "=== MEMULAI PEMBERSIHAN TAG <strong> DAN MARKUP HTML (landing_konten) ===\n\n";

    $updated = 0;
    foreach ($targetUpdates as $kunci => $config) {
        $selectStmt->execute([$kunci]);
        $row = $selectStmt->fetch(PDO::FETCH_ASSOC);

        $oldVal = $row ? $row['nilai'] : null;
        $newVal = $config['clean_value'];

        // Jika data existing ada, lakukan pembersihan dinamis
        if ($oldVal !== null) {
            $cleaned = $oldVal;

            if ($kunci === 'klinis_penyebab_desc') {
                $cleaned = preg_replace('/<\/?strong>/i', '', $cleaned);
            } elseif ($kunci === 'klinis_gejala_desc') {
                $cleaned = preg_replace('/<\/?strong>/i', '', $cleaned);
                $cleaned = str_replace('&lt;', '<', $cleaned);
                $cleaned = str_replace('&gt;', '>', $cleaned);
            } elseif ($kunci === 'hpk_section_subtitle') {
                $cleaned = preg_replace('/<strong>(.*?)<\/strong>/is', '**$1**', $cleaned);
            } elseif ($kunci === 'klinis_dampak_pendek_desc' || $kunci === 'klinis_dampak_panjang_desc') {
                // Ekstrak teks dari tag impact-pill atau buang tag
                if (preg_match_all('/<div class="impact-pill">(.*?)<\/div>/is', $cleaned, $matches)) {
                    $lines = [];
                    foreach ($matches[1] as $m) {
                        $line = strip_tags($m);
                        $line = trim(preg_replace('/\s+/', ' ', $line));
                        if ($line !== '') {
                            $lines[] = $line;
                        }
                    }
                    if (!empty($lines)) {
                        $cleaned = implode("\n", $lines);
                    }
                } else {
                    $cleaned = strip_tags($cleaned);
                }
            }

            // Jika hasil cleaning valid dan non-empty, gunakan hasil cleaning
            $cleaned = trim($cleaned);
            if ($cleaned !== '') {
                $newVal = $cleaned;
            }
        }

        $updateStmt->execute([
            ':nilai'      => $newVal,
            ':keterangan' => $config['keterangan'],
            ':kunci'      => $kunci
        ]);

        $updated++;
        echo "[OK] Kunci '{$kunci}':\n";
        echo "     Sebelumnya : " . ($oldVal !== null ? substr(str_replace(["\r", "\n"], ' ', $oldVal), 0, 75) . '...' : '(null)') . "\n";
        echo "     Sesudahnya : " . substr(str_replace(["\r", "\n"], ' ', $newVal), 0, 75) . "...\n";
        echo "     Baris baru : " . count(explode("\n", $newVal)) . " baris\n\n";
    }

    echo "=== SUKSES: {$updated} kunci konten landing page berhasil dibersihkan dari tag HTML! ===\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
