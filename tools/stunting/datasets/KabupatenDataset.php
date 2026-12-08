<?php
/**
 * KabupatenDataset.php (F2)
 * Dataset 'kabupaten': isi tabel stunting_kabupaten per tahun
 * dari window.STUNTING_DATA.kabupaten (prevalensi_3_tahun + total_*_<tahun>).
 */

class KabupatenDataset extends StuntingDataset
{
    public $name = 'kabupaten';
    protected $reportTable = 'kabupaten';

    /**
     * @return array<int, array> baris siap-upsert, diindeks tahun
     */
    public function build($data, $geoKap, $geoKal)
    {
        $this->warnings = array();

        if (!isset($data['kabupaten']) || !is_array($data['kabupaten'])) {
            throw new RuntimeException('STUNTING_DATA.kabupaten tidak ada');
        }
        $kab = $data['kabupaten'];

        $nama = isset($kab['nama']) ? trim((string)$kab['nama']) : '';
        if ($nama === '') {
            throw new RuntimeException('STUNTING_DATA.kabupaten.nama kosong');
        }

        $rows = array();

        // --- prevalensi per tahun --------------------------------------------
        if (!isset($kab['prevalensi_3_tahun']) || !is_array($kab['prevalensi_3_tahun']) || count($kab['prevalensi_3_tahun']) === 0) {
            throw new RuntimeException('STUNTING_DATA.kabupaten.prevalensi_3_tahun tidak ada/kosong');
        }
        foreach ($kab['prevalensi_3_tahun'] as $item) {
            $tahun = $this->validYear(isset($item['tahun']) ? $item['tahun'] : null, 'prevalensi_3_tahun.tahun');
            if (isset($rows[$tahun])) {
                throw new RuntimeException("Duplikat tahun prevalensi: $tahun");
            }
            $rows[$tahun] = $this->blankRow($nama, $tahun);
            $rows[$tahun]['prevalensi'] = $this->numericInRange(
                isset($item['prevalensi']) ? $item['prevalensi'] : null,
                "prevalensi_$tahun", 0, 100, false
            );
        }

        // --- total_* : mayoritas memakai suffix tahun -------------------------
        $maxYear = max(array_keys($rows));
        $minYear = min(array_keys($rows));
        $columnMap = array(
            'total_stunting' => 'total_stunting',
            'total_new_stunting' => 'total_new_stunting',
            'total_krs' => 'total_krs',
            'total_krs_sasaran' => 'total_krs_sasaran',
        );
        foreach ($kab as $key => $value) {
            if (!preg_match('/^(total_stunting|total_new_stunting|total_krs|total_krs_sasaran)(?:_(\d{4}))?$/', $key, $m)) {
                continue; // kolom lain (mis. nama) sudah diproses
            }
            $column = $columnMap[$m[1]];
            $tahun = isset($m[2]) ? (int)$m[2] : $maxYear; // tanpa suffix -> tahun terbesar (A6)
            if ($tahun < $minYear || $tahun > $maxYear) {
                $this->warnings[] = "Total '$key' (tahun $tahun) di luar rentang tahun prevalensi $minYear-$maxYear, dilewati";
                continue;
            }
            if (!isset($rows[$tahun])) {
                $rows[$tahun] = $this->blankRow($nama, $tahun);
            }
            if ($rows[$tahun][$column] !== null) {
                throw new RuntimeException("Duplikat nilai $column untuk tahun $tahun");
            }
            $rows[$tahun][$column] = $this->intOrNull($value, "kabupaten.$key");
        }
        ksort($rows);

        // Konten saat ini: 2023-2025; tahun baru valid selama datanya masuk akal
        if (count($rows) < 3) {
            $this->warnings[] = 'Hanya ' . count($rows) . ' tahun data kabupaten (sumber lama punya 3)';
        }

        return $rows;
    }

    public function upsert(PDO $pdo, $rows, $dryRun = false)
    {
        $counts = array($this->reportTable => $this->emptyCounts());
        if ($dryRun) {
            $counts[$this->reportTable]['insert'] = count($rows);
            return $counts;
        }

        $sql = 'INSERT INTO stunting_kabupaten
                    (tahun, nama, prevalensi, total_stunting, total_new_stunting, total_krs, total_krs_sasaran)
                VALUES (:tahun, :nama, :prevalensi, :total_stunting, :total_new_stunting, :total_krs, :total_krs_sasaran)
                ON DUPLICATE KEY UPDATE
                    nama = VALUES(nama),
                    prevalensi = VALUES(prevalensi),
                    total_stunting = VALUES(total_stunting),
                    total_new_stunting = VALUES(total_new_stunting),
                    total_krs = VALUES(total_krs),
                    total_krs_sasaran = VALUES(total_krs_sasaran)';
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare($sql);
            foreach ($rows as $row) {
                $stmt->execute(array(
                    ':tahun' => $row['tahun'],
                    ':nama' => $row['nama'],
                    ':prevalensi' => $row['prevalensi'],
                    ':total_stunting' => $row['total_stunting'],
                    ':total_new_stunting' => $row['total_new_stunting'],
                    ':total_krs' => $row['total_krs'],
                    ':total_krs_sasaran' => $row['total_krs_sasaran'],
                ));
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

    private function blankRow($nama, $tahun)
    {
        return array(
            'tahun' => $tahun,
            'nama' => $nama,
            'prevalensi' => null,
            'total_stunting' => null,
            'total_new_stunting' => null,
            'total_krs' => null,
            'total_krs_sasaran' => null,
        );
    }
}
