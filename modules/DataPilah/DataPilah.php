<?php

class DataPilah extends Database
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

    private function get_userId()
    {
        $user = new os;
        $userData = $user->getUserData();
        $userDataArr = json_decode($userData);
        return isset($userDataArr->user_id) ? $userDataArr->user_id : '';
    }

    private function findField()
    {
        return [
            'judul_data_pilah',
            'sumber_data',
            'kode_data_pilah',
            'kode_instansi',
            'instansi',
            'header_baris'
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
    // DAFTAR DATA PILAH (header matriks)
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

        $countSql = 'SELECT COUNT(*) FROM data_pilah' . $where;
        $count = (int)$this->dbDataGetValue($countSql, $sqlParams);

        $sql = "SELECT id_data_pilah, kode_data_pilah, judul_data_pilah,
                       COALESCE(NULLIF(sumber_data, ''), instansi, '') AS sumber_data,
                       aktif, kode_instansi, instansi, header_baris
                FROM data_pilah" . $where;
        $sql .= ' ORDER BY id_data_pilah DESC';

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

    public function admin_listAll()
    {
        $sql = "SELECT id_data_pilah, kode_data_pilah, judul_data_pilah,
                       COALESCE(NULLIF(sumber_data, ''), instansi, '') AS sumber_data,
                       aktif, kode_instansi, instansi, header_baris
                FROM data_pilah ORDER BY id_data_pilah DESC";
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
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
        $params = $this->getParams();
        $data = $params['data'];

        $kode = isset($data['kode_data_pilah']) ? (string)$data['kode_data_pilah'] : '';
        $sqlK = "SELECT COUNT(*) FROM data_pilah WHERE kode_data_pilah = :kode";
        if ((int)$this->dbDataGetValue($sqlK, ['kode' => $kode]) > 0) {
            echo '{"success" : false, "msg" : "Kode Data Pilah Sudah Ada"}';
            return;
        }

        $sumber = isset($data['sumber_data']) ? trim((string)$data['sumber_data']) : '';
        $instansi = isset($data['instansi']) ? trim((string)$data['instansi']) : '';
        $kodeInstansi = isset($data['kode_instansi']) ? trim((string)$data['kode_instansi']) : '';

        if ($sumber === '' && $instansi !== '') {
            $sumber = $instansi;
        } elseif ($instansi === '' && $sumber !== '') {
            $instansi = $sumber;
        }

        $data['sumber_data'] = ($sumber !== '') ? $sumber : null;
        $data['instansi'] = ($instansi !== '') ? $instansi : null;
        $data['kode_instansi'] = ($kodeInstansi !== '') ? $kodeInstansi : null;

        $sql = "INSERT INTO data_pilah (judul_data_pilah, sumber_data, kode_data_pilah, aktif, kode_instansi, instansi, header_baris)
                VALUES (:judul_data_pilah, :sumber_data, :kode_data_pilah, :aktif, :kode_instansi, :instansi, :header_baris)";
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_update()
    {
        $params = $this->getParams();
        $data = $params['data'];

        $idDp = isset($data['id_data_pilah']) ? $data['id_data_pilah'] : 0;
        $kodeLama = (string)$this->dbDataGetValue(
            'SELECT kode_data_pilah FROM data_pilah WHERE id_data_pilah = :id', ['id' => $idDp]);
        $kodeBaru = isset($data['kode_data_pilah']) ? (string)$data['kode_data_pilah'] : '';

        if ($kodeBaru === '') {
            echo '{"success" : false, "msg" : "Kode Data Pilah tidak boleh kosong"}';
            return;
        }

        // Bila kode diubah, pastikan tidak bertabrakan dengan data_pilah lain.
        if ($kodeBaru !== $kodeLama) {
            $cek = (int)$this->dbDataGetValue(
                'SELECT COUNT(*) FROM data_pilah WHERE kode_data_pilah = :kode AND id_data_pilah <> :id',
                ['kode' => $kodeBaru, 'id' => $idDp]);
            if ($cek > 0) {
                echo '{"success" : false, "msg" : "Kode Data Pilah Sudah Ada"}';
                return;
            }
        }

        $sumber = isset($data['sumber_data']) ? trim((string)$data['sumber_data']) : '';
        $instansi = isset($data['instansi']) ? trim((string)$data['instansi']) : '';
        $kodeInstansi = isset($data['kode_instansi']) ? trim((string)$data['kode_instansi']) : '';

        if ($sumber === '' && $instansi !== '') {
            $sumber = $instansi;
        } elseif ($instansi === '' && $sumber !== '') {
            $instansi = $sumber;
        }

        $data['sumber_data'] = ($sumber !== '') ? $sumber : null;
        $data['instansi'] = ($instansi !== '') ? $instansi : null;
        $data['kode_instansi'] = ($kodeInstansi !== '') ? $kodeInstansi : null;

        $sql = "UPDATE data_pilah
                SET judul_data_pilah=:judul_data_pilah, sumber_data=:sumber_data, kode_data_pilah=:kode_data_pilah, aktif=:aktif,
                    kode_instansi=:kode_instansi, instansi=:instansi, header_baris=:header_baris
                WHERE id_data_pilah=:id_data_pilah";
        echo $this->dbDataExecute($sql, $data);

        // Kode berubah => ikutkan rename berantai ke baris/kolom/cell/verifikasi.
        if ($kodeBaru !== $kodeLama && $kodeLama !== '') {
            $this->renameKodeDataPilah($kodeLama, $kodeBaru);
        }
    }

    /**
     * Rename berantai saat kode_data_pilah sebuah matriks diubah: data_pilah
     * sudah di-update pemanggil. Di sini anak-anak ikut pindah agar tidak
     * terputus dari induknya:
     *   - data_pilah_baris : kode_data_pilah + prefix kode_baris (mis. ST926.1)
     *   - data_pilah_kolom : kode_data_pilah + prefix kode_kolom (mis. ST926.bblr)
     *   - data_pilah_cell  : kode_data_pilah
     *   - data_pilah_verifikasi : kode_data_pilah
     * Prefix diganti presisi (CHAR_LENGTH kode lama), jadi aman walau kode baru
     * merupakan awalan kode lain (ST9 -> ST95 dst.).
     */
    private function renameKodeDataPilah($lama, $baru)
    {
        // Catatan: framework menolak pemakaian nama parameter yang SAMA berulang
        // dalam satu query (createQueryParams), jadi tiap kemunculan memakai
        // alias unik (:lamaA, :lamaB, ...).
        $pBaris = ['baru' => $baru, 'lamaA' => $lama, 'lamaB' => $lama, 'lamaC' => $lama];
        $pKolom = $pBaris;
        $pCell = $pBaris;
        $pKode = ['baru' => $baru, 'lama' => $lama];

        // 1) Pindahkan prefix kode di baris/kolom/cell SELAGAI kode_data_pilah
        //    masih menunjuk kode lama (cocokkan persis via kode_data_pilah).
        $this->dbDataExecute(
            "UPDATE data_pilah_baris
                SET kode_baris = CONCAT(:baru, SUBSTRING(kode_baris, CHAR_LENGTH(:lamaA) + 1))
              WHERE kode_data_pilah = :lamaB AND kode_baris LIKE CONCAT(:lamaC, '.%')", $pBaris);
        $this->dbDataExecute(
            "UPDATE data_pilah_kolom
                SET kode_kolom = CONCAT(:baru, SUBSTRING(kode_kolom, CHAR_LENGTH(:lamaA) + 1))
              WHERE kode_data_pilah = :lamaB AND kode_kolom LIKE CONCAT(:lamaC, '.%')", $pKolom);
        $this->dbDataExecute(
            "UPDATE data_pilah_cell
                SET kode_baris = CONCAT(:baru, SUBSTRING(kode_baris, CHAR_LENGTH(:lamaA) + 1))
              WHERE kode_data_pilah = :lamaB AND kode_baris LIKE CONCAT(:lamaC, '.%')", $pCell);
        $this->dbDataExecute(
            "UPDATE data_pilah_cell
                SET kode_kolom = CONCAT(:baru, SUBSTRING(kode_kolom, CHAR_LENGTH(:lamaA) + 1))
              WHERE kode_data_pilah = :lamaB AND kode_kolom LIKE CONCAT(:lamaC, '.%')", $pCell);

        // 2) Baru ganti kode_data_pilah ke kode baru.
        $this->dbDataExecute(
            'UPDATE data_pilah_baris SET kode_data_pilah = :baru WHERE kode_data_pilah = :lama', $pKode);
        $this->dbDataExecute(
            'UPDATE data_pilah_kolom SET kode_data_pilah = :baru WHERE kode_data_pilah = :lama', $pKode);
        $this->dbDataExecute(
            'UPDATE data_pilah_cell SET kode_data_pilah = :baru WHERE kode_data_pilah = :lama', $pKode);
        $this->dbDataExecute(
            'UPDATE data_pilah_verifikasi SET kode_data_pilah = :baru WHERE kode_data_pilah = :lama', $pKode);
    }

    public function admin_delete()
    {
        $params = $this->getParams();
        $idDp = isset($params['data']['id_data_pilah']) ? $params['data']['id_data_pilah'] : 0;
        if ($idDp > 0) {
            $kode = (string)$this->dbDataGetValue(
                'SELECT kode_data_pilah FROM data_pilah WHERE id_data_pilah = :id', ['id' => $idDp]);
            if ($kode !== '') {
                $p = ['kode' => $kode];
                $this->dbDataExecute('DELETE FROM data_pilah_baris WHERE kode_data_pilah = :kode', $p);
                $this->dbDataExecute('DELETE FROM data_pilah_kolom WHERE kode_data_pilah = :kode', $p);
                $this->dbDataExecute('DELETE FROM data_pilah_cell WHERE kode_data_pilah = :kode', $p);
                $this->dbDataExecute('DELETE FROM data_pilah_verifikasi WHERE kode_data_pilah = :kode', $p);
            }
        }
        $sql = 'DELETE FROM data_pilah WHERE id_data_pilah=:id_data_pilah';
        echo $this->dbDataExecute($sql, $params['data']);
    }

    public function admin_instansi()
    {
        $sql = "SELECT id_instansi, nama_instansi FROM ref_instansi ORDER BY CAST(id_instansi AS UNSIGNED) ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($rows) ? $rows : []]);
    }

    public function admin_getDetail()
    {
        $params = $this->getParams();
        $kode = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT id_data_pilah, kode_data_pilah, judul_data_pilah,
                       COALESCE(NULLIF(sumber_data, ''), instansi, '') AS sumber_data,
                       aktif, kode_instansi, instansi, header_baris
                FROM data_pilah WHERE kode_data_pilah = :kode";
        $data = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kode], true);
        if (is_array($data) && count($data) > 0) {
            echo json_encode(['success' => true, 'data' => $data[0]]);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Data tidak ditemukan']);
        }
    }

    // =====================================================================
    // MANAJEMEN BARIS
    // =====================================================================

    public function admin_listBaris()
    {
        $params = $this->getParams();
        $kode = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT b.*, k.nama AS kapanewon_nama
                FROM data_pilah_baris b
                LEFT JOIN ref_kapanewon k ON k.id = b.kapanewon_id
                WHERE b.kode_data_pilah = :kode
                ORDER BY IFNULL(b.kapanewon_id, 0) ASC, b.kode_baris ASC";
        $data = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kode], true);
        echo json_encode(['success' => true, 'data' => is_array($data) ? $data : []]);
    }

    public function admin_addBaris()
    {
        $params = $this->getParams();
        $data = $params['data'];

        $kodeBaris = isset($data['kode_baris']) ? (string)$data['kode_baris'] : '';
        $sqlCek = "SELECT COUNT(*) FROM data_pilah_baris WHERE kode_baris = :kode_baris";
        if ((int)$this->dbDataGetValue($sqlCek, ['kode_baris' => $kodeBaris]) > 0) {
            echo '{"success":false,"msg":"Kode baris sudah ada"}';
            return;
        }

        $kodeDp = isset($data['kode_data_pilah']) ? (string)$data['kode_data_pilah'] : '';

        // no_urut mengikuti angka terakhir kode_baris HANYA jika berupa urutan kecil (< 1000).
        // Untuk kode BPS 7/10 digit, gunakan IFNULL(MAX(no_urut), 0) + 1.
        $noUrut = 0;
        if ($kodeBaris !== '') {
            if (strpos($kodeBaris, '.') !== false) {
                $parts = explode('.', $kodeBaris);
                $lastPart = end($parts);
                if (is_numeric($lastPart) && (int)$lastPart < 1000) {
                    $noUrut = (int)$lastPart;
                }
            } elseif ($kodeDp !== '' && strpos($kodeBaris, $kodeDp) === 0) {
                $seq = substr($kodeBaris, strlen($kodeDp));
                if (is_numeric($seq) && (int)$seq < 1000) {
                    $noUrut = (int)$seq;
                }
            }
        }
        if ($noUrut <= 0) {
            $sqlMax = "SELECT IFNULL(MAX(no_urut), 0) + 1 FROM data_pilah_baris WHERE kode_data_pilah = :kode_dp";
            $noUrut = (int)$this->dbDataGetValue($sqlMax, ['kode_dp' => $kodeDp]);
        }
        $data['no_urut'] = $noUrut;

        $sql = "INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif)
                VALUES (:kode_data_pilah, :no_urut, :kode_baris, :nama_baris, :aktif)";
        echo $this->dbDataExecute($sql, $data);
    }

    private function addKecamatan($kodeDp, array $kecamatan)
    {
        $sqlCek = "SELECT COUNT(*) FROM data_pilah_baris WHERE kode_data_pilah = :kode_dp";
        if ((int)$this->dbDataGetValue($sqlCek, ['kode_dp' => $kodeDp]) > 0) {
            return false;
        }

        foreach ($kecamatan as $index => $item) {
            $nama = is_array($item) ? $item['nama'] : (string)$item;
            $kapId = (is_array($item) && isset($item['id'])) ? (int)$item['id'] : ($index + 1);
            $kodeBps = (is_array($item) && !empty($item['kode_bps'])) ? (string)$item['kode_bps'] : '';
            if ($kodeBps === '') {
                $ref = (array)$this->dbDataSelectAndReturnAll(
                    "SELECT kode_bps FROM ref_kapanewon WHERE id = :id OR LOWER(TRIM(nama)) = :nama LIMIT 1",
                    ['id' => $kapId, 'nama' => strtolower(trim($nama))], true
                );
                if (!empty($ref)) {
                    $first = (array)$ref[0];
                    $kodeBps = !empty($first['kode_bps']) ? (string)$first['kode_bps'] : '';
                }
            }
            if ($kodeBps === '') {
                $kodeBps = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            }
            $kodeBaris = "{$kodeDp}.{$kodeBps}";

            $sql = "INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif, kapanewon_id)
                    VALUES (:kode_dp, :no_urut, :kode_baris, :nama_baris, 1, :kapanewon_id)";
            $this->dbDataExecute($sql, [
                'kode_dp' => $kodeDp,
                'no_urut' => $index + 1,
                'kode_baris' => $kodeBaris,
                'nama_baris' => $nama,
                'kapanewon_id' => $kapId
            ]);
        }
        return true;
    }

    private function masterKapanewonNames($orderBy = 'id')
    {
        $order = ($orderBy === 'nama') ? 'nama' : 'id';
        $names = [];
        $rows = (array)$this->dbDataSelectAndReturnAll("SELECT id, kode_bps, nama FROM ref_kapanewon ORDER BY $order", [], true);
        foreach ($rows as $r) {
            $r = (array)$r;
            if (isset($r['nama']) && $r['nama'] !== '') {
                $names[] = $r['nama'];
            }
        }
        return $names;
    }

    public function admin_refKapanewon()
    {
        $names = $this->masterKapanewonNames('id');
        echo json_encode(['success' => true, 'result' => $names]);
    }

    public function admin_refKapanewonFull()
    {
        $rows = (array)$this->dbDataSelectAndReturnAll("SELECT id, kode_bps, nama FROM ref_kapanewon ORDER BY id ASC", [], true);
        echo json_encode(['success' => true, 'result' => is_array($rows) ? $rows : []]);
    }

    public function admin_addKecamatanBps()
    {
        $params = $this->getParams();
        $kodeDp = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';

        $rows = (array)$this->dbDataSelectAndReturnAll("SELECT id, kode_bps, nama FROM ref_kapanewon ORDER BY id ASC", [], true);
        $kecamatanSleman = [];
        foreach ($rows as $r) {
            $r = (array)$r;
            if (!empty($r['nama'])) {
                $kecamatanSleman[] = [
                    'id' => (int)$r['id'],
                    'kode_bps' => isset($r['kode_bps']) ? (string)$r['kode_bps'] : '',
                    'nama' => (string)$r['nama'],
                ];
            }
        }

        if (empty($kecamatanSleman)) {
            $kecamatanSleman = [
                'Moyudan', 'Minggir', 'Seyegan', 'Godean', 'Gamping', 'Mlati', 'Depok', 'Berbah',
                'Prambanan', 'Kalasan', 'Ngemplak', 'Ngaglik', 'Sleman', 'Tempel', 'Turi', 'Pakem', 'Cangkringan'
            ];
        }

        if (!$this->addKecamatan($kodeDp, $kecamatanSleman)) {
            echo json_encode(['success' => false, 'msg' => 'Daftar baris harus kosong untuk menggunakan 17 kecamatan BPS.']);
            return;
        }
        $this->dbDataExecute("UPDATE data_pilah SET header_baris = 'Kapanewon' WHERE kode_data_pilah = :kode", ['kode' => $kodeDp]);
        echo json_encode(['success' => true, 'msg' => 'Berhasil menambahkan ' . count($kecamatanSleman) . ' kapanewon dari master wilayah (BPS).']);
    }

    private function masterKalurahanBps()
    {
        $rows = (array)$this->dbDataSelectAndReturnAll(
            "SELECT l.id AS kalurahan_id, l.kode_bps, l.kode_bps_kapanewon, l.nama AS kalurahan, l.nama_key, l.kapanewon_id AS kapanewon_id, p.nama AS kapanewon, p.kode_bps AS kapanewon_kode_bps
               FROM ref_kalurahan l JOIN ref_kapanewon p ON p.id = l.kapanewon_id
              ORDER BY p.id ASC, l.nama ASC", [], true);
        $list = [];
        foreach ($rows as $r) {
            $r = (array)$r;
            if (empty($r['kalurahan'])) {
                continue;
            }
            $list[] = [
                'kalurahan_id' => isset($r['kalurahan_id']) ? (int)$r['kalurahan_id'] : 0,
                'kode_bps' => isset($r['kode_bps']) ? (string)$r['kode_bps'] : '',
                'kode_bps_kapanewon' => isset($r['kode_bps_kapanewon']) ? (string)$r['kode_bps_kapanewon'] : '',
                'kapanewon' => isset($r['kapanewon']) ? (string)$r['kapanewon'] : '',
                'kapanewon_kode_bps' => isset($r['kapanewon_kode_bps']) ? (string)$r['kapanewon_kode_bps'] : '',
                'kalurahan' => (string)$r['kalurahan'],
                'nama_key' => isset($r['nama_key']) ? (string)$r['nama_key'] : '',
                'kapanewon_id' => isset($r['kapanewon_id']) ? (int)$r['kapanewon_id'] : 0
            ];
        }
        return $list;
    }

    public function admin_addKalurahanBps()
    {
        $params = $this->getParams();
        $kodeDp = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';

        $kalurahanSleman = $this->masterKalurahanBps();
        if (empty($kalurahanSleman)) {
            echo json_encode(['success' => false, 'msg' => 'Master Kalurahan (ref_kalurahan) kosong. Jalankan dataset referensi (F1) lebih dulu.']);
            return;
        }

        if (!$this->addKalurahan($kodeDp, $kalurahanSleman)) {
            echo json_encode(['success' => false, 'msg' => 'Daftar baris harus kosong untuk menggunakan 86 Kalurahan Sleman BPS.']);
            return;
        }
        $this->dbDataExecute("UPDATE data_pilah SET header_baris = 'Kalurahan' WHERE kode_data_pilah = :kode", ['kode' => $kodeDp]);
        echo json_encode(['success' => true, 'msg' => 'Berhasil menambahkan ' . count($kalurahanSleman) . ' kalurahan dari master wilayah (BPS).']);
    }

    private function addKalurahan($kodeDp, array $kalurahan)
    {
        $sqlCek = 'SELECT COUNT(*) FROM data_pilah_baris WHERE kode_data_pilah = :kode_dp';
        if ((int)$this->dbDataGetValue($sqlCek, ['kode_dp' => $kodeDp]) > 0) {
            return false;
        }

        $kapCounters = [];
        foreach ($kalurahan as $index => $kal) {
            $kapId = isset($kal['kapanewon_id']) && (int)$kal['kapanewon_id'] > 0 ? (int)$kal['kapanewon_id'] : 1;
            if (!empty($kal['kode_bps'])) {
                $kodeBaris = "{$kodeDp}.{$kal['kode_bps']}";
            } else {
                if (!isset($kapCounters[$kapId])) {
                    $kapCounters[$kapId] = 0;
                }
                $kapCounters[$kapId]++;
                $seq = str_pad($kapCounters[$kapId], 2, '0', STR_PAD_LEFT);
                $kodeBaris = $kodeDp . '.' . $kapId . '.' . $seq;
            }

            $sql = "INSERT INTO data_pilah_baris (kode_data_pilah, no_urut, kode_baris, nama_baris, aktif, kapanewon_id)
                    VALUES (:kode_data_pilah, :no_urut, :kode_baris, :nama_baris, 1, :kapanewon_id)";
            $this->dbDataExecute($sql, [
                'kode_data_pilah' => $kodeDp,
                'no_urut' => $index + 1,
                'kode_baris' => $kodeBaris,
                'nama_baris' => trim($kal['kalurahan']),
                'kapanewon_id' => $kapId
            ]);
        }
        return true;
    }

    public function admin_addKecamatanKemendagri()
    {
        $params = $this->getParams();
        $kodeDp = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';

        $kecamatanSleman = $this->masterKapanewonNames('id');
        if (empty($kecamatanSleman)) {
            $kecamatanSleman = [
                'Gamping', 'Godean', 'Moyudan', 'Minggir', 'Seyegan', 'Mlati', 'Depok', 'Berbah',
                'Prambanan', 'Kalasan', 'Ngemplak', 'Ngaglik', 'Sleman', 'Tempel', 'Turi', 'Pakem', 'Cangkringan'
            ];
        }

        if (!$this->addKecamatan($kodeDp, $kecamatanSleman)) {
            echo json_encode(['success' => false, 'msg' => 'Daftar baris harus kosong untuk menggunakan 17 kecamatan Kemendagri.']);
            return;
        }
        $this->dbDataExecute("UPDATE data_pilah SET header_baris = 'Kapanewon' WHERE kode_data_pilah = :kode", ['kode' => $kodeDp]);
        echo json_encode(['success' => true, 'msg' => 'Berhasil menambahkan ' . count($kecamatanSleman) . ' kapanewon dari master wilayah (Kemendagri).']);
    }

    public function admin_deleteBaris()
    {
        $params = $this->getParams();
        $data = $params['data'];
        $sql = 'DELETE FROM data_pilah_baris WHERE id_data_pilah_baris=:id_data_pilah_baris';
        echo $this->dbDataExecute($sql, $data);
    }

    // =====================================================================
    // MANAJEMEN KOLOM
    // =====================================================================

    public function admin_listKolom()
    {
        $params = $this->getParams();
        $kode = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT * FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom ASC";
        $data = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kode], true);
        echo json_encode(['success' => true, 'data' => is_array($data) ? $data : []]);
    }

    public function admin_addKolom()
    {
        $params = $this->getParams();
        $data = $params['data'];

        $kodeKolom = isset($data['kode_kolom']) ? (string)$data['kode_kolom'] : '';
        $headerKolom = isset($data['header_kolom']) ? (string)$data['header_kolom'] : '';
        $namaKolom = isset($data['nama_kolom']) ? (string)$data['nama_kolom'] : '';

        $sqlCek = "SELECT COUNT(*) FROM data_pilah_kolom WHERE kode_kolom = :kode_kolom";
        if ((int)$this->dbDataGetValue($sqlCek, ['kode_kolom' => $kodeKolom]) > 0) {
            echo '{"success":false,"msg":"Kode kolom sudah ada"}';
            return;
        }

        if ($kodeKolom === '' || $namaKolom === '') {
            echo '{"success":false,"msg":"Kode dan Nama kolom harus diisi"}';
            return;
        }

        $sql = "INSERT INTO data_pilah_kolom (kode_data_pilah, header_kolom, nama_kolom, kode_kolom, tipe_kolom, aktif)
                VALUES (:kode_data_pilah, :header_kolom, :nama_kolom, :kode_kolom, :tipe_kolom, :aktif)";
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_deleteKolom()
    {
        $params = $this->getParams();
        $data = $params['data'];
        $sql = 'DELETE FROM data_pilah_kolom WHERE id_data_pilah_kolom=:id_data_pilah_kolom';
        echo $this->dbDataExecute($sql, $data);
    }

    public function admin_listHeaderKolom()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $sql = "SELECT DISTINCT header_kolom FROM data_pilah_kolom 
                WHERE header_kolom IS NOT NULL AND header_kolom <> '' 
                ORDER BY header_kolom ASC";
        $bind = [];
        if ($kodeDataPilah !== '') {
            $sql = "SELECT DISTINCT header_kolom FROM data_pilah_kolom 
                    WHERE kode_data_pilah = :kode AND header_kolom IS NOT NULL AND header_kolom <> '' 
                    ORDER BY header_kolom ASC";
            $bind['kode'] = $kodeDataPilah;
        }
        $rows = $this->dbDataSelectAndReturnAll($sql, $bind, true);
        $headers = [];
        foreach ((array)$rows as $row) {
            $headers[] = is_object($row) ? $row->header_kolom : $row['header_kolom'];
        }
        echo json_encode(['success' => true, 'result' => $headers]);
    }

    public function admin_listKolomByHeader()
    {
        $params = $this->getParams();
        $kodeDataPilah = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $headerKolom = isset($params['header_kolom']) ? (string)$params['header_kolom'] : '';
        if ($kodeDataPilah === '' || $headerKolom === '') {
            echo json_encode(['success' => false, 'msg' => 'Parameter tidak lengkap']);
            return;
        }
        $sql = "SELECT nama_kolom FROM data_pilah_kolom 
                WHERE kode_data_pilah = :kode AND header_kolom = :header AND aktif = 1
                ORDER BY nama_kolom ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kodeDataPilah, 'header' => $headerKolom], true);
        $kolom = [];
        foreach ((array)$rows as $row) {
            $kolom[] = is_object($row) ? $row->nama_kolom : $row['nama_kolom'];
        }
        echo json_encode(['success' => true, 'result' => $kolom]);
    }

    // =====================================================================
    // MATRIKS: Render data matriks (baris x kolom) + cell values
    // =====================================================================

    public function admin_getMatriks()
    {
        $params = $this->getParams();
        $kode = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        $id_instansi = isset($params['id_instansi']) ? (int)$params['id_instansi'] : 0;

        // Non-admin dipaksa ke unitnya sendiri (id_unit_kerja = ref_instansi.id)
        $os = new Os();
        $userData = json_decode($os->getUserData());
        if ($userData && isset($userData->isadmin) && (int)$userData->isadmin === 0) {
            $unit = $os->getUserUnitData();
            $id_instansi = (isset($unit['id_unit_kerja']) && $unit['id_unit_kerja'] !== null) ? (int)$unit['id_unit_kerja'] : 0;
        }

        $baris = $this->dbDataSelectAndReturnAll(
            "SELECT b.*, k.nama AS kapanewon_nama 
               FROM data_pilah_baris b 
          LEFT JOIN ref_kapanewon k ON k.id = b.kapanewon_id 
              WHERE b.kode_data_pilah = :kode 
           ORDER BY IFNULL(b.kapanewon_id, 0) ASC, b.kode_baris ASC",
            ['kode' => $kode],
            true
        );
        $kolom = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom ASC",
            ['kode' => $kode],
            true
        );
        $cells = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_cell WHERE kode_data_pilah = :kode AND tahun = :tahun AND id_instansi = :id_instansi ORDER BY kode_kolom ASC",
            ['kode' => $kode, 'tahun' => $tahun, 'id_instansi' => $id_instansi],
            true
        );

        $cellMap = [];
        foreach ((array)$cells as $c) {
            $cellMap[$c->kode_baris . '|' . $c->kode_kolom] = $c->val;
        }

        $matriksRows = [];
        foreach ((array)$baris as $b) {
            $row = new stdClass();
            $row->kode_baris = $b->kode_baris;
            $row->nama_baris = $b->nama_baris;
            $row->kapanewon_id = isset($b->kapanewon_id) ? $b->kapanewon_id : null;
            $row->kapanewon_nama = isset($b->kapanewon_nama) ? $b->kapanewon_nama : '';
            $row->no_urut = $b->no_urut;
            $row->cells = [];
            foreach ((array)$kolom as $k) {
                $cell = new stdClass();
                $cell->kode_kolom = $k->kode_kolom;
                $key = $b->kode_baris . '|' . $k->kode_kolom;
                $cell->val = isset($cellMap[$key]) ? $cellMap[$key] : '';
                $row->cells[] = $cell;
            }
            $matriksRows[] = $row;
        }

        echo json_encode([
            'success' => true,
            'kolom' => is_array($kolom) ? $kolom : [],
            'baris' => $matriksRows,
            'tahun' => $tahun,
            'id_instansi' => $id_instansi
        ]);
    }

    // =====================================================================
    // SAVE CELL: Simpan/Update satu nilai cell + auto-sum kolom "jumlah"
    // =====================================================================

    public function admin_saveCell()
    {
        $params = $this->getParams();
        $d = $params['data'];
        $kodeDp = isset($d['kode_data_pilah']) ? (string)$d['kode_data_pilah'] : '';
        $kodeBaris = isset($d['kode_baris']) ? (string)$d['kode_baris'] : '';
        $kodeKolom = isset($d['kode_kolom']) ? (string)$d['kode_kolom'] : '';
        $tahun = isset($d['tahun']) ? (int)$d['tahun'] : (int)date('Y');
        $id_instansi = isset($d['id_instansi']) ? (int)$d['id_instansi'] : 0;

        // Non-admin dipaksa ke unitnya sendiri
        $os = new Os();
        $userData = json_decode($os->getUserData());
        if ($userData && isset($userData->isadmin) && (int)$userData->isadmin === 0) {
            $unit = $os->getUserUnitData();
            $id_instansi = (isset($unit['id_unit_kerja']) && $unit['id_unit_kerja'] !== null) ? (int)$unit['id_unit_kerja'] : 0;
        }
        $d['id_instansi'] = $id_instansi;

        // Cek verifikasi
        $sqlCekVerif = "SELECT COUNT(*) FROM data_pilah_verifikasi
                        WHERE kode_data_pilah=:kode AND tahun=:tahun AND is_verified=1";
        $isVerif = (int)$this->dbDataGetValue($sqlCekVerif, ['kode' => $kodeDp, 'tahun' => $tahun]);
        if ($isVerif > 0) {
            echo '{"success":false, "msg":"Data sudah diverifikasi dan tidak dapat diubah."}';
            return;
        }

        // Cek apakah cell sudah ada
        $sqlCek = "SELECT COUNT(*) FROM data_pilah_cell
                   WHERE kode_data_pilah=:kode AND kode_baris=:kode_baris
                     AND kode_kolom=:kode_kolom AND tahun=:tahun AND id_instansi=:id_instansi";
        $count = (int)$this->dbDataGetValue($sqlCek, [
            'kode' => $kodeDp, 'kode_baris' => $kodeBaris, 'kode_kolom' => $kodeKolom,
            'tahun' => $tahun, 'id_instansi' => $id_instansi
        ]);

        $cellParams = [
            'kode_data_pilah' => $kodeDp,
            'kode_baris' => $kodeBaris,
            'kode_kolom' => $kodeKolom,
            'tahun' => $tahun,
            'id_instansi' => $id_instansi,
            'val' => isset($d['val']) ? $d['val'] : ''
        ];
        if ($count > 0) {
            $sql = "UPDATE data_pilah_cell SET val = :val
                    WHERE kode_data_pilah=:kode_data_pilah AND kode_baris=:kode_baris
                      AND kode_kolom=:kode_kolom AND tahun=:tahun AND id_instansi=:id_instansi";
        } else {
            $sql = "INSERT INTO data_pilah_cell (kode_data_pilah, kode_baris, kode_kolom, tahun, val, id_instansi)
                    VALUES (:kode_data_pilah, :kode_baris, :kode_kolom, :tahun, :val, :id_instansi)";
        }
        $res = $this->dbDataExecute($sql, $cellParams);

        // --- AUTO SUM RECALCULATION ---
        $koloms = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom ASC",
            ['kode' => $kodeDp],
            true
        );

        $groups = [];
        foreach ((array)$koloms as $k) {
            $header = trim(isset($k->header_kolom) ? $k->header_kolom : '');
            if ($header === '-' || $header === '0') {
                $header = '';
            }
            $headerKey = strtolower($header);
            if (!isset($groups[$headerKey])) {
                $groups[$headerKey] = ['jumlah_cols' => [], 'regular_cols' => []];
            }
            $tipe = strtolower(trim(isset($k->tipe_kolom) ? $k->tipe_kolom : ''));
            if ($tipe === 'jumlah') {
                $groups[$headerKey]['jumlah_cols'][] = $k;
            } else {
                $groups[$headerKey]['regular_cols'][] = $k;
            }
        }

        foreach ($groups as $groupData) {
            if (empty($groupData['jumlah_cols'])) {
                continue;
            }
            $sum = 0.0;
            if (!empty($groupData['regular_cols'])) {
                foreach ($groupData['regular_cols'] as $col) {
                    $sqlVal = "SELECT val FROM data_pilah_cell
                               WHERE kode_data_pilah=:kode AND kode_baris=:kode_baris
                                 AND kode_kolom=:kode_kolom AND tahun=:tahun AND id_instansi=:id_instansi";
                    $valStr = $this->dbDataGetValue($sqlVal, [
                        'kode' => $kodeDp, 'kode_baris' => $kodeBaris, 'kode_kolom' => $col->kode_kolom,
                        'tahun' => $tahun, 'id_instansi' => $id_instansi
                    ]);
                    if ($valStr !== null && $valStr !== '') {
                        $sum += (float)str_replace(',', '.', $valStr);
                    }
                }
            }

            $formattedSum = ($sum == (int)$sum) ? (int)$sum : $sum;

            foreach ($groupData['jumlah_cols'] as $jCol) {
                $sqlCekJ = "SELECT COUNT(*) FROM data_pilah_cell
                            WHERE kode_data_pilah=:kode AND kode_baris=:kode_baris
                              AND kode_kolom=:kode_kolom AND tahun=:tahun AND id_instansi=:id_instansi";
                $countJ = (int)$this->dbDataGetValue($sqlCekJ, [
                    'kode' => $kodeDp, 'kode_baris' => $kodeBaris, 'kode_kolom' => $jCol->kode_kolom,
                    'tahun' => $tahun, 'id_instansi' => $id_instansi
                ]);
                $jParams = [
                    'kode_data_pilah' => $kodeDp, 'kode_baris' => $kodeBaris, 'kode_kolom' => $jCol->kode_kolom,
                    'tahun' => $tahun, 'id_instansi' => $id_instansi, 'val' => $formattedSum
                ];
                if ($countJ > 0) {
                    $sqlSaveJ = "UPDATE data_pilah_cell SET val = :val
                                 WHERE kode_data_pilah=:kode_data_pilah AND kode_baris=:kode_baris
                                   AND kode_kolom=:kode_kolom AND tahun=:tahun AND id_instansi=:id_instansi";
                } else {
                    $sqlSaveJ = "INSERT INTO data_pilah_cell (kode_data_pilah, kode_baris, kode_kolom, tahun, val, id_instansi)
                                 VALUES (:kode_data_pilah, :kode_baris, :kode_kolom, :tahun, :val, :id_instansi)";
                }
                $this->dbDataExecute($sqlSaveJ, $jParams);
            }
        }

        echo $res;
    }

    // =====================================================================
    // TAHUN: Daftar untuk dropdown (ref_tahun basefw: aktif = 'Y')
    // =====================================================================

    public function admin_listTahun()
    {
        $sql = "SELECT * FROM ref_tahun WHERE aktif = 1 ORDER BY tahun DESC";
        $data = $this->dbDataSelectAndReturnAll($sql, null, true);
        echo json_encode(['success' => true, 'result' => is_array($data) ? $data : []]);
    }

    // =====================================================================
    // AUTO CODE: Generate kode baris / kolom
    // =====================================================================

    public function admin_generateCodeBaris()
    {
        $params = $this->getParams();
        $kodeDp = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $kapId = isset($params['kapanewon_id']) ? (int)$params['kapanewon_id'] : 0;
        $namaBaris = isset($params['nama_baris']) ? trim((string)$params['nama_baris']) : '';

        // 1. Jika nama baris tersedia, coba lookup BPS Kalurahan atau Kapanewon
        if ($namaBaris !== '') {
            $namaClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $namaBaris));
            $sqlKal = "SELECT kode_bps FROM ref_kalurahan 
                       WHERE LOWER(REPLACE(nama, ' ', '')) = :clean OR LOWER(TRIM(nama)) = :raw LIMIT 1";
            $kalBps = $this->dbDataGetValue($sqlKal, ['clean' => $namaClean, 'raw' => strtolower($namaBaris)]);
            if ($kalBps) {
                echo json_encode(['success' => true, 'code' => ($kodeDp !== '' ? $kodeDp . '.' : '') . $kalBps]);
                return;
            }
            $sqlKap = "SELECT kode_bps FROM ref_kapanewon WHERE LOWER(TRIM(nama)) = :raw LIMIT 1";
            $kapBps = $this->dbDataGetValue($sqlKap, ['raw' => strtolower($namaBaris)]);
            if ($kapBps) {
                echo json_encode(['success' => true, 'code' => ($kodeDp !== '' ? $kodeDp . '.' : '') . $kapBps]);
                return;
            }
        }

        // 2. Jika Kapanewon ID dipilih, lookup kode_bps terkait
        if ($kapId > 0) {
            $headerBaris = strtolower((string)$this->dbDataGetValue(
                "SELECT header_baris FROM data_pilah WHERE kode_data_pilah = :kode",
                ['kode' => $kodeDp]
            ));
            if ($headerBaris === 'kalurahan') {
                $unusedKal = $this->dbDataSelectAndReturnAll(
                    "SELECT kode_bps FROM ref_kalurahan 
                     WHERE kapanewon_id = :kap_id 
                       AND kode_bps NOT IN (
                           SELECT SUBSTRING_INDEX(kode_baris, '.', -1) 
                           FROM data_pilah_baris 
                           WHERE kode_data_pilah = :kode
                       )
                     ORDER BY kode_bps ASC LIMIT 1",
                    ['kap_id' => $kapId, 'kode' => $kodeDp], true
                );
                if (!empty($unusedKal)) {
                    $firstKal = (array)$unusedKal[0];
                    $kbps = !empty($firstKal['kode_bps']) ? (string)$firstKal['kode_bps'] : '';
                    if ($kbps !== '') {
                        echo json_encode(['success' => true, 'code' => ($kodeDp !== '' ? $kodeDp . '.' : '') . $kbps]);
                        return;
                    }
                }
            } else {
                $kapBps = $this->dbDataGetValue("SELECT kode_bps FROM ref_kapanewon WHERE id = :id", ['id' => $kapId]);
                if ($kapBps) {
                    echo json_encode(['success' => true, 'code' => ($kodeDp !== '' ? $kodeDp . '.' : '') . $kapBps]);
                    return;
                }
            }
        }

        $sql = "SELECT kode_baris FROM data_pilah_baris WHERE kode_data_pilah = :kode";
        $rows = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kodeDp], true);

        if ($kapId > 0) {
            $prefix = ($kodeDp !== '' ? $kodeDp . '.' : '') . $kapId . '.';
        } else {
            $prefix = ($kodeDp !== '' ? $kodeDp . '.' : '');
        }

        $usedNumbers = [];
        foreach ((array)$rows as $row) {
            $code = is_object($row) ? $row->kode_baris : $row['kode_baris'];
            if (strpos($code, $prefix) === 0) {
                $numPart = substr($code, strlen($prefix));
                if (is_numeric($numPart)) {
                    $usedNumbers[(int)$numPart] = true;
                }
            }
        }

        for ($i = 1; ; $i++) {
            if (!isset($usedNumbers[$i])) {
                echo json_encode(['success' => true, 'code' => $prefix . str_pad($i, 2, '0', STR_PAD_LEFT)]);
                return;
            }
        }
    }

    public function admin_generateCodeKolom()
    {
        $params = $this->getParams();
        $kodeDp = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $mode = isset($params['mode']) ? (string)$params['mode'] : 'last';

        // Ambil SEMUA kode_kolom untuk data_pilah ini (GLOBAL, bukan per header)
        $sql = "SELECT kode_kolom FROM data_pilah_kolom 
                WHERE kode_data_pilah = :kode 
                ORDER BY kode_kolom ASC";
        $rows = $this->dbDataSelectAndReturnAll($sql, ['kode' => $kodeDp], true);
        $prefix = $kodeDp . '.';
        $usedNumbers = [];
        foreach ((array)$rows as $row) {
            $code = is_object($row) ? $row->kode_kolom : $row['kode_kolom'];
            if (strpos($code, $prefix) === 0) {
                $numPart = substr($code, strlen($prefix));
                if (is_numeric($numPart)) {
                    $usedNumbers[(int)$numPart] = true;
                }
            }
        }

        if ($mode === 'gap') {
            // Cari angka terkecil yang belum terpakai (isi celah GLOBAL)
            for ($i = 1; ; $i++) {
                if (!isset($usedNumbers[$i])) {
                    echo json_encode(['success' => true, 'code' => $prefix . str_pad($i, 2, '0', STR_PAD_LEFT)]);
                    return;
                }
            }
        }

        // mode 'last': kode terakhir + 1 (tanpa isi celah)
        $maxUsed = count($usedNumbers) > 0 ? max(array_keys($usedNumbers)) : 0;
        echo json_encode(['success' => true, 'code' => $prefix . str_pad($maxUsed + 1, 2, '0', STR_PAD_LEFT)]);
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
        $data['judul'] = 'Data Pilah';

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
        $pdf->Output('data_pilah.pdf', 'D');
    }

    public function admin_exportPdf()
    {
        $params = $this->getParams();
        $kode = isset($params['kode_data_pilah']) ? (string)$params['kode_data_pilah'] : '';
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        $id_instansi = isset($params['id_instansi']) ? (int)$params['id_instansi'] : 0;

        $matrixInfo = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah WHERE kode_data_pilah = :kode",
            ['kode' => $kode],
            true
        );
        if (!is_array($matrixInfo) || count($matrixInfo) === 0) {
            echo json_encode(['success' => false, 'msg' => 'Data pilah tidak ditemukan']);
            return;
        }
        $matrixInfo = $matrixInfo[0];

        $sqlU = 'SELECT nama_instansi FROM ref_instansi WHERE id = :id_instansi';
        $dinas = $this->dbDataGetValue($sqlU, ['id_instansi' => $id_instansi]);
        if (!$dinas) {
            $dinas = 'Semua Dinas';
        }

        $baris = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_baris WHERE kode_data_pilah = :kode ORDER BY IFNULL(kapanewon_id, 0) ASC, kode_baris ASC",
            ['kode' => $kode],
            true
        );
        $kolom = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom ASC",
            ['kode' => $kode],
            true
        );
        $cells = $this->dbDataSelectAndReturnAll(
            "SELECT * FROM data_pilah_cell WHERE kode_data_pilah = :kode AND tahun = :tahun AND id_instansi = :id_instansi",
            ['kode' => $kode, 'tahun' => $tahun, 'id_instansi' => $id_instansi],
            true
        );

        $cellMap = [];
        foreach ((array)$cells as $c) {
            $cellMap[$c->kode_baris . '|' . $c->kode_kolom] = $c->val;
        }

        $matriksRows = [];
        foreach ((array)$baris as $bi => $b) {
            $row = ['no_urut' => $b->no_urut ?: ($bi + 1), 'nama_baris' => $b->nama_baris, 'cells' => []];
            foreach ((array)$kolom as $k) {
                $key = $b->kode_baris . '|' . $k->kode_kolom;
                $row['cells'][] = ['val' => isset($cellMap[$key]) ? $cellMap[$key] : ''];
            }
            $matriksRows[] = $row;
        }

        // Kelompokkan header kolom berturut-turut (mendukung kolom dengan header_baris)
        $header1 = [
            ['text' => 'No', 'colspan' => 1, 'rowspan' => 2],
            ['text' => $matrixInfo->header_baris, 'colspan' => 1, 'rowspan' => 2]
        ];
        $header2 = [];
        $kolomArr = json_decode(json_encode($kolom), true);
        $i = 0;
        $nKolom = count($kolomArr);
        while ($i < $nKolom) {
            $hdr = trim(isset($kolomArr[$i]['header_kolom']) ? $kolomArr[$i]['header_kolom'] : '');
            if ($hdr === '-' || $hdr === '0') {
                $hdr = '';
            }
            $name = trim(isset($kolomArr[$i]['nama_kolom']) ? $kolomArr[$i]['nama_kolom'] : '');
            if ($hdr === '') {
                $header1[] = ['text' => $name !== '' ? $name : '-', 'colspan' => 1, 'rowspan' => 2];
                $i++;
                continue;
            }
            $count = 1;
            $names = [$name];
            while ($i + $count < $nKolom && trim(isset($kolomArr[$i + $count]['header_kolom']) ? $kolomArr[$i + $count]['header_kolom'] : '') === $hdr) {
                $names[] = trim(isset($kolomArr[$i + $count]['nama_kolom']) ? $kolomArr[$i + $count]['nama_kolom'] : '');
                $count++;
            }
            $header1[] = ['text' => $hdr, 'colspan' => $count, 'rowspan' => 1];
            foreach ($names as $n) {
                $header2[] = ['text' => $n !== '' ? $n : '-', 'colspan' => 1, 'rowspan' => 1];
            }
            $i += $count;
        }

        $data = [
            'judul' => $matrixInfo->judul_data_pilah,
            'tahun' => $tahun,
            'dinas' => $dinas,
            'header_baris' => $matrixInfo->header_baris,
            'header1' => $header1,
            'header2' => $header2,
            'hasTwoRows' => count($header2) > 0,
            'kolom' => $kolomArr,
            'baris' => $matriksRows
        ];

        $pdf = $this->createHtml2Pdf(null, $data, 'tpl_matrix.html');
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetTitle($matrixInfo->judul_data_pilah);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        $pdf->AddPage();
        $pdf->writeHTML($pdf->content, true, 0, true, 0);
        $pdf->Output('matrix_' . $kode . '_' . $tahun . '.pdf', 'D');
    }
}
