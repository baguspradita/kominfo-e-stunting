<?php
date_default_timezone_set('Asia/Jakarta');

class Dashboard extends Database
{
    function __construct($apiCall = false)
    {
        if ($apiCall) {
            parent::__construct(true);
        } else {
            parent::__construct();
        }
    }

    public function dashboard_view()
    {
        // Filter tahun opsional dari client; fallback ke tahun aktif
        $params = !empty($_POST) ? $_POST : $_GET;
        $tahunFilter = isset($params['tahun']) ? (int)$params['tahun'] : 0;
        if ($tahunFilter <= 0) {
            $tahunFilter = (int)$this->getCurrentTahun();
        }

        $data = array(
            'app' => array(
                'name' => defined('APP_NAME') ? APP_NAME : 'basefw',
                'title' => $this->plainTitle(defined('APP_TITLE') ? APP_TITLE : 'BASEFW'),
                'version' => $this->get('app_version', '1.0.0'),
                'env' => $this->get('app_env', 'local'),
            ),
            'stats' => array(
                'data_pilah'      => $this->safeCountData('data_pilah', "aktif=1"),
                'instansi'        => $this->safeCountData('data_pilah', "aktif=1", "DISTINCT instansi"),
                'terverifikasi'   => $this->countVerifiedByTahun($tahunFilter),
                'tahun'           => $this->safeCountData('ref_tahun'),
            ),
            'selected_tahun' => $tahunFilter,
            'rekap_instansi' => $this->rekapInstansi($tahunFilter),
            'recent_logs'    => $this->recentLogs(),
            'server' => array(
                'php_version' => PHP_VERSION,
                'date' => date('Y-m-d H:i:s'),
                'timezone' => date_default_timezone_get(),
            ),
        );

        echo json_encode(array('success' => true, 'result' => $data));
    }

    public function dashboard_tahun()
    {
        try {
            $sql = "SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC";
            $rows = $this->dbDataSelectAndReturnAll($sql, null, true);
            $list = array();
            foreach ((array)$rows as $row) {
                $t = is_array($row) ? (isset($row['tahun']) ? $row['tahun'] : null) : (isset($row->tahun) ? $row->tahun : null);
                if ($t !== null && $t !== '') {
                    $list[] = (int)$t;
                }
            }
            echo json_encode(array('success' => true, 'result' => $list));
        } catch (Exception $e) {
            echo json_encode(array('success' => true, 'result' => array()));
        }
    }

    private function getCurrentTahun()
    {
        try {
            $sql = "SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC LIMIT 1";
            return (int)$this->dbDataGetValue($sql);
        } catch (Exception $e) {
            return (int)date('Y');
        }
    }

    private function isUserAdmin()
    {
        try {
            $userId = $this->getUserLogin();
            $sql = "SELECT isadmin FROM users WHERE user_id = :uid AND active = 1";
            $stmt = $this->dbFw->prepare($sql);
            $stmt->execute(array(':uid' => $userId));
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row && (int)$row['isadmin'] === 1;
        } catch (Exception $e) {
            return false;
        }
    }

    private function plainTitle($title)
    {
        $title = str_ireplace(array('<br>', '<br/>', '<br />'), ' ', $title);
        return trim(preg_replace('/\s+/', ' ', strip_tags($title)));
    }

    private function safeCountData($table, $where = '', $select = '*')
    {
        try {
            $sql = 'SELECT COUNT(' . $select . ') FROM ' . $table;
            if ($where !== '') {
                $sql .= ' WHERE ' . $where;
            }
            return (int)$this->dbDataGetValue($sql);
        } catch (Exception $e) {
            return 0;
        }
    }

    private function countVerifiedByTahun($tahun)
    {
        try {
            $sql = "SELECT COUNT(*) FROM data_pilah_verifikasi
                    WHERE is_verified = 1 AND tahun = :tahun";
            // Key param tanpa prefiks ':' sesuai konvensi createQueryParams()
            return (int)$this->dbDataGetValue($sql, array('tahun' => (int)$tahun));
        } catch (Exception $e) {
            return 0;
        }
    }

private function rekapInstansi($tahun = 0)
    {
        try {
            // Filter tahun cukup di kondisi JOIN; kolom v.* sudah pasti milik tahun tsb
            $sql = "SELECT
                        dp.instansi,
                        COUNT(*) AS total,
                        SUM(CASE WHEN v.operator_status = 1 THEN 1 ELSE 0 END) AS operator_progress,
                        SUM(CASE WHEN v.operator_status = 2 THEN 1 ELSE 0 END) AS operator_selesai,
                        SUM(CASE WHEN v.operator_status = 0 THEN 1 ELSE 0 END) AS operator_idle,
                        SUM(CASE WHEN v.is_verified = 1 THEN 1 ELSE 0 END) AS terverifikasi,
                        SUM(CASE WHEN v.is_verified = 1 THEN 0 ELSE 1 END) AS belum_verifikasi
                    FROM data_pilah dp
                    LEFT JOIN data_pilah_verifikasi v
                        ON dp.kode_data_pilah = v.kode_data_pilah AND v.tahun = :tahun
                    WHERE dp.aktif = 1 AND dp.instansi IS NOT NULL AND TRIM(dp.instansi) != ''
                    GROUP BY dp.instansi
                    ORDER BY total DESC";
            $stmt = $this->dbDataConn->prepare($sql);
            $stmt->execute(array(':tahun' => (int)$tahun));
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $result = array();
            foreach ($rows as $row) {
                $total = (int)$row['total'];
                // Progress bar berdasarkan operator_status = 1 (Progress)
                $operatorProgress = (int)$row['operator_progress'];
                $pct = $total > 0 ? round(($operatorProgress / $total) * 100) : 0;
                $result[] = array(
                    'instansi'           => $row['instansi'],
                    'total'              => $total,
                    'terverifikasi'      => (int)$row['terverifikasi'],
                    'belum_verifikasi'   => (int)$row['belum_verifikasi'],
                    'operator_selesai'   => (int)$row['operator_selesai'],
                    'operator_progress'  => $operatorProgress,
                    'operator_idle'      => (int)$row['operator_idle'],
                    'persen'             => $pct,
                );
            }
            return $result;
        } catch (Exception $e) {
            return array();
        }
    }

    private function recentLogs()
    {
        try {
            $stmt = $this->dbFw->prepare("SELECT username, module, action, date FROM log_activity ORDER BY date DESC LIMIT 5");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return array();
        }
    }

    private function getDashboardPdfPath()
    {
        $base = dirname(__FILE__) . '/../../uploads/pdfs';
        if (!is_dir($base)) {
            @mkdir($base, 0775, true);
        }
        return $base . '/dashboard.pdf';
    }

    public function dashboard_pdf()
    {
        $path = $this->getDashboardPdfPath();
        $exists = file_exists($path);
        // Arahkan ke view_dashboard.php yang menampilkan PDF inline (bukan download)
        // tanpa CSRF, sehingga bisa dibuka langsung di tab baru.
        $url = $exists ? ('uploads/pdfs/view_dashboard.php?t=' . filemtime($path)) : '';
        $isAdmin = $this->isUserAdmin();
        echo json_encode(array(
            'success' => true,
            'exists' => $exists,
            'url' => $url,
            'is_admin' => $isAdmin
        ));
    }

    public function dashboard_uploadPdf()
    {
        if (!$this->isUserAdmin()) {
            echo json_encode(array('success' => false, 'msg' => 'Hanya admin yang dapat mengunggah PDF.'));
            return;
        }

        if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(array('success' => false, 'msg' => 'Tidak ada berkas yang diunggah.'));
            return;
        }

        $file = $_FILES['pdf_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            echo json_encode(array('success' => false, 'msg' => 'Berkas harus berformat PDF.'));
            return;
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            echo json_encode(array('success' => false, 'msg' => 'Ukuran berkas maksimal 10 MB.'));
            return;
        }

        $dest = $this->getDashboardPdfPath();
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            echo json_encode(array('success' => false, 'msg' => 'Gagal menyimpan berkas.'));
            return;
        }

        echo json_encode(array('success' => true, 'msg' => 'PDF berhasil diperbarui.', 'url' => 'uploads/pdfs/view_dashboard.php?t=' . time()));
    }
}