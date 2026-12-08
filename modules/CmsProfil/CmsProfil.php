<?php

class CmsProfil extends Database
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
        $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><a><blockquote>';
        return trim(strip_tags($text, $allowed));
    }

    private function sanitizePlainText($input)
    {
        if (!is_string($input)) return $input;
        $text = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $input);
        $text = preg_replace('/javascript:[^"\'\s>]*/i', '', $text);
        $text = preg_replace('/<\/(li|p|div|h[1-6])>\s*/i', "\n", $text);
        $text = preg_replace('/<(br|hr)\s*\/?>\s*/i', "\n", $text);
        $text = str_replace(['&lt;', '&gt;', '&quot;', '&#039;'], ['<', '>', '"', "'"], $text);
        $text = strip_tags($text);
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = explode("\n", $text);
        $lines = array_map('trim', $lines);
        return trim(implode("\n", $lines));
    }

    public function admin_get()
    {
        $keys = [
            'section_profil_title',
            'section_profil_subtitle',
            'definisi_stunting_badge',
            'definisi_stunting_title',
            'definisi_stunting_quote',
            'definisi_stunting_penjelasan',
            'hpk_badge_header',
            'hpk_section_title',
            'hpk_section_subtitle',
            'hpk_fase1_title',
            'hpk_fase1_tag',
            'hpk_fase1_desc',
            'hpk_fase1_points',
            'hpk_fase2_title',
            'hpk_fase2_tag',
            'hpk_fase2_desc',
            'hpk_fase2_points',
            'hpk_fase3_title',
            'hpk_fase3_tag',
            'hpk_fase3_desc',
            'hpk_fase3_points'
        ];

        $richKeys = ['definisi_stunting_quote', 'definisi_stunting_penjelasan'];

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
            $v = $r['nilai'] ?? '';
            if (in_array($k, $richKeys, true)) {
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
        $richKeys = ['definisi_stunting_quote', 'definisi_stunting_penjelasan'];

        $stmt = $this->pdo->prepare("INSERT INTO landing_konten (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");

        foreach ($params as $k => $v) {
            if (strpos($k, 'konten_') === 0) {
                $key = substr($k, 7);
                if (in_array($key, $richKeys, true)) {
                    $val = $this->sanitizeRichText($v);
                } else {
                    $val = $this->sanitizePlainText($v);
                }
                $stmt->execute([$key, $val]);
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Data profil stunting dan 1.000 HPK berhasil disimpan'));
    }
}
