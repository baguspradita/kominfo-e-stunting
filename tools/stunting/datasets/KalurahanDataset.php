<?php
/**
 * KalurahanDataset.php (F4)
 * Dataset 'kalurahan': isi tabel stunting_kalurahan_tahun (86 x 2 tahun = 172 baris)
 * dari window.STUNTING_DATA.kalurahan + window.STUNTING_DATA.penimbangan_2025.kalurahan.
 *
 * Catatan:
 *  - 2023 tidak ada di level kalurahan pada sumber (A4) -> hanya baris 2024 & 2025.
 *  - field stunting_2025_l/_p memakai tahun di TENGAH nama, jadi pakai peta eksak.
 *  - Invarian sumber (terverifikasi F4): stunting_l + stunting_p == stunting untuk 2025.
 */

class KalurahanDataset extends StuntingDataset
{
    public $name = 'kalurahan';
    protected $reportTable = 'kalurahan_tahun';
    public $expectedRows = 172; // 86 kalurahan x 2 tahun

    /** field sumber => [kolom, tahun, tipe] */
    private static $fieldMap = array(
        'prevalensi_2024' => array('prevalensi', 2024, 'pct'),
        'prevalensi_2025' => array('prevalensi', 2025, 'pct'),
        'stunting_2024' => array('stunting', 2024, 'int'),
        'stunting_2025' => array('stunting', 2025, 'int'),
        'stunting_2025_l' => array('stunting_l', 2025, 'int'),
        'stunting_2025_p' => array('stunting_p', 2025, 'int'),
        'new_stunting_2025' => array('new_stunting', 2025, 'int'),
        'krs_2025' => array('krs', 2025, 'int'),
        'penimbangan_2025' => array('penimbangan', 2025, 'pct'),
    );

    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        if (!isset($data['kalurahan']) || !is_array($data['kalurahan'])) {
            throw new RuntimeException('STUNTING_DATA.kalurahan tidak ada');
        }

        $rows = array();
        foreach ($data['kalurahan'] as $keyUpper => $entry) {
            $key = StuntingExtractor::normalizeKey($keyUpper);
            if ($key === '') {
                throw new RuntimeException("Kunci kalurahan tidak valid: '$keyUpper'");
            }
            if (!is_array($entry)) {
                throw new RuntimeException("$key: entri bukan objek");
            }
            foreach (self::$fieldMap as $field => $spec) {
                if (!array_key_exists($field, $entry)) {
                    throw new RuntimeException("$key: field wajib '$field' tidak ada");
                }
                list($column, $tahun, $type) = $spec;
                $value = $entry[$field];
                if ($type === 'pct') {
                    $value = $this->numericInRange($value, "$key.$field", 0, 100, false);
                } else {
                    $value = $this->intOrNull($value, "$key.$field");
                }
                $rk = $key . '|' . $tahun;
                if (!isset($rows[$rk])) {
                    $rows[$rk] = $this->blankRow($key, $tahun);
                }
                $rows[$rk][$column] = $value;
            }
            // field tak dikenal -> warning (kecuali kapanewon utk cek silang)
            foreach (array_keys($entry) as $field) {
                if (!isset(self::$fieldMap[$field]) && $field !== 'kapanewon') {
                    $this->warnings[] = "$key: field tak dikenal '$field' diabaikan";
                }
            }
            $rows[$key . '|2025']['kapanewon_key'] = StuntingExtractor::normalizeKey(
                isset($entry['kapanewon']) ? $entry['kapanewon'] : ''
            );

            // Invarian L+P == total (2025)
            $r25 = $rows[$key . '|2025'];
            if ($r25['stunting'] !== null && $r25['stunting_l'] !== null && $r25['stunting_p'] !== null
                && ($r25['stunting_l'] + $r25['stunting_p']) !== $r25['stunting']) {
                throw new RuntimeException(
                    "$key: invarian L+P != total 2025 ({$r25['stunting_l']}+{$r25['stunting_p']} != {$r25['stunting']})"
                );
            }
        }

        // Blok penimbangan_2025 lebih utama (PRD 11); catat bila beda.
        // Alias A9: ejaan blok bisa beda huruf ganda (KEPUHARJO vs KEPUHHARJO).
        $pen = isset($data['penimbangan_2025']['kalurahan']) ? $data['penimbangan_2025']['kalurahan'] : array();
        $byCompressed = array();
        foreach ($pen as $keyUpper => $value) {
            $cc = $this->compressedKey($keyUpper);
            if (!isset($byCompressed[$cc])) {
                $byCompressed[$cc] = array($keyUpper, $value);
            }
        }
        foreach ($pen as $keyUpper => $value) {
            $key = StuntingExtractor::normalizeKey($keyUpper);
            $target = $key;
            if (!isset($rows[$key . '|2025'])) {
                $target = null;
                foreach (array_keys($rows) as $rk) {
                    if (substr($rk, -5) === '|2025'
                        && $this->compressedKey(substr($rk, 0, -5)) === $this->compressedKey($key)) {
                        $target = substr($rk, 0, -5);
                        break;
                    }
                }
                if ($target === null) {
                    $this->warnings[] = "penimbangan_2025.kalurahan.$keyUpper tidak punya baris 2025 (juga bukan alias), dilewati";
                    continue;
                }
            }
            $value = $this->numericInRange($value, "penimbangan_2025.kalurahan.$keyUpper", 0, 100, false);
            $old = $rows[$target . '|2025']['penimbangan'];
            if ($old !== null && (float)$old !== (float)$value) {
                $this->warnings[] = "penimbangan $target 2025 beda ($old vs $value), pakai blok penimbangan_2025";
            }
            $rows[$target . '|2025']['penimbangan'] = $value;
        }
        foreach (array_keys($rows) as $rk) {
            if (substr($rk, -5) !== '|2025') {
                continue;
            }
            $key = substr($rk, 0, -5);
            if (!array_key_exists($key, $pen) && !isset($byCompressed[$this->compressedKey($key)])) {
                $this->warnings[] = "penimbangan_2025.kalurahan tidak memuat $key";
            }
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

        $kal = $pdo->query(
            'SELECT k.nama_key, k.id, p.nama_key AS kap_key
             FROM ref_kalurahan k JOIN ref_kapanewon p ON k.kapanewon_id = p.id'
        )->fetchAll(PDO::FETCH_ASSOC);
        if (count($kal) === 0) {
            throw new RuntimeException('ref_kalurahan kosong - jalankan dataset referensi (F1) lebih dulu');
        }
        $kalId = array();
        foreach ($kal as $r) {
            $kalId[$r['nama_key']] = array('id' => (int)$r['id'], 'kap_key' => $r['kap_key']);
        }

        $sql = 'INSERT INTO stunting_kalurahan_tahun
                    (kalurahan_id, tahun, stunting, stunting_l, stunting_p,
                     prevalensi, new_stunting, krs, penimbangan)
                VALUES
                    (:kalurahan_id, :tahun, :stunting, :stunting_l, :stunting_p,
                     :prevalensi, :new_stunting, :krs, :penimbangan)
                ON DUPLICATE KEY UPDATE
                    stunting = VALUES(stunting),
                    stunting_l = VALUES(stunting_l),
                    stunting_p = VALUES(stunting_p),
                    prevalensi = VALUES(prevalensi),
                    new_stunting = VALUES(new_stunting),
                    krs = VALUES(krs),
                    penimbangan = VALUES(penimbangan)';
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            foreach ($rows as $row) {
                $key = $row['kalurahan_key'];
                if (!isset($kalId[$key])) {
                    throw new RuntimeException("Kalurahan '$key' belum ada di ref_kalurahan - jalankan dataset referensi (F1)");
                }
                if (isset($row['kapanewon_key']) && $row['kapanewon_key'] !== ''
                    && $row['kapanewon_key'] !== $kalId[$key]['kap_key']) {
                    $this->warnings[] = "$key: kapanewon di STUNTING_DATA ({$row['kapanewon_key']}) "
                        . "beda dgn ref_kalurahan ({$kalId[$key]['kap_key']}) - ref jadi acuan";
                }
                $stmt->execute(array(
                    ':kalurahan_id' => $kalId[$key]['id'],
                    ':tahun' => $row['tahun'],
                    ':stunting' => $row['stunting'],
                    ':stunting_l' => $row['stunting_l'],
                    ':stunting_p' => $row['stunting_p'],
                    ':prevalensi' => $row['prevalensi'],
                    ':new_stunting' => $row['new_stunting'],
                    ':krs' => $row['krs'],
                    ':penimbangan' => $row['penimbangan'],
                ));
                $counts[$this->reportTable][$this->affectedToBucket($stmt->rowCount())]++;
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

    private function blankRow($key, $tahun)
    {
        return array(
            'kalurahan_key' => $key,
            'tahun' => $tahun,
            'stunting' => null,
            'stunting_l' => null,
            'stunting_p' => null,
            'prevalensi' => null,
            'new_stunting' => null,
            'krs' => null,
            'penimbangan' => null,
            'kapanewon_key' => '',
        );
    }
}
