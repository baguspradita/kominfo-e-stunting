<?php

class HitungRumus extends Database
{
    public function __construct($public = null)
    {
        parent::__construct();
    }

    private function wrapList($jsonData)
    {
        $decoded = json_decode($jsonData, true);
        if ($decoded !== null && isset($decoded['success']) && $decoded['success'] === false) {
            return '{"success":true,"total":0,"result":[]}';
        }
        return $jsonData;
    }

    private function get_userId()
    {
        $user = new Os;
        $userData = $user->getUserData();
        $userDataArr = json_decode($userData);
        return $userDataArr->user_id;
    }

    private function cek_data_capaian($kode_indikator)
    {
        $userId = $this->get_userId();
        $thnCurrent = date('Y');
        for ($thn = 2013; $thn < $thnCurrent; $thn++) {
            $sql = "select count(*) from data_capaian_indikator where kode_indikator = :kode_indikator and tahun = :tahun";
            $hasil = $this->dbDataGetValue($sql, array('kode_indikator' => $kode_indikator, 'tahun' => $thn));
            if ($hasil <= 0) {
                $values = array();
                for ($bulan = 1; $bulan < 13; $bulan++) {
                    $val = "('" . addslashes($kode_indikator) . "',$bulan,$thn,'$userId')";
                    array_push($values, $val);
                }
                $dataInput = implode(',', $values);
                $sqlInsert = "insert into data_capaian_indikator (kode_indikator,bulan,tahun,user_input) values $dataInput";
                $this->dbDataExecute($sqlInsert);
            }
        }
    }

    public function admin_listIndikator()
    {
        $sql = "select kode_indikator, indikator, json_rumus, canvas, canvas2
                from capaian_indikator order by kode_indikator";
        $data = $this->dbDataSelectAndReturnAll($sql);
        echo $this->wrapList($data);
    }

    public function admin_list($return = false)
    {
        $params = array_merge($_GET, $_POST);
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        $kode_indikator = isset($params['kode_indikator']) ? (string)$params['kode_indikator'] : '';
        $this->cek_data_capaian($kode_indikator);
        $sql = 'SELECT operasi_math_query FROM capaian_indikator WHERE kode_indikator=:kode_indikator';
        $arrayData = $this->dbDataSelectAndReturnAll($sql, array('kode_indikator' => $kode_indikator), true);
        $queryRumus = isset($arrayData[0]) ? $arrayData[0]->operasi_math_query : '';

        $arrayData = array();
        for ($bulan = 1; $bulan < 13; $bulan++) {
            if ($queryRumus != '') {
                $q = str_replace('paramtahun', $tahun, $queryRumus);
                $q = str_replace('parambulan', $bulan, $q);
                $sql = "select coalesce(data_fix,($q)) dataku,keterangan from data_capaian_indikator 
                              where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=$bulan and tahun=$tahun";
            } else {
                $sql = "select coalesce(data_fix) dataku,keterangan from data_capaian_indikator 
                              where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=$bulan and tahun=$tahun";
            }

            try {
                $dataCapaian = $this->dbDataSelectAndReturnAll($sql, null, true);
            } catch (Exception $e) {
                $sql = "select coalesce(data_fix) dataku,keterangan from data_capaian_indikator 
                              where kode_indikator='" . addslashes($kode_indikator) . "' and bulan=$bulan and tahun=$tahun";
                $dataCapaian = $this->dbDataSelectAndReturnAll($sql, null, true);
            }

            if (!isset($dataCapaian[0])) {
                $dataCapaian = new stdClass();
                $dataCapaian->dataku = 0;
                $dataCapaian->keterangan = '';
                array_push($arrayData, $dataCapaian);
            } else {
                array_push($arrayData, $dataCapaian[0]);
            }
        }
        $array = array();
        $array['data'] = (array)$arrayData;
        echo json_encode($array);
    }

    public function admin_simpanDataCapaian()
    {
        $params = array_merge($_GET, $_POST);
        $userId = $this->get_userId();
        $cek = "select count(*) from data_capaian_indikator where kode_indikator=:kode_indikator and bulan=:bulan and tahun=:tahun";
        $hasil = $this->dbDataGetValue($cek, $params);
        if ($hasil > 0) {
            $sql = "update data_capaian_indikator set 
                  data_fix = :data_fix,
                  keterangan = :data_ket,
                  user_update = '$userId',
                  tgl_update = now()
                  where kode_indikator=:kode_indikator and bulan=:bulan and tahun=:tahun";

            if (isset($params['set_null'])) {
                $sql = "update data_capaian_indikator set 
                  data_fix = NULL,
                  keterangan = :data_ket,
                  user_update = '$userId',
                  tgl_update = now()
                  where kode_indikator=:kode_indikator and bulan=:bulan and tahun=:tahun";
            }
        } else {
            $sql = "insert into data_capaian_indikator (kode_indikator, 
                                        bulan, tahun, 
                                        data_fix, 
                                        keterangan, user_input, 
                                        tgl_input) VALUES 
                                        (:kode_indikator,:bulan,:tahun,:data_fix,:data_ket,'$userId',now())
";
        }
        echo $this->dbDataExecute($sql, $params);
    }

    public function admin_addSbData()
    {
        $params = array_merge($_GET, $_POST);
        $d = isset($params['data']) ? $params['data'] : $params;
        $cek = "select simbol_temp from indikator_has_sumberdata where kode_indikator=:kode_indikator order by simbol_temp desc limit 1";
        $hasil = $this->dbDataGetValue($cek, $d);
        $ascii = $hasil !== '' && $hasil !== null ? ord($hasil) : 0;
        $simbolTemp = 'a';
        if ($ascii != 0) {
            $simbolTemp = chr($ascii + 1);
        }
        $sql = "insert into indikator_has_sumberdata 
                     (simbol_temp, kode_indikator, kode_sumberdata) VALUES 
                     ('$simbolTemp',:kode_indikator,:simbol)";
        if ($this->dbDataExecute($sql, $d)) {
            $select = "select i.*, s.nama_sumberdata sumberdata from indikator_has_sumberdata i 
                          INNER JOIN sumber_data s ON s.kode_sumberdata = i.kode_sumberdata
                          where i.kode_indikator=:kode_indikator order by i.simbol_temp desc limit 1";
            echo $this->dbDataSelectAndReturnAll($select, $d);
        } else {
            echo "gagal";
        }
    }

    public function admin_updateIndikator()
    {
        $params = array_merge($_GET, $_POST);
        $rumus = isset($params['rumus']) ? $params['rumus'] : '';
        $rumusQuery = $rumus;
        $sqlGetSimbol = "select kode_sumberdata,simbol_temp,offset_tahun from indikator_has_sumberdata WHERE kode_indikator=:kode_indikator";
        $datasimbol = $this->dbDataSelectAndReturnAll($sqlGetSimbol, $params, true);

        foreach ($datasimbol as $val) {
            $simbolTemp = $val->simbol_temp;
            $kode = $val->kode_sumberdata;
            $rumusQuery = str_replace(array($simbolTemp), $kode, $rumusQuery);
        }
        foreach ($datasimbol as $val) {
            $simbolTemp = $val->simbol_temp;
            $kode = $val->kode_sumberdata;
            $tahun = $val->offset_tahun;
            $query = "(select data from data_per_tahun 
                       WHERE kode_sumberdata='$kode' and tahun=(paramtahun+$tahun) and bulan=parambulan)";
            $rumusQuery = str_replace(array($kode), $query, $rumusQuery);
        }
        $rumusQuery = "select (" . str_replace(array('x', 'X'), '*', $rumusQuery) . ")";

        $params['operasi_math_query'] = $rumusQuery;
        $sql = "update capaian_indikator set 
                        operasi_math = :rumus,
                        json_rumus = :stringJson,
                        operasi_math_query = :operasi_math_query,
                        canvas = :canvas,
                        canvas2 = :canvas2
                WHERE kode_indikator=:kode_indikator";
        echo $this->dbDataExecute($sql, $params);
    }

    public function admin_sumberList()
    {
        $sql = "select id,kode_sumberdata,nama_sumberdata sumberdata from sumber_data order by kode_sumberdata";
        $data = $this->dbDataSelectAndReturnAll($sql);
        echo $this->wrapList($data);
    }

    public function admin_listSimbol()
    {
        $params = array_merge($_GET, $_POST);
        $sql = "select i.*, s.nama_sumberdata sumberdata from indikator_has_sumberdata i    
                INNER JOIN sumber_data s ON s.kode_sumberdata = i.kode_sumberdata
                WHERE i.kode_indikator=:kode_indikator";
        $data = $this->dbDataSelectAndReturnAll($sql, $params);
        echo $this->wrapList($data);
    }

    public function admin_updateTahunRelatif()
    {
        $params = array_merge($_GET, $_POST);
        $sql = "update indikator_has_sumberdata set offset_tahun=:tahun
                 WHERE id=:id";
        echo $this->dbDataExecute($sql, $params);
    }

    public function admin_delete()
    {
        $params = array_merge($_GET, $_POST);
        $sql = "delete from indikator_has_sumberdata WHERE id=:id";
        echo $this->dbDataExecute($sql, $params);
    }
}
