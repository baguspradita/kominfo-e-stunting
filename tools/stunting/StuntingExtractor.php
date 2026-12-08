<?php
/**
 * StuntingExtractor.php (F1)
 * Mengambil HTML dashboard sumber dan mengekstrak blob JS global:
 * window.STUNTING_DATA, window.GEOJSON_KAP, window.GEOJSON_KAL
 * memakai pemetaan kurung kurawal seimbang (brace-balancing).
 */

class StuntingExtractor
{
    const BLOBS = array('STUNTING_DATA', 'GEOJSON_KAP', 'GEOJSON_KAL');

    public static function fetchUrl($url)
    {
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 30,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
                    . '(KHTML, like Gecko) Chrome/124.0 Safari/537.36',
                'ignore_errors' => true,
            ),
        ));
        $html = @file_get_contents($url, false, $context);
        if ($html === false) {
            throw new RuntimeException("Gagal mengunduh $url. Coba simpan HTML manual lalu pakai --file=path.html");
        }
        foreach ($http_response_header as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $m) && (int)$m[1] >= 400) {
                throw new RuntimeException("Respons HTTP $m[1] dari $url. Coba --file=path.html");
            }
        }
        return $html;
    }

    public static function readFile($path)
    {
        if (!is_file($path)) {
            throw new RuntimeException("File tidak ditemukan: $path");
        }
        $html = file_get_contents($path);
        if ($html === false) {
            throw new RuntimeException("Gagal membaca file: $path");
        }
        return $html;
    }

    /**
     * Ekstrak + decode seluruh blob yang dibutuhkan importer.
     * @return array<string, mixed> nama blob => data PHP ter-decode
     */
    public static function extractAll($html)
    {
        $result = array();
        foreach (self::BLOBS as $name) {
            $json = self::extractBlock($html, $name);
            $data = json_decode($json, true);
            if ($data === null && strcasecmp(trim($json), 'null') !== 0) {
                throw new RuntimeException("Blob window.$name gagal di-parse sebagai JSON: " . json_last_error_msg());
            }
            $result[$name] = $data;
        }
        return $result;
    }

    /**
     * Ambil teks JSON mentah dari assignment `window.<name> = {...};`
     */
    public static function extractBlock($html, $name)
    {
        $marker = 'window.' . $name . ' = ';
        $start = strpos($html, $marker);
        if ($start === false) {
            throw new RuntimeException("Blob window.$name tidak ditemukan di HTML sumber");
        }
        $pos = $start + strlen($marker);
        $length = strlen($html);
        // cari '{' pembuka pertama
        while ($pos < $length && $html[$pos] !== '{') {
            $pos++;
        }
        if ($pos >= $length) {
            throw new RuntimeException("Blob window.$name tidak punya objek pembuka");
        }
        $depth = 0;
        $inString = false;
        $escape = false;
        for ($i = $pos; $i < $length; $i++) {
            $char = $html[$i];
            if ($inString) {
                if ($escape) {
                    $escape = false;
                } elseif ($char === '\\') {
                    $escape = true;
                } elseif ($char === '"') {
                    $inString = false;
                }
                continue;
            }
            if ($char === '"') {
                $inString = true;
            } elseif ($char === '{') {
                $depth++;
            } elseif ($char === '}') {
                $depth--;
                if ($depth === 0) {
                    return substr($html, $pos, $i - $pos + 1);
                }
            }
        }
        throw new RuntimeException("Kurung kurawal blob window.$name tidak seimbang");
    }

    /**
     * Kunci normalisasi wilayah: UPPER, hanya alfanumerik.
     */
    public static function normalizeKey($name)
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)$name));
    }
}
