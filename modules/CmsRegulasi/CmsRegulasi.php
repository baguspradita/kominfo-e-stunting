<?php

class CmsRegulasi extends Database
{
    protected $pdo;

    function __construct($apiCall = false)
    {
        parent::__construct($apiCall);
        $this->pdo = $this->dbDataConn;
    }

    public function admin_list()
    {
        $stmt = $this->pdo->query("SELECT * FROM landing_regulasi ORDER BY is_national DESC, urutan ASC, id ASC");
        echo json_encode(array('data' => $stmt->fetchAll(PDO::FETCH_ASSOC)));
    }

    public function admin_getHeader()
    {
        $keys = ['regulasi_badge_header', 'regulasi_title_header', 'regulasi_subtitle_header'];
        $inClause = implode(',', array_fill(0, count($keys), '?'));
        $stmt = $this->pdo->prepare("SELECT kunci, nilai FROM landing_konten WHERE kunci IN ($inClause)");
        $stmt->execute($keys);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $defaults = [
            'regulasi_badge_header' => 'JDIH Kabupaten Sleman',
            'regulasi_title_header' => '10 Payung Hukum & Kebijakan Resmi Pemerintah Kabupaten Sleman',
            'regulasi_subtitle_header' => 'Dasar hukum terintegrasi yang menjamin komitmen penganggaran daerah, konvergensi lintas sektor, dan kepastian perlindungan 1.000 HPK.'
        ];

        $data = $defaults;
        foreach ($rows as $r) {
            if ($r['nilai'] !== null && $r['nilai'] !== '') {
                $data[$r['kunci']] = $r['nilai'];
            }
        }
        echo json_encode(array('success' => true, 'data' => $data));
    }

    public function admin_saveHeader()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $fields = [
            'regulasi_badge_header' => ['tipe' => 'teks', 'label' => 'Badge Header Regulasi'],
            'regulasi_title_header' => ['tipe' => 'teks', 'label' => 'Judul Header Regulasi'],
            'regulasi_subtitle_header' => ['tipe' => 'html', 'label' => 'Subjudul Header Regulasi']
        ];

        $stmt = $this->pdo->prepare("
            INSERT INTO landing_konten (kunci, nilai, kategori, tipe, label)
            VALUES (?, ?, 'regulasi', ?, ?)
            ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), kategori = 'regulasi'
        ");

        foreach ($fields as $key => $meta) {
            if (isset($params[$key])) {
                $val = trim($params[$key]);
                $stmt->execute([$key, $val, $meta['tipe'], $meta['label']]);
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Pengaturan Header Regulasi berhasil disimpan'));
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;

        $badge_map = [
            'Peraturan Daerah'   => 'bg-primary-subtle text-primary',
            'Peraturan Bupati'   => 'bg-success-subtle text-success',
            'Keputusan Bupati'   => 'bg-warning-subtle text-warning',
            'Peraturan Presiden' => 'bg-primary-subtle text-primary',
            'Undang-Undang'      => 'bg-danger-subtle text-danger',
            'Peraturan Menteri'  => 'bg-info-subtle text-info'
        ];

        $nomor_urut = trim($params['nomor_urut'] ?? '01');
        $jenis_regulasi = trim($params['jenis_regulasi'] ?? '');
        $nama_regulasi = trim($params['nama_regulasi'] ?? '');
        $tentang = trim($params['tentang'] ?? '');
        $ringkasan = trim($params['ringkasan'] ?? '');
        $url_jdih = trim($params['url_jdih'] ?? '');
        $is_national = isset($params['is_national']) ? (int)$params['is_national'] : 0;
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if (empty($nama_regulasi) || empty($tentang)) {
            $err = array('success' => false, 'status' => 'error', 'msg' => 'Nama regulasi dan tentang wajib diisi', 'message' => 'Nama regulasi dan tentang wajib diisi');
            echo json_encode($err);
            return $err;
        }

        if (empty($jenis_regulasi) || !isset($badge_map[$jenis_regulasi])) {
            $err = [
                'success' => false,
                'status' => 'error',
                'msg' => 'Jenis regulasi wajib dipilih dari opsi yang tersedia',
                'message' => 'Jenis regulasi wajib dipilih dari opsi yang tersedia'
            ];
            echo json_encode($err);
            return $err;
        }
        $badge_class = $badge_map[$jenis_regulasi];

        $stmt = $this->pdo->prepare("INSERT INTO landing_regulasi (nomor_urut, jenis_regulasi, badge_class, nama_regulasi, tentang, ringkasan, url_jdih, is_national, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$nomor_urut, $jenis_regulasi, $badge_class, $nama_regulasi, $tentang, $ringkasan, $url_jdih, $is_national, $urutan, $aktif])) {
            $res = array('success' => true, 'status' => 'success', 'msg' => 'Regulasi berhasil ditambahkan', 'message' => 'Regulasi berhasil ditambahkan');
            echo json_encode($res);
            return $res;
        } else {
            $res = array('success' => false, 'status' => 'error', 'msg' => 'Gagal menambah regulasi', 'message' => 'Gagal menambah regulasi');
            echo json_encode($res);
            return $res;
        }
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;

        $badge_map = [
            'Peraturan Daerah'   => 'bg-primary-subtle text-primary',
            'Peraturan Bupati'   => 'bg-success-subtle text-success',
            'Keputusan Bupati'   => 'bg-warning-subtle text-warning',
            'Peraturan Presiden' => 'bg-primary-subtle text-primary',
            'Undang-Undang'      => 'bg-danger-subtle text-danger',
            'Peraturan Menteri'  => 'bg-info-subtle text-info'
        ];

        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $nomor_urut = trim($params['nomor_urut'] ?? '01');
        $jenis_regulasi = trim($params['jenis_regulasi'] ?? '');
        $nama_regulasi = trim($params['nama_regulasi'] ?? '');
        $tentang = trim($params['tentang'] ?? '');
        $ringkasan = trim($params['ringkasan'] ?? '');
        $url_jdih = trim($params['url_jdih'] ?? '');
        $is_national = isset($params['is_national']) ? (int)$params['is_national'] : 0;
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if ($id <= 0) {
            $err = array('success' => false, 'status' => 'error', 'msg' => 'ID regulasi tidak valid', 'message' => 'ID regulasi tidak valid');
            echo json_encode($err);
            return $err;
        }
        if (empty($nama_regulasi) || empty($tentang)) {
            $err = array('success' => false, 'status' => 'error', 'msg' => 'Nama regulasi dan tentang wajib diisi', 'message' => 'Nama regulasi dan tentang wajib diisi');
            echo json_encode($err);
            return $err;
        }

        if (empty($jenis_regulasi) || !isset($badge_map[$jenis_regulasi])) {
            $err = [
                'success' => false,
                'status' => 'error',
                'msg' => 'Jenis regulasi wajib dipilih dari opsi yang tersedia',
                'message' => 'Jenis regulasi wajib dipilih dari opsi yang tersedia'
            ];
            echo json_encode($err);
            return $err;
        }
        $badge_class = $badge_map[$jenis_regulasi];

        $stmt = $this->pdo->prepare("UPDATE landing_regulasi SET nomor_urut=?, jenis_regulasi=?, badge_class=?, nama_regulasi=?, tentang=?, ringkasan=?, url_jdih=?, is_national=?, urutan=?, aktif=? WHERE id=?");
        if ($stmt->execute([$nomor_urut, $jenis_regulasi, $badge_class, $nama_regulasi, $tentang, $ringkasan, $url_jdih, $is_national, $urutan, $aktif, $id])) {
            $res = array('success' => true, 'status' => 'success', 'msg' => 'Regulasi berhasil diupdate', 'message' => 'Regulasi berhasil diupdate');
            echo json_encode($res);
            return $res;
        } else {
            $res = array('success' => false, 'status' => 'error', 'msg' => 'Gagal update regulasi', 'message' => 'Gagal update regulasi');
            echo json_encode($res);
            return $res;
        }
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        if ($id <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'ID regulasi tidak valid'));
            return;
        }

        $stmt = $this->pdo->prepare("DELETE FROM landing_regulasi WHERE id=?");
        if ($stmt->execute([$id])) {
            echo json_encode(array('success' => true, 'msg' => 'Regulasi berhasil dihapus'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal hapus regulasi'));
        }
    }
}
