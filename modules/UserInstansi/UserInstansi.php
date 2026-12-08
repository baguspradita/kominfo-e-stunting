<?php

class UserInstansi extends Database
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

    public function admin_list($return = false)
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sqlParams = [];
        $userId = isset($params['user_id']) && trim((string)$params['user_id']) !== '' ? $params['user_id'] : '';
        $sqlParams['list_user_id'] = $userId;

        $where = '';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $where = ' WHERE ' . $criteria;
            }
        }

        $from = 'FROM ref_instansi ri';
        $countSql = 'SELECT COUNT(*) ' . $from . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT ri.id, ri.id_instansi, ri.nama_instansi,
                       CASE WHEN EXISTS (
                           SELECT 1 FROM user_has_instansi uhi
                           WHERE uhi.id_instansi = ri.id_instansi
                             AND uhi.user_id = :list_user_id
                       ) THEN 1 ELSE 0 END AS assigned '
             . $from . $where;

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

    public function admin_tampilCheckbox()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $userId = $params['user_id'] ?? '';
        $idInstansi = $params['id_instansi'] ?? '';
        $sql = 'SELECT COUNT(*) FROM user_has_instansi
                WHERE user_id=:user_id AND id_instansi=:id_instansi';
        $count = (int)$this->dbDataGetValue($sql, [
            'user_id' => $userId,
            'id_instansi' => $idInstansi
        ]);
        echo json_encode(['success' => true, 'msg' => $count > 0 ? 'berhasil' : 'gagal']);
    }

    public function admin_tambahkan()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "INSERT IGNORE INTO user_has_instansi (user_id, tahun, id_instansi)
                VALUES (:user_id, YEAR(NOW()), :id_instansi)";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "DELETE FROM user_has_instansi
                WHERE user_id=:user_id AND id_instansi=:id_instansi";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'];
        $sql = 'SELECT COUNT(*) FROM ref_instansi WHERE id_instansi=:id_instansi';
        $exists = (int)$this->dbDataGetValue($sql, ['id_instansi' => $data['id_instansi'] ?? '']);
        if ($exists > 0) {
            echo json_encode(['success' => false, 'msg' => 'Kode Instansi Sudah Ada']);
            return;
        }
        $sql = "INSERT INTO ref_instansi (id_instansi, nama_instansi) VALUES (:id_instansi, :nama_instansi)";
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "UPDATE ref_instansi SET id_instansi=:id_instansi, nama_instansi=:nama_instansi WHERE id=:id";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_delInstansi()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = $params['data'];
        $idInstansi = $data['id_instansi'] ?? '';
        $this->dbDataExecute("DELETE FROM user_has_instansi WHERE id_instansi=:id_instansi", ['id_instansi' => $idInstansi]);
        echo $this->dbDataExecute("DELETE FROM ref_instansi WHERE id_instansi=:id_instansi", ['id_instansi' => $idInstansi]);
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
