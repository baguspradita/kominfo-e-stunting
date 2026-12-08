<?php

class UserUnit extends Database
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

    private function findField()
    {
        return [
            'ri.id_instansi',
            'ri.nama_instansi'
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

    public function admin_userList()
    {
        $sql = 'SELECT user_id, username, nama FROM users ORDER BY user_id';
        $data = $this->dbFwSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => $data]);
    }

    private function getListData($assignedOnly, $return)
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sqlParams = [];
        $userId = isset($params['user_id']) && trim((string)$params['user_id']) !== '' ? $params['user_id'] : '';
        $sqlParams['list_user_id'] = $userId;

        $exists = 'EXISTS (SELECT 1 FROM user_has_unit uhu
                    WHERE uhu.kode_unit_kerja = ri.id_instansi
                      AND uhu.user_id = :list_user_id)';
        $existsCondition = $assignedOnly ? $exists : 'NOT ' . $exists;

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where = ' WHERE ' . $criteria;
            }
        }
        $where .= $where === '' ? ' WHERE ' . $existsCondition : ' AND ' . $existsCondition;

        $from = 'FROM ref_instansi ri';
        $countSql = 'SELECT COUNT(*) ' . $from . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT ri.id, ri.id_instansi, ri.nama_instansi ' . $from . $where;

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

    public function admin_list($return = false)
    {
        return $this->getListData(false, $return);
    }

    public function admin_list2($return = false)
    {
        return $this->getListData(true, $return);
    }

    public function admin_tambahkan()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'] ?? [];
        $idUnit = isset($data['id']) ? (int)$data['id'] : 0;
        $kodeUnit = isset($data['id_instansi']) ? $data['id_instansi'] : '';
        if ($idUnit <= 0 || $kodeUnit === '') {
            echo json_encode(['success' => false, 'msg' => 'Data instansi tidak lengkap']);
            return;
        }
        $sql = "INSERT IGNORE INTO user_has_unit (user_id, id_unit_kerja, kode_unit_kerja)
                VALUES (:user_id, :id_unit_kerja, :kode_unit_kerja)";
        echo $this->dbDataExecute($sql, [
            'user_id' => isset($data['user_id']) ? $data['user_id'] : '',
            'id_unit_kerja' => $idUnit,
            'kode_unit_kerja' => $kodeUnit
        ]);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'] ?? [];
        $sql = "DELETE FROM user_has_unit
                WHERE user_id=:user_id AND id_unit_kerja=:id_unit_kerja AND kode_unit_kerja=:kode_unit_kerja";
        echo $this->dbDataExecute($sql, [
            'user_id' => isset($data['user_id']) ? $data['user_id'] : '',
            'id_unit_kerja' => isset($data['id']) ? (int)$data['id'] : 0,
            'kode_unit_kerja' => isset($data['id_instansi']) ? $data['id_instansi'] : ''
        ]);
    }

    public function admin_pdf()
    {
        $rows = $this->getListData(true, true);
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
