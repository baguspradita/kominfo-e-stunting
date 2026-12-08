<?php

require_once dirname(dirname(__DIR__)) . '/tools/stunting/StuntingPilahPublisher.php';
require_once dirname(dirname(__DIR__)) . '/tools/stunting/StuntingImportRunner.php';

class StuntingPublikasi extends Database
{
    public function __construct($public = null)
    {
        parent::__construct();
    }

    private function getParams()
    {
        return !empty($_POST) ? $_POST : $_GET;
    }

    public function admin_status()
    {
        $datasets = $this->dbDataSelectAndReturnAll(
            "SELECT p.kode_data_pilah, p.judul_data_pilah,
                    (SELECT COUNT(*) FROM data_pilah_cell c WHERE c.kode_data_pilah = p.kode_data_pilah) AS jml_sel,
                    (SELECT GROUP_CONCAT(v.tahun ORDER BY v.tahun) FROM data_pilah_verifikasi v
                      WHERE v.kode_data_pilah = p.kode_data_pilah AND v.is_verified = 1) AS tahun_terverifikasi
             FROM data_pilah p
             WHERE p.kode_data_pilah LIKE 'ST%' AND p.aktif = 1
             ORDER BY p.kode_data_pilah",
            array(), true);

        $geojson = $this->dbDataSelectAndReturnAll(
            "SELECT jenis, versi_tahun, jumlah_feature, updated_at
             FROM stunting_geojson ORDER BY jenis, versi_tahun DESC",
            array(), true);

        $last = $this->dbDataGetValue(
            "SELECT nilai_setting FROM settings WHERE nama_setting = 'stunting_last_publish'", array());

        echo json_encode(array(
            'success' => true,
            'datasets' => (array) $datasets,
            'geojson' => (array) $geojson,
            'last_publish' => $last ? $last : null,
        ));
    }

    public function admin_publish()
    {
        $params = $this->getParams();
        $only = isset($params['only']) ? strtoupper(trim($params['only']))
            : (isset($params['par1']) ? strtoupper(trim($params['par1'])) : 'ALL');
        $codes = StuntingPilahPublisher::datasetCodes();
        if ($only !== 'ALL' && !in_array($only, $codes, true)) {
            echo json_encode(array('success' => false, 'msg' => "Dataset tidak dikenal: $only"));
            return;
        }

        try {
            $publisher = new StuntingPilahPublisher($this);
            if ($only === 'ALL') {
                $result = $publisher->publishAll();
            } else {
                $result = array($only => $publisher->publishDataset($only));
            }
        } catch (Exception $e) {
            echo json_encode(array('success' => false, 'msg' => $e->getMessage()));
            return;
        }

        $summary = array(
            'waktu' => date('Y-m-d H:i:s'),
            'oleh' => $this->getUserLogin(),
            'datasets' => array(),
        );
        foreach ($result as $kode => $st) {
            $summary['datasets'][$kode] = array(
                'rows' => isset($st['rows']) ? (int) $st['rows'] : 0,
                'years' => isset($st['published_years']) ? $st['published_years'] : array(),
                'skipped' => !empty($st['skipped']),
            );
        }
        $sql = "INSERT INTO settings (nama_setting, nilai_setting, keterangan)
                VALUES ('stunting_last_publish', :val, 'Ringkasan publish terakhir pilah->stunting_* (StuntingPublikasi)')
                ON DUPLICATE KEY UPDATE nilai_setting = VALUES(nilai_setting)";
        $this->dbDataExecute($sql, array('val' => json_encode($summary, JSON_UNESCAPED_UNICODE)));

        echo json_encode(array('success' => true, 'msg' => 'Snapshot arsip tersimpan (dashboard membaca live dari matriks)', 'summary' => $summary, 'log' => $publisher->getLog()));
    }

    public function admin_uploadGeojson()
    {
        $params = $this->getParams();
        $jenis = isset($params['jenis']) ? strtolower(trim($params['jenis'])) : '';
        $versi = isset($params['versi_tahun']) ? (int) $params['versi_tahun'] : (int) date('Y');
        if (!in_array($jenis, array('kapanewon', 'kalurahan'), true)) {
            echo json_encode(array('success' => false, 'msg' => 'Jenis geojson wajib kapanewon/kalurahan'));
            return;
        }
        if ($versi < 2000 || $versi > 2100) {
            echo json_encode(array('success' => false, 'msg' => 'Versi tahun tidak wajar (2000-2100)'));
            return;
        }
        if (empty($_FILES['geojson']) || !is_uploaded_file($_FILES['geojson']['tmp_name'])) {
            echo json_encode(array('success' => false, 'msg' => 'File geojson tidak dikirim'));
            return;
        }
        $file = $_FILES['geojson'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(array('success' => false, 'msg' => 'Kode upload: ' . $file['error']));
            return;
        }
        if ($file['size'] > 20 * 1024 * 1024) {
            echo json_encode(array('success' => false, 'msg' => 'File melebihi 20 MB'));
            return;
        }
        $name = strtolower((string) $file['name']);
        if (substr($name, -5) !== '.json') {
            echo json_encode(array('success' => false, 'msg' => 'Ekstensi file harus .json'));
            return;
        }
        $raw = file_get_contents($file['tmp_name']);
        if ($raw === false || strlen($raw) < 2) {
            echo json_encode(array('success' => false, 'msg' => 'File kosong/tidak terbaca'));
            return;
        }

        try {
            $ds = new GeojsonDataset();
            $res = $ds->importFromJson($this, $jenis, $raw, $versi);
        } catch (Exception $e) {
            echo json_encode(array('success' => false, 'msg' => $e->getMessage()));
            return;
        }
        echo json_encode(array(
            'success' => true,
            'msg' => "Geojson $jenis versi $versi tersimpan ({$res['jumlah_feature']} feature)",
            'warnings' => $res['warnings'],
        ));
    }

    public function admin_deleteGeojson()
    {
        $params = $this->getParams();
        $jenis = isset($params['jenis']) ? strtolower(trim($params['jenis'])) : '';
        $versi = isset($params['versi_tahun']) ? (int) $params['versi_tahun'] : 0;
        if (!in_array($jenis, array('kapanewon', 'kalurahan'), true) || $versi <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'Parameter jenis/versi tidak valid'));
            return;
        }
        $sisa = (int) $this->dbDataGetValue(
            "SELECT COUNT(*) FROM stunting_geojson WHERE jenis = :j", array('j' => $jenis));
        if ($sisa <= 1) {
            echo json_encode(array('success' => false, 'msg' => 'Minimal satu versi geojson harus tersisa per jenis'));
            return;
        }
        $this->dbDataExecute(
            "DELETE FROM stunting_geojson WHERE jenis = :j AND versi_tahun = :v",
            array('j' => $jenis, 'v' => $versi));
        echo json_encode(array('success' => true, 'msg' => "Versi $versi ($jenis) dihapus"));
    }
}
