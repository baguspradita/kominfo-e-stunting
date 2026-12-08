<?php

class CmsInovasi extends Database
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
        $text = preg_replace('/<\/(li|p|div|h[1-6])>\s*/i', ' ', $text);
        $text = preg_replace('/<(br|hr)\s*\/?>\s*/i', ' ', $text);
        $text = str_replace(['&lt;', '&gt;', '&quot;', '&#039;'], ['<', '>', '"', "'"], $text);
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);
        return trim($text);
    }

    public function admin_get()
    {
        $keys = [
            'section_inovasi_title',
            'section_inovasi_subtitle',
            'inovasi_flagship_badge',
            'inovasi_flagship_title',
            'inovasi_flagship_subtitle',
            'inovasi_pecah_ranting_desc',
            'inovasi_pilar1_text',
            'inovasi_pilar2_text',
            'inovasi_pilar3_text',
            'inovasi_pilar4_text',
            'stat_tpk_jumlah',
            'stat_tpk_label',
            'stat_kalurahan',
            'stat_kalurahan_label',
            'stat_kapanewon',
            'stat_kapanewon_label',
            'stat_target_nasional_angka',
            'stat_target_nasional_label',
            'stat_target_nasional_sub',
            'stat_target_prevalensi',
            'stat_target_label',
            'stat_target_sleman_sub',
            'inovasi_kolaboratif_subtitle',
            'inovasi_genting_name',
            'inovasi_genting_sub',
            'inovasi_genting_desc',
            'inovasi_genting_tags',
            'inovasi_aks_name',
            'inovasi_aks_sub',
            'inovasi_aks_desc',
            'inovasi_aks_tags',
            'inovasi_dashat_name',
            'inovasi_dashat_sub',
            'inovasi_dashat_desc',
            'inovasi_pos_gizi_desc',
            'inovasi_dashat_tags',
            'inovasi_gambang_name',
            'inovasi_gambang_sub',
            'inovasi_gambang_desc',
            'inovasi_gambang_tags',
            'inovasi_getartala_name',
            'inovasi_getartala_sub',
            'inovasi_getartala_desc',
            'inovasi_getartala_tags',
            'inovasi_pandu_name',
            'inovasi_pandu_sub',
            'inovasi_pandu_desc',
            'inovasi_pandu_teman_desc',
            'inovasi_pandu_tags'
        ];

        $inClause = implode(',', array_fill(0, count($keys), '?'));
        $stmt = $this->pdo->prepare("SELECT kunci, nilai, label, kategori, keterangan FROM landing_konten WHERE kunci IN ($inClause)");
        $stmt->execute($keys);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $defaults = [
            'stat_target_nasional_angka' => '0,00%',
            'stat_target_prevalensi' => '0,00%'
        ];

        $data = [];
        foreach ($keys as $k) {
            $data[$k] = $defaults[$k] ?? '';
        }
        foreach ($rows as $r) {
            $k = $r['kunci'];
            $v = $r['nilai'] ?? '';
            if ($k === 'inovasi_pecah_ranting_desc') {
                $data[$k] = $this->sanitizeRichText($v);
            } else {
                $cleaned = $this->sanitizePlainText($v);
                $data[$k] = ($cleaned === '' && isset($defaults[$k])) ? $defaults[$k] : $cleaned;
            }
        }

        // Sinkronisasi alias kunci legacy
        if (empty($data['inovasi_dashat_desc']) && !empty($data['inovasi_pos_gizi_desc'])) {
            $data['inovasi_dashat_desc'] = $data['inovasi_pos_gizi_desc'];
        } elseif (!empty($data['inovasi_dashat_desc']) && empty($data['inovasi_pos_gizi_desc'])) {
            $data['inovasi_pos_gizi_desc'] = $data['inovasi_dashat_desc'];
        }

        if (empty($data['inovasi_pandu_desc']) && !empty($data['inovasi_pandu_teman_desc'])) {
            $data['inovasi_pandu_desc'] = $data['inovasi_pandu_teman_desc'];
        } elseif (!empty($data['inovasi_pandu_desc']) && empty($data['inovasi_pandu_teman_desc'])) {
            $data['inovasi_pandu_teman_desc'] = $data['inovasi_pandu_desc'];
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
                if ($key === 'inovasi_pecah_ranting_desc') {
                    $val = $this->sanitizeRichText($v);
                } else {
                    $val = $this->sanitizePlainText($v);
                }

                $stmt->execute([$key, $val]);

                // Dual-save untuk alias legacy
                if ($key === 'inovasi_dashat_desc') {
                    $stmt->execute(['inovasi_pos_gizi_desc', $val]);
                } elseif ($key === 'inovasi_pos_gizi_desc') {
                    $stmt->execute(['inovasi_dashat_desc', $val]);
                } elseif ($key === 'inovasi_pandu_desc') {
                    $stmt->execute(['inovasi_pandu_teman_desc', $val]);
                } elseif ($key === 'inovasi_pandu_teman_desc') {
                    $stmt->execute(['inovasi_pandu_desc', $val]);
                }
            }
        }

        echo json_encode(array('success' => true, 'msg' => 'Data inovasi daerah dan indikator statistik berhasil disimpan'));
    }
}
