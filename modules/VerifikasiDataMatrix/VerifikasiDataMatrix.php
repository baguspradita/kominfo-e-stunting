<?php

class VerifikasiDataMatrix extends Database
{
    public function __construct($public = null)
    {
        $params = !empty($_POST) ? $_POST : $_GET;
        $isPublic = ($public === null)
            ? (isset($params['option']) && $params['option'] === 'PUBLIC')
            : (bool)$public;

        if ($isPublic) {
            parent::__construct(true);
        } else {
            parent::__construct();
        }
    }

    private function getParams()
    {
        return !empty($_POST) ? $_POST : $_GET;
    }

    private function baseSql($instansi)
    {
        $sql = "SELECT a.id_data_pilah,
                       a.kode_data_pilah,
                       a.judul_data_pilah,
                       a.kode_instansi,
                       a.instansi,
                       a.header_baris
                FROM data_pilah a
                WHERE a.aktif = 1";
        if ($instansi !== '' && $instansi !== 'all' && $instansi !== '0') {
            $sql .= " AND a.kode_instansi = :instansi";
        }
        return $sql;
    }

    private function buildSqlSearchingCriteria($keywords, $findField, &$params)
    {
        $arrayKata = explode(' ', strtolower($keywords));
        $queryCriteria = [];
        $i = 0;
        foreach ($arrayKata as $hasil) {
            $hasil = trim($hasil);
            if ($hasil === '') continue;
            $criteria = [];
            foreach ($findField as $fieldName) {
                $paramName = 'search_' . $i++;
                $criteria[] = "LOWER($fieldName) LIKE :$paramName";
                $params[$paramName] = '%' . $hasil . '%';
            }
            if (!empty($criteria)) {
                $queryCriteria[] = '(' . implode(' OR ', $criteria) . ')';
            }
        }
        return implode(' AND ', $queryCriteria);
    }

    public function admin_list()
    {
        $params = $this->getParams();
        $tipeMatriks = isset($params['data']) ? trim((string)$params['data']) : 'all';
        $sqlParams = [];
        $findField = ['judul_data_pilah', 'kode_data_pilah', 'instansi'];

        $where = ' WHERE a.aktif = 1';
        if (in_array($tipeMatriks, ['Kapanewon', 'Kalurahan'], true)) {
            $where .= ' AND a.header_baris = :tipe_matriks';
            $sqlParams['tipe_matriks'] = $tipeMatriks;
        }

        if (isset($params['search']) && isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where .= ' AND ' . $criteria;
            }
        }

        $countSql = 'SELECT COUNT(*) FROM data_pilah a' . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = "SELECT a.id_data_pilah, a.kode_data_pilah, a.judul_data_pilah, a.kode_instansi, a.instansi, a.header_baris FROM data_pilah a" . $where;
        $sql .= ' ORDER BY a.id_data_pilah ASC';

        if (isset($params['start']) && isset($params['length'])) {
            $start = (int)$params['start'];
            $limit = (int)$params['length'];
            if ($limit === -1) {
                $limit = 100000;
            }
            $sql .= " LIMIT $start,$limit";
        }

        $rows = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);

        $array = [];
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $count;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = is_array($rows) ? $rows : [];
        echo json_encode($array);
    }

    public function admin_instansi()
    {
        $sql = "SELECT id_instansi, nama_instansi FROM ref_instansi ORDER BY CAST(id_instansi AS UNSIGNED) ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($rows) ? $rows : []]);
    }

    public function admin_tahun()
    {
        $sql = "SELECT id_tahun, tahun, semester FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC, semester DESC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        $items = [];
        $tahun = [];
        foreach ((array)$rows as $row) {
            $th = (int)$row->tahun;
            $sem = isset($row->semester) ? (int)$row->semester : 1;
            $items[] = array(
                'id_tahun' => (int)$row->id_tahun,
                'tahun' => $th,
                'semester' => $sem,
                'kode_periode' => $th . '-' . $sem,
                'label' => 'Tahun ' . $th . ' Semester ' . $sem
            );
            $tahun[] = $th;
        }
        echo json_encode([
            'success' => true,
            'result' => $items,
            'items' => $items,
            'tahun' => array_values(array_unique($tahun))
        ]);
    }

    private function inserBaris($kodeDataPilah)
    {
        $sqlCek = "SELECT COUNT(*) FROM data_pilah_baris WHERE kode_data_pilah = :kode";
        $hasil = (int)$this->dbDataGetValue($sqlCek, ['kode' => $kodeDataPilah]);
        if ($hasil > 0) {
            return;
        }

        $kec = [];
        $kapRows = (array)$this->dbDataSelectAndReturnAll('SELECT nama FROM ref_kapanewon ORDER BY nama', [], true);
        foreach ($kapRows as $kr) {
            $kr = (array)$kr;
            if (isset($kr['nama']) && $kr['nama'] !== '') {
                $kec[] = $kr['nama'];
            }
        }
        if (empty($kec)) {
            // fallback lama bila master wilayah kosong
            $kec = [
                'Berbah', 'Cangkringan', 'Depok', 'Gamping', 'Godean',
                'Kalasan', 'Minggar', 'Mlati', 'Moyudan', 'Ngaglik',
                'Ngemplak', 'Pakem', 'Prambanan', 'Sayegan', 'Sleman',
                'Tempel', 'Turi'
            ];
        }
        $sqlInsert = "INSERT IGNORE INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
                      VALUES (:kode, :urut, :kode_baris, :nama, 1)";
        $urut = 1;
        foreach ($kec as $val) {
            $kodeLast = ($urut < 10) ? "0$urut" : (string)$urut;
            $this->dbDataExecute($sqlInsert, [
                'kode' => $kodeDataPilah,
                'urut' => $urut,
                'kode_baris' => $kodeDataPilah . '.' . $kodeLast,
                'nama' => $val
            ]);
            $urut++;
        }
    }

    /**
     * Sisipkan key 'kapanewon' (ref_kalurahan JOIN ref_kapanewon, via suffix
     * kode_baris '<ds>.<id>') SEBELUM 'nama_baris' pada dataset ber-level
     * Kalurahan. Kolom ini murni informasional: tidak pernah ditulis/dibaca
     * sebagai sel. Mengeset &$tampilkanKapanewon utk frontend.
     */
    private function lengkapiKapanewonKalurahan($data, $kodeDataPilah, &$tampilkanKapanewon)
    {
        $tampilkanKapanewon = false;
        if (!is_array($data) || count($data) === 0) {
            return $data;
        }
        $hdr = trim((string) $this->dbDataGetValue(
            'SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :k', array('k' => $kodeDataPilah)));
        if ($hdr !== 'Kalurahan') {
            return $data;
        }
        $tampilkanKapanewon = true;
        $peta = array();
        $rows = (array) $this->dbDataSelectAndReturnAll(
            'SELECT l.id, k.nama FROM ref_kalurahan l JOIN ref_kapanewon k ON k.id = l.kapanewon_id',
            array(), true);
        foreach ($rows as $r) {
            $r = (array) $r;
            $peta[(string) $r['id']] = $r['nama'];
        }
        $out = array();
        foreach ($data as $baris) {
            $row = (array) $baris;
            $kb = isset($row['kode_baris']) ? (string) $row['kode_baris'] : '';
            $id = (strpos($kb, '.') !== false) ? substr($kb, strrpos($kb, '.') + 1) : '';
            $new = array();
            foreach ($row as $key => $val) {
                if ($key === 'nama_baris') {
                    $new['kapanewon'] = isset($peta[$id]) ? $peta[$id] : '';
                }
                $new[$key] = $val;
            }
            $out[] = $new;
        }
        return $out;
    }

    public function admin_getDataFormat()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        if ($kodeDataPilah === '') {
            echo json_encode(['success' => false, 'msg' => 'kode_data_pilah tidak ditemukan']);
            return;
        }

        $this->inserBaris($kodeDataPilah);

        $sqlGenerate = "SELECT genQueryDataPilah(:kode, :th, :th2)";
        $sqlHasil = $this->dbDataGetValue($sqlGenerate, [
            'kode' => $kodeDataPilah,
            'th' => $tahun,
            'th2' => $tahun
        ]);
        if ($sqlHasil === null || $sqlHasil === false || $sqlHasil === '') {
            echo json_encode(['success' => false, 'msg' => 'gagal generate query data pilah']);
            return;
        }

        $sqlKolom = "SELECT a.kode_kolom, a.header_kolom, a.nama_kolom, a.tipe_kolom,
                            (SELECT COUNT(*) FROM data_pilah_kolom
                              WHERE kode_data_pilah = :k1 AND header_kolom = a.header_kolom) colspan,
                            (SELECT COUNT(*) FROM data_pilah_kolom
                              WHERE kode_data_pilah = :k2) colspanTahun,
                            (SELECT COUNT(*) FROM (SELECT header_kolom FROM data_pilah_kolom
                               WHERE kode_data_pilah = :k4 GROUP BY header_kolom) xx) + 1 rowspan
                     FROM data_pilah_kolom a
                     WHERE a.kode_data_pilah = :k3 AND a.aktif = 1
                     ORDER BY a.kode_kolom ASC";
        $koloms = $this->dbDataSelectAndReturnAll($sqlKolom, [
            'k1' => $kodeDataPilah,
            'k2' => $kodeDataPilah,
            'k3' => $kodeDataPilah,
            'k4' => $kodeDataPilah
        ], true);
        if (!is_array($koloms)) {
            $koloms = [];
        }

        $namaKolomArr = [];
        foreach ($koloms as $val) {
            $namaKolomArr[str_replace('.', '_', $val->kode_kolom)] = [
                'nama' => $val->nama_kolom,
                'header' => $val->header_kolom ? $val->header_kolom : '',
                'tipe' => $val->tipe_kolom ? $val->tipe_kolom : ''
            ];
        }

        $data = $this->dbDataSelectAndReturnAll($sqlHasil, null, true);
        $tampilkanKapanewon = false;
        $data = $this->lengkapiKapanewonKalurahan($data, $kodeDataPilah, $tampilkanKapanewon);

        echo json_encode([
            'success' => true,
            'kolom' => $namaKolomArr,
            'koloms_raw' => $koloms,
            'tampilkan_kapanewon' => $tampilkanKapanewon,
            'result' => is_array($data) ? $data : []
        ]);
    }

    public function admin_getVerifStatus()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $rawTahun = isset($params['tahun']) ? trim((string)$params['tahun']) : (isset($params['thun']) ? trim((string)$params['thun']) : '');
        $semester = isset($params['semester']) ? (int)$params['semester'] : 0;
        if (strpos($rawTahun, '-') !== false) {
            $parts = explode('-', $rawTahun);
            $tahun = (int)$parts[0];
            if ($semester <= 0 && isset($parts[1])) {
                $semester = (int)$parts[1];
            }
        } else {
            $tahun = (int)$rawTahun;
        }

        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'parameter tidak lengkap']);
            return;
        }
        if ($semester <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahun]
            );
            $semester = $semDb ? (int)$semDb : 1;
        }
        $sql = "SELECT COUNT(*) FROM data_pilah_verifikasi
                WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1";
        $count = (int)$this->dbDataGetValue($sql, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);

        // Ambil operator_status
        $opSql = "SELECT operator_status FROM data_pilah_verifikasi
                  WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester LIMIT 1";
        $operatorStatus = (int)$this->dbDataGetValue($opSql, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);

        echo json_encode([
            'success' => true,
            'is_verified' => $count > 0 ? 1 : 0,
            'operator_status' => $operatorStatus,
            'tahun' => $tahun,
            'semester' => $semester
        ]);
    }

    public function admin_toggleVerif()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $rawTahun = isset($params['tahun']) ? trim((string)$params['tahun']) : (isset($params['thun']) ? trim((string)$params['thun']) : '');
        $semester = isset($params['semester']) ? (int)$params['semester'] : 0;
        if (strpos($rawTahun, '-') !== false) {
            $parts = explode('-', $rawTahun);
            $tahun = (int)$parts[0];
            if ($semester <= 0 && isset($parts[1])) {
                $semester = (int)$parts[1];
            }
        } else {
            $tahun = (int)$rawTahun;
        }

        $isVerified = isset($params['is_verified']) ? (int)$params['is_verified'] : 0;
        $idInstansi = isset($params['id_instansi']) ? (int)$params['id_instansi'] : 0;
        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'parameter tidak lengkap']);
            return;
        }
        if ($semester <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahun]
            );
            $semester = $semDb ? (int)$semDb : 1;
        }
        if ($isVerified !== 0 && $isVerified !== 1) {
            $isVerified = 0;
        }

        $sql = "INSERT INTO data_pilah_verifikasi (kode_data_pilah, tahun, semester, is_verified, verified_at, id_instansi, verified_by)
                VALUES (:kode, :tahun, :semester, :is_verified, NOW(), :id_instansi, :verified_by)
                ON DUPLICATE KEY UPDATE is_verified = :is_verified2, verified_at = NOW(), id_instansi = :id_instansi2, verified_by = :verified_by2";

        $os = new Os();
        $userId = '';
        $userData = json_decode($os->getUserData());
        if ($userData && isset($userData->user_id)) {
            $userId = (string)$userData->user_id;
        }

        if ($this->dbDataExecute($sql, [
            'kode' => $kodeDataPilah,
            'tahun' => $tahun,
            'semester' => $semester,
            'is_verified' => $isVerified,
            'is_verified2' => $isVerified,
            'id_instansi' => $idInstansi,
            'id_instansi2' => $idInstansi,
            'verified_by' => $userId,
            'verified_by2' => $userId
        ]) === false) {
            echo json_encode(['success' => false, 'msg' => 'Gagal menyimpan status verifikasi']);
            return;
        }

        echo json_encode(['success' => true]);
    }

    public function admin_updateDataFormat()
    {
        $params = $this->getParams();
        $data = isset($params['data']) ? $params['data'] : [];
        // Kompromi transport: sel bisa datang via 1 param JSON `cells` (POST).
        if (isset($params['cells']) && is_string($params['cells']) && $params['cells'] !== '') {
            $cellsDec = json_decode($params['cells'], true);
            if (is_array($cellsDec)) {
                foreach ($cellsDec as $ck => $cv) {
                    if (!array_key_exists($ck, $data)) {
                        $data[$ck] = $cv;
                    }
                }
            }
        }
        $tahun = isset($data['thun']) ? (int)$data['thun'] : 0;
        $kodeDataPilah = isset($data['kode_data_pilah']) ? (string)$data['kode_data_pilah'] : '';
        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo '{"success":false, "msg":"Parameter tidak lengkap"}';
            return;
        }

        $sqlCekVerif = "SELECT COUNT(*) FROM data_pilah_verifikasi
                        WHERE kode_data_pilah = :kode AND tahun = :tahun AND is_verified = 1";
        $isVerif = (int)$this->dbDataGetValue($sqlCekVerif, ['kode' => $kodeDataPilah, 'tahun' => $tahun]);
        if ($isVerif > 0) {
            echo '{"success":false, "msg":"Data ini sudah diverifikasi dan tidak dapat diedit lagi."}';
            return;
        }

        $getBaris = "SELECT SUBSTRING_INDEX(kode_baris, '.', -1) id_baris
                     FROM data_pilah_baris WHERE kode_data_pilah = :kode ORDER BY IFNULL(kapanewon_id, 0) ASC, kode_baris ASC";
        $getKolom = "SELECT SUBSTRING_INDEX(kode_kolom, '.', -1) id_kolom
                     FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom ASC";
        $baris = $this->dbDataSelectAndReturnAll($getBaris, ['kode' => $kodeDataPilah], true);
        $koloms = $this->dbDataSelectAndReturnAll($getKolom, ['kode' => $kodeDataPilah], true);

        $i = 0;
        foreach ((array)$baris as $key) {
            $kodei = $key->id_baris;
            $kodeBaris = "$kodeDataPilah.$kodei";

            foreach ((array)$koloms as $keyKolom) {
                $kodeA = $keyKolom->id_kolom;
                $kodeKolom = "$kodeDataPilah.$kodeA";
                $indexData = $kodeDataPilah . "_" . $kodeA . "_" . $tahun . "_" . $i;
                // terima varian lowercase alias dari browser (lihat FormatData)
                if (!isset($data[$indexData])) {
                    $lower = strtolower($indexData);
                    if (isset($data[$lower])) {
                        $indexData = $lower;
                    }
                }
                if (!isset($data[$indexData])) {
                    continue;
                }
                $val = $data[$indexData];
                if (!is_numeric($val)) {
                    $val = 0;
                }
                $sqlCek = "SELECT COUNT(*) FROM data_pilah_cell
                           WHERE tahun = :tahun AND kode_data_pilah = :kode
                             AND kode_kolom = :kode_kolom AND kode_baris = :kode_baris";
                $hasil = (int)$this->dbDataGetValue($sqlCek, [
                    'tahun' => $tahun,
                    'kode' => $kodeDataPilah,
                    'kode_kolom' => $kodeKolom,
                    'kode_baris' => $kodeBaris
                ]);
                if ($hasil == 0) {
                    $sql = "INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_kolom, kode_baris, val)
                            VALUES (:tahun, :kode, :kode_kolom, :kode_baris, :val)";
                } else {
                    $sql = "UPDATE data_pilah_cell SET val = :val
                            WHERE tahun = :tahun AND kode_data_pilah = :kode
                              AND kode_kolom = :kode_kolom AND kode_baris = :kode_baris";
                }
                $this->dbDataExecute($sql, [
                    'tahun' => $tahun,
                    'kode' => $kodeDataPilah,
                    'kode_kolom' => $kodeKolom,
                    'kode_baris' => $kodeBaris,
                    'val' => $val
                ]);
            }
            $i++;
        }

        echo '{"success":true}';
    }
}
