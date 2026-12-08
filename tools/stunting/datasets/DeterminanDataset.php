<?php
/**
 * DeterminanDataset.php (F5)
 * Dataset 'determinan': isi tabel stunting_determinan (86 x 2 tahun = 172 baris)
 * dari window.STUNTING_DATA.determinan.{2024,2025}.
 *
 * Catatan:
 *  - A8: jumlah entri per tahun wajib = jumlah kalurahan; mismatch fatal.
 *  - A9: kunci determinan boleh beda ejaan huruf-ganda (KEPUHARJO vs KEPUHHARJO)
 *        -> dipetakan via alias compressedKey ke kunci kanon blok kalurahan.
 *  - A3: `kecamatan` sumber bisa berisi varian puskesmas ("NGEMPLAK II");
 *        `kapanewon_id` selalu dari ref_kalurahan (kanon F1); hasil parse
 *        kecamatan hanya utk cek silang + `kecamatan_raw` disimpan mentah.
 *  - Sumber menduplikasi snapshot yang sama utk 2024 & 2025 (terverifikasi
 *        identik saat F5) -> dipertahankan apa adanya + warning.
 */

class DeterminanDataset extends StuntingDataset
{
    public $name = 'determinan';
    protected $reportTable = 'determinan';
    public $expectedRows = 172; // 86 kalurahan x 2 tahun (2024, 2025)

    /** kolom integer faktual determinan */
    private static $intCols = array(
        'stunting', 'rokok_ada', 'jkn_tidak', 'jamban_tidak', 'air_tidak',
        'cacing_ya', 'imunisasi_tidak', 'kek_ya', 'penyakit_ada', 'ktd_ya',
        'bblr_ya', 'prematur_ya', 'asupan_inadekuat',
    );

    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        if (!isset($data['determinan']) || !is_array($data['determinan'])) {
            throw new RuntimeException('STUNTING_DATA.determinan tidak ada');
        }
        if (!isset($data['kalurahan']) || !is_array($data['kalurahan'])) {
            throw new RuntimeException('STUNTING_DATA.kalurahan tidak ada (butuh utk kunci kanon A9)');
        }
        foreach (array(2024, 2025) as $yr) {
            if (!isset($data['determinan'][$yr])) {
                throw new RuntimeException("determinan.$yr tidak ada di sumber");
            }
        }

        // Kunci kanon = blok kalurahan (sama dgn ref_kalurahan hasil F1)
        $canonKeys = array();
        $canonByCompressed = array();
        foreach (array_keys($data['kalurahan']) as $k) {
            $key = StuntingExtractor::normalizeKey($k);
            $canonKeys[$key] = true;
            $cc = $this->compressedKey($key);
            if (!isset($canonByCompressed[$cc])) {
                $canonByCompressed[$cc] = $key;
            }
        }

        $rows = array();
        $perYearCount = array();
        foreach ($data['determinan'] as $yearRaw => $entries) {
            if (!$this->isIntegerish($yearRaw)) {
                throw new RuntimeException("determinan: key tahun tidak valid: '$yearRaw'");
            }
            $tahun = (int)$yearRaw;
            if (!is_array($entries)) {
                throw new RuntimeException("determinan.$tahun bukan objek");
            }
            $perYearCount[$tahun] = count($entries);
            foreach ($entries as $keyUpper => $entry) {
                if (!is_array($entry)) {
                    throw new RuntimeException("determinan.$tahun.$keyUpper: entri bukan objek");
                }
                $key = StuntingExtractor::normalizeKey($keyUpper);
                if (!isset($canonKeys[$key])) {
                    $cc = $this->compressedKey($key);
                    if (isset($canonByCompressed[$cc])) {
                        $this->warnings[] = "determinan.$tahun.$keyUpper dipetakan ke kunci kanon '{$canonByCompressed[$cc]}' via alias ejaan (A9)";
                        $key = $canonByCompressed[$cc];
                    } else {
                        throw new RuntimeException(
                            "determinan.$tahun: kunci '$keyUpper' tidak dikenal di blok kalurahan (A8)"
                        );
                    }
                }
                $row = $this->blankRow($key, $tahun);
                foreach ($entry as $field => $value) {
                    if ($field === 'kecamatan') {
                        $row['kecamatan_raw'] = $value === null ? null : trim((string)$value);
                        continue;
                    }
                    if ($field === 'puskesmas') {
                        $puskesmas = $value === null ? null : trim((string)$value);
                        if ($puskesmas !== null && strlen($puskesmas) > 8) {
                            throw new RuntimeException("determinan.$tahun.$keyUpper: puskesmas terlalu panjang ('$puskesmas')");
                        }
                        $row['puskesmas'] = $puskesmas;
                        continue;
                    }
                    if (!in_array($field, self::$intCols, true)) {
                        $this->warnings[] = "determinan.$tahun.$keyUpper: field tak dikenal '$field' diabaikan";
                        continue;
                    }
                    $row[$field] = $this->intOrNull($value, "determinan.$tahun.$keyUpper.$field");
                }
                $rk = $key . '|' . $tahun;
                if (isset($rows[$rk])) {
                    throw new RuntimeException("Duplikat entri determinan: $key $tahun");
                }
                $rows[$rk] = $row;
            }
        }

        // A8: per tahun harus genap sebanding jumlah kalurahan
        $nKal = count($canonKeys);
        foreach ($perYearCount as $tahun => $n) {
            if ($n !== $nKal) {
                throw new RuntimeException("determinan.$tahun berisi $n entri, blok kalurahan $nKal (A8)");
            }
        }

        // Catatan kualitas: snapshot 2024 vs 2025 identik di sumber
        $y24 = array();
        $y25 = array();
        foreach ($rows as $rk => $r) {
            if ($r['tahun'] === 2024) {
                $y24[$r['kalurahan_key']] = $r;
            } elseif ($r['tahun'] === 2025) {
                $y25[$r['kalurahan_key']] = $r;
            }
        }
        $identik = count($y24) === count($y25) && count($y24) > 0;
        $sig = function ($r) {
            $s = array($r['kecamatan_raw'], $r['puskesmas']);
            foreach (self::$intCols as $c) {
                $s[] = $r[$c];
            }
            return implode('|', $s);
        };
        foreach ($y24 as $k => $r) {
            if (!isset($y25[$k]) || $sig($r) !== $sig($y25[$k])) {
                $identik = false;
                break;
            }
        }
        if ($identik) {
            $this->warnings[] = 'determinan 2024 dan 2025 IDENTIK di sumber (snapshot diduplikasi) - dipertahankan apa adanya';
        }

        ksort($rows);
        return $rows;
    }

    public function upsert(PDO $pdo, $rows, $dryRun = false)
    {
        $counts = array($this->reportTable => $this->emptyCounts());
        if ($dryRun) {
            $counts[$this->reportTable]['insert'] = count($rows);
            return $counts;
        }

        $kalRows = $pdo->query(
            'SELECT k.nama_key, k.id, p.nama_key AS kap_key, p.id AS kap_id
             FROM ref_kalurahan k JOIN ref_kapanewon p ON k.kapanewon_id = p.id'
        )->fetchAll(PDO::FETCH_ASSOC);
        if (count($kalRows) === 0) {
            throw new RuntimeException('ref_kalurahan kosong - jalankan dataset referensi (F1) lebih dulu');
        }
        $kalId = array();
        foreach ($kalRows as $r) {
            $kalId[$r['nama_key']] = array(
                'id' => (int)$r['id'],
                'kap_key' => $r['kap_key'],
                'kap_id' => (int)$r['kap_id'],
            );
        }
        $kapKeys = array();
        foreach ($pdo->query('SELECT nama_key FROM ref_kapanewon')->fetchAll(PDO::FETCH_COLUMN) as $k) {
            $kapKeys[strtoupper($k)] = true;
        }

        $sql = 'INSERT INTO stunting_determinan
                    (kalurahan_id, tahun, kapanewon_id, kecamatan_raw, puskesmas,
                     stunting, rokok_ada, jkn_tidak, jamban_tidak, air_tidak,
                     cacing_ya, imunisasi_tidak, kek_ya, penyakit_ada, ktd_ya,
                     bblr_ya, prematur_ya, asupan_inadekuat)
                VALUES
                    (:kalurahan_id, :tahun, :kapanewon_id, :kecamatan_raw, :puskesmas,
                     :stunting, :rokok_ada, :jkn_tidak, :jamban_tidak, :air_tidak,
                     :cacing_ya, :imunisasi_tidak, :kek_ya, :penyakit_ada, :ktd_ya,
                     :bblr_ya, :prematur_ya, :asupan_inadekuat)
                ON DUPLICATE KEY UPDATE
                    kapanewon_id = VALUES(kapanewon_id),
                    kecamatan_raw = VALUES(kecamatan_raw),
                    puskesmas = VALUES(puskesmas),
                    stunting = VALUES(stunting),
                    rokok_ada = VALUES(rokok_ada),
                    jkn_tidak = VALUES(jkn_tidak),
                    jamban_tidak = VALUES(jamban_tidak),
                    air_tidak = VALUES(air_tidak),
                    cacing_ya = VALUES(cacing_ya),
                    imunisasi_tidak = VALUES(imunisasi_tidak),
                    kek_ya = VALUES(kek_ya),
                    penyakit_ada = VALUES(penyakit_ada),
                    ktd_ya = VALUES(ktd_ya),
                    bblr_ya = VALUES(bblr_ya),
                    prematur_ya = VALUES(prematur_ya),
                    asupan_inadekuat = VALUES(asupan_inadekuat)';

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            $cekBeda = 0;
            $cekGagal = 0;
            foreach ($rows as $row) {
                $key = $row['kalurahan_key'];
                if (!isset($kalId[$key])) {
                    throw new RuntimeException("Kalurahan '$key' belum ada di ref_kalurahan - jalankan dataset referensi (F1)");
                }
                $stmt->execute(array(
                    ':kalurahan_id' => $kalId[$key]['id'],
                    ':tahun' => $row['tahun'],
                    ':kapanewon_id' => $kalId[$key]['kap_id'],
                    ':kecamatan_raw' => $row['kecamatan_raw'],
                    ':puskesmas' => $row['puskesmas'],
                    ':stunting' => $row['stunting'],
                    ':rokok_ada' => $row['rokok_ada'],
                    ':jkn_tidak' => $row['jkn_tidak'],
                    ':jamban_tidak' => $row['jamban_tidak'],
                    ':air_tidak' => $row['air_tidak'],
                    ':cacing_ya' => $row['cacing_ya'],
                    ':imunisasi_tidak' => $row['imunisasi_tidak'],
                    ':kek_ya' => $row['kek_ya'],
                    ':penyakit_ada' => $row['penyakit_ada'],
                    ':ktd_ya' => $row['ktd_ya'],
                    ':bblr_ya' => $row['bblr_ya'],
                    ':prematur_ya' => $row['prematur_ya'],
                    ':asupan_inadekuat' => $row['asupan_inadekuat'],
                ));
                $counts[$this->reportTable][$this->affectedToBucket($stmt->rowCount())]++;

                // Cek silang A3 (sekali per baris; warning agregat di akhir)
                $base = $this->baseKapanewonKey($row['kecamatan_raw']);
                if ($base === '') {
                    if ($row['kecamatan_raw'] !== null && $row['kecamatan_raw'] !== '') {
                        $cekGagal++;
                    }
                } elseif (!isset($kapKeys[$base])) {
                    $cekGagal++;
                } elseif ($base !== $kalId[$key]['kap_key']) {
                    $cekBeda++;
                }
            }
            if ($cekGagal > 0) {
                $this->warnings[] = "A3: $cekGagal baris punya kecamatan_raw yang tidak terselesaikan ke kapanewon (disimpan mentah, FK tetap dari ref)";
            }
            if ($cekBeda > 0) {
                $this->warnings[] = "A3: $cekBeda baris kecamatan_raw (base) beda dgn kapanewon ref_kalurahan - ref menang sebagai FK";
            }
            $total = array_sum($counts[$this->reportTable]);
            if ($total !== $this->expectedRows) {
                $this->warnings[] = "Jumlah baris diproses $total (kontrak sumber saat ini {$this->expectedRows})";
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

    /** "NGEMPLAK II" -> "NGEMPLAK" ; "" jika tak dikenali */
    private function baseKapanewonKey($raw)
    {
        if ($raw === null) {
            return '';
        }
        $s = strtoupper(trim((string)$raw));
        $s = preg_replace('/\s+(?:I|II|III|IV|V|VI|VII|VIII|IX|X)$/u', '', $s);
        return StuntingExtractor::normalizeKey($s);
    }

    private function blankRow($key, $tahun)
    {
        $row = array(
            'kalurahan_key' => $key,
            'tahun' => $tahun,
            'kecamatan_raw' => null,
            'puskesmas' => null,
        );
        foreach (self::$intCols as $c) {
            $row[$c] = null;
        }
        return $row;
    }
}
