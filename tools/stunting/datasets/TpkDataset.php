<?php
/**
 * TpkDataset.php (F6)
 * Dataset 'tpk': isi tabel stunting_tpk (17 kapanewon x tahun) dari
 * blob window.STUNTING_DATA.tpk_<tahun> (saat ini hanya tpk_2026).
 *
 * A1: blob memuat kunci ganda beda kapital ("Moyudan" + "MOYUDAN") dengan
 * nilai identik -> dedupe case-insensitive; nilai beda antar duplikat = fatal.
 * Presisi sumber <= 1 angka desimal (terverifikasi F6) -> DECIMAL(5,1).
 */

class TpkDataset extends StuntingDataset
{
    public $name = 'tpk';
    protected $reportTable = 'tpk';
    public $expectedRowsPerYear = 17;

    /** @var string[] kolom persentase TPK */
    private static $cols = array('catin', 'bumil', 'bufas', 'baduta', 'balita');

    /** @var string[] kolom sasaran & pendampingan TPK */
    private static $extraCols = array(
        'catin_sasaran', 'catin_pendampingan',
        'bumil_sasaran', 'bumil_pendampingan',
        'bufas_sasaran', 'bufas_pendampingan',
        'baduta_sasaran', 'baduta_pendampingan',
        'balita_sasaran', 'balita_pendampingan'
    );

    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        $rows = array();
        foreach ($data as $blobKey => $entries) {
            if (!preg_match('/^tpk_(\d{4})$/', $blobKey, $m)) {
                continue;
            }
            $tahun = (int)$m[1];
            if (!is_array($entries)) {
                throw new RuntimeException("$blobKey bukan objek");
            }
            $groups = array();
            foreach ($entries as $nama => $entry) {
                $key = StuntingExtractor::normalizeKey($nama);
                if ($key === '') {
                    throw new RuntimeException("$blobKey: nama kapanewon tidak valid: '$nama'");
                }
                if (!is_array($entry)) {
                    throw new RuntimeException("$blobKey.$nama: entri bukan objek");
                }
                $sig = array();
                foreach (self::$cols as $c) {
                    if (!array_key_exists($c, $entry)) {
                        throw new RuntimeException("$blobKey.$nama: kolom '$c' tidak ada");
                    }
                    $sig[$c] = $this->numericInRange($entry[$c], "$blobKey.$nama.$c", 0, 100, false);
                }
                foreach (self::$extraCols as $ec) {
                    if (array_key_exists($ec, $entry) && $entry[$ec] !== null) {
                        $sig[$ec] = (int)$entry[$ec];
                    } else {
                        $sig[$ec] = 0;
                    }
                }
                foreach ($entry as $field => $v) {
                    if (!in_array($field, self::$cols, true) && !in_array($field, self::$extraCols, true)) {
                        $this->warnings[] = "$blobKey.$nama: field tak dikenal '$field' diabaikan";
                    }
                }
                if (!isset($groups[$key])) {
                    $groups[$key] = array('values' => $sig, 'names' => array($nama));
                } else {
                    $groups[$key]['names'][] = $nama;
                    if ($groups[$key]['values'] !== $sig) {
                        throw new RuntimeException(
                            "A1: duplikat kasus pada $blobKey ('{$groups[$key]['names'][0]}' vs '$nama')"
                            . " punya NILAI BEDA - import dihentikan"
                        );
                    }
                }
            }
            foreach ($groups as $key => $g) {
                if (count($g['names']) !== 2) {
                    $this->warnings[] = "$blobKey: '$key' muncul " . count($g['names']) . "x (sumber lama: 2 varian kapital)";
                }
                $row = array(
                    'kapanewon_key' => $key,
                    'tahun' => $tahun,
                );
                foreach (self::$cols as $c) {
                    $row[$c] = $g['values'][$c];
                }
                foreach (self::$extraCols as $ec) {
                    $row[$ec] = isset($g['values'][$ec]) ? $g['values'][$ec] : 0;
                }
                $rk = $key . '|' . $tahun;
                if (isset($rows[$rk])) {
                    throw new RuntimeException("Duplikat baris tpk: $rk");
                }
                $rows[$rk] = $row;
            }
            $n = count($groups);
            if ($n !== $this->expectedRowsPerYear) {
                $this->warnings[] = "$blobKey menghasilkan $n kapanewon (kontrak sumber {$this->expectedRowsPerYear})";
            }
        }
        if (count($rows) === 0) {
            throw new RuntimeException('Tidak ada blob tpk_<tahun> di sumber');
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

        $kapId = $pdo->query('SELECT nama_key, id FROM ref_kapanewon')->fetchAll(PDO::FETCH_KEY_PAIR);
        if (count($kapId) === 0) {
            throw new RuntimeException('ref_kapanewon kosong - jalankan dataset referensi (F1) lebih dulu');
        }

        $sql = 'INSERT INTO stunting_tpk
                    (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan,
                     bumil, bumil_sasaran, bumil_pendampingan,
                     bufas, bufas_sasaran, bufas_pendampingan,
                     baduta, baduta_sasaran, baduta_pendampingan,
                     balita, balita_sasaran, balita_pendampingan)
                VALUES
                    (:kapanewon_id, :tahun, :catin, :catin_sasaran, :catin_pendampingan,
                     :bumil, :bumil_sasaran, :bumil_pendampingan,
                     :bufas, :bufas_sasaran, :bufas_pendampingan,
                     :baduta, :baduta_sasaran, :baduta_pendampingan,
                     :balita, :balita_sasaran, :balita_pendampingan)
                ON DUPLICATE KEY UPDATE
                    catin = VALUES(catin),
                    catin_sasaran = VALUES(catin_sasaran),
                    catin_pendampingan = VALUES(catin_pendampingan),
                    bumil = VALUES(bumil),
                    bumil_sasaran = VALUES(bumil_sasaran),
                    bumil_pendampingan = VALUES(bumil_pendampingan),
                    bufas = VALUES(bufas),
                    bufas_sasaran = VALUES(bufas_sasaran),
                    bufas_pendampingan = VALUES(bufas_pendampingan),
                    baduta = VALUES(baduta),
                    baduta_sasaran = VALUES(baduta_sasaran),
                    baduta_pendampingan = VALUES(baduta_pendampingan),
                    balita = VALUES(balita),
                    balita_sasaran = VALUES(balita_sasaran),
                    balita_pendampingan = VALUES(balita_pendampingan)';
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            foreach ($rows as $row) {
                $key = $row['kapanewon_key'];
                if (!isset($kapId[$key])) {
                    throw new RuntimeException("Kapanewon '$key' belum ada di ref_kapanewon - jalankan dataset referensi (F1)");
                }
                $params = array(
                    ':kapanewon_id' => $kapId[$key],
                    ':tahun' => $row['tahun'],
                );
                foreach (self::$cols as $c) {
                    $params[':' . $c] = $row[$c];
                }
                foreach (self::$extraCols as $ec) {
                    $params[':' . $ec] = isset($row[$ec]) ? $row[$ec] : 0;
                }
                $stmt->execute($params);
                $counts[$this->reportTable][$this->affectedToBucket($stmt->rowCount())]++;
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
}
