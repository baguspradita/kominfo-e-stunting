<?php
/**
 * Migrasi Pendaftaran Modul CmsHero (Header & Hero Banner):
 * 1. Mendaftarkan modul cms-hero ke tabel modules
 * 2. Mendaftarkan actions admin_get, admin_save, admin_resetDefault
 * 3. Memberikan hak akses ke group admin pada group_has_modules & group_has_actions
 * 4. Memastikan default keys untuk header & hero terisi di landing_konten
 * 
 * Tanggal: 07 Oktober 2026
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

    echo "========================================================\n";
    echo "Memulai migrasi pendaftaran modul CmsHero...\n";
    echo "========================================================\n";

    // 1. DAFTARKAN MODUL CMS-HERO
    $stmtMod = $pdo->prepare("
        INSERT INTO modules (module_id, module, name, description, menu, iconcls, icon, active, onmenu, onview)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            module      = VALUES(module),
            name        = VALUES(name),
            description = VALUES(description),
            menu        = VALUES(menu),
            iconcls     = VALUES(iconcls),
            icon        = VALUES(icon),
            active      = VALUES(active),
            onmenu      = VALUES(onmenu),
            onview      = VALUES(onview)
    ");

    $stmtMod->execute([
        'cms-hero',
        'CmsHero',
        '00;Header & Hero Banner',
        'Kelola header navbar dan hero banner slider landing page',
        '015;Konten Publik/',
        'slider',
        'slider',
        1,
        1,
        'tabpanel'
    ]);
    echo "✓ Modul [cms-hero] (Header & Hero Banner) berhasil didaftarkan.\n";

    // 2. DAFTARKAN ACTIONS UNTUK CMS-HERO
    $actions = [
        ['action' => 'get',          'option' => 'admin', 'desc' => 'Ambil Data Header & Hero Banner'],
        ['action' => 'save',         'option' => 'admin', 'desc' => 'Simpan Data Header & Hero Banner'],
        ['action' => 'resetDefault', 'option' => 'admin', 'desc' => 'Reset Data Default Header & Hero Banner'],
    ];

    $stmtAction = $pdo->prepare("
        INSERT INTO actions (module_id, action_id, `option`, `action`, description, log)
        VALUES (?, ?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE
            `option`    = VALUES(`option`),
            `action`    = VALUES(`action`),
            description = VALUES(description),
            log         = 1
    ");

    $stmtGroupAction = $pdo->prepare("
        INSERT INTO group_has_actions (group_id, module_id, action_id)
        SELECT 'admin', ?, ?
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM group_has_actions
            WHERE group_id = 'admin' AND module_id = ? AND action_id = ?
        )
    ");

    $stmtGroupModule = $pdo->prepare("
        INSERT INTO group_has_modules (group_id, module_id)
        SELECT 'admin', ?
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM group_has_modules
            WHERE group_id = 'admin' AND module_id = ?
        )
    ");

    // Daftarkan group_has_modules
    $stmtGroupModule->execute(['cms-hero', 'cms-hero']);
    $stmtGroupModule->execute(['CmsHero', 'CmsHero']);

    foreach ($actions as $act) {
        $actionName = $act['action'];
        $optionName = $act['option'];
        $desc       = $act['desc'];
        $actionId   = $optionName . '_' . $actionName;

        // Untuk module_id cms-hero
        $stmtAction->execute(['cms-hero', $actionId, $optionName, $actionName, $desc]);
        $stmtGroupAction->execute(['cms-hero', $actionId, 'cms-hero', $actionId]);

        // Untuk module alias CmsHero
        $stmtAction->execute(['CmsHero', $actionId, $optionName, $actionName, $desc]);
        $stmtGroupAction->execute(['CmsHero', $actionId, 'CmsHero', $actionId]);
    }
    echo "✓ 3 actions CmsHero berhasil didaftarkan dan dihubungkan ke group admin.\n";

    // 3. SEED DEFAULT KEYS HEADER & HERO JIKA BELUM ADA
    $heroDefaults = [
        ['header_brand_title', 'e-Stunting Sleman', 'Judul Brand Header', 'header', 'teks', 'Nama sistem pada navbar atas'],
        ['header_brand_tagline', 'Gerakan Percepatan Penurunan Stunting Terintegrasi', 'Tagline Brand Header', 'header', 'teks', 'Slogan kecil di samping/bawah logo header'],
        ['hero_badge', 'Portal Resmi Pemerintah Kabupaten Sleman', 'Badge Header Hero Slide 1', 'hero', 'teks', 'Teks lencana di atas judul utama hero banner'],
        ['hero_judul', 'SATU DATA STUNTING SLEMAN', 'Judul Utama Hero Slide 1', 'hero', 'teks', 'Judul heading H1 pada hero banner slider'],
        ['hero_subjudul', 'Portal Resmi Pemantauan & Percepatan Penurunan Stunting Kabupaten Sleman', 'Sub-Judul Hero Slide 1', 'hero', 'teks', 'Sub-heading di bawah judul utama hero'],
        ['hero_deskripsi', 'Platform konvergensi terpadu pemantauan indikator stunting, sebaran prevalensi kalurahan lokus, serta pendampingan keluarga berisiko stunting berbasis Satu Data Geospasial.', 'Deskripsi Hero Slide 1', 'hero', 'html', 'Paragraf narasi pengantar pada hero banner'],
        ['hero_btn_dashboard', 'Buka Dashboard Interaktif', 'Teks Tombol Dashboard Slide 1', 'hero', 'teks', 'Label teks tombol utama menuju dashboard'],
        ['hero_btn_edukasi', 'Pelajari 1.000 HPK', 'Teks Tombol Edukasi Slide 1', 'hero', 'teks', 'Label teks tombol kedua menuju edukasi HPK'],
        ['hero_gambar', 'public/assets/images/hero-posyandu.jpg', 'Gambar Banner Utama Slide 1', 'hero', 'gambar', 'Gambar latar belakang atau ilustrasi hero banner slide 1'],
        ['hero_slide2_badge', 'Inovasi Unggulan Daerah', 'Badge Hero Slide 2', 'hero', 'teks', 'Teks lencana slide kedua (inovasi)'],
        ['hero_slide2_judul', 'PECAH RANTING HIBURANE RAKYAT', 'Judul Utama Hero Slide 2', 'hero', 'teks', 'Judul utama pada slide kedua'],
        ['hero_slide2_deskripsi', 'Pencegahan Rawan Stunting, Hilangkan Gizi Buruk, dan Tingkatkan Ekonomi Rakyat melalui pendampingan 2.088 Tim Pendamping Keluarga (TPK) di 17 Kapanewon dan 86 Kalurahan.', 'Deskripsi Hero Slide 2', 'hero', 'html', 'Deskripsi narasi slide kedua'],
        ['hero_slide2_btn_inovasi', 'Jelajahi Program Inovasi', 'Teks Tombol Inovasi Slide 2', 'hero', 'teks', 'Label tombol menuju program inovasi'],
        ['hero_slide2_btn_berita', 'Baca Berita Terkini', 'Teks Tombol Berita Slide 2', 'hero', 'teks', 'Label tombol menuju publikasi berita'],
        ['hero_slide2_gambar', 'public/assets/images/hero-prambanan.jpg', 'Gambar Banner Slide 2', 'hero', 'gambar', 'Gambar latar belakang slide kedua']
    ];

    $stmtSeed = $pdo->prepare("
        INSERT INTO landing_konten (kunci, nilai, label, kategori, tipe, keterangan)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            label       = VALUES(label),
            kategori    = VALUES(kategori),
            tipe        = VALUES(tipe),
            keterangan  = VALUES(keterangan)
    ");

    $seededCount = 0;
    foreach ($heroDefaults as $hd) {
        $stmtSeed->execute($hd);
        $seededCount++;
    }
    echo "✓ Berhasil memverifikasi {$seededCount} keys header & hero pada tabel landing_konten.\n";

    echo "========================================================\n";
    echo "MIGRASI CMS-HERO SELESAI SUKSES!\n";
    echo "========================================================\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
