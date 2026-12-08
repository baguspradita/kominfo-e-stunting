<?php
/**
 * CMS Helper untuk Portal Public & Landing Page Kabupaten Sleman
 * Menyediakan fungsi cms() dan cmsRaw() untuk pembacaan konten dinamis
 */

if (!defined('CMS_LOADED')) {
    define('CMS_LOADED', true);

    global $_cms_konten, $_cms_pdo;

    if (!isset($_cms_konten) || !is_array($_cms_konten)) {
        $_cms_konten = [];
        try {
            require_once dirname(__DIR__) . '/lib/server/config.php';
            if (defined('DB_DATA_NAME')) {
                $_cms_pdo = new PDO(
                    'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
                    DB_DATA_USER,
                    DB_DATA_PASSWORD,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT]
                );
                $stmt = $_cms_pdo->query('SELECT kunci, nilai FROM landing_konten WHERE 1');
                if ($stmt) {
                    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                        $_cms_konten[$row['kunci']] = $row['nilai'];
                    }
                }
            }
        } catch (Exception $e) {
            $_cms_konten = [];
        }
    }

    if (!function_exists('cms')) {
        function cms($key, $fallback = '') {
            global $_cms_konten;
            return (isset($_cms_konten[$key]) && $_cms_konten[$key] !== '') ? htmlspecialchars($_cms_konten[$key], ENT_QUOTES) : $fallback;
        }
    }

    if (!function_exists('cmsRaw')) {
        function cmsRaw($key, $fallback = '') {
            global $_cms_konten;
            return (isset($_cms_konten[$key]) && $_cms_konten[$key] !== '') ? $_cms_konten[$key] : $fallback;
        }
    }

    if (!function_exists('cmsList')) {
        /**
         * Helper cerdas perender daftar poin/bullet list dari CMS
         * Mengubah teks baris baru menjadi tag <li>...</li> otomatis,
         * membersihkan bullet prefix manual, mendukung sintaks Markdown tebal (**teks**),
         * auto-bold judul sebelum titik dua (Label: Uraian),
         * dan mempertahankan backward compatibility data bertag <li>
         *
         * @param string $key Kunci landing_konten
         * @param string $fallback Teks atau HTML cadangan
         * @return string Deretan elemen <li>...</li>
         */
        function cmsList($key, $fallback = '') {
            $val = cmsRaw($key, $fallback);
            if ($val === '' || $val === null) {
                return '';
            }

            // Jika mengandung tag <li> (data lama), kembalikan langsung demi backward compatibility
            if (stripos($val, '<li') !== false) {
                return $val;
            }

            // Pisahkan teks berdasarkan baris baru
            $lines = preg_split('/\r\n|\r|\n/', $val);
            $items = [];

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                // Bersihkan prefix bullet manual jika ada (-, *, •, ·, atau 1. / 1))
                $cleanLine = preg_replace('/^([-*•·–—]\s*|\d+[\.\)]\s*|[a-zA-Z][\.\)]\s+)/u', '', $line);
                $cleanLine = trim($cleanLine);
                if ($cleanLine === '') {
                    continue;
                }

                // Dukung sintaks Markdown tebal: ubah **teks** menjadi <strong>teks</strong>
                $cleanLine = preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', $cleanLine);

                // Dukung auto-bold judul sebelum titik dua jika belum ada <strong>
                if (stripos($cleanLine, '<strong') === false) {
                    $cleanLine = preg_replace('/^([^:\n<]{2,60}):\s+(.+)$/u', '<strong>$1:</strong> $2', $cleanLine);
                }

                // Dukung formatting sederhana seperti <strong> jika ada, escape aman dengan htmlspecialchars jika plain text
                if (strip_tags($cleanLine) === $cleanLine) {
                    $content = htmlspecialchars($cleanLine, ENT_QUOTES, 'UTF-8');
                } else {
                    $content = strip_tags($cleanLine, '<strong><b><em><i><a><span><small><code><u>');
                }

                $items[] = '<li>' . $content . '</li>';
            }

            return implode('', $items);
        }
    }

    if (!function_exists('cmsFormat')) {
        /**
         * Helper pemformat konten teks tunggal dengan dukungan Markdown bold (**teks**)
         * Mengizinkan tag formatting aman dan membersihkan kode berbahaya
         *
         * @param string $key Kunci landing_konten
         * @param string $fallback Teks cadangan
         * @return string Konten terformat
         */
        function cmsFormat($key, $fallback = '') {
            $val = cmsRaw($key, $fallback);
            if ($val === '' || $val === null) {
                return '';
            }

            // Ubah sintaks Markdown **teks** menjadi <strong>teks</strong>
            $val = preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', $val);

            // Escape jika plain text, atau izinkan tag formatting aman jika ada tag
            if (strip_tags($val) === $val) {
                return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
            }

            return strip_tags($val, '<strong><b><em><i><a><span><small><code><u><br>');
        }
    }

    if (!function_exists('cmsPills')) {
        /**
         * Helper perender daftar dampak/pills klinis dari CMS
         * Mengubah teks baris baru menjadi kartu badge .impact-pill dengan icon FontAwesome,
         * serta mendukung backward compatibility markup .impact-pill lama
         *
         * @param string $key Kunci landing_konten
         * @param string $defaultIcon Nama class icon (contoh: 'fas fa-circle-exclamation')
         * @param string $colorClass Nama class warna icon (contoh: 'text-warning')
         * @param string $fallback Nilai cadangan
         * @return string Deretan elemen <div class="impact-pill">...</div>
         */
        function cmsPills($key, $defaultIcon = 'fas fa-circle-exclamation', $colorClass = 'text-warning', $fallback = '') {
            $val = cmsRaw($key, $fallback);
            if ($val === '' || $val === null) {
                return '';
            }

            // Jika mengandung tag impact-pill (data lama), kembalikan langsung demi backward compatibility
            if (stripos($val, 'impact-pill') !== false) {
                return $val;
            }

            // Pisahkan teks berdasarkan baris baru
            $lines = preg_split('/\r\n|\r|\n/', $val);
            $items = [];

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                // Bersihkan prefix bullet manual jika ada (-, *, •, ·, atau 1. / 1))
                $cleanLine = preg_replace('/^([-*•·–—]\s*|\d+[\.\)]\s*|[a-zA-Z][\.\)]\s+)/u', '', $line);
                $cleanLine = trim($cleanLine);
                if ($cleanLine === '') {
                    continue;
                }

                // Dukung sintaks Markdown tebal: ubah **teks** menjadi <strong>teks</strong>
                $cleanLine = preg_replace('/\*\*(.+?)\*\*/us', '<strong>$1</strong>', $cleanLine);

                // Dukung auto-bold judul sebelum titik dua jika belum ada <strong>
                if (stripos($cleanLine, '<strong') === false) {
                    $cleanLine = preg_replace('/^([^:\n<]{2,60}):\s+(.+)$/u', '<strong>$1:</strong> $2', $cleanLine);
                }

                if (strip_tags($cleanLine) === $cleanLine) {
                    $content = htmlspecialchars($cleanLine, ENT_QUOTES, 'UTF-8');
                } else {
                    $content = strip_tags($cleanLine, '<strong><b><em><i><a><span><small><code><u>');
                }

                $iconClass = htmlspecialchars($defaultIcon, ENT_QUOTES, 'UTF-8');
                $clrClass  = htmlspecialchars($colorClass, ENT_QUOTES, 'UTF-8');
                $items[] = '<div class="impact-pill"><i class="' . $iconClass . ' ' . $clrClass . ' me-2"></i> ' . $content . '</div>';
            }

            return implode('', $items);
        }
    }
}
