<?php

class DataPerInstansi extends Database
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

    private function get_userId()
    {
        $user = new os;
        $userData = $user->getUserData();
        $userDataArr = json_decode($userData);
        return $userDataArr->user_id;
    }

    private function findField()
    {
        return [
            'd.deskripsi',
            'd.id_instansi',
            'd.jenis_data',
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

    public function admin_list($return = false)
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sqlParams = [];

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where = ' WHERE ' . $criteria;
            }
        }

        $from = 'FROM data_per_instansi d
                 LEFT JOIN ref_instansi ri ON ri.id_instansi = d.id_instansi';
        $countSql = 'SELECT COUNT(*) ' . $from . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT d.id_data_per_instansi, d.deskripsi, d.id_instansi, d.jenis_data,
                       d.user_input, d.user_update, d.tgl_input, d.tgl_update,
                       COALESCE(ri.nama_instansi, "") AS nama_instansi '
             . $from . $where;

        $sql .= ' ORDER BY CAST(d.id_instansi AS UNSIGNED), d.id_data_per_instansi';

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
        $data = $this->admin_list(true);
        if ($return) {
            return $data;
        }
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_getListInstansi()
    {
        $sql = 'SELECT id_instansi, id_instansi AS kode_instansi, nama_instansi AS instansi
                FROM ref_instansi ORDER BY CAST(id_instansi AS UNSIGNED)';
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'];
        $sql = 'INSERT INTO data_per_instansi (deskripsi, id_instansi, jenis_data, user_input, tgl_input)
                VALUES (:deskripsi, :id_instansi, :jenis_data, :user_input, NOW())';
        $data['user_input'] = $this->get_userId();
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'];
        $sql = 'UPDATE data_per_instansi
                SET deskripsi=:deskripsi, id_instansi=:id_instansi, jenis_data=:jenis_data,
                    user_update=:user_update, tgl_update=NOW()
                WHERE id_data_per_instansi=:id_data_per_instansi';
        $data['user_update'] = $this->get_userId();
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'DELETE FROM data_per_instansi WHERE id_data_per_instansi=:id_data_per_instansi';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_pdf()
    {
        $rows = $this->admin_list(true);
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
        $data['judul'] = "Data Gender Per Instansi";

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
        $pdf->Output('data_per_instansi.pdf', 'D');
    }
}
