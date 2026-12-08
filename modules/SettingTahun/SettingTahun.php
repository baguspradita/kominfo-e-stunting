<?php

class SettingTahun extends Database
{

    function __construct($public = null)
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
        return ['tahun', 'semester', 'aktif'];
    }

    private function ensurePrimaryKeyAvailable($data)
    {
        $primaryKey = 'id_tahun';
        if (!isset($data[$primaryKey]) || trim((string)$data[$primaryKey]) === '') {
            echo json_encode(['success' => false, 'msg' => 'Primary key wajib diisi']);
            exit;
        }

        $sql = 'SELECT COUNT(*) FROM ref_tahun WHERE id_tahun=:id_tahun';
        $exists = (int)$this->dbDataGetValue($sql, [$primaryKey => $data[$primaryKey]]);
        if ($exists > 0) {
            echo json_encode(['success' => false, 'msg' => 'Primary key ' . $data[$primaryKey] . ' sudah digunakan']);
            exit;
        }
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
                $paramName = ':search_' . $i++;
                $criteria[] = "LOWER($fieldName) LIKE $paramName";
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
        $sql = 'SELECT id_tahun, tahun, semester, aktif FROM ref_tahun';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $sql .= ' WHERE ' . $criteria;
            }
        }
        
        $sql .= ' ORDER BY CAST(tahun AS UNSIGNED) DESC, semester DESC';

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
        $countData = $this->dbDataGetValue('SELECT count(*) FROM ref_tahun');
        $array = array();
        $array['recordsTotal'] = $countData;
        $array['recordsFiltered'] = $countData;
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

    public function admin_load()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? $params['id'] : (isset($params['id_tahun']) ? $params['id_tahun'] : null);
        if (!$id && isset($params['data']['id_tahun'])) {
            $id = $params['data']['id_tahun'];
        }
        $row = $this->dbDataSelectAndReturnAll("SELECT id_tahun, tahun, semester, aktif FROM ref_tahun WHERE id_tahun = :id", ['id' => $id], true);
        echo json_encode(['success' => true, 'data' => !empty($row) ? $row[0] : null]);
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = isset($params['data']) ? $params['data'] : [];
        $tahun = isset($data['tahun']) ? trim((string)$data['tahun']) : '';
        $semester = isset($data['semester']) && (string)$data['semester'] !== '' ? (int)$data['semester'] : 1;
        $aktif = isset($data['aktif']) ? (int)$data['aktif'] : 1;

        if ($tahun === '') {
            echo json_encode(['success' => false, 'msg' => 'Tahun wajib diisi']);
            return;
        }

        // Validasi keunikan kombinasi (tahun, semester)
        $checkSql = "SELECT COUNT(*) FROM ref_tahun WHERE tahun = :tahun AND semester = :semester";
        $exists = (int)$this->dbDataGetValue($checkSql, ['tahun' => $tahun, 'semester' => $semester]);
        if ($exists > 0) {
            echo json_encode([
                'success' => false,
                'msg' => "Periode Tahun {$tahun} Semester {$semester} sudah ada di sistem."
            ]);
            return;
        }

        $sql = "INSERT INTO ref_tahun (tahun, semester, aktif) VALUES (:tahun, :semester, :aktif)";
        echo $this->dbDataExecute($sql, [
            'tahun' => $tahun,
            'semester' => $semester,
            'aktif' => $aktif
        ]);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $data = isset($params['data']) ? $params['data'] : [];
        $id_tahun = isset($data['id_tahun']) ? (int)$data['id_tahun'] : 0;
        $tahun = isset($data['tahun']) ? trim((string)$data['tahun']) : '';
        $semester = isset($data['semester']) && (string)$data['semester'] !== '' ? (int)$data['semester'] : 1;
        $aktif = isset($data['aktif']) ? (int)$data['aktif'] : 1;

        if ($id_tahun <= 0) {
            echo json_encode(['success' => false, 'msg' => 'ID Tahun tidak valid']);
            return;
        }
        if ($tahun === '') {
            echo json_encode(['success' => false, 'msg' => 'Tahun wajib diisi']);
            return;
        }

        // Validasi keunikan kombinasi (tahun, semester) pada id_tahun yang berbeda
        $checkSql = "SELECT COUNT(*) FROM ref_tahun WHERE tahun = :tahun AND semester = :semester AND id_tahun != :id_tahun";
        $exists = (int)$this->dbDataGetValue($checkSql, [
            'tahun' => $tahun,
            'semester' => $semester,
            'id_tahun' => $id_tahun
        ]);
        if ($exists > 0) {
            echo json_encode([
                'success' => false,
                'msg' => "Periode Tahun {$tahun} Semester {$semester} sudah ada di sistem."
            ]);
            return;
        }

        $sql = "UPDATE ref_tahun SET tahun = :tahun, semester = :semester, aktif = :aktif WHERE id_tahun = :id_tahun";
        echo $this->dbDataExecute($sql, [
            'id_tahun' => $id_tahun,
            'tahun' => $tahun,
            'semester' => $semester,
            'aktif' => $aktif
        ]);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id_tahun = isset($params['data']['id_tahun']) ? (int)$params['data']['id_tahun'] : (isset($params['id_tahun']) ? (int)$params['id_tahun'] : 0);
        $sql = "DELETE FROM ref_tahun WHERE id_tahun = :id_tahun";
        echo $this->dbDataExecute($sql, ['id_tahun' => $id_tahun]);
    }

    public function admin_pdf()
    {
        $data['value'] = $this->admin_list(true);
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
