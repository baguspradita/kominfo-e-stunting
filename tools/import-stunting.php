<?php
/**
 * import-stunting.php
 * CLI import/re-import data dashboard stunting sumber ke MySQL BaseFW.
 * Inti logika ada di tools/stunting/StuntingImportRunner (dipakai juga modul admin).
 *
 * Usage:
 *   php tools/import-stunting.php [--only=<dataset>|all] [--url=...|--file=...]
 *                                 [--dry-run] [--verify] [--strict] [--geojson-tahun=2026]
 * Fase F1-F7: semua dataset (referensi..geojson). F8: --verify. F11: shared runner.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "Forbidden";
    exit(1);
}

require_once dirname(__DIR__) . '/lib/server/config.php';
require_once __DIR__ . '/stunting/StuntingImportRunner.php';
require_once __DIR__ . '/stunting/StuntingVerifier.php';

$options = parseOptions(isset($argv) ? array_slice($argv, 1) : array());
if (isset($options['help'])) {
    echo usage();
    exit(0);
}

$only = isset($options['only']) ? strtolower($options['only']) : 'all';
$dryRun = isset($options['dry-run']);
$datasets = StuntingImportRunner::datasets();
if ($only !== 'all' && !isset($datasets[$only])) {
    echo "Dataset tidak dikenal: '$only'. Pilihan: all, " . implode(', ', array_keys($datasets)) . PHP_EOL;
    exit(1);
}

// --- tentukan sumber -------------------------------------------------------
if (isset($options['file'])) {
    $source = $options['file'];
    $url = '';
} else {
    $source = 'url';
    $url = isset($options['url']) ? $options['url'] : StuntingImportRunner::DEFAULT_URL;
}

$pdo = connectDb();

// --- mode verifikasi penuh (F8) ---------------------------------------------
if (isset($options['verify'])) {
    $verifier = new StuntingVerifier();
    if (isset($options['geojson-tahun'])) {
        $verifier->geojsonTahun = (int)$options['geojson-tahun'];
    }
    echo PHP_EOL . '== verify ==' . PHP_EOL;
    try {
        $html = $source === 'url' ? StuntingExtractor::fetchUrl($url) : StuntingExtractor::readFile($source);
    } catch (Exception $e) {
        echo "FAILED    : " . $e->getMessage() . PHP_EOL;
        exit(1);
    }
    echo 'sumber    : ' . ($source === 'url' ? $url : $source) . ' (' . number_format(strlen($html)) . " bytes)" . PHP_EOL;
    $blobs = StuntingExtractor::extractAll($html);
    exit($verifier->run($pdo, $blobs));
}

// --- jalankan import --------------------------------------------------------
try {
    $result = StuntingImportRunner::run(
        $pdo, $source, $url, $only, $dryRun,
        isset($options['geojson-tahun']) ? (int)$options['geojson-tahun'] : 2026,
        isset($options['force-overwrite-ref'])
    );
} catch (Exception $e) {
    echo "FAILED    : " . $e->getMessage() . PHP_EOL;
    exit(1);
}

foreach ($result['log'] as $line) {
    echo $line . PHP_EOL;
}
foreach ($result['datasets'] as $name => $tables) {
    echo PHP_EOL . "== dataset: $name ==" . PHP_EOL;
    foreach ($tables as $table => $c) {
        printf("%-10s %-10s insert=%d update=%d skip=%d%s" . PHP_EOL,
            $dryRun ? 'planned' : 'upsert', $table, $c['insert'], $c['update'], $c['skip'],
            $dryRun ? ' (dry-run)' : '');
    }
}

// --- rekap akhir (F8) --------------------------------------------------------
if (count($result['datasets']) > 0) {
    echo PHP_EOL . '== rekap ' . ($dryRun ? '(dry-run)' : 'berhasil') . ' ==' . PHP_EOL;
    printf("%-12s %-20s %8s %8s %8s %8s" . PHP_EOL, 'dataset', 'tabel', 'insert', 'update', 'skip', 'total');
    $tot = array('insert' => 0, 'update' => 0, 'skip' => 0, 'total' => 0);
    foreach ($result['datasets'] as $name => $tables) {
        foreach ($tables as $table => $c) {
            $rowTotal = $c['insert'] + $c['update'] + $c['skip'];
            printf("%-12s %-20s %8d %8d %8d %8d" . PHP_EOL, $name, $table, $c['insert'], $c['update'], $c['skip'], $rowTotal);
            $tot['insert'] += $c['insert'];
            $tot['update'] += $c['update'];
            $tot['skip'] += $c['skip'];
            $tot['total'] += $rowTotal;
        }
    }
    printf("%-12s %-20s %8d %8d %8d %8d" . PHP_EOL, 'TOTAL', '', $tot['insert'], $tot['update'], $tot['skip'], $tot['total']);
}

$warnCount = count($result['warnings']);
if ($warnCount > 0) {
    echo PHP_EOL;
    foreach ($result['warnings'] as $w) {
        echo "warn      : $w" . PHP_EOL;
    }
    echo "warnings: $warnCount (lihat 'warn' di atas)" . PHP_EOL;
    if (isset($options['strict'])) {
        echo '--strict: warning dianggap gagal' . PHP_EOL;
        exit(1);
    }
}
if ($dryRun) {
    echo 'dry-run selesai, tidak ada perubahan DB.' . PHP_EOL;
}
exit(0);

// ============================================================================

function connectDb()
{
    $dsn = DB_FW_DRIVER . ':dbname=' . DB_FW_NAME . ';host=' . DB_FW_HOST;
    return new PDO($dsn, DB_FW_USER, DB_FW_PASSWORD, array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
    ));
}

function parseOptions($args)
{
    $options = array();
    foreach ($args as $arg) {
        if (in_array($arg, array('--dry-run', '--help', '-h', '--verify', '--strict', '--force-overwrite-ref'), true)) {
            $options[ltrim($arg, '-')] = true;
        } elseif (preg_match('/^--([a-z-]+)=(.*)$/', $arg, $m)) {
            $options[$m[1]] = $m[2];
        } else {
            echo "Argumen tidak dikenal: $arg" . PHP_EOL;
            echo usage();
            exit(1);
        }
    }
    return $options;
}

function usage()
{
    return <<<TXT
Usage: php tools/import-stunting.php [options]

  --only=<dataset>   referensi | kabupaten | kapanewon | kalurahan | determinan | tpk | geojson | all
                     (default: all)
  --url=<url>        sumber HTML live (default: https://slemankab.go.id/dashboard-stunting/)
  --file=<path>      sumber HTML dari file tersimpan (fallback bila fetch diblokir)
  --geojson-tahun=N  tahun versi tayang utk dataset geojson (default 2026)
  --dry-run          validasi + ringkasan tanpa menulis ke database
  --verify           F8: bandingkan seluruh isi DB dengan hasil build sumber (tanpa menulis)
  --force-overwrite-ref  paksa nama/induk wilayah existing ikut sumber (default: lindungi edit admin)
  --strict           warning dihitung sebagai kegagalan (exit code 1)
  --help             tampilkan bantuan ini

TXT;
}
