<?php
/**
 * Migration 2026_10_07_07: Pembersihan Total (Purge) Seluruh HTML & Script Tags pada Konten Publik
 * 
 * Target Pembersihan:
 * 1. landing_konten:
 *    - hpk_section_subtitle: <strong>...</strong> -> **permanen dan tidak dapat diperbaiki (irreversible)**
 *    - hpk_fase1_points, hpk_fase2_points, hpk_fase3_points: strip <li>/</li> -> \n
 *    - klinis_penyebab_desc & klinis_gejala_desc: strip <li>, </li>, <strong>, </strong>, &lt; -> <, format 'Judul: Penjelasan'
 *    - klinis_dampak_pendek_desc & klinis_dampak_panjang_desc: strip <div class="impact-pill">, <i>, </div> -> 1 baris per poin
 *    - footer_disclaimer: strip <a href="javascript:void(0)" ...>Kebijakan Privasi</a> -> teks murni
 *    - Seluruh baris lain di landing_konten: scan & bersihkan dari tag HTML/script/entitas
 * 2. landing_banners:
 *    - Hapus data dummy 'test'
 *    - Rapikan urutan banner
 * 3. landing_regulasi:
 *    - Hapus data dummy 'Perda Uji Coba 99/2026'
 *    - Rapikan nomor urut dan urutan
 * 4. landing_berita & landing_dokumen:
 *    - Hapus baris uji coba / dummy jika ada
 *    - Rapikan urutan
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

    echo "=== MEMULAI MIGRASI 2026_10_07_07: PURGE ALL HTML & SCRIPT TAGS ===\n\n";

    // ---------------------------------------------------------
    // 1. PEMBERSIHAN KUNCI SPESIFIK landing_konten
    // ---------------------------------------------------------
    $cleanSpecific = [
        'hpk_section_subtitle' => [
            'label' => 'Sub-Judul Seksi 1.000 HPK',
            'desc'  => 'Penjelasan urgensi periode 1.000 HPK (gunakan **teks tebal**)',
            'val'   => "1.000 HPK adalah masa sejak pembuahan janin dalam kandungan hingga anak berusia 2 tahun. Kerusakan otak dan organ akibat kekurangan nutrisi pada periode ini bersifat **permanen dan tidak dapat diperbaiki (irreversible)**."
        ],
        'hpk_fase1_points' => [
            'label' => 'Fase 1: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci pada fase 1 (satu butir per baris, format teks bersih)',
            'val'   => "Pemeriksaan Antenatal Care (ANC) terpadu minimal 6 kali dengan dokter/bidan.\nKonsumsi minimal 90 butir Tablet Tambah Darah (TTD) selama masa kehamilan.\nPemenuhan asupan protein hewani, asam folat, kalsium, dan kalori seimbang bagi ibu hamil.\nPenapisan USG dini dan triple eliminasi (HIV, Sifilis, Hepatitis B)."
        ],
        'hpk_fase2_points' => [
            'label' => 'Fase 2: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci pada fase 2 (satu butir per baris, format teks bersih)',
            'val'   => "Inisiasi Menyusu Dini (IMD) segera dalam 1 jam pertama setelah persalinan.\nPemberian ASI Eksklusif murni tanpa tambahan makanan maupun minuman formula.\nPemberian kolostrum (cairan emas pertama ASI) sebagai perlindungan imun alami.\nPenimbangan bulanan, pengukuran panjang badan, dan imunisasi dasar lengkap."
        ],
        'hpk_fase3_points' => [
            'label' => 'Fase 3: Butir Edukasi',
            'desc'  => 'Daftar intervensi kunci pada fase 3 (satu butir per baris, format teks bersih)',
            'val'   => "Pemeriksaan Makanan Pendamping ASI (MP-ASI) padat gizi kaya protein hewani (telur, ikan lokal, daging).\nMelanjutkan pemberian ASI hingga anak berusia genap 2 tahun.\nPemberian kapsul Vitamin A, obat cacing berkala, dan pemantauan stimulasi motorik di Posyandu.\nPenerapan perilaku hidup bersih dan sehat (PHBS) serta sanitasi keluarga."
        ],
        'klinis_penyebab_desc' => [
            'label' => 'Klinis: Poin Faktor Penyebab',
            'desc'  => 'Butir rincian penyebab gizi kronis (satu butir per baris, format Judul: Penjelasan)',
            'val'   => "Asupan Nutrisi Tidak Adekuat: Rendahnya konsumsi protein hewani, zat besi, zinc, dan mikronutrien penting dalam jangka waktu panjang.\nPola Asuh Kurang Optimal: Keterbatasan wawasan praktik Pemberian Makan Bayi dan Anak (PMBA) serta inisiasi menyusu dini.\nSanitasi & Air Bersih Terbatas: Lingkungan rumah tanpa jamban sehat memicu kontaminasi bakteri fekal.\nInfeksi Berulang: Balita sering mengalami diare kronis, cacingan, atau ISPA sehingga zat gizi terserap hilang."
        ],
        'klinis_gejala_desc' => [
            'label' => 'Klinis: Poin Tanda & Gejala',
            'desc'  => 'Butir karakteristik klinis anak stunting (satu butir per baris, format Judul: Penjelasan)',
            'val'   => "Tinggi/Panjang Badan: Berada di bawah garis merah (< -2 Standar Deviasi kurva pertumbuhan WHO).\nErupsi Gigi Terlambat: Waktu tumbuh gigi susu balita lebih lambat dibandingkan tolok ukur usia.\nPerkembangan Motorik Tertinggal: Terlambat berguling, duduk, merangkak, hingga berjalan dibanding kurva KMS.\nTanda Wajah: Wajah anak tampak lebih muda dibanding anak seusianya secara kronologis.\nKapasitas Fokus Rendah: Daya ingat, daya konsentrasi, dan respons stimulus lingkungan cenderung pasif."
        ],
        'klinis_dampak_pendek_desc' => [
            'label' => 'Klinis: Poin Dampak Pendek',
            'desc'  => 'Poin dampak langsung balita (satu butir per baris, tanpa tag HTML)',
            'val'   => "Daya tahan tubuh rendah sehingga anak gampang sakit dan lambat sembuh.\nHambatan pembentukan miliaran sinaps sel saraf otak.\nGangguan metabolisme glukosa dan pembentukan massa otot tubuh."
        ],
        'klinis_dampak_panjang_desc' => [
            'label' => 'Klinis: Poin Dampak Panjang',
            'desc'  => 'Poin dampak permanen jangka panjang (satu butir per baris, tanpa tag HTML)',
            'val'   => "Penurunan kapasitas intelektual (IQ) dan daya saing produktivitas kerja di masa depan.\nPostur tubuh tidak optimal yang membatasi peluang profesi tertentu.\nKerentanan tinggi terhadap penyakit degeneratif (diabetes, obesitas sentral, penyakit jantung, stroke)."
        ],
        'footer_disclaimer' => [
            'label' => 'Disclaimer Hukum Footer',
            'desc'  => 'Pernyataan disklaimer hukum resmi di bagian bawah footer (teks murni)',
            'val'   => "Isi situs bersifat informatif bukan merupakan legal opinion dari Pemerintah Kabupaten Sleman. Apabila terdapat perbedaan antara data elektronik pada portal ini dengan data resmi fisik (cetak), maka data resmi fisik yang menjadi acuan pengesahan. Kebijakan Privasi."
        ]
    ];

    $updStmt = $pdo->prepare("UPDATE landing_konten SET nilai = :nilai, keterangan = :keterangan, tipe = 'teks' WHERE kunci = :kunci");

    foreach ($cleanSpecific as $k => $item) {
        $updStmt->execute([
            ':nilai'      => $item['val'],
            ':keterangan' => $item['desc'],
            ':kunci'      => $k
        ]);
        echo "[1.a OK] landing_konten '{$k}' diperbarui ke teks bersih.\n";
    }

    // ---------------------------------------------------------
    // 1.b SCAN SELURUH BARIS LAIN DI landing_konten
    // ---------------------------------------------------------
    $rows = $pdo->query("SELECT id, kunci, nilai FROM landing_konten")->fetchAll(PDO::FETCH_ASSOC);
    $allCleaned = 0;
    foreach ($rows as $row) {
        $kunci = $row['kunci'];
        if (isset($cleanSpecific[$kunci])) {
            continue; // Sudah ditangani spesifik
        }
        $val = $row['nilai'];
        if ($val === null || $val === '') {
            continue;
        }

        // Cek apakah ada HTML tags atau javascript: atau entitas
        if (preg_match('/<[a-z\/][^>]*>|javascript:|&lt;|&gt;|&amp;/i', $val)) {
            $cleaned = $val;
            // Decode entitas teks matematika jika ada
            $cleaned = str_replace(['&lt;', '&gt;'], ['<', '>'], $cleaned);
            // Bersihkan javascript:
            $cleaned = preg_replace('/javascript:[^"\'\s>]*/i', '', $cleaned);
            // Ganti penutup li/p/div dengan newline jika relevan
            $cleaned = preg_replace('/<\/(li|div|p)>\s*/i', "\n", $cleaned);
            $cleaned = preg_replace('/<br\s*\/?>\s*/i', "\n", $cleaned);
            // Strip tags
            $cleaned = strip_tags($cleaned);
            $cleaned = trim($cleaned);

            $stmtUpdate = $pdo->prepare("UPDATE landing_konten SET nilai = ?, tipe = 'teks' WHERE id = ?");
            $stmtUpdate->execute([$cleaned, $row['id']]);
            $allCleaned++;
            echo "[1.a SCAN OK] Kunci '{$kunci}' dibersihkan dari HTML.\n";
        }
    }
    echo "Total baris lain di landing_konten yang dibersihkan: {$allCleaned}\n";

    // Bersihkan juga kolom keterangan dan label jika mengandung tag literal HTML
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, 'tanpa tag <li>', 'format teks bersih') WHERE keterangan LIKE '%<li>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, 'tag <li>', 'format list') WHERE keterangan LIKE '%<li>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, '<li>', '') WHERE keterangan LIKE '%<li>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, '</li>', '') WHERE keterangan LIKE '%</li>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, '<strong>', '') WHERE keterangan LIKE '%<strong>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, '</strong>', '') WHERE keterangan LIKE '%</strong>%'");
    $pdo->exec("UPDATE landing_konten SET keterangan = REPLACE(keterangan, 'gunakan **teks tebal**', 'format teks tebal') WHERE keterangan LIKE '%<strong>%'");
    echo "[1.a OK] Kolom keterangan di landing_konten dibersihkan dari tag literal.\n\n";

    // ---------------------------------------------------------
    // 2. BERSIHKAN DATA DUMMY DI landing_banners
    // ---------------------------------------------------------
    $delBanners = $pdo->exec("DELETE FROM landing_banners WHERE LOWER(TRIM(judul)) = 'test'");
    echo "[1.b OK] Dihapus {$delBanners} baris dummy dari landing_banners (judul = 'test').\n";

    // Reorder banners
    $banners = $pdo->query("SELECT id FROM landing_banners ORDER BY urutan ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $order = 1;
    $updBannerOrder = $pdo->prepare("UPDATE landing_banners SET urutan = ? WHERE id = ?");
    foreach ($banners as $b) {
        $updBannerOrder->execute([$order, $b['id']]);
        $order++;
    }
    echo "[1.b OK] Urutan landing_banners berhasil dirapikan.\n\n";

    // ---------------------------------------------------------
    // 3. BERSIHKAN DATA DUMMY DI landing_regulasi
    // ---------------------------------------------------------
    $delRegulasi = $pdo->exec("DELETE FROM landing_regulasi WHERE nama_regulasi LIKE '%Uji Coba%' OR tentang LIKE '%Uji Coba%'");
    echo "[1.b OK] Dihapus {$delRegulasi} baris dummy dari landing_regulasi.\n";

    // Reorder regulasi daerah
    $regulasiDaerah = $pdo->query("SELECT id FROM landing_regulasi WHERE is_national = 0 ORDER BY urutan ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $regOrder = 1;
    $updRegOrder = $pdo->prepare("UPDATE landing_regulasi SET urutan = ?, nomor_urut = ? WHERE id = ?");
    foreach ($regulasiDaerah as $rd) {
        $nomorUrut = sprintf("%02d", $regOrder);
        $updRegOrder->execute([$regOrder, $nomorUrut, $rd['id']]);
        $regOrder++;
    }
    echo "[1.b OK] Urutan dan nomor urut landing_regulasi berhasil dirapikan.\n\n";

    // ---------------------------------------------------------
    // 4. BERSIHKAN DATA DUMMY DI landing_berita & landing_dokumen
    // ---------------------------------------------------------
    $delBerita = $pdo->exec("DELETE FROM landing_berita WHERE judul LIKE '%Uji Coba%'");
    if ($delBerita > 0) {
        echo "[1.b OK] Dihapus {$delBerita} baris uji coba dari landing_berita.\n";
    }
    $delDokumen = $pdo->exec("DELETE FROM landing_dokumen WHERE judul LIKE '%Uji Coba%'");
    if ($delDokumen > 0) {
        echo "[1.b OK] Dihapus {$delDokumen} baris uji coba dari landing_dokumen.\n";
    }

    echo "\n=== MIGRASI 2026_10_07_07 SELESAI SUKSES! ===\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
