<?php
/**
 * StuntingViewData.php (F9 + live-matrix 2026_09_26)
 * Membangun payload window.STUNTING_DATA + window.GEOJSON_KAP/KAL dari
 * MATRIKS sistem (data_pilah_cell dataset ST91/ST92x/ST93x/ST94/ST95)
 * sehingga dashboard publik/admin berubah LIVE tiap kali data matriks
 * diedit — tanpa langkah publish. Tabel stunting_* hanya jadi arsip
 * snapshot opsional (modul StuntingPublikasi).
 *
 * Bentuk kunci payload dibuat IDENTIK dengan pembacaan wide-table lama,
 * sehingga JS dashboard berjalan tanpa modifikasi. Geojson tetap dari
 * stunting_geojson (peta bukan data matriks).
 */

require_once dirname(__FILE__) . '/server/class.database.php';

class StuntingViewData extends Database
{
    /**
     * Mode pemakaian:
     *  - new StuntingViewData($databaseObj)  : reuse koneksi PDO dari objek Database
     *    milik modul (TANPA menginstansiasi Database kedua / tanpa sentuh sesi).
     *  - new StuntingViewData(true)          : mode apiCall utk halaman publik (tanpa sesi).
     *  - new StuntingViewData(false|null)    : normal (butuh sesi login).
     */
    function __construct($mode = null)
    {
        if ($mode instanceof Database) {
            $this->dbFw = $mode->dbFw; // protected milik Database; boleh diakses antar-sibling
            return;
        }
        if ($mode === true) {
            parent::__construct(true);
        } else {
            parent::__construct();
        }
    }

    /** kolom kapanewon per tahun -> suffiks sumber */
    private static $kapSuffix = array(
        'prevalensi' => 'prevalensi',
        'stunting' => 'stunting',
        'new_stunting' => 'new_stunting',
        'krs' => 'krs',
        'penimbangan' => 'penimbangan',
    );

    /**
     * Peta dataset matriks -> kolom wide. suffix kode_kolom -> nama kolom wide
     * (identik dgn $groups StuntingPilahPublisher — mirror satu-satu).
     */
    private static $matrixCols = array(
        'ST91'  => array('prevalensi' => 'prevalensi', 'total_stunting' => 'total_stunting',
            'total_new_stunting' => 'total_new_stunting', 'total_krs' => 'total_krs',
            'total_krs_sasaran' => 'total_krs_sasaran'),
        'ST921' => array('stunting' => 'stunting'),
        'ST922' => array('prevalensi' => 'prevalensi'),
        'ST923' => array('new_stunting' => 'new_stunting'),
        'ST924' => array('krs' => 'krs', 'krs_sasaran' => 'krs_sasaran', 'krs_tidak_berisiko' => 'krs_tidak_berisiko'),
        'ST925' => array('penimbangan' => 'penimbangan'),
        'ST926' => array('bumil_kek' => 'bumil_kek', 'bumil_anemia' => 'bumil_anemia', 'bblr' => 'bblr'),
        'ST931' => array('stunting' => 'stunting', 'stunting_l' => 'stunting_l', 'stunting_p' => 'stunting_p'),
        'ST932' => array('prevalensi' => 'prevalensi'),
        'ST933' => array('new_stunting' => 'new_stunting'),
        'ST934' => array('krs' => 'krs'),
        'ST935' => array('penimbangan' => 'penimbangan'),
        'ST94'  => array('stunting' => 'stunting', 'rokok_ada' => 'rokok_ada', 'jkn_tidak' => 'jkn_tidak',
            'jamban_tidak' => 'jamban_tidak', 'air_tidak' => 'air_tidak', 'cacing_ya' => 'cacing_ya',
            'imunisasi_tidak' => 'imunisasi_tidak', 'kek_ya' => 'kek_ya', 'penyakit_ada' => 'penyakit_ada',
            'ktd_ya' => 'ktd_ya', 'bblr_ya' => 'bblr_ya', 'prematur_ya' => 'prematur_ya',
            'asupan_inadekuat' => 'asupan_inadekuat'),
        'ST95'  => array(
            'catin' => 'catin', 'catin_sasaran' => 'catin_sasaran', 'catin_pendampingan' => 'catin_pendampingan',
            'bumil' => 'bumil', 'bumil_sasaran' => 'bumil_sasaran', 'bumil_pendampingan' => 'bumil_pendampingan',
            'bufas' => 'bufas', 'bufas_sasaran' => 'bufas_sasaran', 'bufas_pendampingan' => 'bufas_pendampingan',
            'baduta' => 'baduta', 'baduta_sasaran' => 'baduta_sasaran', 'baduta_pendampingan' => 'baduta_pendampingan',
            'balita' => 'balita', 'balita_sasaran' => 'balita_sasaran', 'balita_pendampingan' => 'balita_pendampingan',
        ),
        // ST96: Data KB Pasca Persalinan — kolom diisi dinamis saat runtime dari data_pilah_kolom
        'ST96'  => array(),
        // ST97: Data KB Pasca Keguguran — kolom diisi dinamis saat runtime dari data_pilah_kolom
        'ST97'  => array(),
    );

    /**
     * Standar urutan 17 Kapanewon Kabupaten Sleman sesuai kode Kemendagri / BPS (3404010 s/d 3404170).
     * Urutan: Moyudan, Minggir, Seyegan, Godean, Gamping, Mlati, Depok, Berbah,
     * Prambanan, Kalasan, Ngemplak, Ngaglik, Sleman, Tempel, Turi, Pakem, Cangkringan.
     */
    public static $kapanewonBpsOrder = array(
        'MOYUDAN'     => 1,
        'MINGGIR'     => 2,
        'SEYEGAN'     => 3,
        'GODEAN'      => 4,
        'GAMPING'     => 5,
        'MLATI'       => 6,
        'DEPOK'       => 7,
        'BERBAH'      => 8,
        'PRAMBANAN'   => 9,
        'KALASAN'     => 10,
        'NGEMPLAK'    => 11,
        'NGAGLIK'     => 12,
        'SLEMAN'      => 13,
        'TEMPEL'      => 14,
        'TURI'        => 15,
        'PAKEM'       => 16,
        'CANGKRINGAN' => 17,
    );

    public static function kapanewonOrderIndex($nama)
    {
        $clean = strtoupper(trim(preg_replace('/^kapanewon\s+/i', '', (string)$nama)));
        return isset(self::$kapanewonBpsOrder[$clean]) ? self::$kapanewonBpsOrder[$clean] : 999;
    }

    private static $matrixDs = array(
        'kab'          => array('ST91'),
        'kap'          => array('ST921', 'ST922', 'ST923', 'ST924', 'ST925'),
        'kal'          => array('ST931', 'ST932', 'ST933', 'ST934', 'ST935'),
        'det'          => array('ST94'),
        'tpk'          => array('ST95'),
        'sasaran'      => array('ST926'),
        'kb'           => array('ST96'),
        'kb_keguguran' => array('ST97'),
    );

    /** @var array|null cache sel matriks per build */
    private $matrixCells = null;
    private $matrixBaris = null;
    private $matrixRef = null;

    public function build()
    {
        $stunting = $this->buildStuntingData();
        return array(
            'STUNTING_DATA' => $stunting,
            'GEOJSON_KAP' => $this->buildGeojson('kapanewon'),
            'GEOJSON_KAL' => $this->buildGeojson('kalurahan'),
            'sumber_data' => isset($stunting['sumber_data']) ? $stunting['sumber_data'] : array(),
        );
    }

    public function stuntingDataJson()
    {
        return json_encode($this->buildStuntingData(), JSON_UNESCAPED_UNICODE);
    }

    /**
     * Ambil pemetaan sumber data dari tabel data_pilah (ST% aktif=1).
     * Prioritas: sumber_data -> instansi -> default instansi relevan.
     */
    public function fetchSumberDataMap()
    {
        $byCode = array();
        try {
            $sql = "SELECT kode_data_pilah, sumber_data, instansi 
                      FROM data_pilah 
                     WHERE kode_data_pilah LIKE 'ST%' 
                       AND aktif = 1";
            $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
            foreach ((array)$rows as $r) {
                $kd = is_array($r) ? (isset($r['kode_data_pilah']) ? $r['kode_data_pilah'] : '') : (isset($r->kode_data_pilah) ? $r->kode_data_pilah : '');
                $kd = strtoupper(trim((string)$kd));
                if ($kd === '') {
                    continue;
                }
                $sd = is_array($r) ? (isset($r['sumber_data']) ? $r['sumber_data'] : '') : (isset($r->sumber_data) ? $r->sumber_data : '');
                $ins = is_array($r) ? (isset($r['instansi']) ? $r['instansi'] : '') : (isset($r->instansi) ? $r->instansi : '');
                $sumber = trim((string)$sd);
                $instansi = trim((string)$ins);

                // Default OPD pengampu berdasarkan kode matriks jika instansi kosong
                if ($instansi === '') {
                    $instansi = ($kd === 'ST95') ? 'Dinas P3AP2KB Kabupaten Sleman' : 'Dinas Kesehatan Kabupaten Sleman';
                }

                // Format label cerdas:
                // - Jika sumber_data kosong: gunakan nama instansi
                // - Jika sumber_data bernilai sama dengan instansi: gunakan nama instansi
                // - Jika sumber_data sudah memuat nama instansi (atau sebaliknya): tampilkan teks lengkap tanpa duplikasi
                // - Jika sumber_data berbeda dengan instansi (misal "e-PPGBM" vs "Dinas Kesehatan"): format "Instansi (Sumber Data)"
                if ($sumber === '') {
                    $label = $instansi;
                } elseif (strcasecmp($sumber, $instansi) === 0) {
                    $label = $instansi;
                } elseif (stripos($sumber, $instansi) !== false) {
                    $label = $sumber;
                } elseif (stripos($instansi, $sumber) !== false) {
                    $label = $instansi;
                } else {
                    $label = $instansi . ' (' . $sumber . ')';
                }

                $byCode[$kd] = $label;
            }
        } catch (Exception $e) {
            // fallback jika query gagal
        }

        $resolve = function ($kode, $default = 'Dinas Kesehatan Kabupaten Sleman') use ($byCode) {
            return (isset($byCode[$kode]) && $byCode[$kode] !== '') ? $byCode[$kode] : $default;
        };

        return array(
            'ringkasan_utama' => $resolve('ST91'),
            'peta'            => $resolve('ST91'),
            'kap_stunting'    => $resolve('ST921'),
            'kap_prev'        => $resolve('ST922'),
            'kap_new'         => $resolve('ST923'),
            'kap_krs'         => $resolve('ST924'),
            'kap_penimbangan' => $resolve('ST925'),
            'kal_stunting'    => $resolve('ST931'),
            'kal_prev'        => $resolve('ST932'),
            'kal_new'         => $resolve('ST933'),
            'kal_krs'         => $resolve('ST934'),
            'kal_penimbangan' => $resolve('ST935'),
            'kal_tabel'       => $resolve('ST931'),
            'determinan'      => $resolve('ST94'),
            'tpk'             => $resolve('ST95', 'Dinas P3AP2KB Kabupaten Sleman'),
            'sasaran'         => $resolve('ST926'),
            'kb'              => $resolve('ST96'),
            'kb_keguguran'    => $resolve('ST97'),
            'by_code'         => $byCode,
        );
    }

    // =====================================================================

    private function buildStuntingData()
    {
        $out = array();
        // Daftar tahun AKTIF dari menu Pengaturan Tahun (ref_tahun aktif=1),
        // urut DESC. Jadi satu-satunya sumber untuk dropdown "Tahun Data" di
        // dashboard (publik & admin), sesuai keputusan sinkronisasi.
        $activeYears = $this->fetchActiveYears();
        $out['tahun_aktif'] = $activeYears;
        // Kompatibilitas mundur: array angka tahun sederhana untuk script lama
        $out['tahun_aktif_simple'] = array_values(array_unique(array_map(function ($item) {
            return is_array($item) ? (int)$item['tahun'] : (int)$item;
        }, $activeYears)));
        $out['kabupaten'] = $this->buildKabupaten();
        $kapTahun = $this->fetchKapanewonTahun();
        $out['kapanewon'] = $this->pivotKapanewon($kapTahun);
        $kalTahun = $this->fetchKalurahanTahun();
        $out['kalurahan'] = $this->pivotKalurahan($kalTahun);
        $out['determinan'] = $this->buildDeterminan();
        // blok penimbangan: key memakai TAHUN TERBARU yang punya data (D1), bukan 2025 hardcoded
        $Lpen = 0;
        foreach (array($kapTahun, $kalTahun) as $set) {
            foreach ($set as $r) {
                if ($r['penimbangan'] !== null && (int)$r['tahun'] > $Lpen) {
                    $Lpen = (int)$r['tahun'];
                }
            }
        }
        if ($Lpen > 0) {
            $out['penimbangan_' . $Lpen] = array(
                'kapanewon' => $this->penimbanganKapanewon($kapTahun, $Lpen),
                'kalurahan' => $this->penimbanganKalurahan($kalTahun, $Lpen),
            );
        }
        foreach ($this->tpkYears() as $tahun) {
            $tpkData = $this->tpkByTahun($tahun);
            $out['tpk_' . $tahun] = $tpkData;
            foreach ($activeYears as $ay) {
                if (is_array($ay) && isset($ay['tahun'], $ay['key']) && (int)$ay['tahun'] === (int)$tahun) {
                    $out['tpk_' . $ay['key']] = $tpkData;
                }
            }
        }
        $out['sasaran']      = $this->buildSasaran();
        $out['kb']           = $this->buildKb();
        $out['kb_keguguran'] = $this->buildKbKeguguran();
        $out['sumber_data']  = $this->fetchSumberDataMap();
        return $out;
    }

    /**
     * Daftar tahun dan semester yang ditandai AKTIF pada menu Pengaturan Tahun (ref_tahun).
     * Urut numerik DESC (terbaru dulu), lalu semester DESC.
     * Mengembalikan array of structured items: ['tahun', 'semester', 'label', 'key', 'id_tahun']
     */
    private function fetchActiveYears()
    {
        try {
            $sql = "SELECT id_tahun, tahun, semester FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC, semester DESC";
            $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
            $list = array();
            foreach ((array)$rows as $row) {
                $t = is_array($row)
                    ? (isset($row['tahun']) ? $row['tahun'] : null)
                    : (isset($row->tahun) ? $row->tahun : null);
                $sem = is_array($row)
                    ? (isset($row['semester']) ? $row['semester'] : 2)
                    : (isset($row->semester) ? $row->semester : 2);
                $id = is_array($row)
                    ? (isset($row['id_tahun']) ? $row['id_tahun'] : null)
                    : (isset($row->id_tahun) ? $row->id_tahun : null);
                if ($t !== null && $t !== '') {
                    $tahunInt = (int)$t;
                    $semInt = (int)$sem;
                    $list[] = array(
                        'id_tahun' => $id !== null ? (int)$id : null,
                        'tahun'    => $tahunInt,
                        'semester' => $semInt,
                        'label'    => 'Tahun ' . $tahunInt . ' Semester ' . $semInt,
                        'key'      => $tahunInt . '-' . $semInt,
                    );
                }
            }
            return $list;
        } catch (Exception $e) {
            return array();
        }
    }

    // --- kabupaten ---------------------------------------------------------

    private function buildKabupaten()
    {
        $rows = $this->matrixWide('kab', 'nama');
        $kab = array('nama' => 'Kabupaten Sleman', 'prevalensi_3_tahun' => array());
        $maxYear = null;
        foreach ($rows as $r) {
            $tahun = (int)$r['tahun'];
            $maxYear = $tahun;
            $kab['prevalensi_3_tahun'][] = array(
                'tahun' => $tahun,
                'prevalensi' => $this->num($r['prevalensi']),
            );
        }
        foreach ($rows as $r) {
            if ((int)$r['tahun'] !== $maxYear) {
                continue;
            }
            $kab['nama'] = $r['nama'];
            foreach (array('total_stunting', 'total_new_stunting', 'total_krs') as $col) {
                if ($r[$col] !== null) {
                    $kab[$col . '_' . $maxYear] = (int)$r[$col];
                }
            }
            if ($r['total_krs_sasaran'] !== null) {
                $kab['total_krs_sasaran'] = (int)$r['total_krs_sasaran'];
            }
        }
        return $kab;
    }

    // --- kapanewon ---------------------------------------------------------

    private function fetchKapanewonTahun()
    {
        return $this->matrixWide('kap', 'nama');
    }

    private function pivotKapanewon($rows)
    {
        $out = array();
        foreach ($rows as $r) {
            $nama = $r['nama'];
            $tahun = (int)$r['tahun'];
            if (!isset($out[$nama])) {
                $out[$nama] = array();
            }
            foreach (self::$kapSuffix as $col => $prefix) {
                if ($r[$col] !== null) {
                    $key = $col . '_' . $tahun;
                    $out[$nama][$key] = in_array($col, array('prevalensi', 'penimbangan'), true)
                        ? $this->num($r[$col]) : (int)$r[$col];
                }
            }
            // sumber memakai krs_sasaran/krs_tidak_berisiko TANPA suffix (snapshot 2025)
            foreach (array('krs_sasaran', 'krs_tidak_berisiko') as $col) {
                if ($r[$col] !== null) {
                    $out[$nama][$col] = (int)$r[$col];
                }
            }
        }
        return $out;
    }

    // --- kalurahan ---------------------------------------------------------

    private function fetchKalurahanTahun()
    {
        return $this->matrixWide('kal', 'nama_key');
    }

    private function pivotKalurahan($rows)
    {
        $out = array();
        foreach ($rows as $r) {
            $key = $r['nama_key'];
            $tahun = (int)$r['tahun'];
            if (!isset($out[$key])) {
                $out[$key] = array(
                    'kapanewon' => $r['kap_nm'],
                    'kode_bps' => isset($r['kode_bps']) ? (string)$r['kode_bps'] : '',
                );
            }
            foreach (array('prevalensi', 'stunting', 'new_stunting', 'krs', 'penimbangan') as $col) {
                if ($r[$col] !== null) {
                    $v = in_array($col, array('prevalensi', 'penimbangan'), true) ? $this->num($r[$col]) : (int)$r[$col];
                    $out[$key][$col . '_' . $tahun] = $v;
                }
            }
            foreach (array('stunting_l', 'stunting_p') as $col) {
                if ($r[$col] !== null) {
                    $out[$key]['stunting_' . $tahun . '_' . substr($col, -1)] = (int)$r[$col];
                }
            }
        }
        return $out;
    }

    // --- determinan ---------------------------------------------------------

    private function buildDeterminan()
    {
        $rows = $this->matrixWide('det', 'nama_key', true);
        $out = array();
        foreach ($rows as $r) {
            $tahun = (int)$r['tahun'];
            if (!isset($out[$tahun])) {
                $out[$tahun] = array();
            }
            $out[$tahun][$r['nama_key']] = array(
                'puskesmas' => $r['puskesmas'],
                'kecamatan' => $r['kecamatan_raw'],
                'kode_bps' => isset($r['kode_bps']) ? (string)$r['kode_bps'] : '',
                'stunting' => $this->int($r['stunting']),
                'rokok_ada' => $this->int($r['rokok_ada']),
                'jkn_tidak' => $this->int($r['jkn_tidak']),
                'jamban_tidak' => $this->int($r['jamban_tidak']),
                'air_tidak' => $this->int($r['air_tidak']),
                'cacing_ya' => $this->int($r['cacing_ya']),
                'imunisasi_tidak' => $this->int($r['imunisasi_tidak']),
                'kek_ya' => $this->int($r['kek_ya']),
                'penyakit_ada' => $this->int($r['penyakit_ada']),
                'ktd_ya' => $this->int($r['ktd_ya']),
                'bblr_ya' => $this->int($r['bblr_ya']),
                'prematur_ya' => $this->int($r['prematur_ya']),
                'asupan_inadekuat' => $this->int($r['asupan_inadekuat']),
            );
        }
        $activeYears = $this->fetchActiveYears();
        foreach ($activeYears as $ay) {
            if (is_array($ay) && isset($ay['tahun'], $ay['key']) && isset($out[(int)$ay['tahun']])) {
                $out[$ay['key']] = $out[(int)$ay['tahun']];
            }
        }
        return $out;
    }

    // --- penimbangan blocks (turunan dari tabel _tahun) ----------------------

    private function penimbanganKapanewon($rows, $tahun)
    {
        $out = array();
        foreach ($rows as $r) {
            if ($r['penimbangan'] !== null && (int)$r['tahun'] === $tahun) {
                $out[$r['nama']] = $this->num($r['penimbangan']);
            }
        }
        return $out;
    }

    private function penimbanganKalurahan($rows, $tahun)
    {
        $out = array();
        foreach ($rows as $r) {
            if ($r['penimbangan'] !== null && (int)$r['tahun'] === $tahun) {
                $out[$r['nama_key']] = $this->num($r['penimbangan']);
            }
        }
        return $out;
    }

    // --- tpk -----------------------------------------------------------------

    private function tpkYears()
    {
        $years = array();
        foreach ($this->matrixWide('tpk', 'nama') as $r) {
            $years[(int) $r['tahun']] = true;
        }
        $years = array_keys($years);
        sort($years);
        return $years;
    }

    private function tpkByTahun($tahun)
    {
        $rows = $this->matrixWide('tpk', 'nama');
        $rows = array_values(array_filter($rows, function ($r) use ($tahun) {
            return (int) $r['tahun'] === (int) $tahun;
        }));
        $out = array();
        foreach ($rows as $r) {
            $out[$r['nama']] = array(
                'catin' => $this->num($r['catin']),
                'bumil' => $this->num($r['bumil']),
                'bufas' => $this->num($r['bufas']),
                'baduta' => $this->num($r['baduta']),
                'balita' => $this->num($r['balita']),
                'catin_sasaran' => $this->int($r['catin_sasaran']),
                'catin_pendampingan' => $this->int($r['catin_pendampingan']),
                'bumil_sasaran' => $this->int($r['bumil_sasaran']),
                'bumil_pendampingan' => $this->int($r['bumil_pendampingan']),
                'bufas_sasaran' => $this->int($r['bufas_sasaran']),
                'bufas_pendampingan' => $this->int($r['bufas_pendampingan']),
                'baduta_sasaran' => $this->int($r['baduta_sasaran']),
                'baduta_pendampingan' => $this->int($r['baduta_pendampingan']),
                'balita_sasaran' => $this->int($r['balita_sasaran']),
                'balita_pendampingan' => $this->int($r['balita_pendampingan']),
            );
        }
        return $out;
    }

    // --- faktor resiko stunting (ST926) --------------------------------------

    private function buildSasaran()
    {
        $rows = $this->matrixWide('sasaran', 'nama');
        $out = array();
        foreach ($rows as $r) {
            $tahun = (int) $r['tahun'];
            if (!isset($out[$tahun])) {
                $out[$tahun] = array();
            }
            $out[$tahun][$r['nama']] = array(
                'bumil_kek' => $this->num($r['bumil_kek']),
                'bumil_anemia' => $this->num($r['bumil_anemia']),
                'bblr' => $this->num($r['bblr']),
            );
        }
        return $out;
    }

    // --- data KB pasca persalinan (ST96) — kolom dinamis dari data_pilah_kolom ----------------

    private function buildKb()
    {
        try {
            // 1. Baca daftar kolom aktif dari data_pilah_kolom secara dinamis
            $koloms = $this->toRows($this->dbFwSelectAndReturnAll(
                "SELECT kode_kolom, nama_kolom, IFNULL(header_kolom, '') AS header_kolom
                  FROM data_pilah_kolom
                  WHERE kode_data_pilah = 'ST96' AND aktif = 1
                  ORDER BY id_data_pilah_kolom ASC",
                array(), true
            ));

            if (empty($koloms)) {
                return array('kolom' => array(), 'kolom_list' => array(), 'data' => array());
            }

            $kolomMap = array();
            $kolomList = array();
            $colArr = array();
            foreach ($koloms as $k) {
                $kc = $k['kode_kolom'];
                $kolomMap[$kc] = $k['nama_kolom'];
                $kolomList[] = array(
                    'kode'   => $kc,
                    'nama'   => $k['nama_kolom'],
                    'header' => trim($k['header_kolom']),
                );
                $dot = strrpos($kc, '.');
                $suf = $dot === false ? $kc : substr($kc, $dot + 1);
                $colArr[$suf] = $suf;
                $colArr[$kc] = $suf;
            }
            // Backward-compatibility: dukung sub-kolom legacy jika ada data lama
            $legacySubs = array(
                'suntik_1bln'  => 'suntik_1bln',
                'suntik_3komb' => 'suntik_3komb',
                'suntik_3prog' => 'suntik_3prog',
                'pil_komb'     => 'pil_komb',
                'pil_prog'     => 'pil_prog',
                'implan_1'     => 'implan_1',
                'implan_2'     => 'implan_2',
            );
            foreach ($legacySubs as $lk => $lv) {
                if (!isset($colArr[$lk])) {
                    $colArr[$lk] = $lv;
                    $colArr['ST96.' . $lk] = $lv;
                }
            }
            self::$matrixCols['ST96'] = $colArr;

            // 2. Pivot data per tahun & kapanewon
            $rows = $this->matrixWide('kb', 'nama');
            $out  = array();
            foreach ($rows as $r) {
                $tahun = (int) $r['tahun'];
                if (!isset($out[$tahun])) {
                    $out[$tahun] = array();
                }
                $rowData = array();
                foreach ($kolomList as $colItem) {
                    $kc  = $colItem['kode'];
                    $dot = strrpos($kc, '.');
                    $suf = $dot === false ? $kc : substr($kc, $dot + 1);
                    $val = isset($r[$suf]) ? $r[$suf] : (isset($r[$kc]) ? $r[$kc] : null);

                    // Fallback agregasi jika data masih berupa sub-kolom legacy
                    if ($val === null) {
                        if ($suf === 'suntikan') {
                            $sum = null;
                            foreach (array('suntik_1bln', 'suntik_3komb', 'suntik_3prog') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        } elseif ($suf === 'pil') {
                            $sum = null;
                            foreach (array('pil_komb', 'pil_prog') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        } elseif ($suf === 'implan') {
                            $sum = null;
                            foreach (array('implan_1', 'implan_2') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        }
                    }

                    $rowData[$kc] = $this->num($val);
                    $rowData[$suf] = $this->num($val);
                }

                // Sediakan sub-kolom legacy di rowData jika ada di raw record
                foreach (array_keys($legacySubs) as $sub) {
                    if (isset($r[$sub]) && $r[$sub] !== null) {
                        $rowData[$sub] = $this->num($r[$sub]);
                        $rowData['ST96.' . $sub] = $this->num($r[$sub]);
                    }
                }

                $out[$tahun][$r['nama']] = $rowData;
            }
            return array('kolom' => $kolomMap, 'kolom_list' => $kolomList, 'data' => $out);
        } catch (Exception $e) {
            return array('kolom' => array(), 'kolom_list' => array(), 'data' => array());
        }
    }

    // --- data KB Pasca Keguguran (ST97) — kolom dinamis dari data_pilah_kolom --

    private function buildKbKeguguran()
    {
        try {
            // 1. Baca daftar kolom aktif dari data_pilah_kolom secara dinamis
            $koloms = $this->toRows($this->dbFwSelectAndReturnAll(
                "SELECT kode_kolom, nama_kolom, IFNULL(header_kolom, '') AS header_kolom
                  FROM data_pilah_kolom
                  WHERE kode_data_pilah = 'ST97' AND aktif = 1
                  ORDER BY id_data_pilah_kolom ASC",
                array(), true
            ));

            if (empty($koloms)) {
                return array('kolom' => array(), 'kolom_list' => array(), 'data' => array());
            }

            $kolomMap = array();
            $kolomList = array();
            $colArr = array();
            foreach ($koloms as $k) {
                $kc = $k['kode_kolom'];
                $kolomMap[$kc] = $k['nama_kolom'];
                $kolomList[] = array(
                    'kode'   => $kc,
                    'nama'   => $k['nama_kolom'],
                    'header' => trim($k['header_kolom']),
                );
                $dot = strrpos($kc, '.');
                $suf = $dot === false ? $kc : substr($kc, $dot + 1);
                $colArr[$suf] = $suf;
                $colArr[$kc] = $suf;
            }
            // Backward-compatibility: dukung sub-kolom legacy jika ada data lama
            $legacySubs = array(
                'suntik_1bln'  => 'suntik_1bln',
                'suntik_3komb' => 'suntik_3komb',
                'suntik_3prog' => 'suntik_3prog',
                'pil_komb'     => 'pil_komb',
                'pil_prog'     => 'pil_prog',
                'implan_1'     => 'implan_1',
                'implan_2'     => 'implan_2',
            );
            foreach ($legacySubs as $lk => $lv) {
                if (!isset($colArr[$lk])) {
                    $colArr[$lk] = $lv;
                    $colArr['ST97.' . $lk] = $lv;
                }
            }
            self::$matrixCols['ST97'] = $colArr;

            // 2. Pivot data per tahun & kapanewon
            $rows = $this->matrixWide('kb_keguguran', 'nama');
            $out  = array();
            foreach ($rows as $r) {
                $tahun = (int) $r['tahun'];
                if (!isset($out[$tahun])) {
                    $out[$tahun] = array();
                }
                $rowData = array();
                foreach ($kolomList as $colItem) {
                    $kc  = $colItem['kode'];
                    $dot = strrpos($kc, '.');
                    $suf = $dot === false ? $kc : substr($kc, $dot + 1);
                    $val = isset($r[$suf]) ? $r[$suf] : (isset($r[$kc]) ? $r[$kc] : null);

                    // Fallback agregasi jika data masih berupa sub-kolom legacy
                    if ($val === null) {
                        if ($suf === 'suntikan') {
                            $sum = null;
                            foreach (array('suntik_1bln', 'suntik_3komb', 'suntik_3prog') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        } elseif ($suf === 'pil') {
                            $sum = null;
                            foreach (array('pil_komb', 'pil_prog') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        } elseif ($suf === 'implan') {
                            $sum = null;
                            foreach (array('implan_1', 'implan_2') as $sub) {
                                if (isset($r[$sub]) && $r[$sub] !== null) {
                                    $sum = ($sum === null ? 0 : $sum) + (float)$r[$sub];
                                }
                            }
                            $val = $sum;
                        }
                    }

                    $rowData[$kc] = $this->num($val);
                    $rowData[$suf] = $this->num($val);
                }

                // Sediakan sub-kolom legacy di rowData jika ada di raw record
                foreach (array_keys($legacySubs) as $sub) {
                    if (isset($r[$sub]) && $r[$sub] !== null) {
                        $rowData[$sub] = $this->num($r[$sub]);
                        $rowData['ST97.' . $sub] = $this->num($r[$sub]);
                    }
                }

                $out[$tahun][$r['nama']] = $rowData;
            }
            return array('kolom' => $kolomMap, 'kolom_list' => $kolomList, 'data' => $out);
        } catch (Exception $e) {
            return array('kolom' => array(), 'kolom_list' => array(), 'data' => array());
        }
    }

    // --- geojson dengan re-attach properti angka (A7/F7) ----------------------

    private function buildGeojson($jenis)
    {
        $rows = $this->toRows($this->dbFwSelectAndReturnAll(
            'SELECT content FROM stunting_geojson WHERE jenis=:jenis ORDER BY versi_tahun DESC LIMIT 1',
            array('jenis' => $jenis), true));
        if (count($rows) === 0) {
            return null;
        }
        $fc = json_decode($rows[0]['content'], true);
        if (!is_array($fc) || !isset($fc['features'])) {
            return null;
        }

        $bpsMap = array();
        if ($jenis === 'kapanewon') {
            $refRows = $this->toRows($this->dbFwSelectAndReturnAll('SELECT nama, kode_bps FROM ref_kapanewon', array(), true));
            foreach ($refRows as $rr) {
                if (!empty($rr['kode_bps'])) {
                    $k = $this->compressKey(preg_replace('/[^A-Za-z0-9]/', '', (string)$rr['nama']));
                    $bpsMap[$k] = (string)$rr['kode_bps'];
                }
            }

            $map = array();
            foreach ($this->fetchKapanewonTahun() as $r) {
                $k = $this->compressKey(preg_replace('/[^A-Za-z0-9]/', '', $r['nama']));
                foreach (self::$kapSuffix as $col => $prefix) {
                    if ($r[$col] !== null) {
                        $map[$k][$col . '_' . (int)$r['tahun']] =
                            in_array($col, array('prevalensi', 'penimbangan'), true) ? $this->num($r[$col]) : (int)$r[$col];
                    }
                }
                foreach (array('krs_sasaran', 'krs_tidak_berisiko') as $col) {
                    if ($r[$col] !== null && (int)$r['tahun'] === 2025) {
                        $map[$k][$col] = (int)$r[$col];
                    }
                }
            }
        } else {
            $refRows = $this->toRows($this->dbFwSelectAndReturnAll('SELECT nama, nama_key, kode_bps FROM ref_kalurahan', array(), true));
            foreach ($refRows as $rr) {
                if (!empty($rr['kode_bps'])) {
                    $kNama = $this->compressKey(preg_replace('/[^A-Za-z0-9]/', '', (string)$rr['nama']));
                    $kKey = $this->compressKey((string)$rr['nama_key']);
                    $bpsMap[$kNama] = (string)$rr['kode_bps'];
                    $bpsMap[$kKey] = (string)$rr['kode_bps'];
                }
            }

            $map = array();
            foreach ($this->fetchKalurahanTahun() as $r) {
                $k = $this->compressKey($r['nama_key']);
                foreach (array('stunting', 'prevalensi', 'new_stunting', 'krs', 'penimbangan') as $col) {
                    if ($r[$col] !== null) {
                        $map[$k][$col . '_' . (int)$r['tahun']] =
                            in_array($col, array('prevalensi', 'penimbangan'), true) ? $this->num($r[$col]) : (int)$r[$col];
                    }
                }
            }
        }

        foreach ($fc['features'] as &$feature) {
            $p = $feature['properties'];
            $k = $this->compressKey(preg_replace('/[^A-Za-z0-9]/', '', (string)$p['nama']));
            $props = array_merge($p, isset($map[$k]) ? $map[$k] : array());
            if (isset($bpsMap[$k])) {
                $props['kode_bps'] = $bpsMap[$k];
            }
            $feature['properties'] = $props;
        }
        unset($feature);
        return $fc;
    }

    // =====================================================================
    // Matrix reader (live): baris wide dibentuk dari data_pilah_cell ST9x,
    // bentuk & urutan hasil IDENTIK dengan reader tabel stunting_* lama.
    // =====================================================================

    private function matrixLoad()
    {
        if ($this->matrixCells !== null) {
            return;
        }
        $dsAll = array();
        foreach (self::$matrixDs as $list) {
            foreach ($list as $d) {
                $dsAll[] = $d;
            }
        }
        $in = array();
        $params = array();
        foreach (array_values($dsAll) as $i => $d) {
            $k = 'ds' . $i;
            $in[] = ':' . $k;
            $params[$k] = $d;
        }
        $ph = implode(',', $in);
        $this->matrixCells = $this->toRows($this->dbFwSelectAndReturnAll(
            'SELECT kode_data_pilah AS ds, kode_baris AS kb, kode_kolom AS kc, tahun, val
             FROM data_pilah_cell WHERE kode_data_pilah IN (' . $ph . ') AND val IS NOT NULL',
            $params, true));
        $this->matrixBaris = array();
        $rows = $this->toRows($this->dbFwSelectAndReturnAll(
            'SELECT kode_data_pilah AS ds, kode_baris AS kb, nama_baris AS nb
             FROM data_pilah_baris WHERE kode_data_pilah IN (' . $ph . ') AND aktif = 1',
            $params, true));
        foreach ($rows as $r) {
            $this->matrixBaris[$r['ds']][$r['kb']] = $r['nb'];
        }
        $this->initMatrixReferences();
    }

    private function initMatrixReferences()
    {
        $this->matrixRef = array(
            'kap' => array(),
            'kal' => array(),
            'kap_by_bps' => array(),
            'kal_by_bps' => array(),
        );
        foreach ($this->toRows($this->dbFwSelectAndReturnAll('SELECT id, kode_bps, nama FROM ref_kapanewon', array(), true)) as $r) {
            $this->matrixRef['kap'][(int) $r['id']] = $r['nama'];
            if (!empty($r['kode_bps'])) {
                $this->matrixRef['kap_by_bps'][(string)$r['kode_bps']] = array(
                    'id' => (int)$r['id'],
                    'nama' => $r['nama'],
                    'kode_bps' => (string)$r['kode_bps'],
                );
            }
        }
        foreach ($this->toRows($this->dbFwSelectAndReturnAll(
            'SELECT id, kode_bps, kode_bps_kapanewon, nama, nama_key, kapanewon_id, puskesmas, kecamatan_legacy FROM ref_kalurahan', array(), true)) as $r) {
            $this->matrixRef['kal'][(int) $r['id']] = $r;
            if (!empty($r['kode_bps'])) {
                $this->matrixRef['kal_by_bps'][(string)$r['kode_bps']] = $r;
            }
        }
    }

    /**
     * @param string $level kab|kap|kal|det|tpk
     * @param string $sortKey kolom sort utama-1 (nama|nama_key)
     * @param bool   $tahunFirst sort utama tahun, lalu $sortKey
     * @return array[] baris wide
     */
    private function matrixWide($level, $sortKey, $tahunFirst = false)
    {
        $this->matrixLoad();
        $dsList = isset(self::$matrixDs[$level]) ? self::$matrixDs[$level] : array();
        $colSet = array();
        foreach ($dsList as $ds) {
            foreach (array_values(self::$matrixCols[$ds]) as $col) {
                $colSet[$col] = true;
            }
        }
        $colList = array_keys($colSet);
        $agg = array();
        foreach ($this->matrixCells as $c) {
            if (!in_array($c['ds'], $dsList, true)) {
                continue;
            }
            $dot = strrpos($c['kc'], '.');
            $suffix = $dot === false ? $c['kc'] : substr($c['kc'], $dot + 1);
            if (isset(self::$matrixCols[$c['ds']][$suffix])) {
                $col = self::$matrixCols[$c['ds']][$suffix];
            } elseif (isset(self::$matrixCols[$c['ds']][$c['kc']])) {
                $col = self::$matrixCols[$c['ds']][$c['kc']];
            } else {
                continue;
            }
            $reg = $this->matrixRegion($level, $c['ds'], $c['kb']);
            if ($reg === null) {
                continue; // wilayah tidak (lagi) terdaftar di master -> tak dapat ditampilkan
            }
            $rk = $reg['key'];
            $y = (int) $c['tahun'];
            if (!isset($agg[$rk][$y])) {
                $row = array('tahun' => $y);
                foreach ($reg['out'] as $k => $v) {
                    $row[$k] = $v;
                }
                foreach ($colList as $colName) {
                    $row[$colName] = null;
                }
                $agg[$rk][$y] = $row;
            }
            $agg[$rk][$y][$col] = $c['val'];
        }
        $rows = array();
        foreach ($agg as $perYear) {
            foreach ($perYear as $row) {
                $rows[] = $row;
            }
        }
        $isKapLevel = in_array($level, array('kap', 'tpk', 'sasaran', 'kb', 'kb_keguguran'), true);
        $isKalLevel = in_array($level, array('kal', 'det'), true);
        usort($rows, function ($a, $b) use ($sortKey, $tahunFirst, $isKapLevel, $isKalLevel) {
            if ($isKalLevel) {
                $bpsA = isset($a['kode_bps']) ? (string)$a['kode_bps'] : '';
                $bpsB = isset($b['kode_bps']) ? (string)$b['kode_bps'] : '';
                if ($bpsA !== '' && $bpsB !== '') {
                    $cmpSort = strcmp($bpsA, $bpsB);
                } else {
                    $cmpSort = strcasecmp((string) $a[$sortKey], (string) $b[$sortKey]);
                }
            } elseif ($isKapLevel && $sortKey === 'nama') {
                $idxA = self::kapanewonOrderIndex($a[$sortKey]);
                $idxB = self::kapanewonOrderIndex($b[$sortKey]);
                if ($idxA !== 999 || $idxB !== 999) {
                    $cmpSort = $idxA - $idxB;
                } else {
                    $cmpSort = strcasecmp((string) $a[$sortKey], (string) $b[$sortKey]);
                }
            } else {
                $cmpSort = strcasecmp((string) $a[$sortKey], (string) $b[$sortKey]);
            }
            $cmpTahun = (int) $a['tahun'] - (int) $b['tahun'];
            if ($tahunFirst) {
                return $cmpTahun !== 0 ? $cmpTahun : $cmpSort;
            }
            return $cmpSort !== 0 ? $cmpSort : $cmpTahun;
        });
        return $rows;
    }

    private function matrixRegion($level, $ds, $kb)
    {
        // Opsi 2 DB: kode_baris sudah tidak berformat DS.SUFFIX melainkan
        // langsung berisi kode BPS (mis. "3404050002") atau id numerik.
        // Suffix = seluruh kode_baris itu sendiri.
        $suffix = $kb;
        if ($level === 'kab') {
            $nama = 'Kabupaten Sleman';
            if (isset($this->matrixBaris[$ds][$kb]) && $this->matrixBaris[$ds][$kb] !== '') {
                $nama = $this->matrixBaris[$ds][$kb];
            }
            return array('key' => 'KAB', 'out' => array('nama' => $nama));
        }

        $id = ctype_digit((string) $suffix) ? (int) $suffix : null;
        if ($level === 'kap' || $level === 'tpk' || $level === 'sasaran' || $level === 'kb' || $level === 'kb_keguguran') {
            // Pencocokan langsung via lookup BPS jika suffix 7 digit (kode BPS Kapanewon)
            if (strlen((string)$suffix) === 7 && ctype_digit((string)$suffix) && isset($this->matrixRef['kap_by_bps'][(string)$suffix])) {
                $kapItem = $this->matrixRef['kap_by_bps'][(string)$suffix];
                $rid = (int)$kapItem['id'];
                return array('key' => 'K' . $rid, 'out' => array('nama' => $kapItem['nama']));
            }
            if ($id !== null && isset($this->matrixRef['kap'][$id])) {
                return array('key' => 'K' . $id, 'out' => array('nama' => $this->matrixRef['kap'][$id]));
            }
            $nb = isset($this->matrixBaris[$ds][$kb]) ? $this->matrixBaris[$ds][$kb] : null;
            if ($nb !== null) {
                foreach ($this->matrixRef['kap'] as $rid => $rnm) {
                    if (strcasecmp((string) $rnm, (string) $nb) === 0) {
                        return array('key' => 'K' . $rid, 'out' => array('nama' => $rnm));
                    }
                }
            }
            return null;
        }

        // 'kal', 'det', dan 'tpk'-kalurahan: acuan ref_kalurahan
        // Pencocokan langsung via lookup BPS jika suffix 10 digit (kode BPS Kalurahan)
        if (strlen((string)$suffix) === 10 && ctype_digit((string)$suffix) && isset($this->matrixRef['kal_by_bps'][(string)$suffix])) {
            $kalRow = $this->matrixRef['kal_by_bps'][(string)$suffix];
            $rid = (int)$kalRow['id'];
            return array('key' => 'L' . $rid, 'out' => $this->matrixKalOut($kalRow));
        }
        if ($id !== null && isset($this->matrixRef['kal'][$id])) {
            return array('key' => 'L' . $id, 'out' => $this->matrixKalOut($this->matrixRef['kal'][$id]));
        }
        $nb = isset($this->matrixBaris[$ds][$kb]) ? $this->matrixBaris[$ds][$kb] : null;
        if ($nb !== null) {
            foreach ($this->matrixRef['kal'] as $rid => $row) {
                if (strcasecmp((string) $row['nama'], (string) $nb) === 0) {
                    return array('key' => 'L' . $rid, 'out' => $this->matrixKalOut($row));
                }
            }
        }
        return null;
    }

    private function matrixKalOut($k)
    {
        return array(
            'nama_key' => $k['nama_key'],
            'kap_nm' => isset($this->matrixRef['kap'][(int) $k['kapanewon_id']])
                ? $this->matrixRef['kap'][(int) $k['kapanewon_id']] : null,
            'puskesmas' => isset($k['puskesmas']) ? $k['puskesmas'] : null,
            'kecamatan_raw' => isset($k['kecamatan_legacy']) ? $k['kecamatan_legacy'] : null,
            'kode_bps' => isset($k['kode_bps']) ? (string)$k['kode_bps'] : '',
        );
    }

    private function compressKey($key)
    {
        return preg_replace('/(.)\1+/', '$1', strtoupper((string)$key));
    }

    // --- helper ----------------------------------------------------------------

    private function toRows($result)
    {
        if (is_string($result)) {
            $result = json_decode($result, true);
        }
        if (!is_array($result)) {
            return array();
        }
        $out = array();
        foreach ($result as $r) {
            $out[] = (array)$r; // dbFwSelectAndReturnAll(asArray=true) mengirim stdClass
        }
        return $out;
    }

    private function num($v)
    {
        return $v === null ? null : (float)$v;
    }

    private function int($v)
    {
        return $v === null ? null : (int)$v;
    }
}
