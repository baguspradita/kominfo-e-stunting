<?php

class CapaianIndikator extends Database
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

    private function get_userId()
    {
        $user = new Os;
        $userData = $user->getUserData();
        $userDataArr = json_decode($userData);
        return $userDataArr->user_id;
    }

    private function findField()
    {
        return [
            'indikator',
            'keterangan',
            'kode_indikator'
        ];
    }

    private function buildSqlSearchingCriteria($keywords, $findField, &$params)
    {
        $arrayKata = explode(' ', strtolower($keywords));
        $queryCriteria = [];
        $i = 0;
        foreach ($arrayKata as $hasil) {
            $hasil = trim($hasil);
            if ($hasil === '') {
                continue;
            }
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

    // =====================================================================
    // DAFTAR TAHUN (kolom tahun dinamis mengikuti data yang ada)
    // =====================================================================

    private function getTahunList()
    {
        $data = $this->dbDataSelectAndReturnAll(
            "SELECT DISTINCT tahun FROM data_capaian_indikator ORDER BY CAST(tahun AS UNSIGNED) ASC",
            null,
            true
        );
        $years = [];
        foreach ((array)$data as $row) {
            $years[] = $row->tahun;
        }
        return $years;
    }

    public function admin_tahun()
    {
        $result = [];
        foreach ($this->getTahunList() as $tahun) {
            $result[] = (object)['tahun' => $tahun];
        }
        echo json_encode(['success' => true, 'result' => $result]);
    }

    /**
     * Nilai capaian per tahun = nilai bulan Desember (cumulative),
     * coalesce(data_fix, rumus) mengikuti SIGAS.
     */
    private function hitung_data_pertahun($kode_indikator, $years)
    {
        $queryRumus = '';
        $sql = 'SELECT operasi_math_query FROM capaian_indikator WHERE kode_indikator = :kode_indikator';
        $arrayData = $this->dbDataSelectAndReturnAll($sql, ['kode_indikator' => $kode_indikator], true);
        if (isset($arrayData[0])) {
            $queryRumus = $arrayData[0]->operasi_math_query;
        }

        $result = [];
        foreach ($years as $thn) {
            $thn = (string)$thn;
            if ($queryRumus != '') {
                $q = str_replace('paramtahun', $thn, $queryRumus);
                $q = str_replace('parambulan', 12, $q);
                $sql = "select coalesce(data_fix,($q)) dataku from data_capaian_indikator
                        where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=12 and tahun=$thn";
            } else {
                $sql = "select coalesce(data_fix) dataku from data_capaian_indikator
                        where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=12 and tahun=$thn";
            }
            try {
                $dataCurrent = $this->dbDataGetValue($sql);
            } catch (Exception $e) {
                $sql = "select coalesce(data_fix) dataku from data_capaian_indikator
                        where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=12 and tahun=$thn";
                $dataCurrent = $this->dbDataGetValue($sql);
            }
            $result[$thn] = ($dataCurrent !== false && $dataCurrent !== null && $dataCurrent !== '') ? $dataCurrent : 0;
        }
        return $result;
    }

    /**
     * Versi batch dari hitung_data_pertahun.
     * Semua operasi_math_query diambil 1 query, dan nilai tanpa rumus diambil
     * 1 query untuk semua kode+tahun (menghilangkan N+1).
     * @param  array $kodeList daftar kode_indikator
     * @param  array $years    daftar tahun
     * @return array [kode => [tahun => nilai]]
     */
    private function hitung_data_pertahun_batch($kodeList, $years)
    {
        $kodeList = array_values((array)$kodeList);
        $years = array_values((array)$years);
        $result = [];
        if (empty($kodeList) || empty($years)) {
            return $result;
        }

        foreach ($kodeList as $kode) {
            foreach ($years as $thn) {
                $result[$kode][(string)$thn] = 0;
            }
        }

        // 1. Ambil operasi_math_query utk semua kode sekaligus (1 query)
        $inKode = implode(',', array_map(function ($k) {
            return "'" . addslashes($k) . "'";
        }, $kodeList));
        $sqlRumus = "SELECT kode_indikator, operasi_math_query FROM capaian_indikator
                     WHERE kode_indikator IN ($inKode)";
        $rumusRows = $this->dbDataSelectAndReturnAll($sqlRumus, null, true);
        $rumusMap = [];
        foreach ((array)$rumusRows as $r) {
            $rumusMap[$r->kode_indikator] = $r->operasi_math_query;
        }

        // 2. Pisahkan kode tanpa rumus (bisa di-batch) vs dengan rumus (SQL dinamis)
        $tanpaRumus = [];
        $denganRumus = [];
        foreach ($kodeList as $kode) {
            if (isset($rumusMap[$kode]) && trim((string)$rumusMap[$kode]) !== '') {
                $denganRumus[] = $kode;
            } else {
                $tanpaRumus[] = $kode;
            }
        }

        // 3. Batch nilai tahun untuk kode tanpa rumus (1 query utk semua kode+tahun)
        if (!empty($tanpaRumus)) {
            $inTahun = implode(',', array_map(function ($t) {
                return (int)$t;
            }, $years));
            $inKode2 = implode(',', array_map(function ($k) {
                return "'" . addslashes($k) . "'";
            }, $tanpaRumus));
            $sql = "SELECT kode_indikator, tahun, coalesce(data_fix) dataku
                    FROM data_capaian_indikator
                    WHERE bulan=12 AND tahun IN ($inTahun) AND kode_indikator IN ($inKode2)";
            $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
            foreach ((array)$rows as $r) {
                $nilai = ($r->dataku !== null && $r->dataku !== '') ? $r->dataku : 0;
                $result[$r->kode_indikator][(string)$r->tahun] = $nilai;
            }
        }

        // 4. Kode dengan rumus -> per kode per tahun (rumus = SQL dinamis per indikator)
        foreach ($denganRumus as $kode) {
            $queryRumus = $rumusMap[$kode];
            foreach ($years as $thn) {
                $thn = (string)$thn;
                $q = str_replace('paramtahun', $thn, $queryRumus);
                $q = str_replace('parambulan', 12, $q);
                $sql = "select coalesce(data_fix,($q)) dataku from data_capaian_indikator
                        where kode_indikator='" . addslashes($kode) . "' and bulan=12 and tahun=$thn";
                try {
                    $dataCurrent = $this->dbDataGetValue($sql);
                } catch (Exception $e) {
                    $sql = "select coalesce(data_fix) dataku from data_capaian_indikator
                            where kode_indikator='" . addslashes($kode) . "' and bulan=12 and tahun=$thn";
                    $dataCurrent = $this->dbDataGetValue($sql);
                }
                $result[$kode][$thn] = ($dataCurrent !== false && $dataCurrent !== null && $dataCurrent !== '') ? $dataCurrent : 0;
            }
        }

        return $result;
    }

    // =====================================================================
    // DAFTAR CAPAIAN INDIKATOR
    // =====================================================================

    public function admin_list($return = false)
    {
        $params = $this->getParams();
        $sqlParams = [];

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $this->findField(), $sqlParams);
            if ($criteria !== '') {
                $where = ' WHERE ' . $criteria;
            }
        }

        $countSql = 'SELECT COUNT(*) FROM capaian_indikator' . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT * FROM capaian_indikator' . $where;
        $sql .= ' ORDER BY kode_indikator ASC';

        if (isset($params['start'])) {
            $start = (int)$params['start'];
            $limit = (int)$params['length'];
            if ($limit === -1) {
                $limit = 100000;
            }
            $sql .= " LIMIT $start,$limit ";
        }

        $arrayData = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);
        if ($return) {
            return $arrayData;
        }

        $years = $this->getTahunList();

        // Kumpulkan kode indikator utk batch
        $kodeList = [];
        foreach ((array)$arrayData as $val) {
            $kodeList[] = $val->kode_indikator;
        }

        // 1 query sumberdata utk semua kode
        $sumberdataMap = [];
        if (!empty($kodeList)) {
            $inKode = implode(',', array_map(function ($k) {
                return "'" . addslashes($k) . "'";
            }, $kodeList));
            $q = "select i.kode_indikator, i.simbol_temp, s.nama_sumberdata sumberdata
                  from indikator_has_sumberdata i
                  inner join sumber_data s on s.kode_sumberdata = i.kode_sumberdata
                  where i.kode_indikator IN ($inKode)";
            $dataSumber = $this->dbDataSelectAndReturnAll($q, null, true);
            foreach ((array)$dataSumber as $sd) {
                $sumberdataMap[$sd->kode_indikator][] = $sd;
            }
        }

        // Nilai per tahun utk semua kode (batch, tanpa N+1)
        $dataTahunAll = $this->hitung_data_pertahun_batch($kodeList, $years);

        $idx = 0;
        foreach ((array)$arrayData as $val) {
            $kode_indikator = $val->kode_indikator;
            $arrayData[$idx]->sumberdata = isset($sumberdataMap[$kode_indikator])
                ? $sumberdataMap[$kode_indikator]
                : [];

            $dataTahun = isset($dataTahunAll[$kode_indikator]) ? $dataTahunAll[$kode_indikator] : [];
            foreach ($years as $thn) {
                $thnKey = 't' . $thn;
                $arrayData[$idx]->$thnKey = isset($dataTahun[$thn]) ? $dataTahun[$thn] : 0;
            }
            $idx++;
        }

        $array = [];
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $count;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
    }

    public function admin_listPrint($return = false)
    {
        $params = $this->getParams();
        $sqlParams = [];

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $this->findField(), $sqlParams);
            if ($criteria !== '') {
                $where = ' WHERE ' . $criteria;
            }
        }

        $sql = 'SELECT * FROM capaian_indikator' . $where . ' ORDER BY kode_indikator ASC';

        if (isset($params['start'])) {
            $start = (int)$params['start'];
            $limit = (int)$params['length'];
            if ($limit === -1) {
                $limit = 100000;
            }
            $sql .= " LIMIT $start,$limit ";
        }

        $arrayData = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);

        $years = $this->getTahunList();

        // Nilai per tahun utk semua kode (batch, tanpa N+1)
        $kodeList = [];
        foreach ((array)$arrayData as $val) {
            $kodeList[] = $val->kode_indikator;
        }
        $dataTahunAll = $this->hitung_data_pertahun_batch($kodeList, $years);

        $idx = 0;
        foreach ((array)$arrayData as $val) {
            $kode_indikator = $val->kode_indikator;
            $dataTahun = isset($dataTahunAll[$kode_indikator]) ? $dataTahunAll[$kode_indikator] : [];
            foreach ($years as $thn) {
                $thnKey = 't' . $thn;
                $arrayData[$idx]->$thnKey = isset($dataTahun[$thn]) ? $dataTahun[$thn] : 0;
            }
            $idx++;
        }

        if ($return) {
            return $arrayData;
        }

        $yearObjects = [];
        foreach ($years as $tahun) {
            $yearObjects[] = (object)['tahun' => $tahun];
        }
        echo json_encode(['success' => true, 'result' => $arrayData, 'years' => $yearObjects]);
    }

    // =====================================================================
    // CRUD
    // =====================================================================

    public function admin_add()
    {
        $params = $this->getParams();
        $data = isset($params['data']) ? $params['data'] : $params;
        $userId = $this->get_userId();

        $kode = isset($data['kode_indikator']) ? (string)$data['kode_indikator'] : '';
        $kode = trim($kode);
        if ($kode === '') {
            echo '{"success" : false, "msg" : "Kode Indikator harus diisi"}';
            return;
        }

        $sqlK = "SELECT COUNT(*) FROM capaian_indikator WHERE kode_indikator = :kode_indikator";
        if ((int)$this->dbDataGetValue($sqlK, ['kode_indikator' => $kode]) > 0) {
            echo '{"success" : false, "msg" : "Kode Indikator Sudah Ada"}';
            return;
        }

        $level = count(explode('.', $kode));
        $sql = "INSERT INTO capaian_indikator
                (indikator, keterangan, satuan, input_date, user_input, kode_indikator, level)
                VALUES (:indikator, :keterangan, :satuan, now(), :user_input, :kode_indikator, :level)";
        $sqlParams = [
            'indikator' => isset($data['indikator']) ? $data['indikator'] : '',
            'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : '',
            'satuan' => isset($data['satuan']) ? $data['satuan'] : '',
            'user_input' => $userId,
            'kode_indikator' => $kode,
            'level' => $level,
        ];
        echo $this->dbDataExecute($sql, $sqlParams);
    }

    public function admin_update()
    {
        $params = $this->getParams();
        $data = isset($params['data']) ? $params['data'] : $params;
        $userId = $this->get_userId();

        $id = isset($data['id']) ? $data['id'] : 0;
        $kode = isset($data['kode_indikator']) ? (string)$data['kode_indikator'] : '';
        $kode = trim($kode);
        if ($kode === '') {
            echo '{"success" : false, "msg" : "Kode Indikator harus diisi"}';
            return;
        }

        $sqlK = "SELECT COUNT(*) FROM capaian_indikator WHERE kode_indikator = :kode_indikator AND id != :id";
        if ((int)$this->dbDataGetValue($sqlK, ['kode_indikator' => $kode, 'id' => $id]) > 0) {
            echo '{"success" : false, "msg" : "Kode Indikator Sudah Ada"}';
            return;
        }

        $level = count(explode('.', $kode));
        $sql = "UPDATE capaian_indikator SET
                    indikator = :indikator,
                    id_urusan = :id_urusan,
                    keterangan = :keterangan,
                    satuan = :satuan,
                    update_date = now(),
                    user_update = :user_update,
                    kode_indikator = :kode_indikator,
                    level = :level
                WHERE id = :id";
        $sqlParams = [
            'indikator' => isset($data['indikator']) ? $data['indikator'] : '',
            'id_urusan' => isset($data['id_urusan']) ? $data['id_urusan'] : 0,
            'keterangan' => isset($data['keterangan']) ? $data['keterangan'] : '',
            'satuan' => isset($data['satuan']) ? $data['satuan'] : '',
            'user_update' => $userId,
            'kode_indikator' => $kode,
            'level' => $level,
            'id' => $id,
        ];
        echo $this->dbDataExecute($sql, $sqlParams);
    }

    public function admin_delete()
    {
        $params = $this->getParams();
        $data = isset($params['data']) ? $params['data'] : $params;
        $sql = 'DELETE FROM capaian_indikator WHERE id = :id';
        echo $this->dbDataExecute($sql, $data);
    }

    // =====================================================================
    // DROPDOWN URUSAN (level 1)
    // =====================================================================

    public function admin_getUrusan()
    {
        $sql = "SELECT id, kode_indikator, indikator FROM capaian_indikator WHERE level = 1 ORDER BY kode_indikator ASC";
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
    }

    // =====================================================================
    // VIEW DATA PER BULAN (modal lihat data)
    // =====================================================================

    public function admin_listViewDataBulan()
    {
        $params = $this->getParams();
        $kode_indikator = isset($params['kode_indikator']) ? (string)$params['kode_indikator'] : '';

        $sql = "SELECT tahun FROM data_capaian_indikator GROUP BY tahun ORDER BY CAST(tahun AS UNSIGNED) ASC";
        $dataTahun = $this->dbDataSelectAndReturnAll($sql, null, true);
        $dataTahun = is_array($dataTahun) ? $dataTahun : [];

        $queryRumus = '';
        $sqlR = 'SELECT operasi_math_query FROM capaian_indikator WHERE kode_indikator = :kode_indikator';
        $arr = $this->dbDataSelectAndReturnAll($sqlR, ['kode_indikator' => $kode_indikator], true);
        if (isset($arr[0])) {
            $queryRumus = $arr[0]->operasi_math_query;
        }

        $bulanList = [
            1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'aprl', 5 => 'mei', 6 => 'jun',
            7 => 'jul', 8 => 'agt', 9 => 'sept', 10 => 'okt', 11 => 'nov', 12 => 'des'
        ];

        $result = [];
        foreach ($dataTahun as $thn) {
            $tahun = $thn->tahun;
            $selectCols = [];
            foreach ($bulanList as $b => $alias) {
                if ($queryRumus != '') {
                    $q = str_replace('paramtahun', $tahun, $queryRumus);
                    $q = str_replace('parambulan', $b, $q);
                    $expr = "coalesce(data_fix,(" . $q . "))";
                } else {
                    $expr = "coalesce(data_fix)";
                }
                $selectCols[] = "(select " . $expr . " from data_capaian_indikator
                                  where tahun=$tahun and kode_indikator='" . addslashes($kode_indikator) . "' and bulan=$b) " . $alias;
            }
            $sqlGetData = "select " . (int)$tahun . " tahun, " . implode(', ', $selectCols);
            $dataku = $this->dbDataSelectAndReturnAll($sqlGetData, null, true);
            if (isset($dataku[0])) {
                $result[] = $dataku[0];
            }
        }

        echo json_encode(['success' => true, 'result' => $result]);
    }

    // =====================================================================
    // PDF EXPORT
    // =====================================================================

    public function admin_pdf()
    {
        $rows = $this->admin_listPrint(true);
        $years = $this->getTahunList();

        $nomor = 0;
        foreach ((array)$rows as $row) {
            $nomor++;
            $row->nomor = $nomor;
            $row->years = [];
            foreach ($years as $tahun) {
                $thnKey = 't' . $tahun;
                $row->years[] = (object)[
                    'tahun' => $tahun,
                    'nilai' => isset($row->$thnKey) ? $row->$thnKey : 0
                ];
            }
        }

        $data['value'] = is_array($rows) ? $rows : [];
        $data['years'] = [];
        foreach ($years as $tahun) {
            $data['years'][] = (object)['tahun' => $tahun];
        }
        $data['judul'] = 'Capaian Indikator';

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
        $pdf->AddPage('L', 'A4');
        $pdf->writeHTML($pdf->content, true, 0, true, 0);
        $pdf->Output('capaian_indikator.pdf', 'D');
    }
}
