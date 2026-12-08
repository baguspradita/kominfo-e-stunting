<?php
/**
 * Migrasi Pendaftaran Hak Akses moveBanner untuk CmsHero & CmsLanding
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
    echo "Mendaftarkan hak akses moveBanner pada actions & group_has_actions...\n";
    echo "========================================================\n";

    $actionsToRegister = [
        // Module cms-hero & CmsHero
        ['module_id' => 'cms-hero', 'action_id' => 'admin_moveBanner', 'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Hero'],
        ['module_id' => 'cms-hero', 'action_id' => 'moveBanner',       'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Hero'],
        ['module_id' => 'CmsHero',  'action_id' => 'admin_moveBanner', 'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Hero'],
        ['module_id' => 'CmsHero',  'action_id' => 'moveBanner',       'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Hero'],

        // Module cms-landing & CmsLanding
        ['module_id' => 'cms-landing', 'action_id' => 'admin_moveBanner',      'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Landing'],
        ['module_id' => 'cms-landing', 'action_id' => 'moveBanner',            'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Landing'],
        ['module_id' => 'CmsLanding',  'action_id' => 'CmsLanding_moveBanner', 'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Landing'],
        ['module_id' => 'CmsLanding',  'action_id' => 'admin_moveBanner',      'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Landing'],
        ['module_id' => 'CmsLanding',  'action_id' => 'moveBanner',            'option' => 'admin', 'action' => 'moveBanner', 'desc' => 'Pindah Posisi/Urutan Banner Landing'],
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

    foreach ($actionsToRegister as $act) {
        $stmtAction->execute([
            $act['module_id'],
            $act['action_id'],
            $act['option'],
            $act['action'],
            $act['desc']
        ]);

        $stmtGroupAction->execute([
            $act['module_id'],
            $act['action_id'],
            $act['module_id'],
            $act['action_id']
        ]);

        echo "✓ Registered [{$act['module_id']}] -> {$act['action_id']}\n";
    }

    echo "========================================================\n";
    echo "Registrasi actions moveBanner sukses!\n";
    echo "========================================================\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
