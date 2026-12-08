<?php
/**
 * KapanewonDataset.php (F3)
 * Dataset 'kapanewon': isi tabel stunting_kapanewon_tahun (17 x 3 tahun = 51 baris)
 * dari window.STUNTING_DATA.kapanewon + window.STUNTING_DATA.penimbangan_2025.kapanewon.
 *
 * Konvensi tahun (sumber hanya punya snapshot 2024/2025 + stunting_2023):
 *  - prevalensi/stunting        : per tahun sesuai suffix key
 *  - new_stunting,krs,krs_sasaran,krs_tidak_berisiko : entri tanpa suffix tahun 2025/ber-suffix _2025 -> baris 2025
 *  - penimbangan                : baris 2025; entri blok penimbangan_2025.* lebih utama (PRD 11)
 */

class KapanewonDataset extends StuntingDataset
{
    public $name = 'kapanewon';
    protected $reportTable = 'kapanewon_tahun';
    public $expectedRows = 51; // 17 kapanewon x 3 tahun

    /** Peta field sumber => [kolom, tipe, tahun-fix (null = ambil dari suffix)] */
    private static $fieldMap = array(
        'prevalensi' => array('prevalensi', 'pct', null),
        'stunting' => array('stunting', 'int', null),
        'new_stunting' => array('new_stunting', 'int', null),
        'krs' => array('krs', 'int', null),
        'krs_sasaran' => array('krs_sasaran', 'int', 2025),
        'krs_tidak_berisiko' => array('krs_tidak_berisiko', 'int', 2025),
        'penimbangan' => array('penimbangan', 'pct', 2025),
    );

    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        if (!isset($data['kapanewon']) || !is_array($data['kapanewon'])) {
            throw new RuntimeException('STUNTING_DATA.kapanewon tidak ada');
        }

        $rows = array();
        foreach ($data['kapanewon'] as $nama => $entry) {
            $key = StuntingExtractor::normalizeKey($nama);
            foreach ($entry as $field => $value) {
                if (!preg_match('/^([a-z_]+?)(?:_(\d{4}))?$/', $field, $m)) {
                    $this->warnings[] = "$key: field tak dikenal '$field' diabaikan";
                    continue;
                }
                $base = $m[1];
                if (!isset(self::$fieldMap[$base])) {
                    $this->warnings[] = "$key: field tak dikenal '$field' diabaikan";
                    continue;
                }
                list($column, $type, $fixedYear) = self::$fieldMap[$base];
                $tahun = $fixedYear !== null ? $fixedYear : ($m[2] !== '' ? (int)$m[2] : null);
                if ($tahun === null) {
                    throw new RuntimeException("$key: field '$field' tidak punya tahun dan tidak ada mapping fixedYear");
                }
                if ($type === 'pct') {
                    $value = $this->numericInRange($value, "$key.$field", 0, 100, false);
                } else {
                    $value = $this->intOrNull($value, "$key.$field");
                }
                $rk = $key . '|' . $tahun;
                if (!isset($rows[$rk])) {
                    $rows[$rk] = $this->blankRow($key, $tahun);
                }
                if ($rows[$rk][$column] !== null) {
                    throw new RuntimeException("$key: duplikat nilai kolom '$column' tahun $tahun");
                }
                $rows[$rk][$column] = $value;
            }
            // Inti dashboard: baris 2025 wajib ada stunting + prevalensi
            if (!isset($rows[$key . '|2025']) || $rows[$key . '|2025']['stunting'] === null
                || $rows[$key . '|2025']['prevalensi'] === null) {
                throw new RuntimeException("$key: data inti 2025 (stunting & prevalensi) tidak lengkap");
            }
        }

        // Blok penimbangan_2025 lebih utama; catat bila berbeda dgn entri kapanewon
        $pen = isset($data['penimbangan_2025']['kapanewon']) ? $data['penimbangan_2025']['kapanewon'] : array();
        foreach ($pen as $nama => $value) {
            $key = StuntingExtractor::normalizeKey($nama);
            if (!isset($rows[$key . '|2025'])) {
                $this->warnings[] = "penimbangan_2025.kapanewon.$nama tidak punya baris 2025, dilewati";
                continue;
            }
            $value = $this->numericInRange($value, "penimbangan_2025.kapanewon.$nama", 0, 100, false);
            $old = $rows[$key . '|2025']['penimbangan'];
            if ($old !== null && (float)$old !== (float)$value) {
                $this->warnings[] = "penimbangan $nama 2025 beda ($old vs $value), pakai blok penimbangan_2025";
            }
            $rows[$key . '|2025']['penimbangan'] = $value;
        }
        foreach (array_keys($data['kapanewon']) as $nama) {
            $key = StuntingExtractor::normalizeKey($nama);
            if (!isset($pen[$nama])) {
                $this->warnings[] = "penimbangan_2025.kapanewon tidak memuat $nama";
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

        $kapId = $pdo->query('SELECT nama_key, id FROM ref_kapanewon')->fetchAll(PDO::FETCH_KEY_PAIR);
        if (count($kapId) === 0) {
            throw new RuntimeException('ref_kapanewon kosong - jalankan dataset referensi (F1) lebih dulu');
        }

        $sql = 'INSERT INTO stunting_kapanewon_tahun
                    (kapanewon_id, tahun, prevalensi, stunting, new_stunting,
                     krs_sasaran, krs_tidak_berisiko, krs, penimbangan)
                VALUES
                    (:kapanewon_id, :tahun, :prevalensi, :stunting, :new_stunting,
                     :krs_sasaran, :krs_tidak_berisiko, :krs, :penimbangan)
                ON DUPLICATE KEY UPDATE
                    prevalensi = VALUES(prevalensi),
                    stunting = VALUES(stunting),
                    new_stunting = VALUES(new_stunting),
                    krs_sasaran = VALUES(krs_sasaran),
                    krs_tidak_berisiko = VALUES(krs_tidak_berisiko),
                    krs = VALUES(krs),
                    penimbangan = VALUES(penimbangan)';
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            foreach ($rows as $row) {
                $key = $row['kapanewon_key'];
                if (!isset($kapId[$key])) {
                    throw new RuntimeException("Kapanewon '$key' belum ada di ref_kapanewon - jalankan dataset referensi (F1)");
                }
                $stmt->execute(array(
                    ':kapanewon_id' => $kapId[$key],
                    ':tahun' => $row['tahun'],
                    ':prevalensi' => $row['prevalensi'],
                    ':stunting' => $row['stunting'],
                    ':new_stunting' => $row['new_stunting'],
                    ':krs_sasaran' => $row['krs_sasaran'],
                    ':krs_tidak_berisiko' => $row['krs_tidak_berisiko'],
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
            'kapanewon_key' => $key,
            'tahun' => $tahun,
            'prevalensi' => null,
            'stunting' => null,
            'new_stunting' => null,
            'krs_sasaran' => null,
            'krs_tidak_berisiko' => null,
            'krs' => null,
            'penimbangan' => null,
        );
    }
}
