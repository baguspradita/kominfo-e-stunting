<?php

class StuntingWilayah extends Database
{
    public function __construct($public = null)
    {
        parent::__construct();
    }

    private function getParams()
    {
        return !empty($_POST) ? $_POST : $_GET;
    }

    /** dataset berbaris kapanewon / kalurahan (pasca-split 2026_09_26_09) */
    private static $kapDatasets = array('ST921', 'ST922', 'ST923', 'ST924', 'ST925', 'ST95');
    private static $kalDatasets = array('ST931', 'ST932', 'ST933', 'ST934', 'ST935', 'ST94');

    private function ok($extra = array())
    {
        echo json_encode(array_merge(array('success' => true), $extra));
    }

    private function fail($msg)
    {
        echo json_encode(array('success' => false, 'msg' => $msg));
    }

    private function slugKey($nama)
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $nama));
    }

    private function selCount($kodeBarisList)
    {
        if (count($kodeBarisList) === 0) {
            return 0;
        }
        $ph = array();
        $bind = array();
        foreach (array_values($kodeBarisList) as $i => $kb) {
            $k = 'kb' . $i;
            $ph[] = ':' . $k;
            $bind[$k] = $kb;
        }
        return (int) $this->dbDataGetValue(
            'SELECT COUNT(*) FROM data_pilah_cell WHERE kode_baris IN (' . implode(',', $ph) . ')',
            $bind);
    }

    private function selCountWilayah($datasets, $id)
    {
        $list = array();
        foreach ($datasets as $d) {
            $list[] = $d . '.' . $id;
        }
        return $this->selCount($list);
    }

    private function deleteBarisWilayah($datasets, $id)
    {
        $ph = array();
        $bind = array();
        foreach (array_values($datasets) as $i => $d) {
            $k = 'kb' . $i;
            $ph[] = ':' . $k;
            $bind[$k] = $d . '.' . $id;
        }
        $this->dbDataExecute(
            'DELETE FROM data_pilah_baris WHERE kode_baris IN (' . implode(',', $ph) . ')', $bind);
    }

    // =================================================================
    // Kapanewon

    public function admin_kapList()
    {
        $rows = (array) $this->dbDataSelectAndReturnAll(
            'SELECT k.id, k.nama, k.nama_key,
                    (SELECT COUNT(*) FROM ref_kalurahan l WHERE l.kapanewon_id = k.id) AS jml_kalurahan
             FROM ref_kapanewon k ORDER BY k.nama',
            array(), true);
        $out = array();
        foreach ($rows as $r) {
            $r = (array) $r;
            $r['jml_sel'] = $this->selCountWilayah(self::$kapDatasets, $r['id']);
            $out[] = $r;
        }
        $this->ok(array('result' => $out));
    }

    public function admin_kapAdd()
    {
        $params = $this->getParams();
        $nama = isset($params['nama']) ? trim((string) $params['nama']) : '';
        if ($nama === '') {
            $this->fail('Nama kapanewon wajib diisi');
            return;
        }
        $key = $this->slugKey($nama);
        if ($key === '') {
            $this->fail('Nama tidak dapat dibuatkan nama_key (harus mengandung huruf/angka)');
            return;
        }
        $dupNama = (int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kapanewon WHERE nama = :n', array('n' => $nama));
        $dupKey = (int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kapanewon WHERE nama_key = :k', array('k' => $key));
        if ($dupNama > 0 || $dupKey > 0) {
            $this->fail('Kapanewon dengan nama/nama_key tersebut sudah ada');
            return;
        }
        $this->dbDataExecute(
            'INSERT INTO ref_kapanewon (nama, nama_key) VALUES (:n, :k)',
            array('n' => $nama, 'k' => $key));
        $this->ok(array('msg' => 'Kapanewon ditambahkan', 'nama_key' => $key));
    }

    public function admin_kapUpdate()
    {
        $params = $this->getParams();
        $id = isset($params['id']) ? (int) $params['id'] : 0;
        $nama = isset($params['nama']) ? trim((string) $params['nama']) : '';
        if ($id <= 0 || $nama === '') {
            $this->fail('Data tidak lengkap');
            return;
        }
        $cur = (array) $this->dbDataSelectAndReturnAll('SELECT * FROM ref_kapanewon WHERE id = :id', array('id' => $id), true);
        if (count($cur) === 0) {
            $this->fail('Kapanewon tidak ditemukan');
            return;
        }
        $cur = (array) $cur[0];
        if (isset($params['nama_key']) && trim((string) $params['nama_key']) !== ''
            && $this->slugKey($params['nama_key']) !== $cur['nama_key']) {
            $this->fail('nama_key bersifat readonly setelah dibuat (kunci pencocokan geojson & baris matriks)');
            return;
        }
        $dup = (int) $this->dbDataGetValue(
            'SELECT COUNT(*) FROM ref_kapanewon WHERE nama = :n AND id <> :id',
            array('n' => $nama, 'id' => $id));
        if ($dup > 0) {
            $this->fail('Nama kapanewon sudah dipakai');
            return;
        }
        $this->dbDataExecute('UPDATE ref_kapanewon SET nama = :n WHERE id = :id', array('n' => $nama, 'id' => $id));
        $this->ok(array('msg' => 'Nama kapanewon diperbarui'));
    }

    public function admin_kapDelete()
    {
        $params = $this->getParams();
        $id = isset($params['id']) ? (int) $params['id'] : 0;
        if ($id <= 0) {
            $this->fail('Parameter id tidak valid');
            return;
        }
        $jmlKal = (int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kalurahan WHERE kapanewon_id = :id', array('id' => $id));
        $jmlSel = $this->selCountWilayah(self::$kapDatasets, $id);
        if ($jmlKal > 0 || $jmlSel > 0) {
            $this->fail("Kapanewon masih memiliki {$jmlSel} sel matriks dan {$jmlKal} kalurahan — pindahkan/hapus datanya terlebih dahulu");
            return;
        }
        $this->deleteBarisWilayah(self::$kapDatasets, $id);
        $this->dbDataExecute('DELETE FROM ref_kapanewon WHERE id = :id', array('id' => $id));
        $this->ok(array('msg' => 'Kapanewon dihapus'));
    }

    public function admin_getKapanewon()
    {
        $rows = (array) $this->dbDataSelectAndReturnAll(
            'SELECT id, nama FROM ref_kapanewon ORDER BY nama', array(), true);
        $out = array();
        foreach ($rows as $r) {
            $r = (array) $r;
            $out[] = array('id' => (int) $r['id'], 'nama' => $r['nama']);
        }
        $this->ok(array('result' => $out));
    }

    // =================================================================
    // Kalurahan

    public function admin_kalList()
    {
        $params = $this->getParams();
        $kapId = isset($params['kapanewon_id']) ? (int) $params['kapanewon_id'] : 0;
        $where = '';
        $bind = array();
        if ($kapId > 0) {
            $where = ' WHERE l.kapanewon_id = :kid';
            $bind['kid'] = $kapId;
        }
        $rows = (array) $this->dbDataSelectAndReturnAll(
            "SELECT l.id, l.nama, l.nama_key, l.kapanewon_id, k.nama AS kapanewon,
                    l.puskesmas, l.kecamatan_legacy
             FROM ref_kalurahan l
             JOIN ref_kapanewon k ON k.id = l.kapanewon_id"
            . $where . ' ORDER BY k.nama, l.nama',
            $bind, true);
        $out = array();
        foreach ($rows as $r) {
            $r = (array) $r;
            $r['jml_sel'] = $this->selCountWilayah(self::$kalDatasets, $r['id']);
            $out[] = $r;
        }
        $this->ok(array('result' => $out));
    }

    public function admin_kalAdd()
    {
        $params = $this->getParams();
        $nama = isset($params['nama']) ? trim((string) $params['nama']) : '';
        $kapId = isset($params['kapanewon_id']) ? (int) $params['kapanewon_id'] : 0;
        if ($nama === '' || $kapId <= 0) {
            $this->fail('Nama kalurahan dan kapanewon wajib diisi');
            return;
        }
        if ((int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kapanewon WHERE id = :id', array('id' => $kapId)) === 0) {
            $this->fail('Kapanewon tidak ditemukan');
            return;
        }
        $key = $this->slugKey($nama);
        if ($key === '') {
            $this->fail('Nama tidak dapat dibuatkan nama_key (harus mengandung huruf/angka)');
            return;
        }
        $dup = (int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kalurahan WHERE nama_key = :k', array('k' => $key));
        if ($dup > 0) {
            $this->fail('nama_key ' . $key . ' sudah dipakai kalurahan lain (ubah namanya sedikit)');
            return;
        }
        $this->dbDataExecute(
            'INSERT INTO ref_kalurahan (nama, nama_key, kapanewon_id, puskesmas, kecamatan_legacy)
             VALUES (:n, :k, :kap, :pkm, :leg)',
            array(
                'n' => $nama,
                'k' => $key,
                'kap' => $kapId,
                'pkm' => $this->shortText(isset($params['puskesmas']) ? $params['puskesmas'] : '', 8),
                'leg' => $this->shortText(isset($params['kecamatan_legacy']) ? $params['kecamatan_legacy'] : '', 80),
            ));
        $this->ok(array('msg' => 'Kalurahan ditambahkan', 'nama_key' => $key));
    }

    public function admin_kalUpdate()
    {
        $params = $this->getParams();
        $id = isset($params['id']) ? (int) $params['id'] : 0;
        $nama = isset($params['nama']) ? trim((string) $params['nama']) : '';
        $kapId = isset($params['kapanewon_id']) ? (int) $params['kapanewon_id'] : 0;
        if ($id <= 0 || $nama === '' || $kapId <= 0) {
            $this->fail('Data tidak lengkap');
            return;
        }
        $cur = (array) $this->dbDataSelectAndReturnAll('SELECT * FROM ref_kalurahan WHERE id = :id', array('id' => $id), true);
        if (count($cur) === 0) {
            $this->fail('Kalurahan tidak ditemukan');
            return;
        }
        $cur = (array) $cur[0];
        if (isset($params['nama_key']) && trim((string) $params['nama_key']) !== ''
            && $this->slugKey($params['nama_key']) !== $cur['nama_key']) {
            $this->fail('nama_key bersifat readonly setelah dibuat (kunci pencocokan geojson & baris matriks)');
            return;
        }
        if ((int) $this->dbDataGetValue('SELECT COUNT(*) FROM ref_kapanewon WHERE id = :id', array('id' => $kapId)) === 0) {
            $this->fail('Kapanewon tidak ditemukan');
            return;
        }
        $this->dbDataExecute(
            'UPDATE ref_kalurahan
             SET nama = :n, kapanewon_id = :kap, puskesmas = :pkm, kecamatan_legacy = :leg
             WHERE id = :id',
            array(
                'n' => $nama,
                'kap' => $kapId,
                'pkm' => $this->shortText(isset($params['puskesmas']) ? $params['puskesmas'] : '', 8),
                'leg' => $this->shortText(isset($params['kecamatan_legacy']) ? $params['kecamatan_legacy'] : '', 80),
                'id' => $id,
            ));
        $this->ok(array('msg' => 'Kalurahan diperbarui'));
    }

    public function admin_kalDelete()
    {
        $params = $this->getParams();
        $id = isset($params['id']) ? (int) $params['id'] : 0;
        if ($id <= 0) {
            $this->fail('Parameter id tidak valid');
            return;
        }
        $jmlSel = $this->selCountWilayah(self::$kalDatasets, $id);
        if ($jmlSel > 0) {
            $this->fail("Kalurahan masih memiliki {$jmlSel} sel matriks — hapus datanya terlebih dahulu");
            return;
        }
        $this->deleteBarisWilayah(self::$kalDatasets, $id);
        $this->dbDataExecute('DELETE FROM ref_kalurahan WHERE id = :id', array('id' => $id));
        $this->ok(array('msg' => 'Kalurahan dihapus'));
    }

    // =================================================================
    // utilitas: baris matriks untuk wilayah baru

    public function admin_syncBaris()
    {
        $diproses = array();
        $pairs = array();
        foreach (self::$kapDatasets as $d) {
            $pairs[$d] = array('ref_kapanewon', $d);
            $diproses[$d] = 0;
        }
        foreach (self::$kalDatasets as $d) {
            $pairs[$d] = array('ref_kalurahan', $d);
            $diproses[$d] = 0;
        }
        foreach ($pairs as $ds => $cfg) {
            list($refTable, $prefix) = $cfg;
            if ((int) $this->dbDataGetValue('SELECT COUNT(*) FROM data_pilah WHERE kode_data_pilah = :k', array('k' => $ds)) === 0) {
                continue;
            }
            $rows = (array) $this->dbDataSelectAndReturnAll("SELECT id, nama FROM $refTable ORDER BY nama", array(), true);
            foreach ($rows as $r) {
                $r = (array) $r;
                $kodeBaris = $prefix . '.' . $r['id'];
                $ada = (int) $this->dbDataGetValue(
                    'SELECT COUNT(*) FROM data_pilah_baris WHERE kode_baris = :kb',
                    array('kb' => $kodeBaris));
                if ($ada > 0) {
                    continue;
                }
                $maxUrut = (int) $this->dbDataGetValue(
                    'SELECT IFNULL(MAX(no_urut), 0) FROM data_pilah_baris WHERE kode_data_pilah = :k',
                    array('k' => $ds));
                $this->dbDataExecute(
                    'INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
                     VALUES (:k, :u, :kb, :n, 1)',
                    array('k' => $ds, 'u' => $maxUrut + 1, 'kb' => $kodeBaris, 'n' => $r['nama']));
                $diproses[$ds]++;
            }
        }
        $total = array_sum($diproses);
        $this->ok(array(
            'msg' => "Sinkronisasi selesai: {$total} baris matriks baru ditambahkan",
            'per_dataset' => $diproses,
        ));
    }

    private function shortText($v, $max)
    {
        $v = trim((string) $v);
        if ($v === '') {
            return null;
        }
        return substr($v, 0, $max);
    }
}
