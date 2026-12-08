<?php
/**
 * Migration 2026_10_13_02: Pembersihan dan Pencegahan Kebocoran Tag HTML pada Field Polos CMS
 * Tanggal: 13 Oktober 2026
 *
 * Tujuan:
 * 1. landing_konten:
 *    - Field butir (hpk_fase1_points, hpk_fase2_points, hpk_fase3_points, klinis_penyebab_desc, klinis_gejala_desc):
 *      konversi </li>, </p>, <br> -> \n, strip_tags(), rapi per-baris.
 *    - Field dampak (klinis_dampak_pendek_desc, klinis_dampak_panjang_desc):
 *      konversi </div>, </li>, <br> -> \n, strip_tags(), rapi per-baris.
 *    - 6 deskripsi inovasi & 4 pilar:
 *      bersihkan tag <p>, <br>, <strong>, <span>, dll. menjadi teks polos bersih.
 *    - cta_deskripsi & footer_alamat:
 *      bersihkan dari tag <p>, <br>, dll.
 *    - DIKECUALIKAN (Tetap Rich Text CKEditor):
 *      definisi_stunting_quote, definisi_stunting_penjelasan, inovasi_pecah_ranting_desc, footer_disclaimer.
 * 2. landing_banners, landing_berita, landing_dokumen, landing_regulasi:
 *    - Bersihkan tag HTML yang tidak diinginkan pada seluruh field plain-text.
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

    echo "====================================================================\n";
    echo "MEMULAI MIGRASI 2026_10_13_02: PEMBERSIHAN DATA EKSISTING DARI HTML\n";
    echo "====================================================================\n\n";

    // 4 Field CKEditor Resmi yang DILINDUNGI
    $protectedCkEditorKeys = [
        'definisi_stunting_quote',
        'definisi_stunting_penjelasan',
        'inovasi_pecah_ranting_desc',
        'footer_disclaimer'
    ];

    // Helper: Konversi butir/blok HTML ke baris teks polos newline
    function cleanHtmlBulletsToLines($str) {
        if (!is_string($str) || $str === '') return $str;
        $t = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $str);
        $t = preg_replace('/javascript:[^"\'\s>]*/i', '', $t);
        // Ubah tag penutup blok/list & break menjadi \n
        $t = preg_replace('/<\/(li|p|div|h[1-6])>\s*/i', "\n", $t);
        $t = preg_replace('/<(br|hr)\s*\/?>\s*/i', "\n", $t);
        $t = str_replace(['&lt;', '&gt;', '&amp;', '&quot;', '&#039;'], ['<', '>', '&', '"', "'"], $t);
        $t = strip_tags($t);
        $t = str_replace(["\r\n", "\r"], "\n", $t);
        $lines = explode("\n", $t);
        $cleanLines = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $cleanLines[] = $trimmed;
            }
        }
        return implode("\n", $cleanLines);
    }

    // Helper: Konversi inline HTML ke single line plain text
    function cleanHtmlToSingleLine($str) {
        if (!is_string($str) || $str === '') return $str;
        $t = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $str);
        $t = preg_replace('/javascript:[^"\'\s>]*/i', '', $t);
        $t = preg_replace('/<\/(li|p|div)>\s*/i', ' ', $t);
        $t = preg_replace('/<(br|hr)\s*\/?>\s*/i', ' ', $t);
        $t = str_replace(['&lt;', '&gt;', '&amp;', '&quot;', '&#039;'], ['<', '>', '&', '"', "'"], $t);
        $t = strip_tags($t);
        $t = preg_replace('/\s+/', ' ', $t);
        return trim($t);
    }

    // -------------------------------------------------------------
    // 1. PEMBERSIHAN TABEL landing_konten
    // -------------------------------------------------------------
    echo "--- 1. PEMBERSIHAN TABEL landing_konten ---\n";

    // A. Field Butir Edukasi & Klinis
    $bulletKeys = [
        'hpk_fase1_points',
        'hpk_fase2_points',
        'hpk_fase3_points',
        'klinis_penyebab_desc',
        'klinis_gejala_desc'
    ];
    $stmtBullet = $pdo->prepare("SELECT id, kunci, nilai FROM landing_konten WHERE kunci = ?");
    $updBullet = $pdo->prepare("UPDATE landing_konten SET nilai = ? WHERE id = ?");

    foreach ($bulletKeys as $bk) {
        $stmtBullet->execute([$bk]);
        $row = $stmtBullet->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $cleaned = cleanHtmlBulletsToLines($row['nilai']);
            if ($cleaned !== $row['nilai']) {
                $updBullet->execute([$cleaned, $row['id']]);
                echo "[BULLET OK] '{$bk}' dibersihkan dari HTML menjadi teks list newline.\n";
            } else {
                echo "[BULLET SKIP] '{$bk}' sudah dalam format teks bersih.\n";
            }
        }
    }

    // B. Field Dampak Klinis
    $impactKeys = [
        'klinis_dampak_pendek_desc',
        'klinis_dampak_panjang_desc'
    ];
    foreach ($impactKeys as $ik) {
        $stmtBullet->execute([$ik]);
        $row = $stmtBullet->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $cleaned = cleanHtmlBulletsToLines($row['nilai']);
            if ($cleaned !== $row['nilai']) {
                $updBullet->execute([$cleaned, $row['id']]);
                echo "[IMPACT OK] '{$ik}' dibersihkan dari <div>/HTML menjadi teks newline.\n";
            } else {
                echo "[IMPACT SKIP] '{$ik}' sudah bersih.\n";
            }
        }
    }

    // C. 6 Deskripsi Inovasi Kolaboratif & 4 Pilar Fokus Program
    $inovasiDescKeys = [
        'inovasi_genting_desc',
        'inovasi_aks_desc',
        'inovasi_dashat_desc',
        'inovasi_pos_gizi_desc',
        'inovasi_gambang_desc',
        'inovasi_getartala_desc',
        'inovasi_pandu_desc',
        'inovasi_pandu_teman_desc',
        'inovasi_pilar1_desc',
        'inovasi_pilar2_desc',
        'inovasi_pilar3_desc',
        'inovasi_pilar4_desc'
    ];
    foreach ($inovasiDescKeys as $idk) {
        $stmtBullet->execute([$idk]);
        $row = $stmtBullet->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $cleaned = cleanHtmlToSingleLine($row['nilai']);
            if ($cleaned !== $row['nilai']) {
                $updBullet->execute([$cleaned, $row['id']]);
                echo "[INOVASI OK] '{$idk}' dibersihkan dari tag <p>, <br>, <strong>, dll.\n";
            } else {
                echo "[INOVASI SKIP] '{$idk}' sudah bersih.\n";
            }
        }
    }

    // D. Uraian CTA & Alamat Footer
    $ctaAlamatKeys = [
        'cta_deskripsi',
        'footer_alamat'
    ];
    foreach ($ctaAlamatKeys as $cak) {
        $stmtBullet->execute([$cak]);
        $row = $stmtBullet->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $cleaned = cleanHtmlToSingleLine($row['nilai']);
            if ($cleaned !== $row['nilai']) {
                $updBullet->execute([$cleaned, $row['id']]);
                echo "[CTA/ALAMAT OK] '{$cak}' dibersihkan dari <p> dan <br>.\n";
            } else {
                echo "[CTA/ALAMAT SKIP] '{$cak}' sudah bersih.\n";
            }
        }
    }

    // E. Scan seluruh baris plain text lain di landing_konten (JANGAN bersihkan 4 field CKEditor)
    $allRows = $pdo->query("SELECT id, kunci, nilai FROM landing_konten")->fetchAll(PDO::FETCH_ASSOC);
    $otherCleanedCount = 0;
    foreach ($allRows as $r) {
        $kunci = $r['kunci'];
        if (in_array($kunci, $protectedCkEditorKeys, true)) {
            // Field CKEditor resmi DILINDUNGI
            continue;
        }
        if (in_array($kunci, $bulletKeys, true) || in_array($kunci, $impactKeys, true) || in_array($kunci, $inovasiDescKeys, true) || in_array($kunci, $ctaAlamatKeys, true)) {
            continue; // Sudah diproses spesifik
        }
        $val = $r['nilai'];
        if ($val === null || $val === '') continue;

        // Cek apakah mengandung tag HTML tidak diinginkan
        if (preg_match('/<[a-z\/][^>]*>/i', $val)) {
            // Jika ada baris baru, bersihkan per baris
            if (strpos($val, "\n") !== false || preg_match('/<\/(p|div|li)>/i', $val)) {
                $cleaned = cleanHtmlBulletsToLines($val);
            } else {
                $cleaned = cleanHtmlToSingleLine($val);
            }
            if ($cleaned !== $val) {
                $updBullet->execute([$cleaned, $r['id']]);
                $otherCleanedCount++;
                echo "[SCAN OK] Kunci '{$kunci}' dibersihkan dari tag HTML.\n";
            }
        }
    }
    echo "Total baris lain di landing_konten yang dibersihkan: {$otherCleanedCount}\n\n";

    // -------------------------------------------------------------
    // 2. PEMBERSIHAN TABEL landing_banners
    // -------------------------------------------------------------
    echo "--- 2. PEMBERSIHAN TABEL landing_banners ---\n";
    $bannerCols = ['judul', 'subjudul', 'deskripsi', 'badge_text', 'badge_icon', 'btn_primary_text', 'btn_primary_url', 'btn_secondary_text', 'btn_secondary_url'];
    $banners = $pdo->query("SELECT * FROM landing_banners")->fetchAll(PDO::FETCH_ASSOC);
    $bannersCleaned = 0;
    foreach ($banners as $b) {
        $updates = [];
        $params = [];
        foreach ($bannerCols as $col) {
            $val = $b[$col] ?? '';
            if (is_string($val) && preg_match('/<[a-z\/][^>]*>/i', $val)) {
                $clean = cleanHtmlToSingleLine($val);
                $updates[] = "{$col} = ?";
                $params[] = $clean;
            }
        }
        if (!empty($updates)) {
            $params[] = $b['id'];
            $sql = "UPDATE landing_banners SET " . implode(', ', $updates) . " WHERE id = ?";
            $pdo->prepare($sql)->execute($params);
            $bannersCleaned++;
            echo "[BANNER OK] ID {$b['id']} ({$b['judul']}) dibersihkan dari tag HTML.\n";
        }
    }
    echo "Total banner yang dibersihkan: {$bannersCleaned}\n\n";

    // -------------------------------------------------------------
    // 3. PEMBERSIHAN TABEL landing_berita
    // -------------------------------------------------------------
    echo "--- 3. PEMBERSIHAN TABEL landing_berita ---\n";
    $beritaCols = ['judul', 'sumber', 'badge_icon', 'badge_label', 'url_link'];
    $beritaList = $pdo->query("SELECT * FROM landing_berita")->fetchAll(PDO::FETCH_ASSOC);
    $beritaCleaned = 0;
    foreach ($beritaList as $item) {
        $updates = [];
        $params = [];
        foreach ($beritaCols as $col) {
            $val = $item[$col] ?? '';
            if (is_string($val) && preg_match('/<[a-z\/][^>]*>/i', $val)) {
                $clean = cleanHtmlToSingleLine($val);
                $updates[] = "{$col} = ?";
                $params[] = $clean;
            }
        }
        if (!empty($updates)) {
            $params[] = $item['id'];
            $sql = "UPDATE landing_berita SET " . implode(', ', $updates) . " WHERE id = ?";
            $pdo->prepare($sql)->execute($params);
            $beritaCleaned++;
            echo "[BERITA OK] ID {$item['id']} ({$item['judul']}) dibersihkan dari tag HTML.\n";
        }
    }
    echo "Total berita yang dibersihkan: {$beritaCleaned}\n\n";

    // -------------------------------------------------------------
    // 4. PEMBERSIHAN TABEL landing_dokumen
    // -------------------------------------------------------------
    echo "--- 4. PEMBERSIHAN TABEL landing_dokumen ---\n";
    $dokumenCols = ['judul', 'deskripsi', 'opd', 'url_eksternal'];
    $dokumenList = $pdo->query("SELECT * FROM landing_dokumen")->fetchAll(PDO::FETCH_ASSOC);
    $dokumenCleaned = 0;
    foreach ($dokumenList as $item) {
        $updates = [];
        $params = [];
        foreach ($dokumenCols as $col) {
            $val = $item[$col] ?? '';
            if (is_string($val) && preg_match('/<[a-z\/][^>]*>/i', $val)) {
                $clean = cleanHtmlToSingleLine($val);
                $updates[] = "{$col} = ?";
                $params[] = $clean;
            }
        }
        if (!empty($updates)) {
            $params[] = $item['id'];
            $sql = "UPDATE landing_dokumen SET " . implode(', ', $updates) . " WHERE id = ?";
            $pdo->prepare($sql)->execute($params);
            $dokumenCleaned++;
            echo "[DOKUMEN OK] ID {$item['id']} ({$item['judul']}) dibersihkan dari tag HTML.\n";
        }
    }
    echo "Total dokumen yang dibersihkan: {$dokumenCleaned}\n\n";

    // -------------------------------------------------------------
    // 5. PEMBERSIHAN TABEL landing_regulasi
    // -------------------------------------------------------------
    echo "--- 5. PEMBERSIHAN TABEL landing_regulasi ---\n";
    $regulasiCols = ['nomor_urut', 'jenis_regulasi', 'badge_class', 'nama_regulasi', 'tentang', 'ringkasan', 'url_jdih'];
    $regulasiList = $pdo->query("SELECT * FROM landing_regulasi")->fetchAll(PDO::FETCH_ASSOC);
    $regulasiCleaned = 0;
    foreach ($regulasiList as $item) {
        $updates = [];
        $params = [];
        foreach ($regulasiCols as $col) {
            $val = $item[$col] ?? '';
            if (is_string($val) && preg_match('/<[a-z\/][^>]*>/i', $val)) {
                $clean = cleanHtmlToSingleLine($val);
                $updates[] = "{$col} = ?";
                $params[] = $clean;
            }
        }
        if (!empty($updates)) {
            $params[] = $item['id'];
            $sql = "UPDATE landing_regulasi SET " . implode(', ', $updates) . " WHERE id = ?";
            $pdo->prepare($sql)->execute($params);
            $regulasiCleaned++;
            echo "[REGULASI OK] ID {$item['id']} ({$item['nama_regulasi']}) dibersihkan dari tag HTML.\n";
        }
    }
    echo "Total regulasi yang dibersihkan: {$regulasiCleaned}\n\n";

    echo "====================================================================\n";
    echo "MIGRASI 2026_10_13_02 SELESAI DENGAN SUKSES!\n";
    echo "====================================================================\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
