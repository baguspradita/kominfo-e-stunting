<?php

class Indikator extends Database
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
            'ri.kode_indikator',
            'ri.nama_indikator',
            'rsa.sub_aspek',
            'ra.nama_aspek',
            'rk.nama_kategori'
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

    private function baseJoinSql()
    {
        return 'FROM ref_indikator ri
                INNER JOIN (
                    SELECT kode_kategori, kode_aspek, kode_sub_aspek, sub_aspek
                    FROM ref_sub_aspek
                    GROUP BY kode_kategori, kode_aspek, kode_sub_aspek
                ) rsa
                        ON rsa.kode_kategori = ri.kode_kategori
                       AND rsa.kode_aspek = ri.kode_aspek
                       AND rsa.kode_sub_aspek = ri.kode_sub_aspek
                INNER JOIN ref_aspek ra
                        ON ra.kode_kategori = ri.kode_kategori
                       AND ra.kode_aspek = ri.kode_aspek
                INNER JOIN ref_kategori rk
                        ON rk.kode_kategori = ri.kode_kategori';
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

        $sqlCount = 'SELECT COUNT(*) ' . $this->baseJoinSql() . $where;
        $count = (int)$this->dbDataGetValue($sqlCount, $sqlParams);

        $sql = 'SELECT ri.id, ri.kode_kategori, ri.kode_aspek, ri.kode_sub_aspek, ri.kode_indikator, ri.nama_indikator, ri.satuan,
                       rk.nama_kategori, ra.nama_aspek, rsa.sub_aspek '
             . $this->baseJoinSql() . $where;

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
        $array['recordsTotal'] = (int)$count;
        $array['recordsFiltered'] = (int)$count;
        $array['draw'] = isset($params['draw']) ? (int)$params['draw'] : 1;
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
        exit;
    }

    public function admin_listPrint($return = false)
    {
        $data = $this->admin_list(true);
        if ($return) {
            return $data;
        }
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_getKategori()
    {
        $sql = 'SELECT kode_kategori, nama_kategori FROM ref_kategori ORDER BY nama_kategori';
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_getAspek()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'SELECT kode_kategori, kode_aspek, nama_aspek FROM ref_aspek';
        $sqlParams = [];
        if (isset($params['kode_kategori']) && trim($params['kode_kategori']) !== '') {
            $sql .= ' WHERE kode_kategori = :kode_kategori';
            $sqlParams['kode_kategori'] = $params['kode_kategori'];
        }
        $sql .= ' ORDER BY kode_aspek';
        $data = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_getSubAspek()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = 'SELECT kode_kategori, kode_aspek, kode_sub_aspek, sub_aspek FROM ref_sub_aspek';
        $sqlParams = [];
        if (isset($params['kode_aspek']) && trim($params['kode_aspek']) !== '') {
            $sql .= ' WHERE kode_aspek = :kode_aspek';
            $sqlParams['kode_aspek'] = $params['kode_aspek'];
        }
        $sql .= ' ORDER BY kode_sub_aspek';
        $data = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);
        echo json_encode(['success' => true, 'result' => $data]);
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "INSERT INTO ref_indikator
                    (kode_kategori, kode_aspek, kode_sub_aspek, kode_indikator, nama_indikator, satuan)
                VALUES
                    (:kode_kategori, :kode_aspek, :kode_sub_aspek, :kode_indikator, :nama_indikator, :satuan)";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "UPDATE ref_indikator
                   SET kode_kategori = :kode_kategori,
                       kode_aspek = :kode_aspek,
                       kode_sub_aspek = :kode_sub_aspek,
                       kode_indikator = :kode_indikator,
                       nama_indikator = :nama_indikator,
                       satuan = :satuan
                 WHERE id = :id";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $sql = "DELETE FROM ref_indikator WHERE id = :id";
        echo $this->dbDataExecute($sql, $params['data']);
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
