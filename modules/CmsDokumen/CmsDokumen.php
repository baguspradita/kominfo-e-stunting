<?php

class CmsDokumen extends Database
{
    private $uploadDirDokumen;
    private $uploadUrlDokumen = 'upload/landing-dokumen/';
    protected $pdo;

    function __construct($apiCall = false)
    {
        parent::__construct($apiCall);
        $this->pdo = $this->dbDataConn;
        $baseDir = dirname(dirname(dirname(__FILE__))) . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR;

        $this->uploadDirDokumen = $baseDir . 'landing-dokumen' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->uploadDirDokumen)) {
            mkdir($this->uploadDirDokumen, 0755, true);
        }
    }

    private function sanitizeFileName($name)
    {
        $name = basename($name);
        $name = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $name);
        return trim($name, '.-');
    }

    private function doUploadFile($file, $dir, $urlPrefix)
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $originalName = $this->sanitizeFileName($file['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = array('pdf', 'doc', 'docx', 'xls', 'xlsx');
        if (!in_array($extension, $allowed)) {
            return false;
        }

        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $safeName = $baseName . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 6) . ($extension ? '.' . $extension : '');
        $target = $dir . $safeName;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return $urlPrefix . rawurlencode($safeName);
        }
        return false;
    }

    public function admin_list()
    {
        $stmt = $this->pdo->query("SELECT * FROM landing_dokumen ORDER BY urutan ASC, tahun DESC, id DESC");
        echo json_encode(array('data' => $stmt->fetchAll(PDO::FETCH_ASSOC)));
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $judul = trim($params['judul'] ?? '');
        $deskripsi = trim($params['deskripsi'] ?? '');
        $opd = trim($params['opd'] ?? '');
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        $url_eksternal = trim($params['url_eksternal'] ?? '');
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if (empty($judul)) {
            echo json_encode(array('success' => false, 'msg' => 'Judul dokumen wajib diisi'));
            return;
        }

        $file_path = '';
        if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->doUploadFile($_FILES['file_upload'], $this->uploadDirDokumen, $this->uploadUrlDokumen);
            if ($uploaded) {
                $file_path = $uploaded;
            }
        }

        $stmt = $this->pdo->prepare("INSERT INTO landing_dokumen (judul, deskripsi, opd, tahun, file_path, url_eksternal, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$judul, $deskripsi, $opd, $tahun, $file_path, $url_eksternal, $urutan, $aktif])) {
            echo json_encode(array('success' => true, 'msg' => 'Dokumen berhasil ditambahkan'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal menambah dokumen'));
        }
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $judul = trim($params['judul'] ?? '');
        $deskripsi = trim($params['deskripsi'] ?? '');
        $opd = trim($params['opd'] ?? '');
        $tahun = isset($params['tahun']) ? (int)$params['tahun'] : (int)date('Y');
        $url_eksternal = trim($params['url_eksternal'] ?? '');
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if ($id <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'ID dokumen tidak valid'));
            return;
        }
        if (empty($judul)) {
            echo json_encode(array('success' => false, 'msg' => 'Judul dokumen wajib diisi'));
            return;
        }

        $file_path = $params['file_lama'] ?? '';
        if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->doUploadFile($_FILES['file_upload'], $this->uploadDirDokumen, $this->uploadUrlDokumen);
            if ($uploaded) {
                $file_path = $uploaded;
            }
        }

        $stmt = $this->pdo->prepare("UPDATE landing_dokumen SET judul=?, deskripsi=?, opd=?, tahun=?, file_path=?, url_eksternal=?, urutan=?, aktif=? WHERE id=?");
        if ($stmt->execute([$judul, $deskripsi, $opd, $tahun, $file_path, $url_eksternal, $urutan, $aktif, $id])) {
            echo json_encode(array('success' => true, 'msg' => 'Dokumen berhasil diupdate'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal update dokumen'));
        }
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        if ($id <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'ID dokumen tidak valid'));
            return;
        }

        $stmt = $this->pdo->prepare("DELETE FROM landing_dokumen WHERE id=?");
        if ($stmt->execute([$id])) {
            echo json_encode(array('success' => true, 'msg' => 'Dokumen berhasil dihapus'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal hapus dokumen'));
        }
    }

    public function admin_getHeader()
    {
        $keys = ['tpps_sk_badge', 'tpps_judul', 'tpps_deskripsi'];
        $inClause = implode(',', array_fill(0, count($keys), '?'));
        $stmt = $this->pdo->prepare("SELECT kunci, nilai FROM landing_konten WHERE kunci IN ($inClause)");
        $stmt->execute($keys);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $defaults = [
            'tpps_sk_badge' => 'Keputusan Bupati Sleman No. 49.7/Kep.KDH/A/2023',
            'tpps_judul' => 'Dokumen Publikasi & Laporan TPPS Kabupaten Sleman',
            'tpps_deskripsi' => 'Tim Percepatan Penurunan Stunting (TPPS) Kabupaten Sleman menyajikan transparansi capaian 8 Aksi Konvergensi dan repositori laporan resmi yang dapat diunduh publik.'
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
            'tpps_sk_badge' => ['tipe' => 'teks', 'label' => 'Badge SK TPPS'],
            'tpps_judul' => ['tipe' => 'teks', 'label' => 'Judul Header TPPS'],
            'tpps_deskripsi' => ['tipe' => 'html', 'label' => 'Deskripsi Header TPPS']
        ];

        $stmt = $this->pdo->prepare("
            INSERT INTO landing_konten (kunci, nilai, kategori, tipe, label)
            VALUES (?, ?, 'tpps', ?, ?)
            ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), kategori = 'tpps'
        ");

        foreach ($fields as $key => $meta) {
            if (isset($params[$key])) {
                $val = trim($params[$key]);
                $stmt->execute([$key, $val, $meta['tipe'], $meta['label']]);
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Header TPPS berhasil disimpan'));
    }
}
