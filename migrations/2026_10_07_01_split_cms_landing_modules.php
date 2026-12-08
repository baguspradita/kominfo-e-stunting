<?php
/**
 * Migrasi Pemisahan CMS Landing Page Menjadi 4 Modul Mandiri:
 * 1. CmsBerita (cms-berita)
 * 2. CmsDokumen (cms-dokumen)
 * 3. CmsRegulasi (cms-regulasi)
 * 4. CmsKonten (cms-konten)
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
    echo "Memulai migrasi pemisahan modul CMS Landing Page...\n";
    echo "========================================================\n";

    // 1. DAFTAR 4 MODUL BARU
    $modules = [
        [
            'module_id'   => 'cms-berita',
            'module'      => 'CmsBerita',
            'name'        => '01;Berita Stunting',
            'description' => 'Kelola berita stunting, liputan kegiatan daerah, dan rilis pers publikasi portal',
            'menu'        => '015;Konten Publik/',
            'iconcls'     => 'news',
            'icon'        => 'news',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-dokumen',
            'module'      => 'CmsDokumen',
            'name'        => '02;Dokumen TPPS',
            'description' => 'Kelola publikasi berkas dokumen TPPS, buku panduan, dan laporan unduhan resmi',
            'menu'        => '015;Konten Publik/',
            'iconcls'     => 'file',
            'icon'        => 'file',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-regulasi',
            'module'      => 'CmsRegulasi',
            'name'        => '03;Dasar Hukum & Regulasi',
            'description' => 'Kelola produk hukum (Perpres, Perda, Perbup, SK Bupati) dan tautan portal JDIH',
            'menu'        => '015;Konten Publik/',
            'iconcls'     => 'book-bookmark',
            'icon'        => 'book-bookmark',
            'active'      => 1,
            'onmenu'      => 1,
            'onview'      => 'tabpanel'
        ],
        [
            'module_id'   => 'cms-konten',
            'module'      => 'CmsKonten',
            'name'        => '04;Konten Landing Page',
            'description' => 'Kelola narasi teks hero, statistik utama, 1.000 HPK, inovasi daerah, dan kontak footer',
            'menu'        => '015;Konten Publik/',
            'iconcls'     => 'edit',
            'icon'        => 'edit',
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

    // 2. DAFTAR ACTIONS UNTUK MASING-MASING MODUL
    $moduleActions = [
        'cms-berita' => [
            ['action' => 'list',   'option' => 'admin', 'desc' => 'Daftar Berita Stunting'],
            ['action' => 'add',    'option' => 'admin', 'desc' => 'Tambah Berita Stunting'],
            ['action' => 'update', 'option' => 'admin', 'desc' => 'Ubah Berita Stunting'],
            ['action' => 'delete', 'option' => 'admin', 'desc' => 'Hapus Berita Stunting'],
        ],
        'cms-dokumen' => [
            ['action' => 'list',   'option' => 'admin', 'desc' => 'Daftar Dokumen TPPS'],
            ['action' => 'add',    'option' => 'admin', 'desc' => 'Tambah Dokumen TPPS'],
            ['action' => 'update', 'option' => 'admin', 'desc' => 'Ubah Dokumen TPPS'],
            ['action' => 'delete', 'option' => 'admin', 'desc' => 'Hapus Dokumen TPPS'],
        ],
        'cms-regulasi' => [
            ['action' => 'list',   'option' => 'admin', 'desc' => 'Daftar Dasar Hukum & Regulasi'],
            ['action' => 'add',    'option' => 'admin', 'desc' => 'Tambah Dasar Hukum & Regulasi'],
            ['action' => 'update', 'option' => 'admin', 'desc' => 'Ubah Dasar Hukum & Regulasi'],
            ['action' => 'delete', 'option' => 'admin', 'desc' => 'Hapus Dasar Hukum & Regulasi'],
        ],
        'cms-konten' => [
            ['action' => 'get',             'option' => 'admin', 'desc' => 'Ambil Konten Landing Page'],
            ['action' => 'save',            'option' => 'admin', 'desc' => 'Simpan Konten Landing Page'],
            ['action' => 'seedDefaultData', 'option' => 'admin', 'desc' => 'Seed Data Default Landing Page'],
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
        // Cari nama class PascalCase untuk mapping alias
        $modClass = '';
        foreach ($modules as $m) {
            if ($m['module_id'] === $modId) {
                $modClass = $m['module'];
                break;
            }
        }

        // Daftarkan module ke group admin
        $stmtGroupModule->execute([$modId, $modId]);
        if ($modClass && $modClass !== $modId) {
            $stmtGroupModule->execute([$modClass, $modClass]);
        }

        foreach ($acts as $act) {
            $actionName = $act['action'];
            $optionName = $act['option'];
            $desc       = $act['desc'];
            $actionId   = $optionName . '_' . $actionName;

            // Daftarkan untuk module_id kebab-case
            $stmtAction->execute([$modId, $actionId, $optionName, $actionName, $desc]);
            $stmtGroupAction->execute([$modId, $actionId, $modId, $actionId]);

            // Daftarkan alias untuk module_id PascalCase (jika ada pengecekan case-sensitive)
            if ($modClass && $modClass !== $modId) {
                $stmtAction->execute([$modClass, $actionId, $optionName, $actionName, $desc]);
                $stmtGroupAction->execute([$modClass, $actionId, $modClass, $actionId]);
            }

            $totalActions++;
        }
        echo "✓ Aksi & hak akses modul [{$modId}] berhasil didaftarkan.\n";
    }

    echo "✓ Total {$totalActions} aksi berhasil diproses untuk group admin.\n";

    // 3. NONAKTIFKAN MODUL LAMA CMS-LANDING
    $stmtDeactivate = $pdo->prepare("UPDATE modules SET active = 0, onmenu = 0 WHERE module_id = 'cms-landing'");
    $stmtDeactivate->execute();
    echo "✓ Modul lama [cms-landing] telah dinonaktifkan (active = 0, onmenu = 0).\n";

    echo "========================================================\n";
    echo "MIGRASI SELESAI DENGAN SUKSES!\n";
    echo "========================================================\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
