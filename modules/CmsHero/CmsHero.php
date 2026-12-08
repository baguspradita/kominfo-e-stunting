<?php

class CmsHero extends Database
{
    private $uploadDirMedia;
    private $uploadUrlMedia = 'upload/landing-media/';
    private $uploadDirBanners;
    private $uploadUrlBanners = 'upload/landing-banners/';
    protected $pdo;

    function __construct($apiCall = false)
    {
        parent::__construct($apiCall);
        $this->pdo = $this->dbDataConn;
        $baseDir = dirname(dirname(dirname(__FILE__))) . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR;

        $this->uploadDirMedia = $baseDir . 'landing-media' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->uploadDirMedia)) {
            mkdir($this->uploadDirMedia, 0755, true);
        }

        $this->uploadDirBanners = $baseDir . 'landing-banners' . DIRECTORY_SEPARATOR;
        if (!is_dir($this->uploadDirBanners)) {
            mkdir($this->uploadDirBanners, 0755, true);
        }
    }

    private function sanitizeFileName($name)
    {
        $name = basename($name);
        $name = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $name);
        return trim($name, '.-');
    }

    private function sanitizeCleanText($input)
    {
        if (!is_string($input)) {
            return $input;
        }

        // 1. Buang seluruh blok script dan style beserta isinya
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $input);

        // 2. Buang skema javascript: dalam link atau teks
        $text = preg_replace('/javascript:[^"\'\s>]*/i', '', $text);

        // 3. Konversi tag list/blok tertutup menjadi newline agar butir teks terpisah rapi
        $text = preg_replace('/<\/(li|div|p)>\s*/i', "\n", $text);
        $text = preg_replace('/<br\s*\/?>\s*/i', "\n", $text);

        // 4. Ubah entitas &lt; dan &gt; menjadi < dan > biasa
        $text = str_replace(['&lt;', '&gt;'], ['<', '>'], $text);

        // 5. Bersihkan seluruh tag HTML yang tersisa menggunakan strip_tags
        $text = strip_tags($text);

        // 6. Normalisasi baris baru (\r\n -> \n)
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\r", "\n", $text);

        // 7. Bersihkan whitespace berlebih per baris namun pertahankan \n
        $lines = explode("\n", $text);
        $lines = array_map('trim', $lines);
        $text = implode("\n", $lines);

        return trim($text);
    }

    private function doUploadFile($file, $dir, $urlPrefix)
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $originalName = $this->sanitizeFileName($file['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'ico');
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

    public function admin_get()
    {
        $stmt = $this->pdo->query("SELECT * FROM landing_konten WHERE kategori IN ('header') ORDER BY kategori ASC, id ASC");
        echo json_encode(array('success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)));
    }

    public function admin_save()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;

        foreach ($params as $key => $val) {
            if (strpos($key, 'konten_') === 0) {
                $kunci = substr($key, 7);
                $cleanVal = $this->sanitizeCleanText($val);
                $stmt = $this->pdo->prepare("
                    INSERT INTO landing_konten (kunci, nilai, kategori)
                    VALUES (?, ?, 'header')
                    ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
                ");
                $stmt->execute([$kunci, $cleanVal]);
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Pengaturan Header berhasil disimpan'));
    }

    public function admin_listBanners()
    {
        $stmt = $this->pdo->query("SELECT * FROM landing_banners ORDER BY urutan ASC, id ASC");
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        echo json_encode(array('success' => true, 'total' => count($rows), 'data' => $rows, 'result' => $rows));
    }

    public function admin_getBanner()
    {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $stmt = $this->pdo->prepare("SELECT * FROM landing_banners WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            echo json_encode(array('success' => true, 'data' => $data));
        } else {
            echo json_encode(array('success' => false, 'msg' => 'Banner tidak ditemukan'));
        }
    }

    private function reorderBanners()
    {
        $stmt = $this->pdo->query("SELECT id FROM landing_banners ORDER BY urutan ASC, id ASC");
        $banners = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        $order = 1;
        $updateStmt = $this->pdo->prepare("UPDATE landing_banners SET urutan = ? WHERE id = ?");
        foreach ($banners as $b) {
            $updateStmt->execute([$order, $b['id']]);
            $order++;
        }
    }

    public function admin_saveBanner()
    {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $judul = $this->sanitizeCleanText($_POST['judul'] ?? '');
        $subjudul = $this->sanitizeCleanText($_POST['subjudul'] ?? '');
        $deskripsi = $this->sanitizeCleanText($_POST['deskripsi'] ?? '');
        $badge_text = $this->sanitizeCleanText($_POST['badge_text'] ?? '');
        $badge_icon = $this->sanitizeCleanText($_POST['badge_icon'] ?? '');
        $btn_primary_text = $this->sanitizeCleanText($_POST['btn_primary_text'] ?? '');
        $btn_primary_url = $this->sanitizeCleanText($_POST['btn_primary_url'] ?? '');
        $btn_secondary_text = $this->sanitizeCleanText($_POST['btn_secondary_text'] ?? '');
        $btn_secondary_url = $this->sanitizeCleanText($_POST['btn_secondary_url'] ?? '');
        $urutan = isset($_POST['urutan']) ? intval($_POST['urutan']) : 1;
        $aktif = isset($_POST['aktif']) ? intval($_POST['aktif']) : 0;

        if ($urutan < 1) {
            $urutan = 1;
        }

        if (empty($judul)) {
            echo json_encode(array('success' => false, 'msg' => 'Judul banner harus diisi'));
            return;
        }

        $gambar = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->doUploadFile($_FILES['gambar'], $this->uploadDirBanners, $this->uploadUrlBanners);
            if ($uploaded) {
                $gambar = $uploaded;
            } else {
                echo json_encode(array('success' => false, 'msg' => 'Gagal mengupload gambar'));
                return;
            }
        }

        if ($id <= 0 && empty($gambar)) {
            echo json_encode(array('success' => false, 'msg' => 'Gambar latar banner harus diupload'));
            return;
        }

        // Cek urutan lama jika proses edit
        $oldUrutan = null;
        if ($id > 0) {
            $checkOld = $this->pdo->prepare("SELECT urutan FROM landing_banners WHERE id = ?");
            $checkOld->execute([$id]);
            $oldUrutan = $checkOld->fetchColumn();
        }

        // Auto-shift banner lain jika banner baru atau nomor urutan berubah/bertabrakan
        if ($id === 0 || $oldUrutan === false || intval($oldUrutan) !== $urutan) {
            $shiftStmt = $this->pdo->prepare("UPDATE landing_banners SET urutan = urutan + 1 WHERE urutan >= ? AND id != ?");
            $shiftStmt->execute([$urutan, $id]);
        }

        if ($id > 0) {
            if ($gambar) {
                // Delete old image
                $stmt = $this->pdo->prepare("SELECT gambar FROM landing_banners WHERE id = ?");
                $stmt->execute([$id]);
                $old = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($old && !empty($old['gambar'])) {
                    $oldPath = str_replace($this->uploadUrlBanners, $this->uploadDirBanners, $old['gambar']);
                    if (file_exists($oldPath) && is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $stmt = $this->pdo->prepare("UPDATE landing_banners SET judul=?, subjudul=?, deskripsi=?, badge_text=?, badge_icon=?, gambar=?, btn_primary_text=?, btn_primary_url=?, btn_secondary_text=?, btn_secondary_url=?, urutan=?, aktif=? WHERE id=?");
                $stmt->execute([$judul, $subjudul, $deskripsi, $badge_text, $badge_icon, $gambar, $btn_primary_text, $btn_primary_url, $btn_secondary_text, $btn_secondary_url, $urutan, $aktif, $id]);
            } else {
                $stmt = $this->pdo->prepare("UPDATE landing_banners SET judul=?, subjudul=?, deskripsi=?, badge_text=?, badge_icon=?, btn_primary_text=?, btn_primary_url=?, btn_secondary_text=?, btn_secondary_url=?, urutan=?, aktif=? WHERE id=?");
                $stmt->execute([$judul, $subjudul, $deskripsi, $badge_text, $badge_icon, $btn_primary_text, $btn_primary_url, $btn_secondary_text, $btn_secondary_url, $urutan, $aktif, $id]);
            }
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO landing_banners (judul, subjudul, deskripsi, badge_text, badge_icon, gambar, btn_primary_text, btn_primary_url, btn_secondary_text, btn_secondary_url, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $subjudul, $deskripsi, $badge_text, $badge_icon, $gambar, $btn_primary_text, $btn_primary_url, $btn_secondary_text, $btn_secondary_url, $urutan, $aktif]);
        }

        // Normalisasi urutan agar selalu rapi 1, 2, 3, ...
        $this->reorderBanners();

        echo json_encode(array('success' => true, 'msg' => 'Banner berhasil disimpan'));
    }

    public function admin_moveBanner()
    {
        $id = isset($_POST['id']) ? intval($_POST['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
        $direction = isset($_POST['direction']) ? trim($_POST['direction']) : (isset($_GET['direction']) ? trim($_GET['direction']) : '');

        if ($id <= 0 || !in_array($direction, ['up', 'down'])) {
            echo json_encode(array('success' => false, 'msg' => 'Parameter tidak valid'));
            return;
        }

        $stmt = $this->pdo->prepare("SELECT id, urutan FROM landing_banners WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$current) {
            echo json_encode(array('success' => false, 'msg' => 'Banner tidak ditemukan'));
            return;
        }

        // Normalisasi terlebih dahulu untuk memastikan nomor urut berurutan rapi
        $this->reorderBanners();

        // Ambil ulang data banner setelah reorder
        $stmt->execute([$id]);
        $current = $stmt->fetch(PDO::FETCH_ASSOC);
        $currentUrutan = intval($current['urutan']);

        if ($direction === 'up') {
            $targetStmt = $this->pdo->prepare("SELECT id, urutan FROM landing_banners WHERE urutan < ? ORDER BY urutan DESC LIMIT 1");
            $targetStmt->execute([$currentUrutan]);
            $target = $targetStmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $targetStmt = $this->pdo->prepare("SELECT id, urutan FROM landing_banners WHERE urutan > ? ORDER BY urutan ASC LIMIT 1");
            $targetStmt->execute([$currentUrutan]);
            $target = $targetStmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$target) {
            echo json_encode(array(
                'success' => false,
                'msg' => $direction === 'up' ? 'Banner sudah berada di urutan teratas' : 'Banner sudah berada di urutan terbawah'
            ));
            return;
        }

        $targetId = intval($target['id']);
        $targetUrutan = intval($target['urutan']);

        // Tukar urutan kedua banner
        $swapStmt = $this->pdo->prepare("UPDATE landing_banners SET urutan = ? WHERE id = ?");
        $swapStmt->execute([$targetUrutan, $id]);
        $swapStmt->execute([$currentUrutan, $targetId]);

        // Normalisasi kembali
        $this->reorderBanners();

        echo json_encode(array('success' => true, 'msg' => 'Urutan banner berhasil diperbarui'));
    }

    public function moveBanner()
    {
        $this->admin_moveBanner();
    }

    public function admin_deleteBanner()
    {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        $stmt = $this->pdo->prepare("SELECT gambar FROM landing_banners WHERE id = ?");
        $stmt->execute([$id]);
        $old = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($old && !empty($old['gambar'])) {
            $oldPath = str_replace($this->uploadUrlBanners, $this->uploadDirBanners, $old['gambar']);
            if (file_exists($oldPath) && is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $stmt = $this->pdo->prepare("DELETE FROM landing_banners WHERE id = ?");
        $stmt->execute([$id]);

        // Normalisasi urutan setelah hapus
        $this->reorderBanners();

        echo json_encode(array('success' => true, 'msg' => 'Banner berhasil dihapus'));
    }

    public function admin_toggleBanner()
    {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $aktif = isset($_POST['aktif']) ? intval($_POST['aktif']) : 0;
        $stmt = $this->pdo->prepare("UPDATE landing_banners SET aktif = ? WHERE id = ?");
        $stmt->execute([$aktif, $id]);
        echo json_encode(array('success' => true, 'msg' => 'Status banner berhasil diubah'));
    }
}
