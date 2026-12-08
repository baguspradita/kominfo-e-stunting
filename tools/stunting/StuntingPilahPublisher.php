<?php
/**
 * StuntingPilahPublisher.php
 * Publisher satu arah: data_pilah* (matriks modular, hasil kerja modul
 * lama SIMDAGENAK) -> tabel stunting_* yang dibaca StuntingViewData /
 * dashboard stunting (admin & publik).
 *
 * Dataset berprefiks 'ST' dan hanya (dataset, tahun) yang sudah
 * DIVERIFIKASI (data_pilah_verifikasi.is_verified=1) yang dipublikasikan.
 * Sejak split (2026_09_26_09) tabel kapanewon/kalurahan dibangun dari
 * GRUP dataset per metrik (ST921-ST925 / ST931-ST935) yang di-merge
 * per (wilayah, tahun); mem-publish satu anggota mem-publish seluruh
 * grup agar kolom tidak saling menimpa sebagian.
 *
 * Pemetaan wilayah: kode_baris '<dataset>.<id>'; id dipakai jika ada di
 * ref_kapanewon/ref_kalurahan, jika tidak nama_baris di-match ke ref.
 *
 * Dipakai oleh:
 *  - tools/publish-stunting.php (CLI)
 *  - modul admin StuntingPublikasi (tombol Publish ke Dashboard)
 */

require_once dirname(dirname(__DIR__)) . '/lib/server/class.database.php';

class StuntingPilahPublisher
{
    /** dataset -> target build */
    const T_KAB = 'stunting_kabupaten';
    const T_KAP = 'stunting_kapanewon_tahun';
    const T_KAL = 'stunting_kalurahan_tahun';
    const T_DET = 'stunting_determinan';
    const T_TPK = 'stunting_tpk';

    /**
     * Grup tabel target. Tiap grup punya anggota dataset; tiap anggota memetakan
     * suffix kode_kolom -> kolom tabel tujuan. Kolom 'numeric' dibulatkan 2 desimal.
     */
    private static $groups = array(
        self::T_KAB => array(
            'fk' => null, 'ref' => null,
            'numeric' => array('prevalensi'),
            'members' => array(
                'ST91' => array('prevalensi' => 'prevalensi', 'total_stunting' => 'total_stunting',
                    'total_new_stunting' => 'total_new_stunting', 'total_krs' => 'total_krs',
                    'total_krs_sasaran' => 'total_krs_sasaran'),
            ),
        ),
        self::T_KAP => array(
            'fk' => 'kapanewon_id', 'ref' => 'ref_kapanewon',
            'numeric' => array('prevalensi', 'penimbangan'),
            'members' => array(
                'ST921' => array('stunting' => 'stunting'),
                'ST922' => array('prevalensi' => 'prevalensi'),
                'ST923' => array('new_stunting' => 'new_stunting'),
                'ST924' => array('krs' => 'krs', 'krs_sasaran' => 'krs_sasaran', 'krs_tidak_berisiko' => 'krs_tidak_berisiko'),
                'ST925' => array('penimbangan' => 'penimbangan'),
            ),
        ),
        self::T_KAL => array(
            'fk' => 'kalurahan_id', 'ref' => 'ref_kalurahan',
            'numeric' => array('prevalensi', 'penimbangan'),
            'members' => array(
                'ST931' => array('stunting' => 'stunting', 'stunting_l' => 'stunting_l', 'stunting_p' => 'stunting_p'),
                'ST932' => array('prevalensi' => 'prevalensi'),
                'ST933' => array('new_stunting' => 'new_stunting'),
                'ST934' => array('krs' => 'krs'),
                'ST935' => array('penimbangan' => 'penimbangan'),
            ),
        ),
        self::T_DET => array(
            'fk' => 'kalurahan_id', 'ref' => 'ref_kalurahan',
            'numeric' => array(),
            'members' => array(
                'ST94' => array('stunting' => 'stunting', 'rokok_ada' => 'rokok_ada', 'jkn_tidak' => 'jkn_tidak',
                    'jamban_tidak' => 'jamban_tidak', 'air_tidak' => 'air_tidak', 'cacing_ya' => 'cacing_ya',
                    'imunisasi_tidak' => 'imunisasi_tidak', 'kek_ya' => 'kek_ya', 'penyakit_ada' => 'penyakit_ada',
                    'ktd_ya' => 'ktd_ya', 'bblr_ya' => 'bblr_ya', 'prematur_ya' => 'prematur_ya',
                    'asupan_inadekuat' => 'asupan_inadekuat'),
            ),
        ),
        self::T_TPK => array(
            'fk' => 'kapanewon_id', 'ref' => 'ref_kapanewon',
            'numeric' => array('catin', 'bumil', 'bufas', 'baduta', 'balita'),
            'members' => array(
                'ST95' => array(
                    'catin' => 'catin', 'catin_sasaran' => 'catin_sasaran', 'catin_pendampingan' => 'catin_pendampingan',
                    'bumil' => 'bumil', 'bumil_sasaran' => 'bumil_sasaran', 'bumil_pendampingan' => 'bumil_pendampingan',
                    'bufas' => 'bufas', 'bufas_sasaran' => 'bufas_sasaran', 'bufas_pendampingan' => 'bufas_pendampingan',
                    'baduta' => 'baduta', 'baduta_sasaran' => 'baduta_sasaran', 'baduta_pendampingan' => 'baduta_pendampingan',
                    'balita' => 'balita', 'balita_sasaran' => 'balita_sasaran', 'balita_pendampingan' => 'balita_pendampingan',
                ),
            ),
        ),
    );

    /** @var Database */
    private $db;
    private $dryRun;
    private $log = array();

    public function __construct($db, $dryRun = false)
    {
        $this->db = $db;
        $this->dryRun = (bool) $dryRun;
    }

    public static function datasetCodes()
    {
        $codes = array();
        foreach (self::$groups as $grp) {
            foreach (array_keys($grp['members']) as $c) {
                $codes[] = $c;
            }
        }
        return $codes;
    }

    public static function groupOfDataset($kode)
    {
        foreach (self::$groups as $table => $grp) {
            if (isset($grp['members'][$kode])) {
                return $table;
            }
        }
        return null;
    }

    public function getLog()
    {
        return $this->log;
    }

    // ------------------------------------------------------------------
    // API publik

    /** Jalankan publish seluruh grup target. */
    public function publishAll()
    {
        $result = array();
        foreach (array_keys(self::$groups) as $table) {
            $result[$table] = $this->publishGroup($table);
        }
        return $result;
    }

    /** Publish satu dataset = seluruh grup targetnya ikut di-publish. */
    public function publishDataset($kode)
    {
        $table = self::groupOfDataset($kode);
        if ($table === null) {
            throw new Exception("Dataset $kode bukan dataset stunting (prefix ST)");
        }
        $stats = $this->publishGroup($table);
        $stats['group'] = $table;
        return $stats;
    }

    /**
     * Publish satu tabel target dari grup dataset anggotanya.
     * @return array('rows'=>int, 'published_years'=>int[])
     */
    public function publishGroup($table)
    {
        if (!isset(self::$groups[$table])) {
            throw new Exception("Tabel target tidak dikenal: $table");
        }
        $grp = self::$groups[$table];

        if ($table === self::T_KAB) {
            return $this->publishKabupaten($grp);
        }
        if ($table === self::T_DET) {
            return $this->publishDeterminan($grp);
        }
        return $this->publishMerged($table, $grp);
    }

    // ------------------------------------------------------------------
    // pembangun tiap model target

    /** ST91: satu baris kabupaten per tahun */
    private function publishKabupaten($grp)
    {
        $members = $grp['members'];
        $perYear = array();
        $years = array();
        foreach ($members as $kode => $colmap) {
            $vy = $this->verifiedYears($kode);
            if (count($vy) === 0) {
                $this->log[] = "skip $kode: belum ada tahun terverifikasi";
                continue;
            }
            $years = array_merge($years, $vy);
            foreach ($this->fetchCells($kode, $vy) as $c) {
                $col = $this->columnFor($kode, $c['kode_kolom'], $colmap);
                if ($col === null) {
                    continue;
                }
                $perYear[(int) $c['tahun']][$col] = $c['val'];
            }
        }
        $years = array_values(array_unique($years));
        sort($years);
        $rows = 0;
        foreach ($years as $tahun) {
            $d = isset($perYear[$tahun]) ? $perYear[$tahun] : array();
            $this->deleteRows(self::T_KAB, "tahun = " . (int) $tahun, array());
            $ok = $this->exec(
                "INSERT INTO stunting_kabupaten
                    (tahun, nama, prevalensi, total_stunting, total_new_stunting, total_krs, total_krs_sasaran)
                 VALUES (:tahun, :nama, :prevalensi, :total_stunting, :total_new_stunting, :total_krs, :total_krs_sasaran)",
                array(
                    'tahun' => $tahun,
                    'nama' => 'Kabupaten Sleman',
                    'prevalensi' => $this->numOrNull(isset($d['prevalensi']) ? $d['prevalensi'] : null),
                    'total_stunting' => $this->intOrNull(isset($d['total_stunting']) ? $d['total_stunting'] : null),
                    'total_new_stunting' => $this->intOrNull(isset($d['total_new_stunting']) ? $d['total_new_stunting'] : null),
                    'total_krs' => $this->intOrNull(isset($d['total_krs']) ? $d['total_krs'] : null),
                    'total_krs_sasaran' => $this->intOrNull(isset($d['total_krs_sasaran']) ? $d['total_krs_sasaran'] : null),
                ));
            if ($ok !== false) {
                $rows++;
            }
        }
        $this->pruneUnpublishedYears(self::T_KAB, $years);
        $this->log[] = sprintf('publish %s: %d baris, tahun %s', self::T_KAB, $rows, implode(',', $years));
        return array('rows' => $rows, 'published_years' => $years);
    }

    /** Grup merged (kapanewon/kalurahan/tpk): merge kolom per (wilayah, tahun) */
    private function publishMerged($table, $grp)
    {
        $members = $grp['members'];
        $fk = $grp['fk'];
        $per = array();      // [tahun][wilId][col] = val
        $years = array();
        $region = null;
        $allCols = array();
        foreach ($members as $kode => $colmap) {
            foreach (array_values($colmap) as $col) {
                $allCols[$col] = true;
            }
            $vy = $this->verifiedYears($kode);
            if (count($vy) === 0) {
                $this->log[] = "skip $kode: belum ada tahun terverifikasi";
                continue;
            }
            $years = array_merge($years, $vy);
            $reg = $this->resolveRegion($kode, $grp['ref']);
            if ($region === null) {
                $region = $reg;
            }
            foreach ($this->fetchCells($kode, $vy) as $c) {
                $col = $this->columnFor($kode, $c['kode_kolom'], $colmap);
                if ($col === null || !isset($reg[$c['kode_baris']])) {
                    continue;
                }
                $wilId = $reg[$c['kode_baris']]['id'];
                if ($wilId === null) {
                    continue; // wilayah belum terdaftar di ref -> tidak dapat dipublikasikan
                }
                $per[(int) $c['tahun']][$wilId][$col] = $c['val'];
            }
        }
        if ($region === null) {
            $region = array();
        }
        $years = array_values(array_unique($years));
        sort($years);
        $cols = array_keys($allCols);
        sort($cols);
        $numeric = $grp['numeric'];

        $rows = 0;
        $placeholders = array();
        foreach ($cols as $col) {
            $placeholders[] = ':' . $col;
        }
        $colList = implode(', ', array_merge(array($fk, 'tahun'), $cols));
        $valList = implode(', ', array_merge(array(':' . $fk, ':tahun'), $placeholders));
        foreach ($years as $tahun) {
            $this->deleteRows($table, "tahun = " . (int) $tahun, array());
            $data = isset($per[$tahun]) ? $per[$tahun] : array();
            foreach ($data as $wilId => $vals) {
                $params = array($fk => $wilId, 'tahun' => $tahun);
                foreach ($cols as $col) {
                    $v = isset($vals[$col]) ? $vals[$col] : null;
                    $params[$col] = in_array($col, $numeric, true) ? $this->numOrNull($v) : $this->intOrNull($v);
                }
                $ok = $this->exec("INSERT INTO $table ($colList) VALUES ($valList)", $params);
                if ($ok !== false) {
                    $rows++;
                }
            }
        }
        // hapus baris wilayah yang tahunnya terpublikasi tapi barisnya sudah tidak aktif
        foreach ($years as $tahun) {
            $live = array();
            foreach ($region as $entry) {
                if ($entry['id'] !== null) {
                    $live[] = (int) $entry['id'];
                }
            }
            if (count($live) > 0) {
                $this->deleteRows($table,
                    "tahun = " . (int) $tahun . " AND $fk NOT IN (" . implode(',', $live) . ")", array());
            }
        }
        $this->pruneUnpublishedYears($table, $years);
        $this->log[] = sprintf('publish %s: %d baris, tahun %s', $table, $rows, implode(',', $years));
        return array('rows' => $rows, 'published_years' => $years);
    }

    /** ST94: upsert numeric; atribut wilayah (puskesmas/kecamatan_raw) dari ref_kalurahan */
    private function publishDeterminan($grp)
    {
        $kode = 'ST94';
        $colmap = $grp['members'][$kode];
        $cols = array_values($colmap);
        $years = $this->verifiedYears($kode);
        if (count($years) === 0) {
            $this->log[] = "skip $kode: belum ada tahun terverifikasi";
            return array('rows' => 0, 'published_years' => array());
        }
        $region = $this->resolveRegion($kode, 'ref_kalurahan');
        $per = array();
        foreach ($this->fetchCells($kode, $years) as $c) {
            $col = $this->columnFor($kode, $c['kode_kolom'], $colmap);
            if ($col === null || !isset($region[$c['kode_baris']])) {
                continue;
            }
            $wilId = $region[$c['kode_baris']]['id'];
            if ($wilId === null) {
                continue;
            }
            $per[(int) $c['tahun']][$wilId][$col] = $c['val'];
        }
        $rows = 0;
        $updateParts = array();
        foreach ($cols as $col) {
            $updateParts[] = "$col = VALUES($col)";
        }
        $updateParts[] = "kapanewon_id = VALUES(kapanewon_id)";
        $updateParts[] = "puskesmas = VALUES(puskesmas)";
        $updateParts[] = "kecamatan_raw = VALUES(kecamatan_raw)";
        $colList = implode(', ', array_merge(array('kalurahan_id', 'tahun', 'kapanewon_id', 'puskesmas', 'kecamatan_raw'), $cols));
        $valList = implode(', ', array_merge(array(':kalurahan_id', ':tahun', ':kapanewon_id', ':puskesmas', ':kecamatan_raw'),
            array_map(function ($c) { return ':' . $c; }, $cols)));
        $sql = "INSERT INTO stunting_determinan ($colList) VALUES ($valList)
                ON DUPLICATE KEY UPDATE " . implode(', ', $updateParts);
        foreach ($years as $tahun) {
            $data = isset($per[$tahun]) ? $per[$tahun] : array();
            foreach ($data as $wilId => $vals) {
                $kap = $this->selectAll(
                    "SELECT kapanewon_id, puskesmas, kecamatan_legacy FROM ref_kalurahan WHERE id = :id",
                    array('id' => $wilId));
                $params = array(
                    'kalurahan_id' => $wilId,
                    'tahun' => $tahun,
                    'kapanewon_id' => count($kap) > 0 ? $kap[0]['kapanewon_id'] : null,
                    'puskesmas' => count($kap) > 0 ? $kap[0]['puskesmas'] : null,
                    'kecamatan_raw' => count($kap) > 0 ? $kap[0]['kecamatan_legacy'] : null,
                );
                foreach ($cols as $col) {
                    $params[$col] = $this->intOrNull(isset($vals[$col]) ? $vals[$col] : null);
                }
                $ok = $this->exec($sql, $params);
                if ($ok !== false) {
                    $rows++;
                }
            }
        }
        foreach ($years as $tahun) {
            $live = array();
            foreach ($region as $entry) {
                if ($entry['id'] !== null) {
                    $live[] = (int) $entry['id'];
                }
            }
            if (count($live) > 0) {
                $this->deleteRows('stunting_determinan',
                    "tahun = " . (int) $tahun . " AND kalurahan_id NOT IN (" . implode(',', $live) . ")", array());
            }
        }
        $this->pruneUnpublishedYears(self::T_DET, $years);
        $this->log[] = sprintf('publish %s: %d baris, tahun %s', self::T_DET, $rows, implode(',', $years));
        return array('rows' => $rows, 'published_years' => $years);
    }

    // ------------------------------------------------------------------
    // pembacaan sumber (pilah)

    private function verifiedYears($kode)
    {
        $rows = $this->selectAll(
            "SELECT DISTINCT tahun FROM data_pilah_verifikasi
             WHERE kode_data_pilah = :k AND is_verified = 1 ORDER BY tahun",
            array('k' => $kode));
        return array_map(function ($r) { return (int) $r['tahun']; }, $rows);
    }

    private function fetchCells($kode, $years)
    {
        if (count($years) === 0) {
            return array();
        }
        $in = array();
        $params = array('k' => $kode);
        foreach (array_values($years) as $i => $y) {
            $key = 'y' . $i;
            $in[] = ':' . $key;
            $params[$key] = $y;
        }
        return $this->selectAll(
            "SELECT c.kode_baris, c.kode_kolom, c.tahun, c.val
             FROM data_pilah_cell c
             WHERE c.kode_data_pilah = :k AND c.tahun IN (" . implode(',', $in) . ")
               AND c.val IS NOT NULL",
            $params);
    }

    /** peta kode_baris -> array('id'=>?, 'nama'=>?) yang terdaftar di ref */
    private function resolveRegion($kode, $table)
    {
        $baris = $this->selectAll(
            "SELECT kode_baris, nama_baris FROM data_pilah_baris
             WHERE kode_data_pilah = :k AND aktif = 1",
            array('k' => $kode));

        $map = array();
        foreach ($baris as $b) {
            // Opsi 2 DB: kode_baris sudah tidak berformat DS.SUFFIX melainkan
            // langsung berisi kode BPS. Suffix = seluruh kode_baris itu sendiri.
            $suffix = $b['kode_baris'];
            $id = ctype_digit((string) $suffix) ? (int) $suffix : null;
            $entry = array('id' => $id, 'nama' => $b['nama_baris']);
            if ($table !== null && $table !== '') {
                $resolvedId = null;
                // Direct match ke kode_bps sebelum fallback nama
                if ($suffix !== '') {
                    $byBps = $this->selectAll("SELECT id FROM $table WHERE kode_bps = :bps LIMIT 1", array('bps' => $suffix));
                    if (count($byBps) > 0) {
                        $resolvedId = (int) $byBps[0]['id'];
                    }
                }
                if ($resolvedId === null && $id !== null) {
                    $ok = $this->selectAll("SELECT id FROM $table WHERE id = :id", array('id' => $id));
                    if (count($ok) > 0) {
                        $resolvedId = (int) $ok[0]['id'];
                    }
                }
                if ($resolvedId === null) {
                    $byName = $this->selectAll("SELECT id FROM $table WHERE nama = :n LIMIT 1", array('n' => $b['nama_baris']));
                    if (count($byName) > 0) {
                        $resolvedId = (int) $byName[0]['id'];
                    }
                }
                $entry['id'] = $resolvedId;
            }
            $map[$b['kode_baris']] = $entry;
        }
        return $map;
    }

    private function columnFor($kode, $kodeKolom, $colmap)
    {
        $prefix = $kode . '.';
        if (strpos($kodeKolom, $prefix) !== 0) {
            return null;
        }
        $suffix = substr($kodeKolom, strlen($prefix));
        return isset($colmap[$suffix]) ? $colmap[$suffix] : null;
    }

    /**
     * Tahun pada tabel target yang TIDAK lagi terverifikasi untuk grup ini
     * dibersihkan agar dashboard tidak menampilkan data basi.
     */
    private function pruneUnpublishedYears($table, $publishedYears)
    {
        $allYears = array();
        foreach (array_keys(self::$groups[$table]['members']) as $kode) {
            $rows = $this->selectAll(
                "SELECT DISTINCT tahun FROM data_pilah_cell WHERE kode_data_pilah = :k", array('k' => $kode));
            foreach ($rows as $r) {
                $allYears[(int) $r['tahun']] = true;
            }
        }
        foreach (array_keys($allYears) as $tahun) {
            if (!in_array($tahun, $publishedYears, true)) {
                $this->deleteRows($table, "tahun = $tahun", array());
            }
        }
    }

    // ------------------------------------------------------------------
    // helper DB

    private function selectAll($sql, $params = array())
    {
        $res = $this->db->dbDataSelectAndReturnAll($sql, $params, true);
        if (is_string($res)) {
            $res = json_decode($res, true);
        }
        if (!is_array($res)) {
            return array();
        }
        return array_map(function ($r) { return (array) $r; }, $res);
    }

    private function exec($sql, $params = array())
    {
        if ($this->dryRun) {
            $this->log[] = '[dry-run] ' . preg_replace('/\s+/', ' ', $sql);
            return true;
        }
        $res = $this->db->dbDataExecute($sql, $params);
        if (is_string($res)) {
            $dec = json_decode($res, true);
            return is_array($dec) && !empty($dec['success']);
        }
        return $res !== false;
    }

    private function deleteRows($table, $where, $params)
    {
        if ($this->dryRun) {
            $this->log[] = "[dry-run] DELETE FROM $table WHERE $where";
            return true;
        }
        return $this->exec("DELETE FROM $table WHERE $where", $params);
    }

    private function intOrNull($v)
    {
        return $v === null ? null : (int) round((float) $v);
    }

    private function numOrNull($v)
    {
        return $v === null ? null : round((float) $v, 2);
    }
}
