<?php
/**
 * CLI Audit & Verifikasi Akhir Pembersihan Data Konten Publik
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $pdo = new PDO(
        'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
        DB_DATA_USER,
        DB_DATA_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "=========================================================\n";
    echo " AUDIT & VERIFIKASI AKHIR KONTEN PUBLIK (100% CLEAN DB)  \n";
    echo "=========================================================\n\n";

    $hasErrors = false;
    $tables = [
        'landing_konten'   => ['kunci', 'nilai', 'label', 'kategori', 'keterangan'],
        'landing_banners'  => ['judul', 'subjudul', 'deskripsi', 'badge_text', 'badge_icon', 'btn_primary_text', 'btn_primary_url', 'btn_secondary_text', 'btn_secondary_url'],
        'landing_berita'   => ['judul', 'sumber', 'badge_icon', 'badge_label', 'url_link'],
        'landing_dokumen'  => ['judul', 'deskripsi', 'opd', 'url_eksternal'],
        'landing_regulasi' => ['nomor_urut', 'jenis_regulasi', 'nama_regulasi', 'tentang', 'ringkasan', 'url_jdih']
    ];

    $htmlPattern = '/<[a-z\/][^>]*>|javascript:/i';

    foreach ($tables as $tbl => $columns) {
        $colsList = implode(', ', $columns);
        $rows = $pdo->query("SELECT id, $colsList FROM $tbl")->fetchAll(PDO::FETCH_ASSOC);
        echo "--> Memeriksa tabel `{$tbl}` (" . count($rows) . " baris)...\n";
        
        $dirtyCount = 0;
        foreach ($rows as $r) {
            foreach ($columns as $c) {
                $val = $r[$c] ?? '';
                if ($val !== '' && $val !== null) {
                    if (preg_match($htmlPattern, $val, $match)) {
                        echo "  [FAIL] Row ID {$r['id']} col '{$c}' mengandung HTML/JS: " . htmlspecialchars($match[0]) . "\n";
                        echo "         Snippet: " . substr(str_replace(["\r", "\n"], ' ', $val), 0, 80) . "\n";
                        $dirtyCount++;
                        $hasErrors = true;
                    }
                }
            }
        }
        
        if ($dirtyCount === 0) {
            echo "  [PASS] Seluruh kolom di `{$tbl}` 100% BEBAS dari tag HTML & script code!\n";
        }
        echo "\n";
    }

    // 2. Verifikasi Data Dummy
    echo "--> Memeriksa sisa data dummy / uji coba...\n";
    $testBanners = $pdo->query("SELECT COUNT(*) FROM landing_banners WHERE LOWER(TRIM(judul)) = 'test'")->fetchColumn();
    if ($testBanners > 0) {
        echo "  [FAIL] Masih ditemukan banner dengan judul 'test'!\n";
        $hasErrors = true;
    } else {
        echo "  [PASS] Tidak ada banner dummy ('test').\n";
    }

    $testRegulasi = $pdo->query("SELECT COUNT(*) FROM landing_regulasi WHERE nama_regulasi LIKE '%Uji Coba%' OR tentang LIKE '%Uji Coba%'")->fetchColumn();
    if ($testRegulasi > 0) {
        echo "  [FAIL] Masih ditemukan regulasi uji coba!\n";
        $hasErrors = true;
    } else {
        echo "  [PASS] Tidak ada regulasi dummy ('Perda Uji Coba 99/2026').\n";
    }

    // 3. Verifikasi Isi Kunci Khusus di landing_konten
    echo "\n--> Memeriksa integritas kunci-kunci khusus...\n";
    $keysCheck = [
        'hpk_section_subtitle' => function($val) {
            return strpos($val, '**permanen dan tidak dapat diperbaiki (irreversible)**') !== false
                && strpos($val, '<strong') === false;
        },
        'hpk_fase1_points' => function($val) {
            return strpos($val, '<li') === false && count(explode("\n", trim($val))) >= 4;
        },
        'hpk_fase2_points' => function($val) {
            return strpos($val, '<li') === false && count(explode("\n", trim($val))) >= 4;
        },
        'hpk_fase3_points' => function($val) {
            return strpos($val, '<li') === false && count(explode("\n", trim($val))) >= 4;
        },
        'klinis_penyebab_desc' => function($val) {
            return strpos($val, '<li') === false && strpos($val, '<strong') === false
                && strpos($val, 'Asupan Nutrisi Tidak Adekuat:') !== false;
        },
        'klinis_gejala_desc' => function($val) {
            return strpos($val, '<li') === false && strpos($val, '<strong') === false
                && strpos($val, '< -2') !== false;
        },
        'klinis_dampak_pendek_desc' => function($val) {
            return strpos($val, '<div') === false && strpos($val, '<i') === false
                && count(explode("\n", trim($val))) >= 3;
        },
        'klinis_dampak_panjang_desc' => function($val) {
            return strpos($val, '<div') === false && strpos($val, '<i') === false
                && count(explode("\n", trim($val))) >= 3;
        },
        'footer_disclaimer' => function($val) {
            return strpos($val, '<a') === false && strpos($val, 'javascript:') === false
                && strpos($val, 'Kebijakan Privasi.') !== false;
        }
    ];

    foreach ($keysCheck as $key => $validator) {
        $stmt = $pdo->prepare("SELECT nilai FROM landing_konten WHERE kunci = ?");
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        if ($val === false) {
            echo "  [FAIL] Kunci '{$key}' tidak ditemukan di DB!\n";
            $hasErrors = true;
        } elseif (!$validator($val)) {
            echo "  [FAIL] Kunci '{$key}' belum memenuhi kriteria teks bersih!\n";
            echo "         Nilai: " . substr(str_replace(["\r", "\n"], ' ', $val), 0, 80) . "\n";
            $hasErrors = true;
        } else {
            echo "  [PASS] Kunci '{$key}' valid, bersih & terstruktur sempurna.\n";
        }
    }

    // 4. Verifikasi Rendering Landing Page (Helper cmsList, cmsFormat, cmsPills)
    echo "\n--> Memeriksa rendering helper landing page...\n";
    require_once dirname(__DIR__) . '/lib/CmsHelper.php';

    $renderedHpkSub = cmsFormat('hpk_section_subtitle');
    if (strpos($renderedHpkSub, '<strong>permanen dan tidak dapat diperbaiki (irreversible)</strong>') !== false) {
        echo "  [PASS] cmsFormat('hpk_section_subtitle') berhasil me-render Markdown tebal <strong>.\n";
    } else {
        echo "  [FAIL] cmsFormat('hpk_section_subtitle') gagal me-render <strong>!\n";
        $hasErrors = true;
    }

    $renderedList = cmsList('hpk_fase1_points');
    if (strpos($renderedList, '<li>Pemeriksaan Antenatal Care') !== false && substr_count($renderedList, '<li>') >= 4) {
        echo "  [PASS] cmsList('hpk_fase1_points') berhasil me-render <li> dari baris baru.\n";
    } else {
        echo "  [FAIL] cmsList('hpk_fase1_points') gagal me-render <li>!\n";
        $hasErrors = true;
    }

    $renderedPenyebab = cmsList('klinis_penyebab_desc');
    if (strpos($renderedPenyebab, '<li><strong>Asupan Nutrisi Tidak Adekuat:</strong>') !== false) {
        echo "  [PASS] cmsList('klinis_penyebab_desc') berhasil auto-bold label judul sebelum titik dua.\n";
    } else {
        echo "  [FAIL] cmsList('klinis_penyebab_desc') gagal auto-bold!\n";
        $hasErrors = true;
    }

    $renderedGejala = cmsList('klinis_gejala_desc');
    if (strpos($renderedGejala, '<li><strong>Tinggi/Panjang Badan:</strong>') !== false && strpos($renderedGejala, '< -2') !== false) {
        echo "  [PASS] cmsList('klinis_gejala_desc') berhasil render judul tebal dan simbol '< -2' aman.\n";
    } else {
        echo "  [FAIL] cmsList('klinis_gejala_desc') gagal render simbol < -2!\n";
        $hasErrors = true;
    }

    $renderedPills = cmsPills('klinis_dampak_pendek_desc', 'fas fa-shield-virus', 'text-warning');
    if (strpos($renderedPills, '<div class="impact-pill">') !== false && strpos($renderedPills, 'Daya tahan tubuh rendah') !== false) {
        echo "  [PASS] cmsPills('klinis_dampak_pendek_desc') berhasil me-render pills cards dengan ikon.\n";
    } else {
        echo "  [FAIL] cmsPills('klinis_dampak_pendek_desc') gagal me-render pills!\n";
        $hasErrors = true;
    }

    $renderedDisclaimer = cms('footer_disclaimer');
    if (strpos($renderedDisclaimer, 'Kebijakan Privasi.') !== false && strpos($renderedDisclaimer, '<a') === false) {
        echo "  [PASS] cms('footer_disclaimer') berhasil me-render teks disclaimer bersih murni.\n";
    } else {
        echo "  [FAIL] cms('footer_disclaimer') masih mengandung tag link atau tidak valid!\n";
        $hasErrors = true;
    }

    echo "\n=========================================================\n";
    if ($hasErrors) {
        echo " KESIMPULAN: TERDAPAT KESALAHAN PADA AUDIT KONTEN PUBLIK!\n";
        echo "=========================================================\n";
        exit(1);
    } else {
        echo " KESIMPULAN: 100% SUKSES! SELURUH TABEL BERSIH SEMPURNA!\n";
        echo "=========================================================\n";
    }

} catch (Exception $e) {
    echo "ERROR AUDIT: " . $e->getMessage() . "\n";
    exit(1);
}
