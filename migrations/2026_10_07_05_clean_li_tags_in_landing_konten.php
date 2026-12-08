<?php
/**
 * Migration: Bersihkan Tag <li> pada Daftar Poin di Tabel landing_konten
 * 
 * Mengubah konten daftar poin (bullet points) yang awalnya menggunakan tag HTML <li>...</li>
 * menjadi teks baris baru (newline) yang bersih dan ramah pengguna (human-friendly).
 * Rendering ke <li>...</li> ditangani otomatis oleh helper cmsList().
 * 
 * Target Kunci:
 * - hpk_fase1_points
 * - hpk_fase2_points
 * - hpk_fase3_points
 * - klinis_penyebab_desc
 * - klinis_gejala_desc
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

    $targetKeys = [
        'hpk_fase1_points' => [
            'label' => 'Fase 1: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci fase 1 (satu butir per baris, tanpa tag <li>)',
            'clean' => "Pemeriksaan Antenatal Care (ANC) terpadu minimal 6 kali dengan dokter/bidan.\nKonsumsi minimal 90 butir Tablet Tambah Darah (TTD) selama masa kehamilan.\nPemenuhan asupan protein hewani, asam folat, kalsium, dan kalori seimbang bagi ibu hamil.\nPenapisan USG dini dan triple eliminasi (HIV, Sifilis, Hepatitis B)."
        ],
        'hpk_fase2_points' => [
            'label' => 'Fase 2: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci fase 2 (satu butir per baris, tanpa tag <li>)',
            'clean' => "Inisiasi Menyusu Dini (IMD) segera dalam 1 jam pertama setelah persalinan.\nPemberian ASI Eksklusif murni tanpa tambahan makanan maupun minuman formula.\nPemberian kolostrum (cairan emas pertama ASI) sebagai perlindungan imun alami.\nPenimbangan bulanan, pengukuran panjang badan, dan imunisasi dasar lengkap."
        ],
        'hpk_fase3_points' => [
            'label' => 'Fase 3: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci fase 3 (satu butir per baris, tanpa tag <li>)',
            'clean' => "Pemberian Makanan Pendamping ASI (MP-ASI) padat gizi kaya protein hewani (telur, ikan lokal, daging).\nMelanjutkan pemberian ASI hingga anak berusia genap 2 tahun.\nPemberian kapsul Vitamin A, obat cacing berkala, dan pemantauan stimulasi motorik di Posyandu.\nPenerapan perilaku hidup bersih dan sehat (PHBS) serta sanitasi keluarga."
        ],
        'klinis_penyebab_desc' => [
            'label' => 'Klinis: Poin Faktor Penyebab',
            'desc'  => 'Butir rincian penyebab gizi kronis (satu butir per baris, tanpa tag <li>)',
            'clean' => "<strong>Asupan Nutrisi Tidak Adekuat:</strong> Rendahnya konsumsi protein hewani, zat besi, zinc, dan mikronutrien penting dalam jangka waktu panjang.\n<strong>Pola Asuh Kurang Optimal:</strong> Keterbatasan wawasan praktik Pemberian Makan Bayi dan Anak (PMBA) serta inisiasi menyusu dini.\n<strong>Sanitasi & Air Bersih Terbatas:</strong> Lingkungan rumah tanpa jamban sehat memicu kontaminasi bakteri fekal.\n<strong>Infeksi Berulang:</strong> Balita sering mengalami diare kronis, cacingan, atau ISPA sehingga zat gizi terserap hilang."
        ],
        'klinis_gejala_desc' => [
            'label' => 'Klinis: Poin Tanda & Gejala',
            'desc'  => 'Butir karakteristik klinis anak stunting (satu butir per baris, tanpa tag <li>)',
            'clean' => "<strong>Tinggi/Panjang Badan:</strong> Berada di bawah garis merah (< -2 Standar Deviasi kurva pertumbuhan WHO).\n<strong>Erupsi Gigi Terlambat:</strong> Waktu tumbuh gigi susu balita lebih lambat dibandingkan tolok ukur usia.\n<strong>Perkembangan Motorik Tertinggal:</strong> Terlambat berguling, duduk, merangkak, hingga berjalan dibanding kurva KMS.\n<strong>Tanda Wajah:</strong> Wajah anak tampak lebih muda dibanding anak seusianya secara kronologis.\n<strong>Kapasitas Fokus Rendah:</strong> Daya ingat, daya konsentrasi, dan respons stimulus lingkungan cenderung pasif."
        ]
    ];

    $updateStmt = $pdo->prepare("
        UPDATE landing_konten 
        SET nilai = :nilai, keterangan = :keterangan
        WHERE kunci = :kunci
    ");

    $selectStmt = $pdo->prepare("SELECT nilai FROM landing_konten WHERE kunci = ?");

    $updatedCount = 0;
    echo "=== MEMULAI PEMBERSIHAN TAG <li> PADA TABEL landing_konten ===\n\n";

    foreach ($targetKeys as $kunci => $info) {
        $selectStmt->execute([$kunci]);
        $curr = $selectStmt->fetch(PDO::FETCH_ASSOC);

        $oldVal = $curr ? $curr['nilai'] : null;
        $newVal = $info['clean'];

        // Jika ada nilai existing dan mengandung <li>, kita konversi dari existing jika berbeda
        if ($oldVal && stripos($oldVal, '<li') !== false) {
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $oldVal, $matches)) {
                $convertedLines = [];
                foreach ($matches[1] as $item) {
                    $t = trim($item);
                    $t = preg_replace('/\s+/', ' ', $t);
                    $convertedLines[] = $t;
                }
                if (!empty($convertedLines)) {
                    $newVal = implode("\n", $convertedLines);
                }
            }
        }

        $updateStmt->execute([
            ':nilai'      => $newVal,
            ':keterangan' => $info['desc'],
            ':kunci'      => $kunci
        ]);

        $updatedCount++;
        echo "[OK] Kunci '{$kunci}':\n";
        echo "     Sebelumnya : " . ($oldVal !== null ? substr(str_replace(["\r", "\n"], ' ', $oldVal), 0, 70) . '...' : '(tidak ada)') . "\n";
        echo "     Sesudahnya : " . substr(str_replace(["\r", "\n"], ' ', $newVal), 0, 70) . "...\n";
        echo "     Baris baru : " . count(explode("\n", $newVal)) . " butir\n\n";
    }

    echo "=== SUKSES: {$updatedCount} field daftar poin berhasil dibersihkan dari tag <li> ===\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
