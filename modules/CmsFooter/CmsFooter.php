<?php

class CmsFooter extends Database
{
    protected $pdo;

    function __construct($apiCall = false)
    {
        parent::__construct($apiCall);
        $this->pdo = $this->dbDataConn;
    }

    private function sanitizeRichText($input)
    {
        if (!is_string($input)) return $input;
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $input);
        $text = preg_replace('/javascript:[^"\'\s>]*/i', '', $text);
        $text = str_replace(['&lt;', '&gt;'], ['<', '>'], $text);
        return trim($text);
    }

    private function sanitizePlainText($input)
    {
        if (!is_string($input)) return $input;
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $input);
        $text = preg_replace('/javascript:[^"\'\s>]*/i', '', $text);
        $text = preg_replace('/<\/(li|p|div)>\s*/si', "\n", $text);
        $text = preg_replace('/<br\s*\/?>\s*/si', "\n", $text);
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        return trim($text);
    }

    public function admin_get()
    {
        $keys = [
            'cta_tampil',
            'cta_badge',
            'cta_judul',
            'cta_deskripsi',
            'cta_btn_text',
            'cta_btn_url',
            'footer_instansi',
            'footer_tagline',
            'footer_alamat',
            'footer_telepon',
            'footer_fax',
            'footer_email',
            'footer_website',
            'footer_social_tw',
            'footer_social_fb',
            'footer_social_ig',
            'footer_social_yt',
            'footer_opd_links',
            'footer_disclaimer',
            'footer_copyright'
        ];

        $inClause = implode(',', array_fill(0, count($keys), '?'));
        $stmt = $this->pdo->prepare("SELECT kunci, nilai, label, kategori, keterangan FROM landing_konten WHERE kunci IN ($inClause)");
        $stmt->execute($keys);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $data = [];
        foreach ($keys as $k) {
            $data[$k] = '';
        }
        foreach ($rows as $r) {
            $k = $r['kunci'];
            $v = $r['nilai'];
            if ($k === 'footer_disclaimer') {
                $data[$k] = $this->sanitizeRichText($v);
            } else {
                $data[$k] = $this->sanitizePlainText($v);
            }
        }

        echo json_encode(array('success' => true, 'data' => $data, 'raw' => $rows));
    }

    public function admin_save()
    {
        $params = isset($_POST) && count($_POST) ? $_POST : $_GET;

        $stmt = $this->pdo->prepare("INSERT INTO landing_konten (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");

        foreach ($params as $k => $v) {
            if (strpos($k, 'konten_') === 0) {
                $key = substr($k, 7);
                if ($key === 'footer_disclaimer') {
                    $val = $this->sanitizeRichText($v);
                } else {
                    $val = $this->sanitizePlainText($v);
                }
                $stmt->execute([$key, $val]);
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Data banner CTA, kontak, dan footer berhasil disimpan'));
    }
}
