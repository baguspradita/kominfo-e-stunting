<?php
/**
 * StuntingImportRunner.php (F11)
 * Inti import yang dipakai bersama oleh CLI (tools/import-stunting.php)
 * dan modul admin (StuntingData::stunting_data_import_run).
 */

require_once __DIR__ . '/StuntingExtractor.php';
require_once __DIR__ . '/StuntingDataset.php';
require_once __DIR__ . '/datasets/ReferensiDataset.php';
require_once __DIR__ . '/datasets/KabupatenDataset.php';
require_once __DIR__ . '/datasets/KapanewonDataset.php';
require_once __DIR__ . '/datasets/KalurahanDataset.php';
require_once __DIR__ . '/datasets/DeterminanDataset.php';
require_once __DIR__ . '/datasets/TpkDataset.php';
require_once __DIR__ . '/datasets/GeojsonDataset.php';

class StuntingImportRunner
{
    const DEFAULT_URL = 'https://slemankab.go.id/dashboard-stunting/';
    const SNAPSHOT = 'dashboard-stunting-2026-09-14.html';

    public static function datasets()
    {
        return array(
            'referensi' => 'ReferensiDataset',
            'kabupaten' => 'KabupatenDataset',
            'kapanewon' => 'KapanewonDataset',
            'kalurahan' => 'KalurahanDataset',
            'determinan' => 'DeterminanDataset',
            'tpk' => 'TpkDataset',
            'geojson' => 'GeojsonDataset',
        );
    }

    /** Lokasi snapshot bawaan (relatif folder tools/stunting/source) */
    public static function snapshotPath()
    {
        return dirname(__DIR__) . '/stunting/source/' . self::SNAPSHOT;
    }

    /**
     * @param PDO    $pdo    koneksi DB fw
     * @param string $source 'url' | 'snapshot' | path file HTML
     * @param string $url    kustom URL bila source='url'
     * @param string $only   dataset tunggal atau 'all'
     * @param bool   $dryRun
     * @param int    $geojsonTahun
     * @param bool   $overwriteRef K3: paksa nama display wilayah ikut sumber
     * @return array('log'=>string[], 'datasets'=>[name=>[table=>counts]], 'total'=>[..])
     * @throws RuntimeException saat sumber/validasi/import gagal
     */
    public static function run(PDO $pdo, $source = 'snapshot', $url = '', $only = 'all', $dryRun = false, $geojsonTahun = 2026, $overwriteRef = false)
    {
        $log = array();
        $datasets = self::datasets();
        if ($only !== 'all' && !isset($datasets[$only])) {
            throw new RuntimeException("Dataset tidak dikenal: '$only'");
        }
        $selected = $only === 'all' ? array_keys($datasets) : array($only);

        if ($source === 'url') {
            $url = $url !== '' ? $url : self::DEFAULT_URL;
            $log[] = 'sumber    : url ' . $url;
            $html = StuntingExtractor::fetchUrl($url);
        } elseif ($source === 'snapshot') {
            $path = self::snapshotPath();
            if (!is_file($path)) {
                throw new RuntimeException('Snapshot bawaan tidak ditemukan: ' . $path);
            }
            $log[] = 'sumber    : snapshot ' . basename($path);
            $html = StuntingExtractor::readFile($path);
        } else {
            $log[] = 'sumber    : file ' . $source;
            $html = StuntingExtractor::readFile($source);
        }
        $log[] = 'fetch     : ' . number_format(strlen($html)) . ' bytes';
        $blobs = StuntingExtractor::extractAll($html);

        $results = array();
        $warnings = array();
        foreach ($selected as $name) {
            $class = $datasets[$name];
            /** @var StuntingDataset $dataset */
            $dataset = new $class();
            if ($name === 'geojson') {
                $dataset->setVersiTahun((int)$geojsonTahun);
            }
            if ($name === 'referensi' && $overwriteRef) {
                $dataset->overwriteRef = true;
            }
            $rows = $dataset->build($blobs['STUNTING_DATA'], $blobs['GEOJSON_KAP'], $blobs['GEOJSON_KAL']);
            $warnings = array_merge($warnings, $dataset->getNewWarnings());
            $counts = $dataset->upsert($pdo, $rows, $dryRun);
            $warnings = array_merge($warnings, $dataset->getNewWarnings());
            $results[$name] = $counts;
        }
        return array('log' => $log, 'datasets' => $results, 'warnings' => $warnings, 'blobs' => $blobs);
    }

    /** Ringkas hasil run jadi string multi-baris utk pesan UI */
    public static function formatReport($result)
    {
        $lines = $result['log'];
        $tot = array('insert' => 0, 'update' => 0, 'skip' => 0);
        foreach ($result['datasets'] as $name => $tables) {
            foreach ($tables as $table => $c) {
                $lines[] = sprintf('%-12s %-18s insert=%d update=%d skip=%d', $name, $table, $c['insert'], $c['update'], $c['skip']);
                foreach ($c as $k => $v) {
                    $tot[$k] += $v;
                }
            }
        }
        $lines[] = sprintf('TOTAL insert=%d update=%d skip=%d', $tot['insert'], $tot['update'], $tot['skip']);
        foreach ($result['warnings'] as $w) {
            $lines[] = 'warn: ' . $w;
        }
        return implode("\n", $lines);
    }
}
