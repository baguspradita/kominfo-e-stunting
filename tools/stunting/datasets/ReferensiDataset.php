<?php
/**
 * ReferensiDataset.php (F1)
 * Dataset 'referensi': isi tabel ref_kapanewon (17) dan ref_kalurahan (86)
 * dari window.STUNTING_DATA + window.GEOJSON_KAL.
 */

class ReferensiDataset extends StuntingDataset
{
    public $name = 'referensi';
    public $expectedKapanewon = 17;
    public $expectedKalurahan = 86;
    /** K3: nama display existing hanya ditimpa sumber bila flag ini aktif */
    public $overwriteRef = false;

    public static $kapBps = array(
        'MOYUDAN' => '3404010',
        'MINGGIR' => '3404020',
        'SEYEGAN' => '3404030',
        'GODEAN' => '3404040',
        'GAMPING' => '3404050',
        'MLATI' => '3404060',
        'DEPOK' => '3404070',
        'BERBAH' => '3404080',
        'PRAMBANAN' => '3404090',
        'KALASAN' => '3404100',
        'NGEMPLAK' => '3404110',
        'NGAGLIK' => '3404120',
        'SLEMAN' => '3404130',
        'TEMPEL' => '3404140',
        'TURI' => '3404150',
        'PAKEM' => '3404160',
        'CANGKRINGAN' => '3404170',
    );

    public static $kalBps = array(
        'SUMBERRAHAYU' => array('kode_bps' => '3404010001', 'kode_bps_kapanewon' => '3404010'),
        'SUMBERSARI' => array('kode_bps' => '3404010002', 'kode_bps_kapanewon' => '3404010'),
        'SUMBERAGUNG' => array('kode_bps' => '3404010003', 'kode_bps_kapanewon' => '3404010'),
        'SUMBERARUM' => array('kode_bps' => '3404010004', 'kode_bps_kapanewon' => '3404010'),
        'SENDANGMULYO' => array('kode_bps' => '3404020001', 'kode_bps_kapanewon' => '3404020'),
        'SENDANGARUM' => array('kode_bps' => '3404020002', 'kode_bps_kapanewon' => '3404020'),
        'SENDANGREJO' => array('kode_bps' => '3404020003', 'kode_bps_kapanewon' => '3404020'),
        'SENDANGSARI' => array('kode_bps' => '3404020004', 'kode_bps_kapanewon' => '3404020'),
        'SENDANGAGUNG' => array('kode_bps' => '3404020005', 'kode_bps_kapanewon' => '3404020'),
        'MARGOLUWIH' => array('kode_bps' => '3404030001', 'kode_bps_kapanewon' => '3404030'),
        'MARGODADI' => array('kode_bps' => '3404030002', 'kode_bps_kapanewon' => '3404030'),
        'MARGOMULYO' => array('kode_bps' => '3404030003', 'kode_bps_kapanewon' => '3404030'),
        'MARGOAGUNG' => array('kode_bps' => '3404030004', 'kode_bps_kapanewon' => '3404030'),
        'MARGOKATON' => array('kode_bps' => '3404030005', 'kode_bps_kapanewon' => '3404030'),
        'SIDOREJO' => array('kode_bps' => '3404040001', 'kode_bps_kapanewon' => '3404040'),
        'SIDOLUHUR' => array('kode_bps' => '3404040002', 'kode_bps_kapanewon' => '3404040'),
        'SIDOMULYO' => array('kode_bps' => '3404040003', 'kode_bps_kapanewon' => '3404040'),
        'SIDOAGUNG' => array('kode_bps' => '3404040004', 'kode_bps_kapanewon' => '3404040'),
        'SIDOKARTO' => array('kode_bps' => '3404040005', 'kode_bps_kapanewon' => '3404040'),
        'SIDOARUM' => array('kode_bps' => '3404040006', 'kode_bps_kapanewon' => '3404040'),
        'SIDOMOYO' => array('kode_bps' => '3404040007', 'kode_bps_kapanewon' => '3404040'),
        'BALECATUR' => array('kode_bps' => '3404050001', 'kode_bps_kapanewon' => '3404050'),
        'AMBARKETAWANG' => array('kode_bps' => '3404050002', 'kode_bps_kapanewon' => '3404050'),
        'BANYURADEN' => array('kode_bps' => '3404050003', 'kode_bps_kapanewon' => '3404050'),
        'NOGOTIRTO' => array('kode_bps' => '3404050004', 'kode_bps_kapanewon' => '3404050'),
        'TRIHANGGO' => array('kode_bps' => '3404050005', 'kode_bps_kapanewon' => '3404050'),
        'TIRTOADI' => array('kode_bps' => '3404060001', 'kode_bps_kapanewon' => '3404060'),
        'SUMBERADI' => array('kode_bps' => '3404060002', 'kode_bps_kapanewon' => '3404060'),
        'TLOGOADI' => array('kode_bps' => '3404060003', 'kode_bps_kapanewon' => '3404060'),
        'SENDANGADI' => array('kode_bps' => '3404060004', 'kode_bps_kapanewon' => '3404060'),
        'SINDUADI' => array('kode_bps' => '3404060005', 'kode_bps_kapanewon' => '3404060'),
        'CATURTUNGGAL' => array('kode_bps' => '3404070001', 'kode_bps_kapanewon' => '3404070'),
        'MAGUWOHARJO' => array('kode_bps' => '3404070002', 'kode_bps_kapanewon' => '3404070'),
        'CONDONGCATUR' => array('kode_bps' => '3404070003', 'kode_bps_kapanewon' => '3404070'),
        'SENDANGTIRTO' => array('kode_bps' => '3404080001', 'kode_bps_kapanewon' => '3404080'),
        'TEGALTIRTO' => array('kode_bps' => '3404080002', 'kode_bps_kapanewon' => '3404080'),
        'JOGOTIRTO' => array('kode_bps' => '3404080003', 'kode_bps_kapanewon' => '3404080'),
        'KALITIRTO' => array('kode_bps' => '3404080004', 'kode_bps_kapanewon' => '3404080'),
        'SUMBERHARJO' => array('kode_bps' => '3404090001', 'kode_bps_kapanewon' => '3404090'),
        'WUKIRHARJO' => array('kode_bps' => '3404090002', 'kode_bps_kapanewon' => '3404090'),
        'GAYAMHARJO' => array('kode_bps' => '3404090003', 'kode_bps_kapanewon' => '3404090'),
        'SAMBIREJO' => array('kode_bps' => '3404090004', 'kode_bps_kapanewon' => '3404090'),
        'MADUREJO' => array('kode_bps' => '3404090005', 'kode_bps_kapanewon' => '3404090'),
        'BOKOHARJO' => array('kode_bps' => '3404090006', 'kode_bps_kapanewon' => '3404090'),
        'PURWOMARTANI' => array('kode_bps' => '3404100001', 'kode_bps_kapanewon' => '3404100'),
        'TIRTOMARTANI' => array('kode_bps' => '3404100002', 'kode_bps_kapanewon' => '3404100'),
        'TAMANMARTANI' => array('kode_bps' => '3404100003', 'kode_bps_kapanewon' => '3404100'),
        'SELOMARTANI' => array('kode_bps' => '3404100004', 'kode_bps_kapanewon' => '3404100'),
        'WEDOMARTANI' => array('kode_bps' => '3404110001', 'kode_bps_kapanewon' => '3404110'),
        'UMBULMARTANI' => array('kode_bps' => '3404110002', 'kode_bps_kapanewon' => '3404110'),
        'WIDODOMARTANI' => array('kode_bps' => '3404110003', 'kode_bps_kapanewon' => '3404110'),
        'BIMOMARTANI' => array('kode_bps' => '3404110004', 'kode_bps_kapanewon' => '3404110'),
        'SINDUMARTANI' => array('kode_bps' => '3404110005', 'kode_bps_kapanewon' => '3404110'),
        'SARIHARJO' => array('kode_bps' => '3404120001', 'kode_bps_kapanewon' => '3404120'),
        'SINDUHARJO' => array('kode_bps' => '3404120002', 'kode_bps_kapanewon' => '3404120'),
        'MINOMARTANI' => array('kode_bps' => '3404120003', 'kode_bps_kapanewon' => '3404120'),
        'SUKOHARJO' => array('kode_bps' => '3404120004', 'kode_bps_kapanewon' => '3404120'),
        'SARDONOHARJO' => array('kode_bps' => '3404120005', 'kode_bps_kapanewon' => '3404120'),
        'DONOHARJO' => array('kode_bps' => '3404120006', 'kode_bps_kapanewon' => '3404120'),
        'CATURHARJO' => array('kode_bps' => '3404130001', 'kode_bps_kapanewon' => '3404130'),
        'TRIHARJO' => array('kode_bps' => '3404130002', 'kode_bps_kapanewon' => '3404130'),
        'TRIDADI' => array('kode_bps' => '3404130003', 'kode_bps_kapanewon' => '3404130'),
        'PANDOWOHARJO' => array('kode_bps' => '3404130004', 'kode_bps_kapanewon' => '3404130'),
        'TRIMULYO' => array('kode_bps' => '3404130005', 'kode_bps_kapanewon' => '3404130'),
        'BANYUREJO' => array('kode_bps' => '3404140001', 'kode_bps_kapanewon' => '3404140'),
        'TAMBAKREJO' => array('kode_bps' => '3404140002', 'kode_bps_kapanewon' => '3404140'),
        'SUMBERREJO' => array('kode_bps' => '3404140003', 'kode_bps_kapanewon' => '3404140'),
        'PONDOKREJO' => array('kode_bps' => '3404140004', 'kode_bps_kapanewon' => '3404140'),
        'MOROREJO' => array('kode_bps' => '3404140005', 'kode_bps_kapanewon' => '3404140'),
        'MARGOREJO' => array('kode_bps' => '3404140006', 'kode_bps_kapanewon' => '3404140'),
        'LUMBUNGREJO' => array('kode_bps' => '3404140007', 'kode_bps_kapanewon' => '3404140'),
        'MERDIKOREJO' => array('kode_bps' => '3404140008', 'kode_bps_kapanewon' => '3404140'),
        'BANGUNKERTO' => array('kode_bps' => '3404150001', 'kode_bps_kapanewon' => '3404150'),
        'DONOKERTO' => array('kode_bps' => '3404150002', 'kode_bps_kapanewon' => '3404150'),
        'GIRIKERTO' => array('kode_bps' => '3404150003', 'kode_bps_kapanewon' => '3404150'),
        'WONOKERTO' => array('kode_bps' => '3404150004', 'kode_bps_kapanewon' => '3404150'),
        'PURWOBINANGUN' => array('kode_bps' => '3404160001', 'kode_bps_kapanewon' => '3404160'),
        'CANDIBINANGUN' => array('kode_bps' => '3404160002', 'kode_bps_kapanewon' => '3404160'),
        'HARJOBINANGUN' => array('kode_bps' => '3404160003', 'kode_bps_kapanewon' => '3404160'),
        'PAKEMBINANGUN' => array('kode_bps' => '3404160004', 'kode_bps_kapanewon' => '3404160'),
        'HARGOBINANGUN' => array('kode_bps' => '3404160005', 'kode_bps_kapanewon' => '3404160'),
        'WUKIRSARI' => array('kode_bps' => '3404170001', 'kode_bps_kapanewon' => '3404170'),
        'ARGOMULYO' => array('kode_bps' => '3404170002', 'kode_bps_kapanewon' => '3404170'),
        'GLAGAHARJO' => array('kode_bps' => '3404170003', 'kode_bps_kapanewon' => '3404170'),
        'KEPUHHARJO' => array('kode_bps' => '3404170004', 'kode_bps_kapanewon' => '3404170'),
        'UMBULHARJO' => array('kode_bps' => '3404170005', 'kode_bps_kapanewon' => '3404170'),
    );

    /**
     * Validasi + bangun baris siap-upsert.
     * @return array('kapanewon' => rows, 'kalurahan' => rows)
     * @throws RuntimeException saat data sumber tidak memenuhi kontrak
     */
    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        if (!isset($data['kapanewon']) || !is_array($data['kapanewon'])) {
            throw new RuntimeException('STUNTING_DATA.kapanewon tidak ada');
        }
        if (!isset($data['kalurahan']) || !is_array($data['kalurahan'])) {
            throw new RuntimeException('STUNTING_DATA.kalurahan tidak ada');
        }

        // --- Kapanewon -------------------------------------------------------
        $kapRows = array();
        foreach (array_keys($data['kapanewon']) as $nama) {
            $key = StuntingExtractor::normalizeKey($nama);
            if ($key === '') {
                throw new RuntimeException("Nama kapanewon tidak valid: '$nama'");
            }
            if (isset($kapRows[$key])) {
                throw new RuntimeException("Duplikat kapanewon (case-insensitive): '$nama'");
            }
            $kodeBps = isset(self::$kapBps[$key]) ? self::$kapBps[$key] : null;
            $kapRows[$key] = array('nama' => $nama, 'nama_key' => $key, 'kode_bps' => $kodeBps);
        }
        if (count($kapRows) !== $this->expectedKapanewon) {
            throw new RuntimeException('Jumlah kapanewon ' . count($kapRows) . ", harus {$this->expectedKapanewon}");
        }

        // Nama display kalurahan diambil dari properti feature GEOJSON_KAL
        $displayNames = array();
        if (isset($geoKal['features']) && is_array($geoKal['features'])) {
            foreach ($geoKal['features'] as $feature) {
                if (!isset($feature['properties']['nama'])) {
                    continue;
                }
                $nama = trim($feature['properties']['nama']);
                $displayNames[StuntingExtractor::normalizeKey($nama)] = $nama;
            }
        } else {
            $this->warnings[] = 'GEOJSON_KAL tidak punya features; nama display pakai bentuk uppercase';
        }

        // --- Kalurahan -------------------------------------------------------
        $kalRows = array();
        $unresolved = array();
        foreach ($data['kalurahan'] as $keyUpper => $row) {
            $key = StuntingExtractor::normalizeKey($keyUpper);
            if ($key === '') {
                throw new RuntimeException("Kunci kalurahan tidak valid: '$keyUpper'");
            }
            $kapName = isset($row['kapanewon']) ? $row['kapanewon'] : '';
            $kapKey = StuntingExtractor::normalizeKey($kapName);
            if ($kapKey === '' || !isset($kapRows[$kapKey])) {
                $unresolved[] = "$keyUpper -> kapanewon='$kapName'";
                continue;
            }
            // Alias A9: ejaan bisa beda huruf ganda (KEPUHHARJO vs Kepuharjo)
            $nama = null;
            if (isset($displayNames[$key])) {
                $nama = $displayNames[$key];
            } else {
                $cc = $this->compressedKey($key);
                foreach ($displayNames as $gKey => $gNama) {
                    if ($this->compressedKey($gKey) === $cc) {
                        $nama = $gNama;
                        $this->warnings[] = "Kalurahan $key dipasangkan ke GeoJSON '$gNama' via alias ejaan (A9)";
                        break;
                    }
                }
            }
            if ($nama === null) {
                $nama = $key;
                $this->warnings[] = "Kalurahan $key tidak ada di GEOJSON_KAL, pakai nama uppercase";
            }
            $bpsInfo = isset(self::$kalBps[$key]) ? self::$kalBps[$key] : null;
            $kalRows[$key] = array(
                'nama' => $nama,
                'nama_key' => $key,
                'kapanewon_id_key' => $kapKey,
                'kode_bps' => $bpsInfo ? $bpsInfo['kode_bps'] : null,
                'kode_bps_kapanewon' => $bpsInfo ? $bpsInfo['kode_bps_kapanewon'] : null,
            );
        }
        if (count($unresolved) > 0) {
            throw new RuntimeException(
                'FK kapanewon tidak terselesaikan untuk: ' . implode('; ', $unresolved)
            );
        }
        if (count($kalRows) !== $this->expectedKalurahan) {
            throw new RuntimeException('Jumlah kalurahan ' . count($kalRows) . ", harus {$this->expectedKalurahan}");
        }

        // Kalurahan di GeoJSON yang tidak ada di STUNTING_DATA -> warning saja (alias dihitung cocok)
        $kalCompressed = array();
        foreach (array_keys($kalRows) as $key) {
            $kalCompressed[$this->compressedKey($key)] = true;
        }
        foreach (array_keys($displayNames) as $key) {
            if (!isset($kalRows[$key]) && !isset($kalCompressed[$this->compressedKey($key)])) {
                $this->warnings[] = "GeoJSON punya kalurahan $key yang tidak ada di STUNTING_DATA (diabaikan)";
            }
        }

        return array('kapanewon' => $kapRows, 'kalurahan' => $kalRows);
    }

    /**
     * Upsert ke DB. dryRun = tidak menulis sama sekali.
     * @return array('kapanewon' => counts, 'kalurahan' => counts)
     */
    public function upsert(PDO $pdo, $rows, $dryRun = false)
    {
        $result = array('kapanewon' => array('insert' => 0, 'update' => 0, 'skip' => 0),
                        'kalurahan' => array('insert' => 0, 'update' => 0, 'skip' => 0));
        if ($dryRun) {
            $result['kapanewon']['insert'] = count($rows['kapanewon']);
            $result['kalurahan']['insert'] = count($rows['kalurahan']);
            return $result;
        }

        $pdo->beginTransaction();
        try {
            $kapId = $this->upsertKapanewon($pdo, $rows['kapanewon'], $result['kapanewon']);
            $this->upsertKalurahan($pdo, $rows['kalurahan'], $kapId, $result['kalurahan']);
            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        return $result;
    }

    private function upsertKapanewon(PDO $pdo, $kapRows, &$counts)
    {
        // K3/insert-only: tanpa --force-overwrite-ref, baris existing TIDAK menimpa
        // nama display hasil edit admin (nama = nama => no-op).
        $dup = $this->overwriteRef
            ? 'nama = VALUES(nama), kode_bps = VALUES(kode_bps)'
            : 'nama = nama, kode_bps = COALESCE(ref_kapanewon.kode_bps, VALUES(kode_bps))';
        $stmt = $pdo->prepare(
            'INSERT INTO ref_kapanewon (nama, nama_key, kode_bps) VALUES (:nama, :nama_key, :kode_bps)
             ON DUPLICATE KEY UPDATE ' . $dup
        );
        $kapId = array();
        foreach ($kapRows as $row) {
            $stmt->execute(array(
                ':nama' => $row['nama'],
                ':nama_key' => $row['nama_key'],
                ':kode_bps' => isset($row['kode_bps']) ? $row['kode_bps'] : null,
            ));
            $counts[$this->affectedToBucket($stmt->rowCount())]++;
        }
        // FETCH_KEY_PAIR: kolom pertama = key, kolom kedua = value
        $existing = $pdo->query('SELECT nama_key, id FROM ref_kapanewon')->fetchAll(PDO::FETCH_KEY_PAIR);
        foreach ($kapRows as $key => $row) {
            if (isset($existing[$key])) {
                $kapId[$key] = (int)$existing[$key];
            }
        }
        return $kapId;
    }

    private function upsertKalurahan(PDO $pdo, $kalRows, $kapId, &$counts)
    {
        $dup = $this->overwriteRef
            ? 'nama = VALUES(nama), kapanewon_id = VALUES(kapanewon_id), kode_bps = VALUES(kode_bps), kode_bps_kapanewon = VALUES(kode_bps_kapanewon)'
            : 'nama = nama, kapanewon_id = kapanewon_id, kode_bps = COALESCE(ref_kalurahan.kode_bps, VALUES(kode_bps)), kode_bps_kapanewon = COALESCE(ref_kalurahan.kode_bps_kapanewon, VALUES(kode_bps_kapanewon))';
        $stmt = $pdo->prepare(
            'INSERT INTO ref_kalurahan (nama, nama_key, kapanewon_id, kode_bps, kode_bps_kapanewon) VALUES (:nama, :nama_key, :kapanewon_id, :kode_bps, :kode_bps_kapanewon)
             ON DUPLICATE KEY UPDATE ' . $dup
        );
        foreach ($kalRows as $row) {
            $kapKey = $row['kapanewon_id_key'];
            if (!isset($kapId[$kapKey])) {
                throw new RuntimeException("ID kapanewon '{$kapKey}' tidak ditemukan pasca-upsert (data referensi tidak konsisten)");
            }
            $stmt->execute(array(
                ':nama' => $row['nama'],
                ':nama_key' => $row['nama_key'],
                ':kapanewon_id' => $kapId[$kapKey],
                ':kode_bps' => isset($row['kode_bps']) ? $row['kode_bps'] : null,
                ':kode_bps_kapanewon' => isset($row['kode_bps_kapanewon']) ? $row['kode_bps_kapanewon'] : null,
            ));
            $counts[$this->affectedToBucket($stmt->rowCount())]++;
        }
    }
}
