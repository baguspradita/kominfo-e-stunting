<?php
/**
 * Helper untuk membaca konfigurasi dari tabel Settings
 * Dengan caching untuk performa
 */
class SettingsHelper {
    private static $cache = [];

    /**
     * Ambil nilai setting dari database
     * @param string $key Nama setting
     * @param string $default Nilai default jika tidak ditemukan
     * @return string
     */
    public static function get($key, $default = '') {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        try {
            require_once dirname(__FILE__).'/server/class.os.php';
            $os = new Os(true);
            if (!$os->conn) {
                return $default;
            }

            $sql = "SELECT nilai_setting FROM settings WHERE nama_setting = :key LIMIT 1";
            $stmt = $os->conn->prepare($sql);
            $stmt->execute([':key' => $key]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            $value = $row ? $row['nilai_setting'] : $default;
            self::$cache[$key] = $value;

            self::syncCmsModuleNames($os->conn);

            return $value;
        } catch (Exception $e) {
            return $default;
        }
    }

    /**
     * Pastikan nama modul CMS pada database selaras dengan urutan section landing page publik
     * dan menonaktifkan modul usang (cms-konten, cms-landing)
     */
    public static function syncCmsModuleNames($conn = null) {
        static $synced = false;
        if ($synced) return;
        $synced = true;

        try {
            if (!$conn) {
                require_once dirname(__FILE__).'/server/class.os.php';
                $os = new Os(true);
                $conn = $os->conn;
            }
            if (!$conn) return;

            $check = $conn->query("SELECT COUNT(*) FROM modules WHERE 
                (module_id = 'cms-hero' AND name != '01;Hero Banner') OR 
                (module_id = 'cms-profil' AND name != '02;Profil & 1.000 HPK') OR 
                (module_id = 'cms-regulasi' AND name != '03;Dasar Hukum & Regulasi') OR 
                (module_id = 'cms-inovasi' AND name != '04;Inovasi Daerah & Statistik') OR 
                (module_id = 'cms-berita' AND name != '05;Berita Stunting') OR 
                (module_id = 'cms-dokumen' AND name != '06;Dokumen & Laporan TPPS') OR 
                (module_id = 'cms-footer' AND name != '07;CTA, Kontak & Footer') OR 
                (module_id IN ('cms-konten', 'cms-landing') AND (onmenu = 1 OR active = 1)) OR 
                (module_id LIKE 'cms-%' AND name LIKE '%Section%')
            ")->fetchColumn();

            if ((int)$check > 0) {
                $updates = [
                    'cms-hero'     => '01;Hero Banner',
                    'cms-profil'   => '02;Profil & 1.000 HPK',
                    'cms-regulasi' => '03;Dasar Hukum & Regulasi',
                    'cms-inovasi'  => '04;Inovasi Daerah & Statistik',
                    'cms-berita'   => '05;Berita Stunting',
                    'cms-dokumen'  => '06;Dokumen & Laporan TPPS',
                    'cms-footer'   => '07;CTA, Kontak & Footer',
                ];
                $stmt = $conn->prepare("UPDATE modules SET name = ?, menu = '015;CMS Landing Page/', active = 1, onmenu = 1 WHERE module_id = ?");
                foreach ($updates as $modId => $name) {
                    $stmt->execute([$name, $modId]);
                }
                $conn->exec("UPDATE modules SET onmenu = 0, active = 0 WHERE module_id IN ('cms-konten', 'cms-landing')");
            }
        } catch (Exception $e) {
            // Abaikan jika terjadi kendala koneksi
        }
    }

    /**
     * Ambil setting integer dengan batas minimal.
     * @param string $key Nama setting
     * @param int $default Nilai default jika kosong/tidak valid
     * @param int $min Nilai minimal yang diterima
     * @return int
     */
    public static function getInt($key, $default = 0, $min = 0) {
        $value = self::get($key, (string)$default);
        if (!is_numeric($value)) {
            return (int)$default;
        }

        $value = (int)$value;
        return $value < $min ? (int)$default : $value;
    }

    public static function getSessionIdleTimeoutMinutes() {
        return self::getInt('session_idle_timeout_minutes', 90, 1);
    }

    public static function getSessionIdleTimeoutSqlInterval() {
        $minutes = self::getSessionIdleTimeoutMinutes();
        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;
        return sprintf('%d:%02d', $hours, $remainingMinutes);
    }

    public static function isPublicFrontEnabled() {
        return self::get('public_front_enabled', '1') === '1';
    }

    public static function isPublicStuntingEnabled() {
        return self::get('public_stunting_enabled', '1') === '1';
    }

    public static function isDeveloperModeEnabled() {
        return self::get('developer_mode_enabled', '1') === '1';
    }

    /**
     * Ambil seluruh konfigurasi captcha sekaligus
     * @return array
     */
    public static function getCaptchaConfig() {
        return [
            'provider' => self::get('captcha_provider', 'math'),
            'enabled' => self::get('captcha_enabled', '1') === '1',
            'site_key' => self::get('captcha_site_key', ''),
            'secret_key' => self::get('captcha_secret_key', '')
        ];
    }

    /**
     * Ambil seluruh konfigurasi upload file sekaligus
     * @return array
     */
    public static function getFileUploadConfig() {
        $maxSize = self::get('max_upload_size', '');
        if ($maxSize === '') {
            $maxSize = self::get('max_file_size', '2048');
        } elseif ((int)$maxSize > 10000) {
            $maxSize = ceil((int)$maxSize / 1024);
        }

        return [
            'allowed_file_types'  => self::get('allowed_file_types', 'pdf,doc,docx'),
            'allowed_photo_types' => self::get('allowed_photo_types', 'jpg,jpeg,png'),
            'max_file_size'       => (int) $maxSize
        ];
    }

    /**
     * Validasi file upload berdasarkan config Settings
     * @param array  $file  Data dari $_FILES['...']
     * @param string $type  'foto' atau 'file'
     * @return array ['success' => bool, 'msg' => string]
     */
    public static function validateFileUpload($file, $type = 'file') {
        $ekstensi   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileSizeKB = $file['size'] / 1024;
        $config     = self::getFileUploadConfig();

        $allowedTypes = $type === 'foto'
            ? $config['allowed_photo_types']
            : $config['allowed_file_types'];

        $allowedArr = array_map('trim', explode(',', str_replace('.', '', $allowedTypes)));

        if (!in_array($ekstensi, $allowedArr)) {
            return [
                'success' => false,
                'msg'     => 'Tipe file tidak diizinkan. Hanya: ' . $allowedTypes
            ];
        }

        if (!self::isAllowedMime($file, $ekstensi, $type)) {
            return [
                'success' => false,
                'msg'     => 'MIME file tidak sesuai dengan tipe yang diizinkan'
            ];
        }

        if ($fileSizeKB > $config['max_file_size']) {
            return [
                'success' => false,
                'msg'     => 'Ukuran file melebihi batas ' . $config['max_file_size'] . ' KB'
            ];
        }

        return ['success' => true, 'msg' => 'File valid'];
    }

    private static function isAllowedMime($file, $extension, $type = 'file') {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }

        if (!function_exists('finfo_open')) {
            return true;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if (!$finfo) {
            return true;
        }

        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = [
            'pdf'  => ['application/pdf'],
            'doc'  => ['application/msword', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
            'xls'  => ['application/vnd.ms-excel', 'application/octet-stream'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
            'png'  => ['image/png'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'gif'  => ['image/gif'],
            'txt'  => ['text/plain'],
            'csv'  => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'],
        ];

        if (!isset($allowed[$extension])) {
            return false;
        }

        if ($type === 'foto' && strpos((string)$mime, 'image/') !== 0) {
            return false;
        }

        return in_array($mime, $allowed[$extension], true);
    }

    /**
     * Validasi reCAPTCHA di server
     * @param string $response Token dari g-recaptcha-response
     * @return array ['success' => bool, 'msg' => string]
     */
    public static function validateRecaptcha($response) {
        if (empty($response)) {
            return ['success' => false, 'msg' => 'Harap selesaikan verifikasi reCAPTCHA'];
        }

        $config = self::getCaptchaConfig();
        $secret = $config['secret_key'];

        if (empty($secret)) {
            return ['success' => false, 'msg' => 'Secret key reCAPTCHA belum diatur'];
        }

        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => $secret,
            'response' => $response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data)
            ]
        ];

        $context = stream_context_create($options);
        $verify = @file_get_contents($verifyUrl, false, $context);

        if ($verify === false) {
            return ['success' => false, 'msg' => 'Tidak dapat terhubung ke server reCAPTCHA'];
        }

        $result = json_decode($verify);

        if (!$result->success) {
            $errors = isset($result->{'error-codes'}) ? $result->{'error-codes'} : [];
            return ['success' => false, 'msg' => 'Verifikasi reCAPTCHA gagal: ' . implode(', ', $errors)];
        }

        return ['success' => true, 'msg' => 'reCAPTCHA valid'];
    }
}
