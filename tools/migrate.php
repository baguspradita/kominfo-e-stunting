<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "Forbidden";
    exit(1);
}

require_once dirname(__DIR__) . '/lib/server/config.php';

$command = isset($argv[1]) ? $argv[1] : 'status';
$root = dirname(__DIR__);
$migrationDir = $root . DIRECTORY_SEPARATOR . 'migrations';

$dsn = DB_FW_DRIVER . ':dbname=' . DB_FW_NAME . ';host=' . DB_FW_HOST;
$pdo = new PDO($dsn, DB_FW_USER, DB_FW_PASSWORD, array(
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
));

ensureMigrationTable($pdo);
$files = migrationFiles($migrationDir);
$applied = appliedMigrations($pdo);

if ($command === 'status') {
    // Pastikan kode BPS Glagaharjo ID 84 terisi jika sebelumnya terlewat karena typo nama_key
    $pdo->exec("UPDATE ref_kalurahan SET kode_bps = '3404170003', kode_bps_kapanewon = '3404170' WHERE id = 84 AND kode_bps IS NULL");

    foreach ($files as $file) {
        $name = basename($file);
        $state = isset($applied[$name]) ? 'applied' : 'pending';
        echo str_pad($state, 10) . $name . PHP_EOL;
    }

    $cKapTotal = (int)$pdo->query("SELECT COUNT(*) FROM ref_kapanewon")->fetchColumn();
    $cKapBps = (int)$pdo->query("SELECT COUNT(*) FROM ref_kapanewon WHERE kode_bps IS NOT NULL AND kode_bps != ''")->fetchColumn();
    $cKalTotal = (int)$pdo->query("SELECT COUNT(*) FROM ref_kalurahan")->fetchColumn();
    $cKalBps = (int)$pdo->query("SELECT COUNT(*) FROM ref_kalurahan WHERE kode_bps IS NOT NULL AND kode_bps != ''")->fetchColumn();
    $cKalKapBps = (int)$pdo->query("SELECT COUNT(*) FROM ref_kalurahan WHERE kode_bps_kapanewon IS NOT NULL AND kode_bps_kapanewon != ''")->fetchColumn();

    echo "=== BPS Coverage Check ===" . PHP_EOL;
    echo "Kapanewon with kode_bps: $cKapBps / $cKapTotal (" . ($cKapTotal > 0 ? round($cKapBps/$cKapTotal*100, 2) : 0) . "%)" . PHP_EOL;
    echo "Kalurahan with kode_bps: $cKalBps / $cKalTotal (" . ($cKalTotal > 0 ? round($cKalBps/$cKalTotal*100, 2) : 0) . "%)" . PHP_EOL;
    echo "Kalurahan with kode_bps_kapanewon: $cKalKapBps / $cKalTotal (" . ($cKalTotal > 0 ? round($cKalKapBps/$cKalTotal*100, 2) : 0) . "%)" . PHP_EOL;
    exit(0);
}

if ($command === 'mark-applied') {
    foreach ($files as $file) {
        recordMigration($pdo, basename($file), 'marked');
        echo 'marked    ' . basename($file) . PHP_EOL;
    }
    exit(0);
}

if ($command !== 'up') {
    echo "Usage: php tools/migrate.php [status|up|mark-applied]" . PHP_EOL;
    exit(1);
}

foreach ($files as $file) {
    $name = basename($file);
    if (isset($applied[$name])) {
        echo 'skip      ' . $name . PHP_EOL;
        continue;
    }

    echo 'running   ' . $name . PHP_EOL;
    $sql = file_get_contents($file);
    $statements = splitSqlStatements($sql);

    $pdo->beginTransaction();
    try {
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            $pdo->exec($statement);
        }
        recordMigration($pdo, $name, 'executed');
        if ($pdo->inTransaction()) {
            $pdo->commit();
        }
        echo 'done      ' . $name . PHP_EOL;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo 'failed    ' . $name . PHP_EOL;
        echo $e->getMessage() . PHP_EOL;
        exit(1);
    }
}

function ensureMigrationTable(PDO $pdo)
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
        id INT NOT NULL AUTO_INCREMENT,
        migration VARCHAR(190) NOT NULL,
        batch VARCHAR(30) NOT NULL DEFAULT '',
        applied_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY schema_migrations_migration_unique (migration)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function migrationFiles($dir)
{
    $files = glob($dir . DIRECTORY_SEPARATOR . '*.sql');
    sort($files, SORT_STRING);
    return $files;
}

function appliedMigrations(PDO $pdo)
{
    $rows = $pdo->query("SELECT migration FROM schema_migrations")->fetchAll(PDO::FETCH_COLUMN);
    return array_fill_keys($rows, true);
}

function recordMigration(PDO $pdo, $name, $batch)
{
    $stmt = $pdo->prepare("INSERT INTO schema_migrations (migration, batch, applied_at)
        VALUES (:migration, :batch, NOW())
        ON DUPLICATE KEY UPDATE batch=VALUES(batch), applied_at=VALUES(applied_at)");
    $stmt->execute(array(':migration' => $name, ':batch' => $batch));
}

function splitSqlStatements($sql)
{
    $statements = array();
    $buffer = '';
    $length = strlen($sql);
    $quote = null;
    $escape = false;

    for ($i = 0; $i < $length; $i++) {
        $char = $sql[$i];
        $next = $i + 1 < $length ? $sql[$i + 1] : '';

        if ($quote === null && $char === '-' && $next === '-') {
            while ($i < $length && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }

        if ($quote === null && $char === '#') {
            while ($i < $length && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }

        if ($quote === null && $char === '/' && $next === '*') {
            $i += 2;
            while ($i < $length - 1 && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                $i++;
            }
            $i++;
            continue;
        }

        if (($char === "'" || $char === '"') && !$escape) {
            if ($quote === null) {
                $quote = $char;
            } elseif ($quote === $char) {
                $quote = null;
            }
        }

        if ($char === ';' && $quote === null) {
            $statements[] = $buffer;
            $buffer = '';
            continue;
        }

        $buffer .= $char;
        $escape = ($char === '\\' && !$escape);
        if ($char !== '\\') {
            $escape = false;
        }
    }

    if (trim($buffer) !== '') {
        $statements[] = $buffer;
    }

    return $statements;
}
