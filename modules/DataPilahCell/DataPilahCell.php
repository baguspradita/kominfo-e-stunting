<?php

class DataPilahCell extends Database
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

    private function findField()
    {
        return [
            'tahun',
            'kode_data_pilah',
            'kode_kolom',
            'kode_baris',
            'val'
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
    // DROPDOWN
    // =====================================================================

    public function admin_getKodePilah()
    {
        $sql = "SELECT DISTINCT kode_data_pilah, judul_data_pilah FROM data_pilah ORDER BY kode_data_pilah ASC";
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
    }

    public function admin_getKodeKolom()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT kode_kolom, nama_kolom FROM data_pilah_kolom WHERE kode_data_pilah = :kode_data_pilah ORDER BY id_data_pilah_kolom";
        $data = $this->dbDataSelectAndReturnAll($sql, ['kode_data_pilah' => $kodeDataPilah], true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
    }

    public function admin_getKodeBaris()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT kode_baris, nama_baris FROM data_pilah_baris WHERE kode_data_pilah = :kode_data_pilah ORDER BY id_data_pilah_baris";
        $data = $this->dbDataSelectAndReturnAll($sql, ['kode_data_pilah' => $kodeDataPilah], true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
    }

    public function admin_listTahun()
    {
        $sql = "SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        $tahun = [];
        foreach ((array)$rows as $row) {
            $tahun[] = (int)$row->tahun;
        }
        echo json_encode(['success' => true, 'result' => $tahun]);
    }

    // =====================================================================
    // DAFTAR DATA PILAH CELL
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

        $countSql = 'SELECT COUNT(*) FROM data_pilah_cell' . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = 'SELECT * FROM data_pilah_cell' . $where;
        $sql .= ' ORDER BY id_data_pilah_cell';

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

    // =====================================================================
    // CRUD
    // =====================================================================

    public function admin_add()
    {
        $params = $this->getParams();
        $data = $params['data'];

        $sql = "INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_kolom, kode_baris, val)
                VALUES (:tahun, :kode_data_pilah, :kode_kolom, :kode_baris, :val)";
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_update()
    {
        $params = $this->getParams();
        $data = $params['data'];

        $sql = "UPDATE data_pilah_cell
                SET tahun=:tahun, kode_data_pilah=:kode_data_pilah, kode_kolom=:kode_kolom, kode_baris=:kode_baris, val=:val
                WHERE id_data_pilah_cell=:id_data_pilah_cell";
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_delete()
    {
        $params = $this->getParams();
        $sql = 'DELETE FROM data_pilah_cell WHERE id_data_pilah_cell=:id_data_pilah_cell';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    // =====================================================================
    // PDF EXPORT
    // =====================================================================

    public function admin_pdf()
    {
        $rows = $this->admin_list(true);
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
        $data['judul'] = 'Data Pilah Cell';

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
        $pdf->Output('data_pilah_cell.pdf', 'D');
    }
}
