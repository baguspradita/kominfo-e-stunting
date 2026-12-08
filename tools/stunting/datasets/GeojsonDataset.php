<?php
/**
 * GeojsonDataset.php (F7)
 * Dataset 'geojson': isi tabel stunting_geojson dari window.GEOJSON_KAP (17)
 * dan window.GEOJSON_KAL (86).
 *
 * A7: properti angka diduplikasi dgn STUNTING_DATA -> DIBUANG.
 * Yang dipertahankan pada properties: identitas yang dibaca JS sumber
 * (F7 inspeksi: f.properties.nama, f.properties.kapanewon):
 *  - KAP: { nama }
 *  - KAL: { nama, kapanewon }
 * warna/keterangan/angka di-reattach server-side saat render dashboard (F9).
 */

class GeojsonDataset extends StuntingDataset
{
    public $name = 'geojson';
    protected $reportTable = 'geojson';
    public $expectedFeatureCount = array('kapanewon' => 17, 'kalurahan' => 86);

    /** @var int tahun versi tayang (opsi --geojson-tahun) */
    private $versiTahun = 2026;

    public function setVersiTahun($tahun)
    {
        $this->versiTahun = $this->validYear($tahun, '--geojson-tahun');
    }

    /**
     * Ingest upload geojson dari modul admin (StuntingPublikasi).
     * Validasi penuh memakai process() (FeatureCollection, geometry,
     * properties.nama/kapanewon, strip properti angka A7). Kanon nama
     * wilayah dibaca dari ref_kapanewon/ref_kalurahan.
     *
     * @param object $db instance Database (metode dbData* publik)
     * @return array('jumlah_feature'=>int, 'warnings'=>string[])
     * @throws RuntimeException bila tidak valid
     */
    public function importFromJson($db, $jenis, $jsonString, $versiTahun, $existingJson = false)
    {
        if (!in_array($jenis, array('kapanewon', 'kalurahan'), true)) {
            throw new RuntimeException('Jenis geojson harus kapanewon atau kalurahan');
        }
        $this->setVersiTahun($versiTahun);
        $fc = $existingJson ? $jsonString : json_decode($jsonString, true);
        if (!is_array($fc)) {
            throw new RuntimeException('GeoJSON bukan JSON valid: ' . json_last_error_msg());
        }

        $kanonKap = array();
        $rows = (array) $db->dbDataSelectAndReturnAll('SELECT nama FROM ref_kapanewon', array(), true);
        foreach ($rows as $r) {
            $r = (array) $r;
            $kanonKap[StuntingExtractor::normalizeKey($r['nama'])] = true;
        }
        $kanonKal = array();
        $rows = (array) $db->dbDataSelectAndReturnAll('SELECT nama, nama_key FROM ref_kalurahan', array(), true);
        foreach ($rows as $r) {
            $r = (array) $r;
            $key = StuntingExtractor::normalizeKey($r['nama']);
            $kanonKal[$key] = true;
            $kanonKal[$this->compressedKey($key)] = true;
        }

        $out = $this->process($fc, $jenis, $kanonKap, $kanonKal);

        $sql = 'INSERT INTO stunting_geojson (jenis, versi_tahun, content, jumlah_feature)
                VALUES (:jenis, :versi_tahun, :content, :jumlah_feature)
                ON DUPLICATE KEY UPDATE content = VALUES(content), jumlah_feature = VALUES(jumlah_feature)';
        $res = $db->dbDataExecute($sql, array(
            'jenis' => $jenis,
            'versi_tahun' => $this->versiTahun,
            'content' => $out['content'],
            'jumlah_feature' => $out['jumlah_feature'],
        ));
        $dec = is_string($res) ? json_decode($res, true) : $res;
        if (empty($dec['success'])) {
            throw new RuntimeException('Gagal menyimpan geojson ke database');
        }
        return array('jumlah_feature' => $out['jumlah_feature'], 'warnings' => $this->warnings, 'versi_tahun' => $this->versiTahun);
    }

    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        $kanonKal = array();
        foreach (array_keys(isset($data['kalurahan']) ? $data['kalurahan'] : array()) as $k) {
            $key = StuntingExtractor::normalizeKey($k);
            $kanonKal[$key] = true;
            $kanonKal[$this->compressedKey($key)] = true;
        }
        $kanonKap = array();
        foreach (array_keys(isset($data['kapanewon']) ? $data['kapanewon'] : array()) as $k) {
            $kanonKap[StuntingExtractor::normalizeKey($k)] = true;
        }

        return array(
            'kapanewon' => $this->process($geoKap, 'kapanewon', $kanonKap, $kanonKal),
            'kalurahan' => $this->process($geoKal, 'kalurahan', $kanonKap, $kanonKal),
        );
    }

    /**
     * @return array('content' => string json, 'jumlah_feature' => int)
     */
    public function upsert(PDO $pdo, $rows, $dryRun = false)
    {
        $counts = array(
            'geojson_kapanewon' => $this->emptyCounts(),
            'geojson_kalurahan' => $this->emptyCounts(),
        );
        if ($dryRun) {
            $counts['geojson_kapanewon']['insert'] = 1;
            $counts['geojson_kalurahan']['insert'] = 1;
            return $counts;
        }

        $sql = 'INSERT INTO stunting_geojson (jenis, versi_tahun, content, jumlah_feature)
                VALUES (:jenis, :versi_tahun, :content, :jumlah_feature)
                ON DUPLICATE KEY UPDATE content = VALUES(content), jumlah_feature = VALUES(jumlah_feature)';
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            foreach (array('kapanewon', 'kalurahan') as $jenis) {
                $stmt->execute(array(
                    'jenis' => $jenis,
                    'versi_tahun' => $this->versiTahun,
                    'content' => $rows[$jenis]['content'],
                    'jumlah_feature' => $rows[$jenis]['jumlah_feature'],
                ));
                $counts['geojson_' . $jenis][$this->affectedToBucket($stmt->rowCount())]++;
            }
            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        return $counts;
    }

    private function process($fc, $jenis, $kanonKap, $kanonKal)
    {
        if (!is_array($fc) || !isset($fc['type']) || $fc['type'] !== 'FeatureCollection'
            || !isset($fc['features']) || !is_array($fc['features'])) {
            throw new RuntimeException("GEOJSON_$jenis: bukan FeatureCollection valid");
        }
        $expected = $this->expectedFeatureCount[$jenis];
        if (count($fc['features']) !== $expected) {
            throw new RuntimeException("GEOJSON_$jenis: " . count($fc['features']) . " feature, harus $expected");
        }

        $seenNama = array();
        $features = array();
        foreach ($fc['features'] as $i => $feature) {
            $where = "GEOJSON_$jenis feature#$i";
            if (!is_array($feature) || !isset($feature['type']) || $feature['type'] !== 'Feature') {
                throw new RuntimeException("$where: type bukan Feature");
            }
            $geom = isset($feature['geometry']) ? $feature['geometry'] : null;
            if (!is_array($geom) || !isset($geom['type'])
                || !in_array($geom['type'], array('Polygon', 'MultiPolygon'), true)) {
                throw new RuntimeException("$where: geometry harus Polygon/MultiPolygon");
            }
            if (!isset($geom['coordinates']) || !is_array($geom['coordinates'])
                || count($geom['coordinates']) === 0) {
                throw new RuntimeException("$where: coordinates kosong");
            }
            $this->validateCoords($geom['coordinates'], $where . ' coordinates');

            $props = isset($feature['properties']) && is_array($feature['properties']) ? $feature['properties'] : array();
            $nama = isset($props['nama']) ? trim((string)$props['nama']) : '';
            if ($nama === '') {
                throw new RuntimeException("$where: properties.nama kosong - feature tak teridentifikasi");
            }
            $key = StuntingExtractor::normalizeKey($nama);
            if (isset($seenNama[$key])) {
                throw new RuntimeException("$where: nama '$nama' duplikat dalam $jenis");
            }
            $seenNama[$key] = true;

            // cek silang identitas dgn blok STUNTING_DATA (alias A9 diterima)
            if ($jenis === 'kalurahan') {
                $ok = isset($kanonKal[$key]) || isset($kanonKal[$this->compressedKey($key)]);
                if (!$ok) {
                    $this->warnings[] = "GEOJSON_KAL '$nama' tidak dikenal di STUNTING_DATA.kalurahan";
                }
                $kap = isset($props['kapanewon']) ? trim((string)$props['kapanewon']) : '';
                if ($kap === '') {
                    throw new RuntimeException("$where: properties.kapanewon kosong (dipakai JS utk filter)");
                }
                if (!isset($kanonKap[StuntingExtractor::normalizeKey($kap)])) {
                    $this->warnings[] = "GEOJSON_KAL '$nama': kapanewon '$kap' tidak ada di STUNTING_DATA.kapanewon";
                }
                $features[] = array(
                    'type' => 'Feature',
                    'properties' => array('nama' => $nama, 'kapanewon' => $kap),
                    'geometry' => array('type' => $geom['type'], 'coordinates' => $geom['coordinates']),
                );
            } else {
                if (!isset($kanonKap[$key])) {
                    $this->warnings[] = "GEOJSON_KAP '$nama' tidak ada di STUNTING_DATA.kapanewon";
                }
                $features[] = array(
                    'type' => 'Feature',
                    'properties' => array('nama' => $nama),
                    'geometry' => array('type' => $geom['type'], 'coordinates' => $geom['coordinates']),
                );
            }
        }

        $out = array('type' => 'FeatureCollection', 'features' => $features);
        $json = json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new RuntimeException("GEOJSON_$jenis: json_encode gagal: " . json_last_error_msg());
        }
        $this->warnings[] = sprintf(
            'GEOJSON_%s: %d feature, %.0f KB -> %.0f KB setelah strip properti angka (A7)',
            strtoupper($jenis), count($features),
            strlen(json_encode($fc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) / 1024,
            strlen($json) / 1024
        );

        return array('content' => $json, 'jumlah_feature' => count($features));
    }

    private function validateCoords($coords, $where)
    {
        if (!is_array($coords) || count($coords) === 0) {
            throw new RuntimeException("$where: bukan array non-kosong");
        }
        $first = reset($coords);
        if (!is_array($first)) {
            // $coords adalah satu posisi [lng, lat(, alt)]
            if (count($coords) < 2 || count($coords) > 3) {
                throw new RuntimeException("$where: posisi harus 2-3 komponen, dapat " . count($coords));
            }
            foreach ($coords as $k => $v) {
                if (!is_numeric($v) || !is_finite((float)$v)) {
                    throw new RuntimeException("$where: komponen '$k' non-numerik");
                }
            }
            return;
        }
        foreach ($coords as $sub) {
            $this->validateCoords($sub, $where);
        }
    }
}
