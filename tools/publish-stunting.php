<?php
/**
 * publish-stunting.php
 * CLI: publikasikan matriks data_pilah* (ST91-ST95, hanya tahun terverifikasi)
 * ke tabel stunting_* yang dibaca dashboard stunting (admin & publik).
 *
 * Usage:
 *   php tools/publish-stunting.php [--only=ST91|ST92|ST93|ST94|ST95|all]
 *                                  [--dry-run]
 *
 * Arah data: pilah -> stunting_* (satu arah; sumber kebenaran = modul lama).
 * Import CLI lama (import-stunting.php) menjadi opsional/penyegaran awal.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "Forbidden";
    exit(1);
}

require_once dirname(__DIR__) . '/lib/server/config.php';
require_once dirname(__DIR__) . '/lib/server/class.os.php';
require_once dirname(__DIR__) . '/lib/server/class.database.php';
require_once __DIR__ . '/stunting/StuntingPilahPublisher.php';

$options = parseOptions(isset($argv) ? array_slice($argv, 1) : array());
$only = isset($options['only']) ? strtoupper($options['only']) : 'ALL';
$dryRun = isset($options['dry-run']);

$db = new Database(true); // mode apiCall: tanpa sesi login (CLI)
$publisher = new StuntingPilahPublisher($db, $dryRun);

try {
    if ($only === 'ALL') {
        $result = $publisher->publishAll();
    } else {
        if (!in_array($only, StuntingPilahPublisher::datasetCodes(), true)) {
            echo "Dataset tidak dikenal: $only. Pilihan: all, "
                . implode(', ', StuntingPilahPublisher::datasetCodes()) . PHP_EOL;
            exit(1);
        }
        $result = array($only => $publisher->publishDataset($only));
    }
} catch (Exception $e) {
    echo "FAILED    : " . $e->getMessage() . PHP_EOL;
    exit(1);
}

echo PHP_EOL . '== publish stunting (pilah -> stunting_*) ==' . PHP_EOL;
$totalRows = 0;
foreach ($result as $kode => $st) {
    if (!empty($st['skipped'])) {
        printf("%-6s SKIP      : belum ada tahun terverifikasi%s", $kode, PHP_EOL);
        continue;
    }
    $totalRows += (int) $st['rows'];
    printf("%-6s %-8s rows=%-5d years=%s%s", $kode, $dryRun ? 'planned' : 'ok',
        $st['rows'], implode(',', $st['published_years']), PHP_EOL);
}
echo PHP_EOL . "total baris ditulis: $totalRows" . PHP_EOL;
foreach ($publisher->getLog() as $line) {
    echo "- $line" . PHP_EOL;
}
exit(0);

function parseOptions($args)
{
    $options = array();
    foreach ($args as $arg) {
        if ($arg === '--help' || $arg === '-h') {
            $options['help'] = true;
        } elseif ($arg === '--dry-run') {
            $options['dry-run'] = true;
        } elseif (preg_match('/^--only=(.+)$/', $arg, $m)) {
            $options['only'] = $m[1];
        }
    }
    return $options;
}
