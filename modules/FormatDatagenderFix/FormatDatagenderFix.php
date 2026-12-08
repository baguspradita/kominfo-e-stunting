<?php

class FormatDatagenderFix extends Database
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

    private function baseSql()
    {
        return "SELECT a.id_data_pilah,
                       a.kode_data_pilah,
                       a.judul_data_pilah,
                       a.kode_instansi,
                       a.instansi,
                       a.header_baris
                FROM data_pilah a
                WHERE a.aktif = 1";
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
        $sqlParams = [];
        $findField = ['judul_data_pilah', 'kode_data_pilah', 'instansi'];

        $where = '';
        $tipe = isset($params['data']) ? trim($params['data']) : '';
        if (in_array($tipe, ['Kapanewon', 'Kalurahan'], true)) {
            $where .= ' AND a.header_baris = :tipe_matriks';
            $sqlParams['tipe_matriks'] = $tipe;
        }
        if (isset($params['search']) && isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where .= ' AND ' . $criteria;
            }
        }

        $countSql = 'SELECT COUNT(*) FROM data_pilah a WHERE a.aktif = 1' . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = $this->baseSql();
        if ($where !== '') {
            $sql = "SELECT a.id_data_pilah, a.kode_data_pilah, a.judul_data_pilah, a.kode_instansi, a.instansi, a.header_baris FROM data_pilah a WHERE a.aktif = 1" . $where;
        }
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
        $sql = "SELECT id_instansi, nama_instansi FROM ref_instansi
                ORDER BY CAST(id_instansi AS UNSIGNED) ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($rows) ? $rows : []]);
    }

    public function admin_tahun()
    {
        $sql = "SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        $tahun = [];
        foreach ((array)$rows as $row) {
            $tahun[] = (int)$row->tahun;
        }
        echo json_encode(['success' => true, 'result' => $tahun]);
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
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : 0;
        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'parameter tidak lengkap']);
            return;
        }
        $sql = "SELECT COUNT(*) FROM data_pilah_verifikasi
                WHERE kode_data_pilah = :kode AND tahun = :tahun AND is_verified = 1";
        $count = (int)$this->dbDataGetValue($sql, ['kode' => $kodeDataPilah, 'tahun' => $tahun]);
        $sql2 = "SELECT operator_status FROM data_pilah_verifikasi
                 WHERE kode_data_pilah = :kode AND tahun = :tahun LIMIT 1";
        $opStatus = (int)$this->dbDataGetValue($sql2, ['kode' => $kodeDataPilah, 'tahun' => $tahun]);
        echo json_encode([
            'success' => true,
            'is_verified' => $count > 0 ? 1 : 0,
            'operator_status' => $opStatus
        ]);
    }

    public function admin_setOperatorStatus()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : 0;
        $operatorStatus = isset($params['operator_status']) ? (int)$params['operator_status'] : 0;
        if ($kodeDataPilah === '' || $tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'parameter tidak lengkap']);
            return;
        }
        if ($operatorStatus !== 0 && $operatorStatus !== 1 && $operatorStatus !== 2) {
            $operatorStatus = 0;
        }
        $sql = "INSERT INTO data_pilah_verifikasi (kode_data_pilah, tahun, operator_status, updated_at)
                VALUES (:kode, :tahun, :status, NOW())
                ON DUPLICATE KEY UPDATE operator_status = :status2, updated_at = NOW()";
        if ($this->dbDataExecute($sql, [
            'kode' => $kodeDataPilah,
            'tahun' => $tahun,
            'status' => $operatorStatus,
            'status2' => $operatorStatus
        ]) === false) {
            echo json_encode(['success' => false, 'msg' => 'Gagal update status operator']);
            return;
        }
        echo json_encode(['success' => true]);
    }

    public function admin_updateDataFormat()
    {
        // Not used for read-only
        echo json_encode(['success' => false, 'msg' => 'Unauthorized']);
    }

    public function admin_pdf()
    {
        $params = $this->getParams();
        $instansi = isset($params['data']) ? (string)$params['data'] : 'all';
        $bind = [];
        if ($instansi !== '' && $instansi !== 'all' && $instansi !== '0') {
            $bind['instansi'] = $instansi;
        }
        $rows = $this->dbDataSelectAndReturnAll($this->buildListSql($instansi, $bind), $bind, true);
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
}
