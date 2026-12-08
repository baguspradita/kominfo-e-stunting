<?php
/**
 * Migrasi Pendaftaran 7 Modul CMS Landing Page Modular per-Section
 * Tanggal: 13 Oktober 2026
 *
 * Modul yang didaftarkan:
 * 1. cms-hero     (CmsHero)     - Hero Banner
 * 2. cms-profil   (CmsProfil)   - Profil & 1.000 HPK
 * 3. cms-inovasi  (CmsInovasi)  - Inovasi Daerah
 * 4. cms-berita   (CmsBerita)   - Berita Stunting
 * 5. cms-dokumen  (CmsDokumen)  - Dokumen & Laporan TPPS
 * 6. cms-regulasi (CmsRegulasi) - Dasar Hukum & Regulasi
 * 7. cms-footer   (CmsFooter)   - CTA, Kontak & Footer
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
    echo "MEMULAI REGISTRASI 7 MODUL CMS LANDING PAGE PER-SECTION\n";
    echo "========================================================\n";

    // 1. NONAKTIFKAN MODUL MONOLITIK LAMA DARI MENU
    $pdo->exec("UPDATE modules SET onmenu = 0, active = 0 WHERE module_id IN ('cms-landing', 'cms-konten')");
    echo "✓ Modul lama [cms-landing] dan [cms-konten] dinonaktifkan dari menu (onmenu = 0).\n";

    // 2. DAFTAR 7 MODUL CMS MODULAR PER-SECTION
    $parentMenu = '015;CMS Landing Page/';

    $modules = [
        [
            'module_id'   => 'cms-hero',
            'module'      => 'CmsHero',
            'name'        => '01;Hero Banner',
            'description' => 'Kelola slide banner hero, badge, judul, subjudul, dan navigasi slider portal',
            'menu'        => $parentMenu,
            'iconcls'     => 'image',
            'icon'        => 'image',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-profil',
            'module'      => 'CmsProfil',
            'name'        => '02;Profil & 1.000 HPK',
            'description' => 'Kelola narasi definisi stunting Perpres 72/2021, 3 fase 1.000 HPK, dan 4 fakta klinis',
            'menu'        => $parentMenu,
            'iconcls'     => 'heart',
            'icon'        => 'heart',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-inovasi',
            'module'      => 'CmsInovasi',
            'name'        => '03;Inovasi Daerah',
            'description' => 'Kelola inovasi PECAH RANTING, 4 pilar program, 4 angka statistik, dan 6 inovasi kolaboratif',
            'menu'        => $parentMenu,
            'iconcls'     => 'bulb',
            'icon'        => 'bulb',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-berita',
            'module'      => 'CmsBerita',
            'name'        => '04;Berita Stunting',
            'description' => 'Kelola heading berita dan CRUD artikel liputan kegiatan serta rilis pers stunting Sleman',
            'menu'        => $parentMenu,
            'iconcls'     => 'news',
            'icon'        => 'news',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-dokumen',
            'module'      => 'CmsDokumen',
            'name'        => '05;Dokumen & Laporan TPPS',
            'description' => 'Kelola narasi 8 Aksi Konvergensi & CRUD berkas dokumen laporan TPPS dan panduan resmi',
            'menu'        => $parentMenu,
            'iconcls'     => 'file',
            'icon'        => 'file',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-regulasi',
            'module'      => 'CmsRegulasi',
            'name'        => '06;Dasar Hukum & Regulasi',
            'description' => 'Kelola heading regulasi, rujukan nasional Perpres 72, dan 10 produk hukum daerah Sleman JDIH',
            'menu'        => $parentMenu,
            'iconcls'     => 'book-bookmark',
            'icon'        => 'book-bookmark',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-footer',
            'module'      => 'CmsFooter',
            'name'        => '07;CTA, Kontak & Footer',
            'description' => 'Kelola banner CTA bawah, profil kantor Pemkab Sleman, media sosial, tautan OPD, dan copyright',
            'menu'        => $parentMenu,
            'iconcls'     => 'map-pin',
            'icon'        => 'map-pin',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ]
    ];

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

    foreach ($modules as $m) {
        $stmtMod->execute([
            $m['module_id'],
            $m['module'],
            $m['name'],
            $m['description'],
            $m['menu'],
            $m['iconcls'],
            $m['icon'],
            $m['active'],
            $m['onmenu'],
            $m['onview']
        ]);
        echo "✓ Modul [{$m['module_id']}] ({$m['name']}) berhasil didaftarkan.\n";
    }

    // 3. DAFTAR ACTIONS UNTUK MASING-MASING MODUL
    $moduleActions = [
        'cms-hero' => [
            ['action' => 'listBanners',   'option' => 'admin', 'desc' => 'Daftar Hero Banner'],
            ['action' => 'saveBanner',   'option' => 'admin', 'desc' => 'Simpan Hero Banner'],
            ['action' => 'deleteBanner', 'option' => 'admin', 'desc' => 'Hapus Hero Banner'],
            ['action' => 'toggleBanner', 'option' => 'admin', 'desc' => 'Toggle Status Aktif Banner'],
            ['action' => 'moveBanner',   'option' => 'admin', 'desc' => 'Reorder Posisi Banner'],
            ['action' => 'getHeader',    'option' => 'admin', 'desc' => 'Ambil Konfigurasi Header'],
            ['action' => 'saveHeader',   'option' => 'admin', 'desc' => 'Simpan Konfigurasi Header'],
        ],
        'cms-profil' => [
            ['action' => 'get',             'option' => 'admin', 'desc' => 'Ambil Konten Profil & 1.000 HPK'],
            ['action' => 'save',            'option' => 'admin', 'desc' => 'Simpan Konten Profil & 1.000 HPK'],
            ['action' => 'seedDefaultData', 'option' => 'admin', 'desc' => 'Seed Data Default Profil & 1.000 HPK'],
        ],
        'cms-inovasi' => [
            ['action' => 'get',             'option' => 'admin', 'desc' => 'Ambil Konten Inovasi Daerah'],
            ['action' => 'save',            'option' => 'admin', 'desc' => 'Simpan Konten Inovasi Daerah'],
            ['action' => 'seedDefaultData', 'option' => 'admin', 'desc' => 'Seed Data Default Inovasi Daerah'],
        ],
        'cms-berita' => [
            ['action' => 'list',       'option' => 'admin', 'desc' => 'Daftar Berita Stunting'],
            ['action' => 'add',        'option' => 'admin', 'desc' => 'Tambah Berita Stunting'],
            ['action' => 'update',     'option' => 'admin', 'desc' => 'Ubah Berita Stunting'],
            ['action' => 'delete',     'option' => 'admin', 'desc' => 'Hapus Berita Stunting'],
            ['action' => 'getHeader',  'option' => 'admin', 'desc' => 'Ambil Heading Berita'],
            ['action' => 'saveHeader', 'option' => 'admin', 'desc' => 'Simpan Heading Berita'],
        ],
        'cms-dokumen' => [
            ['action' => 'list',      'option' => 'admin', 'desc' => 'Daftar Dokumen TPPS'],
            ['action' => 'add',       'option' => 'admin', 'desc' => 'Tambah Dokumen TPPS'],
            ['action' => 'update',    'option' => 'admin', 'desc' => 'Ubah Dokumen TPPS'],
            ['action' => 'delete',    'option' => 'admin', 'desc' => 'Hapus Dokumen TPPS'],
            ['action' => 'getAksi',   'option' => 'admin', 'desc' => 'Ambil Narasi 8 Aksi Konvergensi'],
            ['action' => 'saveAksi',  'option' => 'admin', 'desc' => 'Simpan Narasi 8 Aksi Konvergensi'],
        ],
        'cms-regulasi' => [
            ['action' => 'list',       'option' => 'admin', 'desc' => 'Daftar Dasar Hukum & Regulasi'],
            ['action' => 'add',        'option' => 'admin', 'desc' => 'Tambah Dasar Hukum & Regulasi'],
            ['action' => 'update',     'option' => 'admin', 'desc' => 'Ubah Dasar Hukum & Regulasi'],
            ['action' => 'delete',     'option' => 'admin', 'desc' => 'Hapus Dasar Hukum & Regulasi'],
            ['action' => 'getHeader',  'option' => 'admin', 'desc' => 'Ambil Heading Regulasi'],
            ['action' => 'saveHeader', 'option' => 'admin', 'desc' => 'Simpan Heading Regulasi'],
        ],
        'cms-footer' => [
            ['action' => 'get',             'option' => 'admin', 'desc' => 'Ambil Konten CTA & Footer'],
            ['action' => 'save',            'option' => 'admin', 'desc' => 'Simpan Konten CTA & Footer'],
            ['action' => 'seedDefaultData', 'option' => 'admin', 'desc' => 'Seed Data Default CTA & Footer'],
        ]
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

    $totalActions = 0;
    foreach ($moduleActions as $modId => $acts) {
        $modClass = '';
        foreach ($modules as $m) {
            if ($m['module_id'] === $modId) {
                $modClass = $m['module'];
                break;
            }
        }

        // Daftarkan modul ke group admin
        $stmtGroupModule->execute([$modId, $modId]);
        if ($modClass && $modClass !== $modId) {
            $stmtGroupModule->execute([$modClass, $modClass]);
        }

        foreach ($acts as $act) {
            $actionName = $act['action'];
            $optionName = $act['option'];
            $desc       = $act['desc'];
            $actionId   = $optionName . '_' . $actionName;

            // Daftarkan action format option_action dan bare action
            $stmtAction->execute([$modId, $actionId, $optionName, $actionName, $desc]);
            $stmtGroupAction->execute([$modId, $actionId, $modId, $actionId]);

            $stmtAction->execute([$modId, $actionName, $optionName, $actionName, $desc]);
            $stmtGroupAction->execute([$modId, $actionName, $modId, $actionName]);

            if ($modClass && $modClass !== $modId) {
                $stmtAction->execute([$modClass, $actionId, $optionName, $actionName, $desc]);
                $stmtGroupAction->execute([$modClass, $actionId, $modClass, $actionId]);

                $stmtAction->execute([$modClass, $actionName, $optionName, $actionName, $desc]);
                $stmtGroupAction->execute([$modClass, $actionName, $modClass, $actionName]);
            }

            $totalActions++;
        }
        echo "✓ Aksi & hak akses modul [{$modId}] berhasil dikonfigurasi.\n";
    }

    echo "✓ Total {$totalActions} set aksi berhasil diproses untuk group admin.\n";
    echo "========================================================\n";
    echo "MIGRASI 7 MODUL BERHASIL SUKSES!\n";
    echo "========================================================\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
