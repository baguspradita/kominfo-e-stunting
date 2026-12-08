<?php

class SumberData extends Database
{
    public function __construct($public = null)
    {
        parent::__construct();
    }
    
    // ... rest of the code ...

    private function get_userId()
    {
        $user = new Os;                
        $userData = $user->getUserData();
        $userDataArr = json_decode($userData);
        return $userDataArr->user_id;
    }

    private function findField()
    {
        return ['kode_sumberdata','nama_sumberdata'];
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
        $params = $_REQUEST;
        $sqlParams = [];
        $sql = 'SELECT * FROM sumber_data';
        
        // Cek search
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
            $findField = $this->findField();
            $criteria = $this->buildSqlSearchingCriteria($params['search']['value'], $findField, $sqlParams);
            if ($criteria !== '') {
                $sql .= ' WHERE ' . $criteria;
            }
        }
        
        // Hitung total sebelum limit
        $sqlCount = 'SELECT count(*) FROM sumber_data';
        if (isset($params['search']['value']) && trim($params['search']['value']) !== '') {
             $sqlCount .= ' WHERE ' . $criteria;
        }
        $count = (int)$this->dbDataGetValue($sqlCount, $sqlParams);
        
        // Paging
        if (isset($params['start'])) {
            $start = (int)$params['start'];
            $length = (int)$params['length'];
            $sql .= " LIMIT $start, $length";
        }

        $arrayData = $this->dbDataSelectAndReturnAll($sql, $sqlParams, true);
        
        // --- LOGIKA INDIKATOR TERLIBAT ---
        $i = 0;
        foreach ($arrayData as $val) {
            $qIndikator = "SELECT r.nama_indikator 
                           FROM indikator_has_sumberdata i
                           INNER JOIN ref_indikator r ON r.kode_indikator = i.kode_indikator
                           WHERE i.kode_sumberdata = :kode";
            $dataIndikator = $this->dbDataSelectAndReturnAll($qIndikator, ['kode' => $val->kode_sumberdata], true);
            
            $indikatorArr = [];
            foreach ($dataIndikator as $item) {
                $indikatorArr[] = "<li>" . $item->nama_indikator . "</li>";
            }
            $arrayData[$i]->indikator_terlibat = !empty($indikatorArr) ? "<ul>" . implode('', $indikatorArr) . "</ul>" : "";
            $i++;
        }
        // ---------------------------------

        if ($return) {
            return $arrayData;
        }

        $array = array();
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

    public function admin_add()
    {
        $params = $_REQUEST;
        $sql = "INSERT INTO sumber_data (kode_sumberdata,nama_sumberdata) VALUES (:kode_sumberdata,:nama_sumberdata)";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $d = isset($params['data']) ? $params['data'] : [];

        $tahun = isset($d['tahun']) ? (string)$d['tahun'] : date('Y');
        $kode = isset($d['kode_sumberdata']) ? (string)$d['kode_sumberdata'] : '';

        if ($kode === '' || $tahun === '') {
            echo json_encode(['success' => false, 'msg' => 'Kode sumber data dan tahun wajib diisi']);
            exit;
        }

        for ($i = 1; $i <= 12; $i++) {
            $bulan = $i;
            $dataVal = (isset($d["data$i"]) && $d["data$i"] !== '') ? $d["data$i"] : 0;
            $ketVal = (isset($d["ket$i"]) && $d["ket$i"] !== '') ? $d["ket$i"] : null;
            $lockVal = (isset($d["dikunci$i"]) && $d["dikunci$i"] == 'on') ? 1 : 0;

            $sqlCek = "SELECT COUNT(*) FROM data_per_tahun WHERE kode_sumberdata=:kode AND tahun=:tahun AND bulan=:bulan";
            $exists = (int)$this->dbDataGetValue($sqlCek, ['kode' => $kode, 'tahun' => $tahun, 'bulan' => $bulan]);

            if ($exists == 0) {
                $sql = "INSERT INTO data_per_tahun (tahun, data, kode_sumberdata, bulan, lock_data, keterangan)
                        VALUES (:tahun, :data, :kode, :bulan, :lock, :ket)";
            } else {
                $sql = "UPDATE data_per_tahun SET data=:data, keterangan=:ket, lock_data=:lock
                        WHERE kode_sumberdata=:kode AND tahun=:tahun AND bulan=:bulan";
            }
            $this->dbDataExecute($sql, [
                'tahun' => $tahun,
                'data' => $dataVal,
                'kode' => $kode,
                'bulan' => $bulan,
                'lock' => $lockVal,
                'ket' => $ketVal
            ]);
        }

        $sql = "UPDATE sumber_data SET kode_sumberdata=:kode_sumberdata,nama_sumberdata=:nama_sumberdata WHERE id=:id";
        echo $this->dbDataExecute($sql, $d, 'Data berhasil diupdate');
    }

    public function admin_delete()
    {
        $params = $_REQUEST;
        $sql = "DELETE FROM sumber_data WHERE id=:id";
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_getDataPerTahun()
    {
        $params = $_REQUEST;
        $tahun = isset($params['tahun']) ? (string)$params['tahun'] : date('Y');
        $id = isset($params['id_sumber_data']) ? (string)$params['id_sumber_data'] : '';
        
        $sql = "SELECT * FROM data_per_tahun WHERE kode_sumberdata=:id AND tahun=:tahun ORDER BY bulan ASC ";
        $data = $this->dbDataSelectAndReturnAll($sql, ['id' => $id, 'tahun' => $tahun], true);
        
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result["data$i"] = 0;
            $result["ket$i"] = '';
            $result["dikunci$i"] = 0;
            
            foreach ($data as $item) {
                if ((int)$item->bulan == $i) {
                    $result["data$i"] = $item->data;
                    $result["ket$i"] = $item->keterangan;
                    $result["dikunci$i"] = (int)$item->lock_data;
                }
            }
        }
        echo json_encode(['success' => true, 'result' => $result]);
    }

    public function admin_listViewDataBulan()
    {
        $params = $_REQUEST;
        $id = isset($params['id_sumber_data']) ? (string)$params['id_sumber_data'] : '';
        
        $sql = "SELECT tahun FROM data_per_tahun WHERE kode_sumberdata=:id GROUP BY tahun ORDER BY tahun ASC";
        $dataTahun = $this->dbDataSelectAndReturnAll($sql, ['id' => $id], true);
        
        $result = [];
        foreach ($dataTahun as $thn) {
            $tahun = $thn->tahun;
            $sqlGetData = "SELECT bulan, data FROM data_per_tahun WHERE tahun=:tahun AND kode_sumberdata=:id";
            $data = $this->dbDataSelectAndReturnAll($sqlGetData, ['tahun' => $tahun, 'id' => $id], true);
            
            $row = ['tahun' => $tahun];
            for ($i = 1; $i <= 12; $i++) {
                $row["data$i"] = 0;
            }
            foreach ($data as $item) {
                $b = (int)$item->bulan;
                $row["data$b"] = $item->data;
            }
            $result[] = $row;
        }
        echo json_encode(['data' => $result]);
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
