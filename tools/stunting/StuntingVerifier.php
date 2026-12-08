<?php
/**
 * StuntingVerifier.php (F8)
 * Verifikasi permanen pasca-import: membandingkan isi DB dengan hasil
 * build() seluruh dataset (mendeteksi tamper pasca-import, baris hilang/lebih,
 * atau bug load yang diam-diam), plus pemeriksaan cross-integrity.
 *
 * Catatan: build() dipakai ulang dari importer (bukan implementasi kedua),
 * sehingga verifikasi ini menguji jalur DB (write/read) dan konsistensi
 * lintas tabel - bukan menguji ulang transformasi parser (sudah diuji silang
 * dengan referensi independen node saat F3-F7).
 */

class StuntingVerifier
{
    private $fails = 0;
    private $warns = 0;
    private $checks = 0;

    /** @var int versi tahun geojson yang dibandingkan */
    public $geojsonTahun = 2026;

    public function run(PDO $pdo, $blobs)
    {
        $data = $blobs['STUNTING_DATA'];
        $geoKap = $blobs['GEOJSON_KAP'];
        $geoKal = $blobs['GEOJSON_KAL'];

        // --- referensi -------------------------------------------------------
        $ref = new ReferensiDataset();
        $refRows = $ref->build($data, $geoKap, $geoKal);
        $this->verifyKapanewonRef($pdo, $refRows['kapanewon']);
        $this->verifyKalurahanRef($pdo, $refRows['kalurahan']);

        // --- kabupaten -------------------------------------------------------
        $kab = new KabupatenDataset();
        $rows = $kab->build($data, $geoKap, $geoKal);
        $this->verifyTable($pdo, 'stunting_kabupaten', 'SELECT tahun AS k, nama, prevalensi, total_stunting, total_new_stunting, total_krs, total_krs_sasaran FROM stunting_kabupaten',
            function ($r) { return (string)$r['tahun']; }, $rows,
            array('nama', 'prevalensi', 'total_stunting', 'total_new_stunting', 'total_krs', 'total_krs_sasaran'));

        // --- kapanewon_tahun --------------------------------------------------
        $kap = new KapanewonDataset();
        $rows = $kap->build($data, $geoKap, $geoKal);
        $this->verifyTable($pdo, 'stunting_kapanewon_tahun',
            'SELECT CONCAT(p.nama_key,"|",t.tahun) AS k, t.prevalensi, t.stunting, t.new_stunting, t.krs_sasaran, t.krs_tidak_berisiko, t.krs, t.penimbangan FROM stunting_kapanewon_tahun t JOIN ref_kapanewon p ON t.kapanewon_id=p.id',
            function ($r) { return $r['kapanewon_key'] . '|' . $r['tahun']; }, $rows,
            array('prevalensi', 'stunting', 'new_stunting', 'krs_sasaran', 'krs_tidak_berisiko', 'krs', 'penimbangan'));

        // --- kalurahan_tahun --------------------------------------------------
        $kal = new KalurahanDataset();
        $rows = $kal->build($data, $geoKap, $geoKal);
        $this->verifyTable($pdo, 'stunting_kalurahan_tahun',
            'SELECT CONCAT(k.nama_key,"|",t.tahun) AS k, t.stunting, t.stunting_l, t.stunting_p, t.prevalensi, t.new_stunting, t.krs, t.penimbangan FROM stunting_kalurahan_tahun t JOIN ref_kalurahan k ON t.kalurahan_id=k.id',
            function ($r) { return $r['kalurahan_key'] . '|' . $r['tahun']; }, $rows,
            array('stunting', 'stunting_l', 'stunting_p', 'prevalensi', 'new_stunting', 'krs', 'penimbangan'));

        // --- determinan --------------------------------------------------------
        $det = new DeterminanDataset();
        $rows = $det->build($data, $geoKap, $geoKal);
        $this->verifyTable($pdo, 'stunting_determinan',
            'SELECT CONCAT(k.nama_key,"|",t.tahun) AS k, t.kecamatan_raw, t.puskesmas, t.stunting, t.rokok_ada, t.jkn_tidak, t.jamban_tidak, t.air_tidak, t.cacing_ya, t.imunisasi_tidak, t.kek_ya, t.penyakit_ada, t.ktd_ya, t.bblr_ya, t.prematur_ya, t.asupan_inadekuat FROM stunting_determinan t JOIN ref_kalurahan k ON t.kalurahan_id=k.id',
            null, $rows, array('kecamatan_raw', 'puskesmas', 'stunting', 'rokok_ada', 'jkn_tidak',
            'jamban_tidak', 'air_tidak', 'cacing_ya', 'imunisasi_tidak', 'kek_ya', 'penyakit_ada',
            'ktd_ya', 'bblr_ya', 'prematur_ya', 'asupan_inadekuat'));

        // --- tpk ----------------------------------------------------------------
        $tpk = new TpkDataset();
        $rows = $tpk->build($data, $geoKap, $geoKal);
        $this->verifyTable($pdo, 'stunting_tpk',
            'SELECT CONCAT(p.nama_key,"|",t.tahun) AS k, t.catin, t.bumil, t.bufas, t.baduta, t.balita FROM stunting_tpk t JOIN ref_kapanewon p ON t.kapanewon_id=p.id',
            function ($r) { return $r['kapanewon_key'] . '|' . $r['tahun']; }, $rows,
            array('catin', 'bumil', 'bufas', 'baduta', 'balita'));

        // --- geojson (hash content) ----------------------------------------------
        $geo = new GeojsonDataset();
        $geo->setVersiTahun($this->geojsonTahun);
        $geoRows = $geo->build($data, $geoKap, $geoKal);
        foreach (array('kapanewon', 'kalurahan') as $jenis) {
            $row = $pdo->query('SELECT content, jumlah_feature FROM stunting_geojson WHERE jenis=' . $pdo->quote($jenis)
                . ' AND versi_tahun=' . (int)$this->geojsonTahun)->fetch(PDO::FETCH_ASSOC);
            $this->checks++;
            if (!$row) {
                $this->line('FAIL', "geojson_$jenis versi $this->geojsonTahun tidak ada di DB");
                continue;
            }
            $countOk = (int)$row['jumlah_feature'] === $geoRows[$jenis]['jumlah_feature'];
            $hashOk = md5($row['content']) === md5($geoRows[$jenis]['content']);
            if ($countOk && $hashOk) {
                $this->line('PASS', "geojson_$jenis versi $this->geojsonTahun: {$row['jumlah_feature']} feature, md5 content cocok");
            } else {
                $this->fails++;
                $this->line('FAIL', "geojson_$jenis versi $this->geojsonTahun: count " . ($countOk ? 'ok' : 'BEDA')
                    . ", md5 " . ($hashOk ? 'ok' : 'BEDA'));
            }
        }

        $this->crossIntegrity($pdo);

        echo PHP_EOL . sprintf('VERIFY: %d checks, %d fail, %d warn', $this->checks, $this->fails, $this->warns) . PHP_EOL;
        return $this->fails > 0 ? 1 : 0;
    }

    // =========================================================================

    private function verifyKapanewonRef(PDO $pdo, $built)
    {
        $db = $pdo->query('SELECT nama_key, nama FROM ref_kapanewon')->fetchAll(PDO::FETCH_KEY_PAIR);
        $fail = 0; $detail = array(); $extras = array();
        foreach ($built as $key => $row) {
            if (!isset($db[$key])) { $fail++; $detail[] = "hilang:$key"; }
            elseif ($db[$key] !== $row['nama']) { $fail++; $detail[] = "nama beda:$key"; }
        }
        foreach (array_keys($db) as $key) {
            if (!isset($built[$key])) { $extras[] = $key; }
        }
        $this->report('ref_kapanewon', count($built), count($db), $fail, $detail, $extras);
    }

    private function verifyKalurahanRef(PDO $pdo, $built)
    {
        $rows = $pdo->query('SELECT k.nama_key, k.nama, p.nama_key AS kap FROM ref_kalurahan k JOIN ref_kapanewon p ON k.kapanewon_id=p.id')->fetchAll(PDO::FETCH_ASSOC);
        $db = array();
        foreach ($rows as $r) { $db[$r['nama_key']] = $r; }
        $fail = 0; $detail = array(); $extras = array();
        foreach ($built as $key => $row) {
            if (!isset($db[$key])) { $fail++; $detail[] = "hilang:$key"; continue; }
            if ($db[$key]['nama'] !== $row['nama']) { $fail++; $detail[] = "nama beda:$key"; }
            if ($db[$key]['kap'] !== $row['kapanewon_id_key']) { $fail++; $detail[] = "kapanewon beda:$key"; }
        }
        foreach (array_keys($db) as $key) {
            if (!isset($built[$key])) { $extras[] = $key; }
        }
        $this->report('ref_kalurahan', count($built), count($db), $fail, $detail, $extras);
    }

    /**
     * @param array  $rows     built rows
     * @param callable|null $builtKey fn(builtRow): key; null = pakai array key built
     */
    private function verifyTable(PDO $pdo, $label, $sql, $builtKey, $rows, $valueCols)
    {
        $st = $pdo->query($sql);
        $db = array();
        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
            $k = $r['k'];
            unset($r['k']);
            $db[$k] = $r;
        }
        $fail = 0; $detail = array(); $n = 0; $extras = array();
        foreach ($rows as $bk => $row) {
            $key = $builtKey ? call_user_func($builtKey, $row) : (string)$bk;
            $n++;
            if (!isset($db[$key])) { $fail++; if (count($detail) < 10) { $detail[] = "hilang:$key"; } continue; }
            foreach ($valueCols as $col) {
                if (!$this->sameValue(isset($row[$col]) ? $row[$col] : null, isset($db[$key][$col]) ? $db[$key][$col] : null)) {
                    $fail++;
                    if (count($detail) < 10) {
                        $detail[] = "$key.$col: built=" . var_export($row[$col], true) . ' db=' . var_export($db[$key][$col] ?? null, true);
                    }
                }
            }
        }
        foreach (array_keys($db) as $key) {
            $exists = false;
            foreach ($rows as $bk => $row) {
                $cand = $builtKey ? call_user_func($builtKey, $row) : (string)$bk;
                if ((string)$cand === (string)$key) { $exists = true; break; }
            }
            if (!$exists) { $extras[] = (string)$key; }
        }
        $this->report($label, $n, count($db), $fail, $detail, $extras);
    }

    private function sameValue($a, $b)
    {
        $aNull = ($a === null || $a === '');
        $bNull = ($b === null || $b === '');
        if ($aNull && $bNull) { return true; }
        if ($aNull !== $bNull) { return false; }
        if (is_numeric($a) && is_numeric($b)) {
            return abs((float)$a - (float)$b) < 0.000001;
        }
        return (string)$a === (string)$b;
    }

    private function report($label, $expected, $found, $fail, $detail, $extras = array())
    {
        $this->checks++;
        if ($fail > 0) {
            $this->fails++;
            $this->line('FAIL', "$label: built=$expected db=$found selisih=$fail");
            foreach (array_slice($detail, 0, 10) as $d) {
                echo "            - $d" . PHP_EOL;
            }
            return;
        }
        if (count($extras) > 0) {
            $this->warns++;
            $this->line('WARN', "$label: " . count($extras) . " entri ekstra di DB (input manual/admin) diabaikan"
                . " - semua " . $expected . " entri sumber tetap cocok");
            return;
        }
        if ($expected !== $found) {
            $this->fails++;
            $this->line('FAIL', "$label: built=$expected db=$found");
            return;
        }
        $this->line('PASS', "$label: $expected baris identik dgn sumber");
    }

    private function crossIntegrity(PDO $pdo)
    {
        // rentang nilai persen di DB (lapisan kedua)
        $q = $pdo->query(
            "SELECT (SELECT COUNT(*) FROM stunting_kapanewon_tahun WHERE prevalensi IS NOT NULL AND (prevalensi < 0 OR prevalensi > 100)) a,"
            . " (SELECT COUNT(*) FROM stunting_kalurahan_tahun WHERE prevalensi IS NOT NULL AND (prevalensi < 0 OR prevalensi > 100)) b,"
            . " (SELECT COUNT(*) FROM stunting_tpk WHERE (catin < 0 OR catin > 100 OR bumil < 0 OR bumil > 100 OR bufas < 0 OR bufas > 100 OR baduta < 0 OR baduta > 100 OR balita < 0 OR balita > 100)) c,"
            . " (SELECT COUNT(*) FROM stunting_kabupaten WHERE prevalensi IS NOT NULL AND (prevalensi < 0 OR prevalensi > 100)) d"
        )->fetch(PDO::FETCH_NUM);
        $this->checks++;
        if (array_sum($q) == 0) {
            $this->line('PASS', 'rentang persen 0-100 di DB (4 tabel)');
        } else {
            $this->fails++;
            $this->line('FAIL', 'rentang persen dilanggar di DB: ' . implode(',', $q));
        }

        // determinan: kapanewon_id wajib terisi
        $n = (int)$pdo->query('SELECT COUNT(*) FROM stunting_determinan WHERE kapanewon_id IS NULL')->fetchColumn();
        $this->checks++;
        if ($n === 0) {
            $this->line('PASS', 'determinan.kapanewon_id terisi semua');
        } else {
            $this->warns++;
            $this->line('WARN', "$n baris determinan tanpa kapanewon_id (A3 resolve gagal)");
        }

        // invarian L+P total (kalurahan 2025)
        $n = (int)$pdo->query('SELECT COUNT(*) FROM stunting_kalurahan_tahun WHERE tahun=2025 AND stunting_l IS NOT NULL AND stunting_p IS NOT NULL AND stunting_l+stunting_p <> stunting')->fetchColumn();
        $this->checks++;
        if ($n === 0) {
            $this->line('PASS', 'invarian L+P=stunting (2025) di DB');
        } else {
            $this->fails++;
            $this->line('FAIL', "$n baris kalurahan 2025 langgar invarian L+P");
        }

        // cakupan tahun per kapanewon (info)
        $gaps = $pdo->query('SELECT p.nama, GROUP_CONCAT(t.tahun ORDER BY t.tahun) thn FROM ref_kapanewon p LEFT JOIN stunting_kapanewon_tahun t ON t.kapanewon_id=p.id GROUP BY p.id HAVING COUNT(t.tahun) <> (SELECT COUNT(DISTINCT tahun) FROM stunting_kapanewon_tahun)')->fetchAll(PDO::FETCH_ASSOC);
        $this->checks++;
        if (count($gaps) === 0) {
            $this->line('PASS', 'cakupan tahun seragam antar kapanewon');
        } else {
            $this->warns++;
            $this->line('WARN', count($gaps) . ' kapanewon cakupan tahun tidak seragam');
        }

        // sum kalurahan vs kapanewon (INFO: sumber lama memang tidak selalu konsisten)
        $bad = $pdo->query('SELECT COUNT(*) FROM (SELECT rk.kapanewon_id, k.tahun, SUM(k.stunting) s, MAX(kt.stunting) m FROM stunting_kalurahan_tahun k JOIN ref_kalurahan rk ON k.kalurahan_id=rk.id JOIN stunting_kapanewon_tahun kt ON kt.kapanewon_id=rk.kapanewon_id AND kt.tahun=k.tahun GROUP BY rk.kapanewon_id, k.tahun HAVING s <> m) x')->fetchColumn();
        $this->checks++;
        $this->line('INFO', "konsistensi sum(kalurahan) vs nilai kapanewon: $bad pasangan beda (sumber lama tidak dijamin konsisten - referensi saja)");
    }

    private function line($state, $msg)
    {
        printf("%-6s %s" . PHP_EOL, $state, $msg);
    }
}
