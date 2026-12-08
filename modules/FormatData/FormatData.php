<?php

class FormatData extends Database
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

    private function getCurrentUserId()
    {
        return $this->getUserLogin();
    }

    private function isAdminUser()
    {
        $userId = $this->getCurrentUserId();
        if ($userId === '') {
            return false;
        }
        if ($userId === 'admin') {
            return true;
        }
        $val = $this->dbFwGetValue("SELECT isadmin FROM users WHERE user_id = :uid LIMIT 1", ['uid' => $userId]);
        return (string)$val === '1';
    }

    private function getUserScopeInstansi()
    {
        $userId = $this->getCurrentUserId();
        if ($userId === '') {
            return [];
        }
        $rows = $this->dbDataSelectAndReturnAll(
            "SELECT DISTINCT id_instansi FROM user_has_instansi WHERE user_id = :uid",
            ['uid' => $userId],
            true
        );
        $ids = [];
        foreach ((array)$rows as $row) {
            $ids[] = is_object($row) ? $row->id_instansi : $row['id_instansi'];
        }
        return $ids;
    }

    private function scopeFilter(&$bind)
    {
        $ids = $this->getUserScopeInstansi();
        if (!$ids) {
            return ' AND 1 = 0';
        }
        $ph = [];
        foreach (array_values($ids) as $i => $id) {
            $k = 'scope_' . $i;
            $ph[] = ':' . $k;
            $bind[$k] = $id;
        }
        return ' AND a.kode_instansi IN (' . implode(', ', $ph) . ')';
    }

    private function scopeFilterRefInstansi(&$bind)
    {
        $ids = $this->getUserScopeInstansi();
        if (!$ids) {
            return ' WHERE 1 = 0';
        }
        $ph = [];
        foreach (array_values($ids) as $i => $id) {
            $k = 'scope_' . $i;
            $ph[] = ':' . $k;
            $bind[$k] = $id;
        }
        return ' WHERE id_instansi IN (' . implode(', ', $ph) . ')';
    }

    private function isDataInScope($kodeDataPilah)
    {
        if ($this->isAdminUser()) {
            return true;
        }
        $userId = $this->getCurrentUserId();
        $own = $this->dbDataGetValue(
            "SELECT COUNT(*) FROM data_pilah
             WHERE kode_data_pilah = :kode AND kode_instansi IN (
                SELECT DISTINCT id_instansi FROM user_has_instansi WHERE user_id = :uid)",
            ['kode' => $kodeDataPilah, 'uid' => $userId]
        );
        return (int)$own > 0;
    }

    private function listBaseWhere(&$bind)
    {
        $tipe = isset($this->params['data']) ? trim((string)$this->params['data']) : 'all';
        if (in_array($tipe, ['Kapanewon', 'Kalurahan'], true)) {
            $bind['tipe_matriks'] = $tipe;
        }
    }

    private function buildListSql(&$bind)
    {
        $sql = "SELECT a.id_data_pilah AS id_data_pilah,
                       a.kode_data_pilah,
                       a.judul_data_pilah,
                       a.kode_instansi,
                       a.instansi,
                       a.header_baris
                FROM data_pilah a
                WHERE a.aktif = 1";
        $this->listBaseWhere($bind);
        if ($tipe = $bind['tipe_matriks'] ?? null) {
            $sql .= " AND a.header_baris = :tipe_matriks";
        }
        if (!$this->isAdminUser()) {
            $sql .= $this->scopeFilter($bind);
        }
        return $sql;
    }

    public function admin_list()
    {
        $this->params = $this->getParams();
        $bind = [];
        $sql = $this->buildListSql($bind);

        $countSql = 'SELECT COUNT(*) FROM (' . $sql . ') AS a';
        $count = (int)$this->dbDataGetValue($countSql, $bind);

        $findField = ['judul_data_pilah', 'kode_data_pilah', 'instansi'];
        if (isset($this->params['search']) && isset($this->params['search']['value']) && trim($this->params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($this->params['search']['value'], $findField, $bind);
            if ($criteria !== '') {
                $sql .= ' AND ' . $criteria;
            }
        }

        $filteredCount = (int)$this->dbDataGetValue('SELECT COUNT(*) FROM (' . $sql . ') AS a', $bind);

        $sql .= ' ORDER BY a.id_data_pilah DESC';

        if (isset($this->params['start']) && isset($this->params['length'])) {
            $start = (int)$this->params['start'];
            $limit = (int)$this->params['length'];
            if ($limit === -1) {
                $limit = 100000;
            }
            $sql .= " LIMIT $start,$limit";
        }

        $rows = $this->dbDataSelectAndReturnAll($sql, $bind, true);

        $array = [];
        $array['draw'] = isset($this->params['draw']) ? (int)$this->params['draw'] : 1;
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $filteredCount;
        $array['data'] = is_array($rows) ? $rows : [];
        echo json_encode($array);
    }

    public function admin_checkUser()
    {
        $isAdmin = $this->isAdminUser();
        $userId = $this->getCurrentUserId();
        
        $result = [
            'is_admin' => $isAdmin,
            'user_id' => $userId
        ];
        
        if (!$isAdmin) {
            $ids = $this->getUserScopeInstansi();
            $instansi = [];
            if ($ids) {
                $ph = [];
                $placeholders = [];
                foreach ($ids as $i => $id) {
                    $k = 'scope_' . $i;
                    $ph[$k] = $id;
                    $placeholders[] = ':' . $k;
                }
                $sql = "SELECT id_instansi, nama_instansi FROM ref_instansi WHERE id_instansi IN (" . implode(',', $placeholders) . ")";
                $rows = $this->dbDataSelectAndReturnAll($sql, $ph, true);
                foreach ((array)$rows as $row) {
                    $instansi[] = is_object($row) ? (array)$row : $row;
                }
            }
            $result['instansi'] = $instansi;
            $result['instansi_ids'] = $ids;
        }
        
        echo json_encode(['success' => true, 'result' => $result]);
    }

    public function admin_instansi()
    {
        $sql = "SELECT id_instansi, nama_instansi FROM ref_instansi";
        $bind = null;
        if (!$this->isAdminUser()) {
            $bind = [];
            $sql .= $this->scopeFilterRefInstansi($bind);
        }
        $sql .= " ORDER BY CAST(id_instansi AS UNSIGNED) ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, $bind, true);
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

        $rows = (array)$this->dbDataSelectAndReturnAll('SELECT id, kode_bps, nama FROM ref_kapanewon ORDER BY id ASC', [], true);
        if (empty($rows)) {
            // fallback lama bila master wilayah kosong
            $fallback = [
                'Berbah', 'Cangkringan', 'Depok', 'Gamping', 'Godean',
                'Kalasan', 'Minggar', 'Mlati', 'Moyudan', 'Ngaglik',
                'Ngemplak', 'Pakem', 'Prambanan', 'Sayegan', 'Sleman',
                'Tempel', 'Turi'
            ];
            $sqlInsertOld = "INSERT IGNORE INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
                             VALUES (:kode, :urut, :kode_baris, :nama, 1)";
            $urut = 1;
            foreach ($fallback as $val) {
                $kodeLast = ($urut < 10) ? "0$urut" : (string)$urut;
                $this->dbDataExecute($sqlInsertOld, [
                    'kode' => $kodeDataPilah,
                    'urut' => $urut,
                    // Opsi 2 DB: kode_baris tidak lagi menyertakan prefix DS.
                    'kode_baris' => $kodeLast,
                    'nama' => $val
                ]);
                $urut++;
            }
            return;
        }

        $sqlInsert = "INSERT IGNORE INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif, kapanewon_id)
                      VALUES (:kode, :urut, :kode_baris, :nama, 1, :kapanewon_id)";
        $urut = 1;
        foreach ($rows as $r) {
            $r = (array)$r;
            $kodeBps = !empty($r['kode_bps']) ? (string)$r['kode_bps'] : (($urut < 10) ? "0$urut" : (string)$urut);
            $this->dbDataExecute($sqlInsert, [
                'kode' => $kodeDataPilah,
                'urut' => $urut,
                // Opsi 2 DB: kode_baris tidak lagi menyertakan prefix DS.
                'kode_baris' => $kodeBps,
                'nama' => $r['nama'],
                'kapanewon_id' => isset($r['id']) ? (int)$r['id'] : $urut
            ]);
            $urut++;
        }
    }

    private function masterKapanewonNames()
    {
        $names = [];
        $rows = (array)$this->dbDataSelectAndReturnAll('SELECT nama FROM ref_kapanewon ORDER BY id ASC', [], true);
        foreach ($rows as $r) {
            $r = (array)$r;
            if (isset($r['nama']) && $r['nama'] !== '') {
                $names[] = $r['nama'];
            }
        }
        return $names;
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

        $rows = (array) $this->dbDataSelectAndReturnAll(
            'SELECT l.id, l.kode_bps, l.nama, l.nama_key, l.kapanewon_id, k.nama AS kapanewon_nama
               FROM ref_kalurahan l
               JOIN ref_kapanewon k ON k.id = l.kapanewon_id',
            array(), true);

        $byId = array();
        $byBps = array();
        $byKey = array();
        $byNama = array();
        $byKapId = array();

        foreach ($rows as $r) {
            $r = (array) $r;
            $kapNama = isset($r['kapanewon_nama']) ? (string)$r['kapanewon_nama'] : '';
            $byId[(string) $r['id']] = $kapNama;
            if (!empty($r['kode_bps'])) {
                $byBps[(string) $r['kode_bps']] = $kapNama;
            }
            if (!empty($r['nama_key'])) {
                $byKey[strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$r['nama_key']))] = $kapNama;
            }
            if (!empty($r['nama'])) {
                $byNama[strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$r['nama']))] = $kapNama;
            }
            if (!empty($r['kapanewon_id'])) {
                $byKapId[(int) $r['kapanewon_id']] = $kapNama;
            }
        }

        $out = array();
        foreach ($data as $baris) {
            $row = (array) $baris;
            $kb = isset($row['kode_baris']) ? (string) $row['kode_baris'] : '';
            // Opsi 2 DB: kode_baris sudah langsung berisi kode BPS (tanpa prefix DS.)
            $id = $kb;
            $nb = isset($row['nama_baris']) ? trim((string)$row['nama_baris']) : '';
            $nbKey = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $nb));

            // Cocokkan kalurahan via: 1) kode_bps, 2) nama_key / nama, 3) kapanewon_id, 4) legacy id suffix
            $kapanewon = '';
            if (isset($row['kode_bps']) && isset($byBps[(string)$row['kode_bps']])) {
                $kapanewon = $byBps[(string)$row['kode_bps']];
            } elseif ($id !== '' && strlen($id) === 10 && isset($byBps[$id])) {
                $kapanewon = $byBps[$id];
            } elseif ($nbKey !== '' && isset($byKey[$nbKey])) {
                $kapanewon = $byKey[$nbKey];
            } elseif ($nbKey !== '' && isset($byNama[$nbKey])) {
                $kapanewon = $byNama[$nbKey];
            } elseif (isset($row['kapanewon_id']) && isset($byKapId[(int)$row['kapanewon_id']])) {
                $kapanewon = $byKapId[(int)$row['kapanewon_id']];
            } elseif ($id !== '' && isset($byId[$id])) {
                $kapanewon = $byId[$id];
            }

            $new = array();
            foreach ($row as $key => $val) {
                if ($key === 'nama_baris') {
                    $new['kapanewon'] = $kapanewon;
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

        if ($tahun <= 0) {
            $tahun = (int)date('Y');
        }
        if ($semester <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahun]
            );
            $semester = $semDb ? (int)$semDb : 1;
        }

        if ($kodeDataPilah === '') {
            echo json_encode(['success' => false, 'msg' => 'kode_data_pilah tidak ditemukan']);
            return;
        }

        if (!$this->isDataInScope($kodeDataPilah)) {
            echo json_encode(['success' => false, 'msg' => 'Akses ditolak: data di luar otoritas instansi Anda']);
            return;
        }

        $this->inserBaris($kodeDataPilah);

        $sqlKolom = "SELECT a.kode_kolom, a.header_kolom, a.nama_kolom, a.tipe_kolom,
                            (SELECT COUNT(*) FROM data_pilah_kolom
                              WHERE kode_data_pilah = :k1 AND header_kolom = a.header_kolom) colspan,
                            (SELECT COUNT(*) FROM data_pilah_kolom
                              WHERE kode_data_pilah = :k2) colspanTahun
                     FROM data_pilah_kolom a
                     WHERE a.kode_data_pilah = :k3 AND a.aktif = 1
                     ORDER BY a.kode_kolom ASC";
        $koloms = $this->dbDataSelectAndReturnAll($sqlKolom, [
            'k1' => $kodeDataPilah,
            'k2' => $kodeDataPilah,
            'k3' => $kodeDataPilah
        ], true);
        if (!is_array($koloms)) {
            $koloms = [];
        }

        $this->normalizeKolomsTipe($koloms, $kodeDataPilah);

        $namaKolomArr = [];
        foreach ($koloms as $val) {
            $keyOrig = str_replace('.', '_', $val->kode_kolom);
            $keyLower = strtolower($keyOrig);
            $colMeta = [
                'nama' => $val->nama_kolom,
                'header' => $val->header_kolom ? $val->header_kolom : '',
                'tipe' => $val->tipe_kolom ? $val->tipe_kolom : ''
            ];
            $namaKolomArr[$keyOrig] = $colMeta;
            $namaKolomArr[$keyLower] = $colMeta;
        }

        // Query baris data pilah
        $baris = $this->dbDataSelectAndReturnAll(
            "SELECT tb.kode_data_pilah, tb.kode_baris, tb.nama_baris
             FROM data_pilah_baris tb
             WHERE tb.kode_data_pilah = :kode
             ORDER BY IFNULL(tb.kapanewon_id, 0) ASC, tb.kode_baris ASC",
            ['kode' => $kodeDataPilah],
            true
        );

        // Query sel data pilah sesuai tahun DAN semester
        $cellRows = $this->dbDataSelectAndReturnAll(
            "SELECT kode_baris, kode_kolom, val
             FROM data_pilah_cell
             WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester",
            ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester],
            true
        );
        $cellMap = [];
        if (is_array($cellRows)) {
            foreach ($cellRows as $c) {
                $c = (array)$c;
                $cellMap[$c['kode_baris'] . '|' . $c['kode_kolom']] = $c['val'];
            }
        }

        $data = [];
        if (is_array($baris)) {
            foreach ($baris as $b) {
                $b = (array)$b;
                $row = [
                    'kode_data_pilah' => $b['kode_data_pilah'],
                    'kode_baris' => $b['kode_baris'],
                    'nama_baris' => $b['nama_baris']
                ];
                foreach ($koloms as $k) {
                    $k = (array)$k;
                    $alias = strtolower(str_replace(['.', ' '], ['_', ''], $k['kode_kolom'])) . '_' . $tahun;
                    $key = $b['kode_baris'] . '|' . $k['kode_kolom'];
                    $row[$alias] = isset($cellMap[$key]) ? $cellMap[$key] : null;
                }
                $data[] = $row;
            }
        }

        $tampilkanKapanewon = false;
        $data = $this->lengkapiKapanewonKalurahan($data, $kodeDataPilah, $tampilkanKapanewon);

        echo json_encode([
            'success' => true,
            'tahun' => $tahun,
            'semester' => $semester,
            'kode_periode' => $tahun . '-' . $semester,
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
        if (!$this->isDataInScope($kodeDataPilah)) {
            echo json_encode(['success' => false, 'msg' => 'Akses ditolak: data di luar otoritas instansi Anda']);
            return;
        }
        $sql = "SELECT COUNT(*) FROM data_pilah_verifikasi
                WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1";
        $count = (int)$this->dbDataGetValue($sql, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);
        $sql2 = "SELECT operator_status FROM data_pilah_verifikasi
                 WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester LIMIT 1";
        $opStatus = (int)$this->dbDataGetValue($sql2, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);
        echo json_encode([
            'success' => true,
            'is_verified' => $count > 0 ? 1 : 0,
            'operator_status' => $opStatus,
            'tahun' => $tahun,
            'semester' => $semester
        ]);
    }

    public function admin_statusVerifikasi()
    {
        return $this->admin_getVerifStatus();
    }

    public function admin_setOperatorStatus()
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
        $operatorStatus = isset($params['operator_status']) ? (int)$params['operator_status'] : 0;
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
        if ($operatorStatus !== 0 && $operatorStatus !== 1 && $operatorStatus !== 2) {
            $operatorStatus = 0;
        }
        $sql = "INSERT INTO data_pilah_verifikasi (kode_data_pilah, tahun, semester, operator_status, updated_at)
                VALUES (:kode, :tahun, :semester, :status, NOW())
                ON DUPLICATE KEY UPDATE operator_status = :status2, updated_at = NOW()";
        if ($this->dbDataExecute($sql, [
            'kode' => $kodeDataPilah,
            'tahun' => $tahun,
            'semester' => $semester,
            'status' => $operatorStatus,
            'status2' => $operatorStatus
        ]) === false) {
            echo json_encode(['success' => false, 'msg' => 'Gagal update status operator']);
            return;
        }
        echo json_encode(['success' => true]);
    }

    /**
     * Pastikan tipe_kolom persentase terisi dengan formula (persentase:PEMBILANG/PENYEBUT)
     * untuk kolom yang bernama '%' atau bertipe persentase.
     */
    private function normalizeKolomsTipe(&$koloms, $kodeDataPilah)
    {
        if (!is_array($koloms)) return;

        $byHeader = [];
        foreach ($koloms as $col) {
            $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
            $byHeader[$hdr][] = $col;
        }

        foreach ($koloms as $col) {
            $tipe = isset($col->tipe_kolom) ? trim((string)$col->tipe_kolom) : '';
            if ($tipe !== '' && $tipe !== '0' && $tipe !== 'biasa') {
                continue;
            }

            $nama = strtolower(trim((string)$col->nama_kolom));
            if ($nama === '%' || strpos($nama, 'persen') !== false) {
                $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
                $siblings = isset($byHeader[$hdr]) ? $byHeader[$hdr] : [];
                $pembilang = null;
                $penyebut = null;
                foreach ($siblings as $sib) {
                    $sibNama = strtolower(trim((string)$sib->nama_kolom));
                    if (strpos($sibNama, 'damping') !== false || strpos($sibNama, 'layan') !== false || strpos($sibNama, 'capai') !== false) {
                        $pembilang = (string)$sib->kode_kolom;
                    }
                    if (strpos($sibNama, 'sasaran') !== false || strpos($sibNama, 'target') !== false || strpos($sibNama, 'total') !== false) {
                        $penyebut = (string)$sib->kode_kolom;
                    }
                }

                if (!$pembilang || !$penyebut) {
                    $baseKode = (string)$col->kode_kolom;
                    foreach ($koloms as $sib) {
                        $sk = (string)$sib->kode_kolom;
                        if ($sk === $baseKode . '_pendampingan') $pembilang = $sk;
                        if ($sk === $baseKode . '_sasaran') $penyebut = $sk;
                    }
                }

                if ($pembilang && $penyebut) {
                    $newTipe = 'persentase:' . $pembilang . '/' . $penyebut;
                    $col->tipe_kolom = $newTipe;
                    $this->dbDataExecute(
                        "UPDATE data_pilah_kolom SET tipe_kolom = :tipe WHERE kode_data_pilah = :kode AND kode_kolom = :kk",
                        ['tipe' => $newTipe, 'kode' => $kodeDataPilah, 'kk' => $col->kode_kolom]
                    );
                }
            }
        }
    }

    /**
     * Hitung nilai persentase berdasarkan formula "persentase:PEMBILANG/PENYEBUT"
     */
    private function calculatePersenFormula($tipe, $rowValues, $tahun, $kodeDataPilah, $kodeBaris, $semester = 1)
    {
        if (stripos($tipe, 'persentase:') !== 0) {
            return null;
        }
        $formula = trim(substr($tipe, strlen('persentase:')));
        $parts = explode('/', $formula);
        if (count($parts) < 2) {
            return null;
        }

        $semester = (int)$semester > 0 ? (int)$semester : 1;
        $calcTokens = function ($tokenStr) use ($rowValues, $tahun, $kodeDataPilah, $kodeBaris, $semester) {
            $tokens = explode('+', $tokenStr);
            $sum = 0.0;
            $foundAny = false;
            foreach ($tokens as $tok) {
                $tok = trim($tok);
                if ($tok === '') continue;

                $val = null;
                $candidates = [
                    $tok,
                    strtolower($tok),
                    str_replace('.', '_', $tok),
                    strtolower(str_replace('.', '_', $tok)),
                    str_replace('_', '.', $tok),
                    strtolower(str_replace('_', '.', $tok))
                ];
                foreach ($candidates as $c) {
                    if (isset($rowValues[$c])) {
                        $val = (float)$rowValues[$c];
                        break;
                    }
                }

                if ($val === null) {
                    $sql = "SELECT val FROM data_pilah_cell
                            WHERE tahun = :tahun AND semester = :semester AND kode_data_pilah = :kode
                              AND (kode_kolom = :kk1 OR kode_kolom = :kk2 OR LOWER(kode_kolom) = LOWER(:kk3))
                              AND kode_baris = :kb LIMIT 1";
                    $dbVal = $this->dbDataGetValue($sql, [
                        'tahun' => $tahun,
                        'semester' => $semester,
                        'kode' => $kodeDataPilah,
                        'kk1' => $tok,
                        'kk2' => str_replace('_', '.', $tok),
                        'kk3' => $tok,
                        'kb' => $kodeBaris
                    ]);
                    if ($dbVal !== null && $dbVal !== false) {
                        $val = (float)$dbVal;
                    }
                }

                if ($val !== null) {
                    $sum += $val;
                    $foundAny = true;
                }
            }
            return ['sum' => $sum, 'found' => $foundAny];
        };

        $bil = $calcTokens($parts[0]);
        $sebut = $calcTokens($parts[1]);

        if ($sebut['found'] && $sebut['sum'] > 0) {
            return round(($bil['sum'] / $sebut['sum']) * 100, 2);
        } elseif ($sebut['found'] && $sebut['sum'] == 0) {
            return 0.0;
        }

        return null;
    }

    /**
     * Upsert cell ke data_pilah_cell dengan semester
     */
    private function upsertCell($tahun, $kodeDataPilah, $kodeKolom, $kodeBaris, $val, $semester = 1)
    {
        $semester = (int)$semester > 0 ? (int)$semester : 1;
        $sqlCek = "SELECT COUNT(*) FROM data_pilah_cell
                   WHERE tahun = :tahun AND semester = :semester AND kode_data_pilah = :kode
                     AND kode_kolom = :kk AND kode_baris = :kb";
        $hasil = (int)$this->dbDataGetValue($sqlCek, [
            'tahun' => $tahun,
            'semester' => $semester,
            'kode' => $kodeDataPilah,
            'kk' => $kodeKolom,
            'kb' => $kodeBaris
        ]);
        if ($hasil == 0) {
            $sql = "INSERT INTO data_pilah_cell (tahun, semester, kode_data_pilah, kode_kolom, kode_baris, val)
                    VALUES (:tahun, :semester, :kode, :kk, :kb, :val)";
        } else {
            $sql = "UPDATE data_pilah_cell SET val = :val
                    WHERE tahun = :tahun AND semester = :semester AND kode_data_pilah = :kode
                      AND kode_kolom = :kk AND kode_baris = :kb";
        }
        return $this->dbDataExecute($sql, [
            'tahun' => $tahun,
            'semester' => $semester,
            'kode' => $kodeDataPilah,
            'kk' => $kodeKolom,
            'kb' => $kodeBaris,
            'val' => $val
        ]);
    }

    public function admin_updateDataFormat()
    {
        $params = $this->getParams();
        $data = isset($params['data']) && is_array($params['data']) ? $params['data'] : [];
        // Sel matriks bisa dikirim terpisah via 1 param JSON `cells` (POST)
        // untuk menghindari batas URI (414) dan max_input_vars PHP.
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
        $rawTahun = isset($data['thun']) ? trim((string)$data['thun']) : (isset($data['tahun']) ? trim((string)$data['tahun']) : (isset($params['tahun']) ? trim((string)$params['tahun']) : ''));
        $semester = isset($data['semester']) ? (int)$data['semester'] : (isset($params['semester']) ? (int)$params['semester'] : 0);
        if (strpos($rawTahun, '-') !== false) {
            $parts = explode('-', $rawTahun);
            $tahun = (int)$parts[0];
            if ($semester <= 0 && isset($parts[1])) {
                $semester = (int)$parts[1];
            }
        } else {
            $tahun = (int)$rawTahun;
        }

        $kodeDataPilah = isset($data['kode_data_pilah']) ? (string)$data['kode_data_pilah'] : '';
        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'Data tidak lengkap']);
            return;
        }

        if ($semester <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahun]
            );
            $semester = $semDb ? (int)$semDb : 1;
        }

        if (!$this->isDataInScope($kodeDataPilah)) {
            echo json_encode(['success' => false, 'msg' => 'Akses ditolak: data di luar otoritas instansi Anda']);
            return;
        }

        // Catatan: gate verifikasi pada jalur Input Matriks sengaja DINONAKTIFKAN
        // sesuai keputusan user — tahun ber-data lama / sudah tercentang verifikasi
        // harus tetap dapat diedit. Bila sel yang disimpan ternyata periode ini sedang
        // terverifikasi, flag is_verified akan direset ke 0 setelah simpan sukses
        // sehingga reviewer perlu memverifikasi ulang (verified_at/verified_by
        // dibiarkan utuh sebagai jejak historis).
        $sqlCekVerif = "SELECT COUNT(*) FROM data_pilah_verifikasi
                        WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1";
        $isVerif = (int)$this->dbDataGetValue($sqlCekVerif, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);

        $getBaris = "SELECT b.kode_baris
                     FROM data_pilah_baris b WHERE b.kode_data_pilah = :kode ORDER BY IFNULL(b.kapanewon_id, 0) ASC, b.kode_baris ASC";
        $baris = $this->dbDataSelectAndReturnAll($getBaris, ['kode' => $kodeDataPilah], true);
        $getKolom = "SELECT kode_kolom, nama_kolom, header_kolom, tipe_kolom
                     FROM data_pilah_kolom WHERE kode_data_pilah = :kode AND aktif = 1 ORDER BY kode_kolom ASC";
        $koloms = $this->dbDataSelectAndReturnAll($getKolom, ['kode' => $kodeDataPilah], true);
        if (!is_array($baris) || !is_array($koloms)) {
            echo json_encode(['success' => false, 'msg' => 'Data pilah belum memiliki baris/kolom']);
            return;
        }

        $this->normalizeKolomsTipe($koloms, $kodeDataPilah);

        $i = 0;
        foreach ($baris as $key) {
            $kodeBaris = is_object($key) ? $key->kode_baris : $key['kode_baris'];
            $rowValues = [];

            // Pass 1: Baca dan simpan nilai yang dikirim dari browser
            foreach ($koloms as $col) {
                $kodeKolom = (string)$col->kode_kolom;
                $colKey = str_replace('.', '_', $kodeKolom);
                $shortKey = $kodeDataPilah . '_' . substr($kodeKolom, strrpos($kodeKolom, '.') + 1);

                $candidateKeys = [
                    $colKey . '_' . $tahun . '_' . $i,
                    strtolower($colKey . '_' . $tahun . '_' . $i),
                    $shortKey . '_' . $tahun . '_' . $i,
                    strtolower($shortKey . '_' . $tahun . '_' . $i),
                    $colKey . '_' . $tahun . '-' . $semester . '_' . $i,
                    strtolower($colKey . '_' . $tahun . '-' . $semester . '_' . $i)
                ];

                $valStr = null;
                foreach ($candidateKeys as $ck) {
                    if (isset($data[$ck])) {
                        $valStr = $data[$ck];
                        break;
                    }
                }

                if ($valStr !== null && trim((string)$valStr) !== '') {
                    $val = (float)str_replace(',', '.', $valStr);
                    $rowValues[$kodeKolom] = $val;
                    $rowValues[strtolower($kodeKolom)] = $val;
                    $rowValues[$colKey] = $val;
                    $rowValues[strtolower($colKey)] = $val;

                    $this->upsertCell($tahun, $kodeDataPilah, $kodeKolom, $kodeBaris, $val, $semester);
                }
            }

            // Pass 2: Auto-kalkulasi untuk kolom persentase jika nilainya kosong di form
            foreach ($koloms as $col) {
                $kodeKolom = (string)$col->kode_kolom;
                $tipe = isset($col->tipe_kolom) ? trim((string)$col->tipe_kolom) : '';
                if (stripos($tipe, 'persentase:') !== 0) continue;
                if (isset($rowValues[$kodeKolom])) continue;

                $calcVal = $this->calculatePersenFormula($tipe, $rowValues, $tahun, $kodeDataPilah, $kodeBaris, $semester);
                if ($calcVal !== null) {
                    $this->upsertCell($tahun, $kodeDataPilah, $kodeKolom, $kodeBaris, $calcVal, $semester);
                }
            }

            $i++;
        }

        // Auto-nonaktifkan verifikasi untuk (matriks, tahun, semester) ini bila sedang
        // dalam keadaan terverifikasi — sesuai kebijakan "edit = re-verify".
        $unverifiedNow = false;
        if ($isVerif > 0) {
            $sqlReset = "UPDATE data_pilah_verifikasi SET is_verified = 0
                         WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1";
            $this->dbDataExecute($sqlReset, ['kode' => $kodeDataPilah, 'tahun' => $tahun, 'semester' => $semester]);
            $unverifiedNow = true;
        }

        echo json_encode([
            'success' => true,
            'msg' => 'Berhasil menyimpan',
            'unverified' => $unverifiedNow,
            'tahun' => $tahun,
            'semester' => $semester
        ]);
    }

    public function admin_verifikasiData()
    {
        return $this->admin_updateDataFormat();
    }

    public function admin_pdf()
    {
        $this->params = $this->getParams();
        $bind = [];
        $sql = $this->buildListSql($bind);
        $rows = $this->dbDataSelectAndReturnAll($sql . ' ORDER BY a.id_data_pilah ASC', $bind, true);
        $nomor = 0;
        foreach ((array)$rows as $row) {
            $nomor++;
            if (is_object($row)) {
                $row->nomor = $nomor;
            } elseif (is_array($row)) {
                $row['nomor'] = $nomor;
            }
        }
        $data['value'] = is_array($rows) ? $rows : [];
        $data['judul'] = "Export data pdf";

        $pdf = $this->createHtml2Pdf(null, $data, 'tpl_pdf.html');
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('System Admin');
        $pdf->SetTitle('Export PDF');
        $pdf->SetSubject('Export PDF');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_RIGHT, PDF_MARGIN_TOP);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        $pdf->AddPage();
        $pdf->writeHTML($pdf->content, true, 0, true, 0);
        $pdf->Output('export_pdf_file.pdf', 'D');
    }

    // =============================================================
    // CSV template download + import untuk Input Matriks Stunting
    // (lihat docs/RENCANA-IMPORT-CSV-MATRIKS.md)
    // =============================================================

    /**
     * Unduh template CSV kosong berisi header (Tahun + label baris +
     * nama kolom aktif) dan baris nama yang diulang untuk tiap tahun.
     * Kolom nilai sengaja dikosongkan agar template dipakai 'write mode'
     * -- data lama tidak ikut terunduh.
     *
     * Param opsional "tahun" (mis. "2023") membatasi template ke 1 tahun
     * aktif itu saja; tanpa param-> semua tahun aktif. Nama file memakai
     * judul matriks (sanitasi) + tahun:
     * template_<judul sanitasi>_<tahun>.csv
     */
    public function admin_templateCsv()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        if ($kodeDataPilah === '') {
            basefw_json_error('kode_data_pilah tidak ditemukan');
        }
        if (!$this->isDataInScope($kodeDataPilah)) {
            basefw_json_error('Akses ditolak: data di luar otoritas instansi Anda');
        }

        $judulDataPilah = (string)$this->dbDataGetValue(
            'SELECT judul_data_pilah FROM data_pilah WHERE kode_data_pilah = :k', ['k' => $kodeDataPilah]);

        $headerBaris = (string)$this->dbDataGetValue(
            'SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :k', ['k' => $kodeDataPilah]);

        $koloms = (array)$this->dbDataSelectAndReturnAll(
            "SELECT kode_kolom, nama_kolom, header_kolom, tipe_kolom FROM data_pilah_kolom
             WHERE kode_data_pilah = :k AND aktif = 1 ORDER BY kode_kolom ASC",
            ['k' => $kodeDataPilah], true);
        $this->normalizeKolomsTipe($koloms, $kodeDataPilah);

        $baris = (array)$this->dbDataSelectAndReturnAll(
            "SELECT b.kode_baris, b.nama_baris, b.kapanewon_id, k.nama AS kapanewon_nama
             FROM data_pilah_baris b
             LEFT JOIN ref_kapanewon k ON k.id = b.kapanewon_id
             WHERE b.kode_data_pilah = :k
             ORDER BY IFNULL(b.kapanewon_id, 0) ASC, b.kode_baris ASC",
            ['k' => $kodeDataPilah], true);

        $years = (array)$this->dbDataSelectAndReturnAll(
            'SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) ASC', null, true);

        // Filter tahun & semester sesuai param "tahun" / "semester" / "kode_periode"
        $tahunFilter = isset($params['tahun']) ? trim((string)$params['tahun']) : '';
        $semesterFilter = isset($params['semester']) ? (int)$params['semester'] : 0;
        $kodePeriode = isset($params['kode_periode']) ? trim((string)$params['kode_periode']) : '';

        if (strpos($tahunFilter, '-') !== false) {
            $parts = explode('-', $tahunFilter);
            $tahunFilter = $parts[0];
            if ($semesterFilter <= 0 && isset($parts[1])) {
                $semesterFilter = (int)$parts[1];
            }
        }
        if ($semesterFilter <= 0 && strpos($kodePeriode, '-') !== false) {
            $parts = explode('-', $kodePeriode);
            if ($tahunFilter === '' && isset($parts[0])) {
                $tahunFilter = $parts[0];
            }
            if (isset($parts[1])) {
                $semesterFilter = (int)$parts[1];
            }
        }

        $tahunTarget = (int)date('Y');
        if ($tahunFilter !== '') {
            $tahunTarget = (int)$tahunFilter;
            $aktifSet = [];
            foreach ($years as $y) { $aktifSet[(int)$y->tahun] = true; }
            if (!isset($aktifSet[$tahunTarget])) {
                basefw_json_error('Tahun tidak valid atau bukan tahun aktif');
            }
            $years = [0 => (object)['tahun' => (string)$tahunTarget]];
        } elseif (!empty($years)) {
            $tahunTarget = (int)end($years)->tahun;
            $years = [0 => (object)['tahun' => (string)$tahunTarget]];
        }

        if ($semesterFilter <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahunTarget]
            );
            $semesterTarget = $semDb ? (int)$semDb : 1;
        } else {
            $semesterTarget = $semesterFilter;
        }

        if ($judulDataPilah === '') {
            basefw_json_error('Matriks tidak ditemukan');
        }

        if (count($koloms) === 0) {
            basefw_json_error('Matriks ini belum memiliki kolom aktif');
        }

        $namaFile = 'template_' . $this->sanitasiNamaFile($judulDataPilah) . '_' . $tahunTarget . '_semester_' . $semesterTarget . '.csv';

        // Cek apakah matriks memiliki struktur multi-header (header_kolom non-kosong)
        $hasMultiHeader = false;
        foreach ($koloms as $col) {
            $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
            if ($hdr !== '' && $hdr !== '-' && $hdr !== '0') {
                $hasMultiHeader = true;
                break;
            }
        }

        if ($hasMultiHeader) {
            $this->templateCsvMultiHeader($judulDataPilah, $years, $baris, $koloms, $headerBaris, $namaFile, $semesterTarget);
            exit;
        }

        // Untuk dataset level Kalurahan, sisipkan kolom informasi induk
        // Kapanewon di sebelah kiri nama Kalurahan (tidak dibaca saat impor).
        $mapKec = [];
        $mapKecByName = [];
        if ($headerBaris === 'Kalurahan') {
            foreach ((array)$this->dbDataSelectAndReturnAll(
                'SELECT l.id, l.kode_bps, l.nama AS kalurahan_nama, k.nama AS kapanewon_nama
                 FROM ref_kalurahan l
                 JOIN ref_kapanewon k ON k.id = l.kapanewon_id',
                [], true) as $rk) {
                $mapKec[(string)$rk->id] = (string)$rk->kapanewon_nama;
                if (!empty($rk->kode_bps)) {
                    $mapKec[(string)$rk->kode_bps] = (string)$rk->kapanewon_nama;
                }
                $cleanKal = strtoupper(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$rk->kalurahan_nama)));
                if ($cleanKal !== '') {
                    $mapKecByName[$cleanKal] = (string)$rk->kapanewon_nama;
                }
            }
        }
        $labelBaris = $headerBaris === 'Kalurahan' ? 'Kalurahan' : ($headerBaris === 'Kapanewon' ? 'Kapanewon' : ($headerBaris === 'Wilayah' ? 'Wilayah' : 'Nama'));

        if ($headerBaris === 'Kalurahan') {
            $rowHeader = ['Tahun', 'Semester', 'Kapanewon', 'Kalurahan'];
        } else {
            $rowHeader = ['Tahun', 'Semester', $labelBaris];
        }
        foreach ($koloms as $col) {
            $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
            if ($hdr !== '' && $hdr !== '-' && $hdr !== '0') {
                $rowHeader[] = $hdr . ' - ' . $col->nama_kolom;
            } else {
                $rowHeader[] = $col->nama_kolom;
            }
        }

        $rows = [$rowHeader];
        foreach ($years as $year) {
            foreach ($baris as $r) {
                if ($headerBaris === 'Kalurahan') {
                    $namaKapanewon = '';
                    if (!empty($r->kapanewon_nama)) {
                        $namaKapanewon = (string)$r->kapanewon_nama;
                    } else {
                        $kb = (string)$r->kode_baris;
                        $dot = strrpos($kb, '.');
                        $suffix = $dot === false ? $kb : substr($kb, $dot + 1);
                        if (isset($mapKec[$suffix])) {
                            $namaKapanewon = $mapKec[$suffix];
                        } elseif (isset($mapKec[$kb])) {
                            $namaKapanewon = $mapKec[$kb];
                        } else {
                            $clean = strtoupper(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$r->nama_baris)));
                            $namaKapanewon = isset($mapKecByName[$clean]) ? $mapKecByName[$clean] : '';
                        }
                    }
                    $row = [$year->tahun, $semesterTarget, $namaKapanewon, $r->nama_baris];
                } else {
                    $row = [$year->tahun, $semesterTarget, $r->nama_baris];
                }
                for ($i = 0, $n = count($koloms); $i < $n; $i++) {
                    $row[] = '';
                }
                $rows[] = $row;
            }
        }

        $fp = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fwrite($fp, $this->buildCsvLine($row, ',') . "\n");
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        // Delimiter koma + baris petunjuk "sep=," di awal agar Excel selalu
        // memecah per kolom (1 kolom = 1 data) apa pun locale-nya. BOM UTF-8
        // harus tetap di byte pertama file.
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');
        echo "\xEF\xBB\xBF" . 'sep=,' . "\n" . $csv;
        exit;
    }

    /**
     * Ubah judul matriks (mis. "CAKUPAN PENDAMPINGAN TPK (%) PER
     * KAPANEWON") menjadi chunk nama file yang aman: karakter selain
     * [A-Za-z0-9] diganti '_' (runtun digabung), dipangkas ≤ 70 char.
     */
    private function sanitasiNamaFile($judul)
    {
        $s = strtoupper(trim((string)$judul));
        $s = preg_replace('/[^A-Z0-9]+/', '_', $s);
        $s = trim($s, '_');
        return substr($s, 0, 70);
    }

    /**
     * Susun satu baris CSV polos (tanpa fputcsv). Hanya field yang memuat
     * delimiter, tanda kutip, atau baris baru yang dibungkus kutip —
     * menghindari kutip otomatis PHP pada field ber-spasi (mis. nama kolom
     * "Cakupan Baduta (%)") yang membuat template terlihat kotor.
     */
    private function buildCsvLine($fields, $delimiter)
    {
        $out = [];
        foreach ((array)$fields as $f) {
            $f = (string)$f;
            if (strpos($f, $delimiter) !== false || strpos($f, '"') !== false
                || strpos($f, "\n") !== false || strpos($f, "\r") !== false) {
                $f = '"' . str_replace('"', '""', $f) . '"';
            }
            $out[] = $f;
        }
        return implode($delimiter, $out);
    }

    /**
     * Impor data matriks dari file CSV (template hasil admin_templateCsv).
     * Sel yang kosong DILEWATI (tidak menimpa data lama). Baris dengan nama
     * yang tidak dikenali dilaporkan di ringkasan (skipped) tanpa menghentikan
     * impor. Tahun yang mendapat perubahan otomatis dinonaktifkan verifikasinya
     * (kebijakan "edit = re-verify", sama dengan jalur simpan manual).
     */
    public function admin_importDataFormat()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        if ($kodeDataPilah === '') {
            basefw_json_error('kode_data_pilah tidak ditemukan');
        }
        if (!$this->isDataInScope($kodeDataPilah)) {
            basefw_json_error('Akses ditolak: data di luar otoritas instansi Anda');
        }
        if (!isset($_FILES['csv_file']) || !is_array($_FILES['csv_file'])) {
            basefw_json_error('File CSV tidak ditemukan');
        }
        $f = $_FILES['csv_file'];
        if ((int)$f['error'] !== UPLOAD_ERR_OK) {
            basefw_json_error('Upload file gagal (error ' . (int)$f['error'] . ')');
        }
        $fname = isset($f['name']) ? (string)$f['name'] : '';
        $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
        if (!in_array($ext, ['csv', 'xlsx', 'xls'], true)) {
            basefw_json_error('File harus berformat .csv atau .xlsx');
        }
        if (isset($f['size']) && (int)$f['size'] > 10 * 1024 * 1024) {
            basefw_json_error('Ukuran file melebihi 10 MB');
        }
        if (empty($f['tmp_name']) || !is_readable($f['tmp_name'])) {
            basefw_json_error('File tidak dapat dibaca');
        }

        $rows = [];
        if ($ext === 'xlsx') {
            $parseRes = $this->parseXlsxFile($f['tmp_name']);
            if (!$parseRes['success']) {
                basefw_json_error($parseRes['error']);
            }
            $rows = $parseRes['rows'];
        } elseif ($ext === 'xls') {
            basefw_json_error('Format .xls (Excel 97-2003) belum didukung secara langsung. Silakan simpan berkas sebagai .xlsx atau .csv');
        } else {
            $content = (string)file_get_contents($f['tmp_name']);
            if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
                $content = substr($content, 3);
            }
            // Baris petunjuk "sep=<pemisah>" (dipakai untuk memaksa Excel memecah
            // kolom) dijadikan deklarasi pemisah lalu di-skip; bila tak ada,
            // deteksi otomatis dari baris header.
            $delimiter = '';
            if (preg_match('/^sep\s*[=:]\s*([,;\t])/mi', $content, $m)) {
                $delimiter = $m[1];
            }
            if ($delimiter === '') {
                $delimiter = $this->detectCsvDelimiter($content);
            }
            $content = preg_replace('/^sep\s*[=:]\s*[,;\t]\s*\r?\n?/mi', '', $content);
            $rows = $this->parseCsvLines($content, $delimiter);
        }

        if (count($rows) < 2) {
            basefw_json_error('Isi file kosong atau tidak memuat baris data yang cukup');
        }

        $headerBaris = (string)$this->dbDataGetValue(
            'SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :k', ['k' => $kodeDataPilah]);
        $labelBaris = $headerBaris === 'Kalurahan' ? 'Kalurahan' : ($headerBaris === 'Kapanewon' ? 'Kapanewon' : ($headerBaris === 'Wilayah' ? 'Wilayah' : 'Nama'));

        $koloms = (array)$this->dbDataSelectAndReturnAll(
            "SELECT kode_kolom, nama_kolom, header_kolom, tipe_kolom FROM data_pilah_kolom
             WHERE kode_data_pilah = :k AND aktif = 1 ORDER BY kode_kolom ASC",
            ['k' => $kodeDataPilah], true);
        $this->normalizeKolomsTipe($koloms, $kodeDataPilah);

        // Deteksi apakah matriks memiliki kolom ber-header_kolom non-kosong
        $hasMultiHeaderMatrix = false;
        foreach ($koloms as $col) {
            $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
            if ($hdr !== '' && $hdr !== '-' && $hdr !== '0') {
                $hasMultiHeaderMatrix = true;
                break;
            }
        }

        // Deteksi apakah file yang diunggah berformat multi-header (3 baris atau 2 baris)
        $isMultiHeaderFile = false;
        if ($this->isSt95Layout($rows, $kodeDataPilah)) {
            $isMultiHeaderFile = true;
        } elseif ($hasMultiHeaderMatrix) {
            $row0Lower = array_map(function($c) { return strtolower(trim((string)$c)); }, (array)($rows[0] ?? []));
            $isStandardFlat = false;
            if (in_array('tahun', $row0Lower, true) && (in_array('semester', $row0Lower, true) || in_array('kapanewon', $row0Lower, true) || in_array('kalurahan', $row0Lower, true) || in_array('wilayah', $row0Lower, true))) {
                $row1Col0 = isset($rows[1][0]) ? trim((string)$rows[1][0]) : '';
                if (is_numeric($row1Col0) && (int)$row1Col0 > 2000) {
                    $isStandardFlat = true;
                }
            }
            if (!$isStandardFlat) {
                $isMultiHeaderFile = true;
            }
        }

        if ($isMultiHeaderFile) {
            $this->importMultiHeaderFormat($rows, $kodeDataPilah, $params, $fname, $koloms, $headerBaris);
            return;
        }

        $header = array_map('trim', $rows[0]);
        $acceptedBarisLabels = ['kapanewon', 'kalurahan', 'nama', 'baris', 'wilayah'];

        $idxTahun = -1;
        $idxSemester = -1;
        $idxBaris = -1;
        $idxBarisGeneric = -1;
        $kolomMap = []; // nama_kolom / header(lower) => index kolom CSV
        foreach ($header as $i => $h) {
            $hl = strtolower(trim($h));
            if ($hl === 'tahun') { $idxTahun = $i; continue; }
            if ($hl === 'semester') { $idxSemester = $i; continue; }
            // Untuk dataset level Kalurahan, kolom 'Kapanewon' hanyalah info
            // induk (tidak dibaca) — JANGAN dijadikan kolom baris.
            if ($headerBaris !== 'Kapanewon' && $hl === 'kapanewon') { continue; }
            if ($hl === strtolower($labelBaris)) { $idxBaris = $i; continue; }
            if (in_array($hl, $acceptedBarisLabels, true)) {
                if ($idxBarisGeneric < 0) $idxBarisGeneric = $i;
                continue;
            }
            $kolomMap[$hl] = $i;
            $norm = preg_replace('/\s*[-:]\s*/', ' - ', $hl);
            if ($norm !== $hl) {
                $kolomMap[$norm] = $i;
            }
        }
        if ($idxBaris < 0) $idxBaris = $idxBarisGeneric;
        if ($idxTahun < 0 || $idxBaris < 0) {
            basefw_json_error('Struktur kolom CSV tidak dikenali (kolom Tahun & ' . $labelBaris . ' wajib ada)');
        }

        $kolomCsvIdx = []; // kode_kolom => CSV index
        foreach ($koloms as $col) {
            $kode = (string)$col->kode_kolom;
            $nama = trim((string)$col->nama_kolom);
            $hdr = isset($col->header_kolom) ? trim((string)$col->header_kolom) : '';
            $hasHeader = ($hdr !== '' && $hdr !== '-' && $hdr !== '0');

            $idx = -1;
            // 1. Coba cocokkan "Header - Nama"
            if ($hasHeader) {
                $fullHdr = strtolower($hdr . ' - ' . $nama);
                if (isset($kolomMap[$fullHdr])) {
                    $idx = $kolomMap[$fullHdr];
                }
            }
            // 2. Coba cocokkan kode_kolom (dot / underscore)
            if ($idx < 0) {
                $codeLower = strtolower($kode);
                $codeUnder = strtolower(str_replace('.', '_', $kode));
                if (isset($kolomMap[$codeLower])) {
                    $idx = $kolomMap[$codeLower];
                } elseif (isset($kolomMap[$codeUnder])) {
                    $idx = $kolomMap[$codeUnder];
                }
            }
            // 3. Coba cocokkan nama_kolom saja
            if ($idx < 0) {
                $nameLower = strtolower($nama);
                if (isset($kolomMap[$nameLower])) {
                    $idx = $kolomMap[$nameLower];
                }
            }

            if ($idx >= 0) {
                $kolomCsvIdx[$kode] = $idx;
            }
        }

        $barisMap = [];
        foreach ((array)$this->dbDataSelectAndReturnAll(
            "SELECT kode_baris, nama_baris FROM data_pilah_baris
             WHERE kode_data_pilah = :k", ['k' => $kodeDataPilah], true) as $b) {
            $barisMap[strtolower(trim((string)$b->nama_baris))] = (string)$b->kode_baris;
        }

        $inserted = 0;
        $updated = 0;
        $dataRows = 0;
        $skipped = [];
        $touchedYears = [];

        for ($r = 1, $n = count($rows); $r < $n; $r++) {
            $line = isset($rows[$r]) ? $rows[$r] : [];
            if (count($line) === 0) continue;
            $valTahun = isset($line[$idxTahun]) ? trim((string)$line[$idxTahun]) : '';
            $namaBaris = isset($line[$idxBaris]) ? trim((string)$line[$idxBaris]) : '';
            $tahun = (int)$valTahun;
            if ($tahun <= 0 || $namaBaris === '') continue;

            $valSemester = ($idxSemester >= 0 && isset($line[$idxSemester])) ? trim((string)$line[$idxSemester]) : '';
            $rowSemester = (int)$valSemester > 0 ? (int)$valSemester : (isset($params['semester']) ? (int)$params['semester'] : 1);

            $kodeBaris = isset($barisMap[strtolower($namaBaris)]) ? $barisMap[strtolower($namaBaris)] : '';
            if ($kodeBaris === '') {
                $skipped[] = $namaBaris . ' (tahun ' . $valTahun . ')';
                continue;
            }
            $dataRows++;

            $rowValues = [];
            // Pass 1: Baca dan simpan nilai yang ada di CSV
            foreach ($koloms as $col) {
                $kk = (string)$col->kode_kolom;
                if (!isset($kolomCsvIdx[$kk])) continue;
                $ci = $kolomCsvIdx[$kk];
                $cell = isset($line[$ci]) ? trim((string)$line[$ci]) : '';
                if ($cell === '') continue; // sel kosong: tidak menimpa data lama
                $isPersenCol = (stripos(isset($col->tipe_kolom) ? $col->tipe_kolom : '', 'persentase:') === 0 || strpos(isset($col->nama_kolom) ? $col->nama_kolom : '', '%') !== false);
                $val = $this->parseIndonesianNumber($cell, $isPersenCol);
                if ($val === null) continue;
                $rowValues[$kk] = $val;
                $rowValues[strtolower($kk)] = $val;
                $rowValues[str_replace('.', '_', $kk)] = $val;
                $rowValues[strtolower(str_replace('.', '_', $kk))] = $val;

                $ok = $this->upsertCell($tahun, $kodeDataPilah, $kk, $kodeBaris, $val, $rowSemester);
                if ($ok) $inserted++;
                $touchedYears[$tahun][$rowSemester] = true;
            }

            // Pass 2: Auto-kalkulasi untuk kolom persentase yang kosong di CSV
            foreach ($koloms as $col) {
                $kk = (string)$col->kode_kolom;
                $tipe = isset($col->tipe_kolom) ? trim((string)$col->tipe_kolom) : '';
                if (stripos($tipe, 'persentase:') !== 0) continue;
                if (isset($rowValues[$kk])) continue; // sudah ada nilai dari CSV

                $calcVal = $this->calculatePersenFormula($tipe, $rowValues, $tahun, $kodeDataPilah, $kodeBaris);
                if ($calcVal !== null) {
                    $ok = $this->upsertCell($tahun, $kodeDataPilah, $kk, $kodeBaris, $calcVal, $rowSemester);
                    if ($ok) $inserted++;
                    $touchedYears[$tahun][$rowSemester] = true;
                }
            }
        }

        // Reset verifikasi utk (matriks, tahun, semester) terdampak — edit = re-verify.
        // Hanya dihitung tahun & semester yang BENAR-BENAR terverifikasi (is_verified 1 -> 0).
        $unverified = 0;
        foreach ($touchedYears as $th => $semMap) {
            foreach (array_keys($semMap) as $sm) {
                $wasVerif = (int)$this->dbDataGetValue(
                    "SELECT COUNT(*) FROM data_pilah_verifikasi
                     WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1",
                    ['kode' => $kodeDataPilah, 'tahun' => $th, 'semester' => $sm]);
                if ($wasVerif > 0) {
                    $this->dbDataQuery(
                        "UPDATE data_pilah_verifikasi SET is_verified = 0
                         WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1",
                        ['kode' => $kodeDataPilah, 'tahun' => $th, 'semester' => $sm]);
                    $unverified++;
                }
            }
        }

        $msg = 'Import selesai: ' . $dataRows . ' baris data diproses, '
            . $inserted . ' sel baru, ' . $updated . ' sel diperbarui.';
        if (count($skipped) > 0) {
            $msg .= ' ' . count($skipped) . ' baris dilewati (nama tidak dikenali): '
                . implode('; ', array_slice($skipped, 0, 5));
        }
        if ($unverified > 0) {
            $msg .= ' ' . $unverified . ' tahun dinonaktifkan verifikasinya (data diubah).';
        }

        echo json_encode([
            'success' => true,
            'msg' => $msg,
            'rows' => $dataRows,
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped,
            'unverified' => $unverified
        ]);
    }

    private function detectCsvDelimiter($content)
    {
        $line = $content;
        if (preg_match('/^(.*?)\r?\n/', $content, $m)) {
            $line = $m[1];
        }
        $cands = [';' => substr_count($line, ';'), ',' => substr_count($line, ','), "\t" => substr_count($line, "\t")];
        arsort($cands);
        $best = key($cands);
        return ($cands[$best] > 0) ? $best : ';';
    }

    private function parseCsvLines($content, $delimiter)
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', $content) as $line) {
            if (trim($line) === '') continue;
            $rows[] = str_getcsv($line, $delimiter, '"', '\\');
        }
        return $rows;
    }

    /**
     * Generator template CSV generik untuk matriks ber-header bertingkat (multi-header / subheader).
     * Format 3 baris header mencerminkan Web UI:
     * Baris 1: No, (Kapanewon, ) [Kapanewon/Kalurahan/Wilayah], Tahun {$tahun} Semester {$semester}
     * Baris 2: Header Induk / Parent Group (colspan diwakili sel kosong setelahnya)
     * Baris 3: Subheader metrik
     * Baris 4+: Baris wilayah dengan sel metrik kosong siap input
     */
    public function templateCsvMultiHeader($judulDataPilah, $years, $baris, $koloms, $headerBaris, $namaFile, $semesterTarget = 1)
    {
        $params = $this->getParams();
        $tahunFilter = isset($params['tahun']) ? trim((string)$params['tahun']) : '';
        $tahunTarget = $tahunFilter !== '' ? (int)$tahunFilter : (!empty($years) ? (int)end($years)->tahun : (int)date('Y'));
        $semester = (int)$semesterTarget > 0 ? (int)$semesterTarget : (isset($params['semester']) ? (int)$params['semester'] : 1);

        $isKalurahan = ($headerBaris === 'Kalurahan');
        $labelBaris = $isKalurahan ? 'Kalurahan' : ($headerBaris === 'Kapanewon' ? 'Kapanewon' : ($headerBaris === 'Wilayah' ? 'Wilayah' : 'Nama'));

        $totalCols = count($koloms);
        $labelPeriode = 'Tahun ' . $tahunTarget . ' Semester ' . $semester;

        // Susun grup kolom persis seperti FormatData.js
        $kolomGroups = [];
        $currentGroup = null;
        foreach ($koloms as $k) {
            $hdr = isset($k->header_kolom) ? trim((string)$k->header_kolom) : '';
            if ($hdr === '-' || $hdr === '0') $hdr = '';

            if ($currentGroup === null || $currentGroup['header'] !== $hdr || $hdr === '') {
                $kolomGroups[] = ['header' => $hdr, 'cols' => []];
                $currentGroup = &$kolomGroups[count($kolomGroups) - 1];
            }
            $currentGroup['cols'][] = $k;
        }
        unset($currentGroup);

        // Susun baris 2 (Parent Headers) & baris 3 (Subheaders)
        $row2Metrik = [];
        $row3Metrik = [];
        foreach ($kolomGroups as $group) {
            if ($group['header'] !== '') {
                $row2Metrik[] = $group['header'];
                for ($c = 1; $c < count($group['cols']); $c++) {
                    $row2Metrik[] = '';
                }
                foreach ($group['cols'] as $c) {
                    $row3Metrik[] = isset($c->nama_kolom) ? (string)$c->nama_kolom : '';
                }
            } else {
                foreach ($group['cols'] as $c) {
                    $row2Metrik[] = isset($c->nama_kolom) ? (string)$c->nama_kolom : '';
                    $row3Metrik[] = '';
                }
            }
        }

        $rows = [];

        // Baris 1: No, (Kapanewon, ) $labelBaris, "Tahun {$tahun} Semester {$semester}", '', '', ...
        if ($isKalurahan) {
            $row1 = ['No', 'Kapanewon', $labelBaris, $labelPeriode];
        } else {
            $row1 = ['No', $labelBaris, $labelPeriode];
        }
        for ($i = 1; $i < $totalCols; $i++) {
            $row1[] = '';
        }
        $rows[] = $row1;

        // Baris 2: '', ('', ) '', diikuti $row2Metrik
        if ($isKalurahan) {
            $row2 = ['', '', ''];
        } else {
            $row2 = ['', ''];
        }
        foreach ($row2Metrik as $m) {
            $row2[] = $m;
        }
        $rows[] = $row2;

        // Baris 3: '', ('', ) '', diikuti $row3Metrik
        if ($isKalurahan) {
            $row3 = ['', '', ''];
        } else {
            $row3 = ['', ''];
        }
        foreach ($row3Metrik as $m) {
            $row3[] = $m;
        }
        $rows[] = $row3;

        // Mapping Kalurahan -> Kapanewon jika diperlukan
        $mapKec = [];
        $mapKecByName = [];
        if ($isKalurahan) {
            foreach ((array)$this->dbDataSelectAndReturnAll(
                'SELECT l.id, l.kode_bps, l.nama AS kalurahan_nama, k.nama AS kapanewon_nama
                 FROM ref_kalurahan l
                 JOIN ref_kapanewon k ON k.id = l.kapanewon_id',
                [], true) as $rk) {
                $mapKec[(string)$rk->id] = (string)$rk->kapanewon_nama;
                if (!empty($rk->kode_bps)) {
                    $mapKec[(string)$rk->kode_bps] = (string)$rk->kapanewon_nama;
                }
                $cleanKal = strtoupper(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$rk->kalurahan_nama)));
                if ($cleanKal !== '') {
                    $mapKecByName[$cleanKal] = (string)$rk->kapanewon_nama;
                }
            }
        }

        // Baris 4+: Baris wilayah (No, Kapanewon/Wilayah, ... sel metrik kosong)
        $no = 1;
        foreach ($baris as $r) {
            $namaBaris = strtoupper(trim((string)$r->nama_baris));
            if (strpos($namaBaris, 'KAB. SLEMAN') !== false ||
                strpos($namaBaris, 'KABUPATEN') !== false ||
                strpos($namaBaris, 'JUMLAH') !== false ||
                strpos($namaBaris, 'TOTAL') !== false ||
                strpos($namaBaris, 'REKAPITULASI') !== false) {
                continue;
            }

            if ($isKalurahan) {
                $namaKapanewon = '';
                if (!empty($r->kapanewon_nama)) {
                    $namaKapanewon = (string)$r->kapanewon_nama;
                } else {
                    $kb = (string)$r->kode_baris;
                    $dot = strrpos($kb, '.');
                    $suffix = $dot === false ? $kb : substr($kb, $dot + 1);
                    if (isset($mapKec[$suffix])) {
                        $namaKapanewon = $mapKec[$suffix];
                    } elseif (isset($mapKec[$kb])) {
                        $namaKapanewon = $mapKec[$kb];
                    } else {
                        $clean = strtoupper(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$r->nama_baris)));
                        $namaKapanewon = isset($mapKecByName[$clean]) ? $mapKecByName[$clean] : '';
                    }
                }
                $row = [(string)$no++, $namaKapanewon, $namaBaris];
            } else {
                $row = [(string)$no++, $namaBaris];
            }
            for ($i = 0; $i < $totalCols; $i++) {
                $row[] = '';
            }
            $rows[] = $row;
        }

        $fp = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fwrite($fp, $this->buildCsvLine($row, ',') . "\n");
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        if (empty($namaFile)) {
            $namaFile = 'template_' . $this->sanitasiNamaFile($judulDataPilah) . '_' . $tahunTarget . '_semester_' . $semester . '.csv';
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');
        echo "\xEF\xBB\xBF" . "sep=,\n" . $csv;
        exit;
    }

    private function templateCsvST95($judulDataPilah, $years, $baris, $namaFile, $semesterTarget = 1)
    {
        $headerBaris = (string)$this->dbDataGetValue(
            'SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :k', ['k' => 'ST95']);
        $koloms = (array)$this->dbDataSelectAndReturnAll(
            "SELECT kode_kolom, nama_kolom, header_kolom, tipe_kolom FROM data_pilah_kolom
             WHERE kode_data_pilah = :k AND aktif = 1 ORDER BY kode_kolom ASC",
            ['k' => 'ST95'], true);
        $this->normalizeKolomsTipe($koloms, 'ST95');
        return $this->templateCsvMultiHeader($judulDataPilah, $years, $baris, $koloms, $headerBaris, $namaFile, $semesterTarget);
    }

    /**
     * Ekstraksi baris-baris data dari file .xlsx menggunakan ZipArchive & SimpleXML bawaan PHP.
     */
    private function parseXlsxFile($filePath)
    {
        if (!class_exists('ZipArchive')) {
            return ['success' => false, 'error' => 'Ekstensi PHP ZipArchive tidak aktif pada server'];
        }

        $zip = new ZipArchive();
        $res = $zip->open($filePath);
        if ($res !== true) {
            return ['success' => false, 'error' => 'Gagal membuka berkas XLSX (kode error: ' . $res . ')'];
        }

        $sharedStrings = [];
        $ssContent = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssContent !== false) {
            $xml = @simplexml_load_string($ssContent);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $t = '';
                        foreach ($si->r as $r) {
                            $t .= (string)$r->t;
                        }
                        $sharedStrings[] = $t;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetPath = 'xl/worksheets/sheet1.xml';
        if ($zip->locateName($sheetPath) === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                    $sheetPath = $name;
                    break;
                }
            }
        }

        $sheetContent = $zip->getFromName($sheetPath);
        if ($sheetContent === false) {
            $zip->close();
            return ['success' => false, 'error' => 'Worksheet tidak ditemukan di dalam berkas XLSX'];
        }

        $sheetXml = @simplexml_load_string($sheetContent);
        $zip->close();

        if (!$sheetXml || !isset($sheetXml->sheetData)) {
            return ['success' => false, 'error' => 'Struktur worksheet XLSX tidak valid'];
        }

        $rowsByNum = [];
        $maxColTotal = 0;

        foreach ($sheetXml->sheetData->row as $r) {
            $rNum = (int)$r['r'];
            $cellsByCol = [];

            foreach ($r->c as $c) {
                $ref = (string)$c['r'];
                if (!preg_match('/^([A-Z]+)(\d+)$/', $ref, $m)) {
                    continue;
                }
                $colLetters = $m[1];
                $colIdx = 0;
                for ($i = 0, $len = strlen($colLetters); $i < $len; $i++) {
                    $colIdx = $colIdx * 26 + (ord($colLetters[$i]) - ord('A') + 1);
                }
                $colIdx--;

                $type = (string)$c['t'];
                $val = '';
                if ($type === 's') {
                    $sId = (int)$c->v;
                    $val = isset($sharedStrings[$sId]) ? $sharedStrings[$sId] : '';
                } elseif ($type === 'inlineStr') {
                    $val = isset($c->is->t) ? (string)$c->is->t : '';
                } else {
                    $val = isset($c->v) ? (string)$c->v : '';
                }

                $cellsByCol[$colIdx] = $val;
                if ($colIdx > $maxColTotal) {
                    $maxColTotal = $colIdx;
                }
            }

            $rowsByNum[$rNum] = $cellsByCol;
        }

        if (empty($rowsByNum)) {
            return ['success' => true, 'rows' => []];
        }

        ksort($rowsByNum);
        $allRows = [];
        $maxRNum = max(array_keys($rowsByNum));

        for ($rn = 1; $rn <= $maxRNum; $rn++) {
            $rowData = isset($rowsByNum[$rn]) ? $rowsByNum[$rn] : [];
            $rowArr = [];
            $hasContent = false;
            for ($c = 0; $c <= $maxColTotal; $c++) {
                $val = isset($rowData[$c]) ? trim((string)$rowData[$c]) : '';
                if ($val !== '') $hasContent = true;
                $rowArr[$c] = $val;
            }
            if ($hasContent) {
                $allRows[] = $rowArr;
            }
        }

        return ['success' => true, 'rows' => $allRows];
    }

    /**
     * Deteksi apakah file mengikuti layout multi-header ST95 (TPK).
     */
    private function isSt95Layout($rows, $kodeDataPilah)
    {
        $maxCheck = min(count($rows), 6);
        $foundGroupHeader = false;
        $foundMetricHeader = false;

        $groupKeywords = ['calon pengantin', 'catin', 'ibu hamil', 'ibu pascasalin', 'ibu nifas', 'baduta', 'balita'];
        $metricKeywords = ['sasaran', 'pendampingan'];

        for ($i = 0; $i < $maxCheck; $i++) {
            $rowStr = strtolower(implode(' ', (array)$rows[$i]));
            foreach ($groupKeywords as $gk) {
                if (strpos($rowStr, $gk) !== false) {
                    $foundGroupHeader = true;
                    break;
                }
            }
            foreach ($metricKeywords as $mk) {
                if (strpos($rowStr, $mk) !== false) {
                    $foundMetricHeader = true;
                    break;
                }
            }
        }

        if ($foundGroupHeader && $foundMetricHeader) {
            return true;
        }

        if ($kodeDataPilah === 'ST95' && !empty($rows)) {
            return true;
        }

        return false;
    }

    /**
     * Pemetaan kolom cerdas untuk ST95 dari dua baris header (grup sasaran dan metrik).
     */
    private function buildSt95ColumnMap($h1, $h2, $kapanewonColIdx)
    {
        $groupAliases = [
            'catin' => 'catin',
            'calon pengantin' => 'catin',
            'pengantin' => 'catin',
            'bumil' => 'bumil',
            'ibu hamil' => 'bumil',
            'hamil' => 'bumil',
            'bufas' => 'bufas',
            'ibu pascasalin' => 'bufas',
            'pascasalin' => 'bufas',
            'ibu nifas' => 'bufas',
            'nifas' => 'bufas',
            'baduta' => 'baduta',
            'balita' => 'balita'
        ];

        $colMap = [];
        $curGroup = '';
        $maxCol = max(count($h1), count($h2));
        for ($c = 0; $c < $maxCol; $c++) {
            if ($c === $kapanewonColIdx) continue;
            $val1 = isset($h1[$c]) ? strtolower(trim((string)$h1[$c])) : '';
            $val2 = isset($h2[$c]) ? strtolower(trim((string)$h2[$c])) : '';

            foreach ($groupAliases as $pattern => $grp) {
                if (strpos($val1, $pattern) !== false) {
                    $curGroup = $grp;
                    break;
                }
            }

            if ($curGroup === '') continue;

            if (strpos($val2, 'sasaran') !== false) {
                $colMap[$c] = 'ST95.' . $curGroup . '_sasaran';
            } elseif (strpos($val2, 'pendampingan') !== false) {
                $colMap[$c] = 'ST95.' . $curGroup . '_pendampingan';
            } elseif (strpos($val2, '%') !== false || strpos($val2, 'persen') !== false || strpos($val2, 'cakupan') !== false) {
                $colMap[$c] = 'ST95.' . $curGroup;
            }
        }

        if (count($colMap) < 15) {
            $groups = ['baduta', 'balita', 'bufas', 'bumil', 'catin'];
            $offset = ($kapanewonColIdx >= 0) ? ($kapanewonColIdx + 1) : 1;
            $idx = $offset;
            $colMap = [];
            foreach ($groups as $grp) {
                $colMap[$idx++] = 'ST95.' . $grp;
                $colMap[$idx++] = 'ST95.' . $grp . '_pendampingan';
                $colMap[$idx++] = 'ST95.' . $grp . '_sasaran';
            }
        }

        return $colMap;
    }

    /**
     * Konversi format angka Indonesia/Excel menjadi integer atau float PHP murni.
     * Titik ribuan (mis. 9.121) -> 9121.
     * Koma desimal (mis. 89,47) -> 89.47.
     */
    private function parseIndonesianNumber($val, $isPercentage = false)
    {
        if ($val === null) return null;
        $s = trim((string)$val);
        $s = str_replace('%', '', $s);
        $s = trim($s);
        if ($s === '') return null;

        if ($isPercentage) {
            $s = str_replace(' ', '', $s);
            if (strpos($s, ',') !== false) {
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            }
            return (float)$s;
        }

        $s = str_replace(' ', '', $s);
        if (preg_match('/^(\d+)\.0+$/', $s, $m)) {
            return (int)$m[1];
        }
        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {
            return (int)str_replace('.', '', $s);
        }
        if (preg_match('/^(\d{1,3})\.(\d{1,2})$/', $s, $m)) {
            $padded = str_pad($m[2], 3, '0', STR_PAD_RIGHT);
            return (int)($m[1] . $padded);
        }
        if (preg_match('/^\d{1,3}(,\d{3})+$/', $s)) {
            return (int)str_replace(',', '', $s);
        }
        if (strpos($s, ',') !== false && strpos($s, '.') === false) {
            $s = str_replace(',', '.', $s);
        }
        return (float)$s == (int)$s ? (int)$s : (float)$s;
    }

    /**
     * Parser cerdas untuk format CSV multi-level header (3-baris atau 2-baris).
     */
    public function importMultiHeaderFormat($rows, $kodeDataPilah, $params, $fname, $koloms = null, $headerBaris = '')
    {
        if ($koloms === null) {
            $koloms = (array)$this->dbDataSelectAndReturnAll(
                "SELECT kode_kolom, nama_kolom, header_kolom, tipe_kolom FROM data_pilah_kolom
                 WHERE kode_data_pilah = :k AND aktif = 1 ORDER BY kode_kolom ASC",
                ['k' => $kodeDataPilah], true);
            $this->normalizeKolomsTipe($koloms, $kodeDataPilah);
        }
        if ($headerBaris === '') {
            $headerBaris = (string)$this->dbDataGetValue(
                'SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :k', ['k' => $kodeDataPilah]);
        }

        // 1. Deteksi tahun
        $tahun = 0;
        if (!empty($params['tahun'])) {
            $tahun = (int)$params['tahun'];
        }
        if ($tahun <= 0) {
            for ($i = 0; $i < min(count($rows), 4); $i++) {
                $text = implode(' ', (array)$rows[$i]);
                if (preg_match('/\b(20\d{2})\b/', $text, $m)) {
                    $tahun = (int)$m[1];
                    break;
                }
            }
        }
        if ($tahun <= 0 && $fname !== '') {
            if (preg_match('/\b(20\d{2})\b/', $fname, $m)) {
                $tahun = (int)$m[1];
            }
        }
        if ($tahun <= 0) {
            $thActive = $this->dbDataGetValue('SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC LIMIT 1');
            $tahun = $thActive ? (int)$thActive : (int)date('Y');
        }

        // 1b. Deteksi semester
        $semester = !empty($params['semester']) ? (int)$params['semester'] : 0;
        if ($semester <= 0 && !empty($params['kode_periode']) && strpos($params['kode_periode'], '-') !== false) {
            $parts = explode('-', $params['kode_periode']);
            if (isset($parts[1])) $semester = (int)$parts[1];
        }
        if ($semester <= 0) {
            for ($i = 0; $i < min(count($rows), 4); $i++) {
                $text = implode(' ', (array)$rows[$i]);
                if (preg_match('/semester\s*([12])/i', $text, $m)) {
                    $semester = (int)$m[1];
                    break;
                }
            }
        }
        if ($semester <= 0 && $fname !== '') {
            if (preg_match('/semester[_\-\s]*([12])/i', $fname, $m)) {
                $semester = (int)$m[1];
            }
        }
        if ($semester <= 0) {
            $semDb = $this->dbDataGetValue(
                "SELECT semester FROM ref_tahun WHERE tahun = :th AND aktif = 1 ORDER BY semester DESC LIMIT 1",
                ['th' => $tahun]
            );
            $semester = $semDb ? (int)$semDb : 1;
        }

        // 2. Baris Map Wilayah
        $barisMap = [];
        $barisMapClean = [];
        foreach ((array)$this->dbDataSelectAndReturnAll(
            "SELECT kode_baris, nama_baris FROM data_pilah_baris WHERE kode_data_pilah = :k",
            ['k' => $kodeDataPilah], true) as $b) {
            $nameLower = strtolower(trim((string)$b->nama_baris));
            $barisMap[$nameLower] = (string)$b->kode_baris;
            $clean = preg_replace('/[^a-zA-Z0-9]/', '', $nameLower);
            if ($clean !== '') {
                $barisMapClean[$clean] = (string)$b->kode_baris;
            }
        }

        // 3. Deteksi baris header induk ($h1Idx), subheader ($h2Idx), dan awal data
        $knownGroupHeaders = [];
        $knownSubHeaders = [];
        foreach ($koloms as $col) {
            $hdr = isset($col->header_kolom) ? strtolower(trim((string)$col->header_kolom)) : '';
            if ($hdr !== '' && $hdr !== '-' && $hdr !== '0') {
                $knownGroupHeaders[$hdr] = true;
            }
            $sub = isset($col->nama_kolom) ? strtolower(trim((string)$col->nama_kolom)) : '';
            if ($sub !== '') {
                $knownSubHeaders[$sub] = true;
            }
        }
        if ($kodeDataPilah === 'ST95') {
            foreach (['baduta', 'balita', 'ibu nifas', 'bufas', 'ibu hamil', 'bumil', 'catin', 'calon pengantin'] as $gk) {
                $knownGroupHeaders[$gk] = true;
            }
            foreach (['sasaran', 'pendampingan', '%', 'persen'] as $sk) {
                $knownSubHeaders[$sk] = true;
            }
        }

        $h1Idx = -1;
        $h2Idx = -1;
        $startDataIdx = 0;

        for ($i = 0; $i < min(count($rows), 6); $i++) {
            $rowCells = array_map(function($c) { return strtolower(trim((string)$c)); }, (array)$rows[$i]);
            $rowStr = implode(' ', $rowCells);

            if ($h1Idx < 0) {
                $hasGroup = false;
                foreach (array_keys($knownGroupHeaders) as $gh) {
                    if (strpos($rowStr, $gh) !== false) {
                        $hasGroup = true;
                        break;
                    }
                }
                if ($hasGroup) {
                    $h1Idx = $i;
                    continue;
                }
            }
            if ($h1Idx >= 0 && $h2Idx < 0) {
                $hasSub = false;
                foreach (array_keys($knownSubHeaders) as $sh) {
                    if (strpos($rowStr, $sh) !== false) {
                        $hasSub = true;
                        break;
                    }
                }
                if ($hasSub) {
                    $h2Idx = $i;
                    $startDataIdx = $i + 1;
                    break;
                }
            }
        }

        if ($h1Idx < 0 && $h2Idx < 0) {
            $h1Idx = 1;
            $h2Idx = 2;
            $startDataIdx = 3;
        } elseif ($h2Idx < 0) {
            $h2Idx = $h1Idx + 1;
            $startDataIdx = $h2Idx + 1;
        }

        // 4. Deteksi kolom Wilayah ($idxBaris)
        $labelBaris = $headerBaris === 'Kalurahan' ? 'Kalurahan' : ($headerBaris === 'Kapanewon' ? 'Kapanewon' : ($headerBaris === 'Wilayah' ? 'Wilayah' : 'Nama'));
        $targetLabel = strtolower($labelBaris);

        $idxBaris = -1;
        for ($r = 0; $r < $startDataIdx; $r++) {
            if (!isset($rows[$r])) continue;
            foreach ($rows[$r] as $cIdx => $cell) {
                $cLower = strtolower(trim((string)$cell));
                if ($cLower === $targetLabel || ($targetLabel !== 'kapanewon' && strpos($cLower, $targetLabel) !== false)) {
                    $idxBaris = $cIdx;
                    break 2;
                }
            }
        }
        if ($idxBaris < 0) {
            for ($r = 0; $r < $startDataIdx; $r++) {
                if (!isset($rows[$r])) continue;
                foreach ($rows[$r] as $cIdx => $cell) {
                    $cLower = strtolower(trim((string)$cell));
                    if (strpos($cLower, 'kapanewon') !== false || strpos($cLower, 'kalurahan') !== false || strpos($cLower, 'wilayah') !== false) {
                        $idxBaris = $cIdx;
                        break 2;
                    }
                }
            }
        }
        if ($idxBaris < 0 && isset($rows[$startDataIdx])) {
            $sampleRow = $rows[$startDataIdx];
            for ($c = 0; $c < min(count($sampleRow), 4); $c++) {
                $val = strtolower(trim((string)$sampleRow[$c]));
                $clean = preg_replace('/[^a-zA-Z0-9]/', '', $val);
                if (isset($barisMap[$val]) || isset($barisMapClean[$clean])) {
                    $idxBaris = $c;
                    break;
                }
            }
        }
        if ($idxBaris < 0) {
            $idxBaris = ($headerBaris === 'Kalurahan') ? 2 : 1;
        }

        // 5. Susun pemetaan kolom
        $h1 = $h1Idx >= 0 ? $rows[$h1Idx] : [];
        $h2 = $h2Idx >= 0 ? $rows[$h2Idx] : [];

        if ($kodeDataPilah === 'ST95') {
            $colMap = $this->buildSt95ColumnMap($h1, $h2, $idxBaris);
        } else {
            $maxCols = max(count($h1), count($h2));
            $curGroup = '';
            $groupAtCol = [];
            for ($c = 0; $c < $maxCols; $c++) {
                $g = isset($h1[$c]) ? trim((string)$h1[$c]) : '';
                if ($c === 0 && strtolower($g) === 'no') $g = '';
                if ($c === $idxBaris || strtolower($g) === strtolower($labelBaris)) $g = '';
                if ($g !== '') {
                    $curGroup = $g;
                }
                $groupAtCol[$c] = $curGroup;
            }

            $colMap = [];
            for ($c = 0; $c < $maxCols; $c++) {
                if ($c === $idxBaris || $c === 0) continue;
                $grp = strtolower(trim((string)($groupAtCol[$c] ?? '')));
                $sub = strtolower(trim((string)($h2[$c] ?? '')));
                $standalone = strtolower(trim((string)($h1[$c] ?? '')));

                $matchedKode = null;
                // 1. Cocokkan parent header + subheader
                if ($grp !== '' && $sub !== '') {
                    foreach ($koloms as $col) {
                        $cHdr = strtolower(trim((string)$col->header_kolom));
                        $cNama = strtolower(trim((string)$col->nama_kolom));
                        if ($cHdr === $grp && $cNama === $sub) {
                            $matchedKode = (string)$col->kode_kolom;
                            break;
                        }
                    }
                }
                // 2. Cocokkan subheader jika parent kosong
                if (!$matchedKode && $sub !== '') {
                    foreach ($koloms as $col) {
                        $cNama = strtolower(trim((string)$col->nama_kolom));
                        if ($cNama === $sub) {
                            $matchedKode = (string)$col->kode_kolom;
                            break;
                        }
                    }
                }
                // 3. Cocokkan stand-alone header di h1 jika h2 kosong
                if (!$matchedKode && $standalone !== '') {
                    foreach ($koloms as $col) {
                        $cNama = strtolower(trim((string)$col->nama_kolom));
                        if ($cNama === $standalone) {
                            $matchedKode = (string)$col->kode_kolom;
                            break;
                        }
                    }
                }
                if ($matchedKode) {
                    $colMap[$c] = $matchedKode;
                }
            }
        }

        // 6. Baca dan simpan baris data
        $kolomsByKode = [];
        foreach ($koloms as $k) {
            $kolomsByKode[(string)$k->kode_kolom] = $k;
        }

        $inserted = 0;
        $updated = 0;
        $dataRows = 0;
        $skipped = [];
        $touchedYears = [];

        for ($r = $startDataIdx, $n = count($rows); $r < $n; $r++) {
            $line = isset($rows[$r]) ? $rows[$r] : [];
            if (empty($line) || implode('', $line) === '') continue;

            $namaWilayah = isset($line[$idxBaris]) ? trim((string)$line[$idxBaris]) : '';
            if ($namaWilayah === '' && $idxBaris !== 0 && isset($line[0])) {
                $namaWilayah = trim((string)$line[0]);
            }
            if ($namaWilayah === '') continue;

            $nl = strtolower($namaWilayah);
            // Lewati baris Rekapitulasi / Total KAB. SLEMAN
            if (strpos($nl, 'kab') !== false || strpos($nl, 'total') !== false || strpos($nl, 'jumlah') !== false
                || strpos($nl, 'rekap') !== false || strpos($nl, 'rata') !== false) {
                continue;
            }

            $kodeBaris = '';
            if (isset($barisMap[$nl])) {
                $kodeBaris = $barisMap[$nl];
            } else {
                $cleanNama = preg_replace('/^(kapanewon|kecamatan|kalurahan)\s+/i', '', $nl);
                $cleanNamaAlpha = preg_replace('/[^a-zA-Z0-9]/', '', $cleanNama);
                if (isset($barisMap[$cleanNama])) {
                    $kodeBaris = $barisMap[$cleanNama];
                } elseif (isset($barisMapClean[$cleanNamaAlpha])) {
                    $kodeBaris = $barisMapClean[$cleanNamaAlpha];
                }
            }

            if ($kodeBaris === '') {
                $skipped[] = $namaWilayah . ' (baris ' . ($r + 1) . ')';
                continue;
            }
            $dataRows++;
            $rowValues = [];

            // Pass 1: Simpan nilai sel dari file
            foreach ($colMap as $ci => $kk) {
                $rawVal = isset($line[$ci]) ? trim((string)$line[$ci]) : '';
                if ($rawVal === '') continue;

                $colObj = isset($kolomsByKode[$kk]) ? $kolomsByKode[$kk] : null;
                $isPct = false;
                if ($colObj) {
                    $tipeCol = isset($colObj->tipe_kolom) ? (string)$colObj->tipe_kolom : '';
                    $namaCol = isset($colObj->nama_kolom) ? (string)$colObj->nama_kolom : '';
                    $isPct = (stripos($tipeCol, 'persentase:') === 0 || strpos($namaCol, '%') !== false);
                } elseif ($kodeDataPilah === 'ST95') {
                    $isPct = (strpos($kk, '_sasaran') === false && strpos($kk, '_pendampingan') === false);
                }

                $numVal = $this->parseIndonesianNumber($rawVal, $isPct);
                if ($numVal === null) continue;

                $rowValues[$kk] = $numVal;
                $rowValues[strtolower($kk)] = $numVal;
                $rowValues[str_replace('.', '_', $kk)] = $numVal;
                $rowValues[strtolower(str_replace('.', '_', $kk))] = $numVal;

                $ok = $this->upsertCell($tahun, $kodeDataPilah, $kk, $kodeBaris, $numVal, $semester);
                if ($ok) $inserted++;
                $touchedYears[$tahun][$semester] = true;
            }

            // Pass 2: Auto-hitung persentase jika kolom persentase kosong di file
            if ($kodeDataPilah === 'ST95') {
                $groups = ['catin', 'bumil', 'bufas', 'baduta', 'balita'];
                foreach ($groups as $grp) {
                    $kkPct = 'ST95.' . $grp;
                    $kkSas = 'ST95.' . $grp . '_sasaran';
                    $kkPen = 'ST95.' . $grp . '_pendampingan';

                    if (!isset($rowValues[$kkPct]) && isset($rowValues[$kkSas]) && isset($rowValues[$kkPen])) {
                        $sas = (float)$rowValues[$kkSas];
                        $pen = (float)$rowValues[$kkPen];
                        if ($sas > 0) {
                            $calcVal = round(($pen / $sas) * 100, 2);
                            $ok = $this->upsertCell($tahun, $kodeDataPilah, $kkPct, $kodeBaris, $calcVal, $semester);
                            if ($ok) $inserted++;
                            $touchedYears[$tahun][$semester] = true;
                        }
                    }
                }
            } else {
                foreach ($koloms as $col) {
                    $kk = (string)$col->kode_kolom;
                    $tipe = isset($col->tipe_kolom) ? trim((string)$col->tipe_kolom) : '';
                    if (stripos($tipe, 'persentase:') !== 0) continue;
                    if (isset($rowValues[$kk])) continue;

                    $calcVal = $this->calculatePersenFormula($tipe, $rowValues, $tahun, $kodeDataPilah, $kodeBaris);
                    if ($calcVal !== null) {
                        $ok = $this->upsertCell($tahun, $kodeDataPilah, $kk, $kodeBaris, $calcVal, $semester);
                        if ($ok) $inserted++;
                        $touchedYears[$tahun][$semester] = true;
                    }
                }
            }
        }

        // Reset verifikasi untuk tahun & semester terdampak (edit = re-verify)
        $unverified = 0;
        foreach ($touchedYears as $th => $semMap) {
            foreach (array_keys($semMap) as $sm) {
                $wasVerif = (int)$this->dbDataGetValue(
                    "SELECT COUNT(*) FROM data_pilah_verifikasi
                     WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1",
                    ['kode' => $kodeDataPilah, 'tahun' => $th, 'semester' => $sm]);
                if ($wasVerif > 0) {
                    $this->dbDataQuery(
                        "UPDATE data_pilah_verifikasi SET is_verified = 0
                         WHERE kode_data_pilah = :kode AND tahun = :tahun AND semester = :semester AND is_verified = 1",
                        ['kode' => $kodeDataPilah, 'tahun' => $th, 'semester' => $sm]);
                    $unverified++;
                }
            }
        }

        $msg = 'Import selesai: ' . $dataRows . ' baris diproses (Tahun ' . $tahun . ' Semester ' . $semester . '), '
            . $inserted . ' sel data berhasil disimpan.';
        if (count($skipped) > 0) {
            $msg .= ' ' . count($skipped) . ' baris dilewati: '
                . implode('; ', array_slice($skipped, 0, 5));
        }
        if ($unverified > 0) {
            $msg .= ' ' . $unverified . ' tahun dinonaktifkan verifikasinya (data diubah).';
        }

        echo json_encode([
            'success' => true,
            'msg' => $msg,
            'rows' => $dataRows,
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped,
            'unverified' => $unverified
        ]);
        return;
    }

    private function importST95Format($rows, $kodeDataPilah, $params, $fname)
    {
        return $this->importMultiHeaderFormat($rows, $kodeDataPilah, $params, $fname);
    }
}
