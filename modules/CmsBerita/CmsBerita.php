<?php

class CmsBerita extends Database
{
    private $uploadDirBerita;
    private $uploadUrlBerita = 'upload/landing-berita/';
    protected $pdo;

    function __construct($apiCall = false)
    {
        parent::__construct($apiCall);
        $this->pdo = $this->dbDataConn;
        $baseDir = dirname(dirname(dirname(__FILE__))) . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR;

        $this->uploadDirBerita = $baseDir . 'landing-berita' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->uploadDirBerita)) {
            mkdir($this->uploadDirBerita, 0755, true);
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
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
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
        $stmt = $this->pdo->query("SELECT * FROM landing_berita ORDER BY urutan ASC, tanggal DESC, id DESC");
        echo json_encode(array('data' => $stmt->fetchAll(PDO::FETCH_ASSOC)));
    }

    public function admin_getHeader()
    {
        $keys = ['section_berita_title', 'section_berita_subtitle'];
        $inClause = implode(',', array_fill(0, count($keys), '?'));
        $stmt = $this->pdo->prepare("SELECT kunci, nilai FROM landing_konten WHERE kunci IN ($inClause)");
        $stmt->execute($keys);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $defaults = [
            'section_berita_title' => 'BERITA TERBARU & PUBLIKASI',
            'section_berita_subtitle' => 'Dokumentasi kegiatan resmi, liputan media, dan publikasi akuntabilitas kinerja penanggulangan stunting Pemerintah Kabupaten Sleman.'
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
        $title = trim($params['section_berita_title'] ?? 'BERITA TERBARU & PUBLIKASI');
        if (empty($title)) {
            $title = 'BERITA TERBARU & PUBLIKASI';
        }
        $subtitle = trim($params['section_berita_subtitle'] ?? '');

        $stmt = $this->pdo->prepare("
            INSERT INTO landing_konten (kunci, nilai, kategori, tipe, label)
            VALUES (?, ?, 'berita', ?, ?)
            ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), kategori = 'berita'
        ");
        $stmt->execute(['section_berita_title', $title, 'teks', 'Judul Seksi Berita']);
        $stmt->execute(['section_berita_subtitle', $subtitle, 'teks', 'Subjudul Seksi Berita']);

        echo json_encode(array('success' => true, 'msg' => 'Pengaturan Header Berita berhasil disimpan'));
    }

    public function admin_add()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $judul = trim($params['judul'] ?? '');
        $tanggal = trim($params['tanggal'] ?? date('Y-m-d'));
        $sumber = trim($params['sumber'] ?? '');
        $badge_icon = trim($params['badge_icon'] ?? 'fas fa-newspaper');
        $badge_label = trim($params['badge_label'] ?? '');
        $url_link = trim($params['url_link'] ?? '');
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if (empty($judul)) {
            echo json_encode(array('success' => false, 'msg' => 'Judul berita wajib diisi'));
            return;
        }

        $gambar = '';
        if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->doUploadFile($_FILES['gambar_file'], $this->uploadDirBerita, $this->uploadUrlBerita);
            if ($uploaded) {
                $gambar = $uploaded;
            }
        }

        $stmt = $this->pdo->prepare("INSERT INTO landing_berita (judul, tanggal, sumber, badge_icon, badge_label, url_link, gambar, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$judul, $tanggal, $sumber, $badge_icon, $badge_label, $url_link, $gambar, $urutan, $aktif])) {
            echo json_encode(array('success' => true, 'msg' => 'Berita berhasil ditambahkan'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal menambah berita'));
        }
    }

    public function admin_update()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $judul = trim($params['judul'] ?? '');
        $tanggal = trim($params['tanggal'] ?? date('Y-m-d'));
        $sumber = trim($params['sumber'] ?? '');
        $badge_icon = trim($params['badge_icon'] ?? 'fas fa-newspaper');
        $badge_label = trim($params['badge_label'] ?? '');
        $url_link = trim($params['url_link'] ?? '');
        $urutan = isset($params['urutan']) ? (int)$params['urutan'] : 0;
        $aktif = isset($params['aktif']) ? (int)$params['aktif'] : 1;

        if ($id <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'ID berita tidak valid'));
            return;
        }
        if (empty($judul)) {
            echo json_encode(array('success' => false, 'msg' => 'Judul berita wajib diisi'));
            return;
        }

        $gambar = $params['gambar_lama'] ?? '';
        if (isset($_FILES['gambar_file']) && $_FILES['gambar_file']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->doUploadFile($_FILES['gambar_file'], $this->uploadDirBerita, $this->uploadUrlBerita);
            if ($uploaded) {
                $gambar = $uploaded;
            }
        }

        $stmt = $this->pdo->prepare("UPDATE landing_berita SET judul=?, tanggal=?, sumber=?, badge_icon=?, badge_label=?, url_link=?, gambar=?, urutan=?, aktif=? WHERE id=?");
        if ($stmt->execute([$judul, $tanggal, $sumber, $badge_icon, $badge_label, $url_link, $gambar, $urutan, $aktif, $id])) {
            echo json_encode(array('success' => true, 'msg' => 'Berita berhasil diupdate'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal update berita'));
        }
    }

    public function admin_delete()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        if ($id <= 0) {
            echo json_encode(array('success' => false, 'msg' => 'ID berita tidak valid'));
            return;
        }

        $stmt = $this->pdo->prepare("DELETE FROM landing_berita WHERE id=?");
        if ($stmt->execute([$id])) {
            echo json_encode(array('success' => true, 'msg' => 'Berita berhasil dihapus'));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Gagal hapus berita'));
        }
    }
}
