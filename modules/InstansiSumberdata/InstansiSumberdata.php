<?php

class InstansiSumberdata extends Database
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

    private function getKodeInstansi(&$params)
    {
        return isset($params['kode_instansi']) ? trim($params['kode_instansi']) : '';
    }

    private function findField()
    {
        return [
            's.kode_sumberdata',
            's.nama_sumberdata'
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

    public function admin_list($return = false)
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sqlParams = [];
        $kodeInstansi = $this->getKodeInstansi($params);
        $sqlParams['kode_instansi'] = $kodeInstansi;

        $where = ' WHERE s.kode_sumberdata NOT IN
                    (SELECT kode_sumberdata FROM instansi_has_sumberdata
                     WHERE id_instansi = :kode_instansi)';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where .= ' AND ' . $criteria;
            }
        }

        $from = 'FROM sumber_data s';
        $countSql = 'SELECT COUNT(*) ' . $from . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT s.kode_sumberdata, s.nama_sumberdata AS sumberdata '
             . $from . $where;

        $sql .= ' ORDER BY s.kode_sumberdata';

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

        $array = [];
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $count;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
    }

    public function admin_list2($return = false)
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sqlParams = [];
        $kodeInstansi = $this->getKodeInstansi($params);
        $sqlParams['kode_instansi'] = $kodeInstansi;

        $from = 'FROM sumber_data s
                 JOIN instansi_has_sumberdata ihs ON ihs.kode_sumberdata = s.kode_sumberdata
                    AND ihs.id_instansi = :kode_instansi';
        $where = ' WHERE 1 = 1';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where .= ' AND ' . $criteria;
            }
        }

        $countSql = 'SELECT COUNT(*) ' . $from . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT ihs.id AS id_mapping, s.kode_sumberdata, s.nama_sumberdata AS sumberdata '
             . $from . $where;

        $sql .= ' ORDER BY s.kode_sumberdata';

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

        $array = [];
        $array['recordsTotal'] = $count;
        $array['recordsFiltered'] = $count;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
    }

    public function admin_listPrint($return = false)
    {
        $data = $this->admin_list2(true);
        if ($return) {
            return $data;
        }
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_tambahkan()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'INSERT IGNORE INTO instansi_has_sumberdata (id_instansi, kode_sumberdata)
                VALUES (:id_instansi, :kode_sumberdata)';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'UPDATE instansi_has_sumberdata
                SET id_instansi=:id_instansi, kode_sumberdata=:kode_sumberdata
                WHERE id=:id';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'DELETE FROM instansi_has_sumberdata
                WHERE id_instansi=:id_instansi AND kode_sumberdata=:kode_sumberdata';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_getListInstansi()
    {
        $sql = 'SELECT id_instansi AS kode_instansi, nama_instansi AS instansi
                FROM ref_instansi ORDER BY id_instansi';
        $rows = $this->dbDataSelectAndReturnAll($sql, [], true);
        $return = new stdClass();
        $return->list_instansi = $rows;
        echo json_encode($return);
    }

    public function admin_pdf()
    {
        $rows = $this->admin_list2(true);
        $nomor = 0;
        foreach ($rows as $row) {
            $nomor++;
            if (is_object($row)) {
                $row->nomor = $nomor;
            } elseif (is_array($row)) {
                $row['nomor'] = $nomor;
            }
        }
        $data['value'] = $rows;
        $data['judul'] = "Mapping Sumber Data Instansi";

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
        $pdf->Output('instansi_sumberdata.pdf', 'D');
    }
}
