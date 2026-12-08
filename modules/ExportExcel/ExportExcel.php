<?php

class ExportExcel extends Database
{
    function __construct()
    {
        parent::__construct();
    }

    /**
     * Muat PhpSpreadsheet dari vendor (dipakai SIGAS).
     * Prioritas: vendor BaseFW bila ada, lalu vendor SIGAS (proyek sibling).
     */
    private function requireSpreadsheet()
    {
        $candidates = array(
            dirname(__FILE__) . '/../../../SIGAS/vendor/autoload.php',
            dirname(__FILE__) . '/../../vendor/autoload.php',
            dirname(__FILE__) . '/../../../vendor/autoload.php',
        );
        foreach ($candidates as $p) {
            $p = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $p);
            if (file_exists($p)) {
                require_once $p;
                return;
            }
        }
        die('{"success" : false, "msg" : "PhpSpreadsheet tidak ditemukan (vendor/autoload.php)"}');
    }

    public function admin_list()
    {
        // Dummy list satisfying framework routing validation
        echo json_encode(array('success' => true, 'result' => array()));
    }

    public function admin_getDinas()
    {
        $sql = "SELECT DISTINCT instansi FROM data_pilah WHERE instansi != '' AND instansi IS NOT NULL ORDER BY instansi ASC";
        $result = $this->dbDataSelectAndReturnAll($sql, array(), true);
        echo json_encode(array('success' => true, 'result' => is_array($result) ? $result : array()));
    }

    public function admin_getTahun()
    {
        $sql = "SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) DESC";
        $result = $this->dbDataSelectAndReturnAll($sql, array(), true);
        echo json_encode(array('success' => true, 'result' => is_array($result) ? $result : array()));
    }

    public function admin_excel()
    {
        $this->requireSpreadsheet();

        $params = array_merge($_GET, $_POST);
        $dinas = isset($params['dinas']) ? $params['dinas'] : '';
        $tahun = isset($params['tahun']) ? $params['tahun'] : '';

        if (!$dinas || !$tahun) {
            die('Error: Dinas dan Tahun tidak boleh kosong.');
        }

        // Semua matriks aktif untuk Dinas terpilih
        $sql = "SELECT id_data_pilah, kode_data_pilah, judul_data_pilah, instansi, header_baris
                FROM data_pilah
                WHERE instansi = :dinas AND aktif = 1
                ORDER BY kode_data_pilah ASC";
        $stmt = $this->dbDataConn->prepare($sql);
        $stmt->execute(array(':dinas' => $dinas));
        $matrices = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $objPHPExcel = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $objPHPExcel->removeSheetByIndex(0); // Hapus worksheet default pertama

        if (empty($matrices)) {
            // Fallback worksheet bila tidak ada data
            $sheet = $objPHPExcel->createSheet();
            $sheet->setTitle('Kosong');
            $sheet->setCellValue('A1', 'Tidak ada data matriks aktif ditemukan untuk Dinas: ' . $dinas);
            $sheet->getStyle('A1')->getFont()->setItalic(true);
        } else {
            foreach ($matrices as $m) {
                $kode = $m['kode_data_pilah'];

                // 1. Kolom
                $sqlK = "SELECT * FROM data_pilah_kolom WHERE kode_data_pilah = :kode ORDER BY kode_kolom";
                $stmtK = $this->dbDataConn->prepare($sqlK);
                $stmtK->execute(array(':kode' => $kode));
                $koloms = $stmtK->fetchAll(PDO::FETCH_ASSOC);

                // 2. Baris
                $sqlB = "SELECT * FROM data_pilah_baris WHERE kode_data_pilah = :kode ORDER BY IFNULL(kapanewon_id, 0) ASC, kode_baris ASC";
                $stmtB = $this->dbDataConn->prepare($sqlB);
                $stmtB->execute(array(':kode' => $kode));
                $barisList = $stmtB->fetchAll(PDO::FETCH_ASSOC);

                // 3. Sel
                $sqlC = "SELECT * FROM data_pilah_cell WHERE kode_data_pilah = :kode AND tahun = :tahun";
                $stmtC = $this->dbDataConn->prepare($sqlC);
                $stmtC->execute(array(':kode' => $kode, ':tahun' => $tahun));
                $cells = $stmtC->fetchAll(PDO::FETCH_ASSOC);

                $cellMap = array();
                foreach ($cells as $c) {
                    $cellMap[$c['kode_baris'] . '|' . $c['kode_kolom']] = $c['val'];
                }

                // 4. Worksheet baru
                $sheet = $objPHPExcel->createSheet();

                // Bersihkan judul sheet: maks 31 karakter, tanpa karakter khusus \ / ? * : [ ]
                $rawTitle = $m['judul_data_pilah'];
                $cleanTitle = preg_replace('/[\\\\\/\\?\\*\\:\\[\\]]/', '', $rawTitle);
                // Truncate ke maksimal 25 karakter agar muat + " (XX)" dalam limit 31
                $cleanTitle = substr($cleanTitle, 0, 25) . ' (' . $kode . ')';
                $sheet->setTitle($cleanTitle);

                // ---- BARIS JUDUL ----
                $totalCols = count($koloms) + 2; // No + Nama Baris + kolom data
                $lastColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

                $sheet->mergeCells('A1:' . $lastColLetter . '1');
                $sheet->setCellValue('A1', $m['judul_data_pilah'] . ' — Tahun ' . $tahun);
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:' . $lastColLetter . '2');
                $sheet->setCellValue('A2', 'Instansi: ' . $m['instansi']);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A2')->getFont()->setSize(10)->setItalic(true);

                // ---- BARIS HEADER ----
                $headerRow = 4;
                $sheet->setCellValue('A' . $headerRow, 'No');
                $sheet->setCellValue('B' . $headerRow, $m['header_baris'] ? $m['header_baris'] : 'Kecamatan');

                $colIdx = 3;
                foreach ($koloms as $k) {
                    $label = $k['header_kolom'] ? $k['header_kolom'] . ' ' . $k['nama_kolom'] : $k['nama_kolom'];
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                    $sheet->setCellValue($colLetter . $headerRow, $label);
                    $colIdx++;
                }

                // Style header
                $headerRange = 'A' . $headerRow . ':' . $lastColLetter . $headerRow;
                $headerStyle = array(
                    'font' => array('bold' => true, 'color' => array('rgb' => 'FFFFFF'), 'size' => 11),
                    'fill' => array(
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => array('rgb' => '1A5C5A') // Sleman Administrative Deep Teal
                    ),
                    'alignment' => array(
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    ),
                    'borders' => array(
                        'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                    )
                );
                $sheet->getStyle($headerRange)->applyFromArray($headerStyle);
                $sheet->getRowDimension($headerRow)->setRowHeight(28);

                // ---- BARIS DATA ----
                $dataRow = $headerRow + 1;
                $no = 1;
                foreach ($barisList as $b) {
                    $sheet->setCellValue('A' . $dataRow, $no);
                    $sheet->setCellValue('B' . $dataRow, $b['nama_baris']);
                    $sheet->getStyle('B' . $dataRow)->getFont()->setBold(true);

                    $colIdx = 3;
                    foreach ($koloms as $k) {
                        $key = $b['kode_baris'] . '|' . $k['kode_kolom'];
                        $val = isset($cellMap[$key]) ? (float)$cellMap[$key] : 0;
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx);
                        $sheet->setCellValue($colLetter . $dataRow, $val);
                        $colIdx++;
                    }
                    $no++;
                    $dataRow++;
                }

                // Style baris data
                $lastDataRow = $dataRow - 1;
                if ($lastDataRow >= ($headerRow + 1)) {
                    $dataRange = 'A' . ($headerRow + 1) . ':' . $lastColLetter . $lastDataRow;
                    $dataStyle = array(
                        'borders' => array(
                            'allBorders' => array('borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)
                        )
                    );
                    $sheet->getStyle($dataRange)->applyFromArray($dataStyle);

                    // Center nilai No
                    $sheet->getStyle('A' . ($headerRow + 1) . ':A' . $lastDataRow)
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                }

                // Auto size kolom
                for ($i = 1; $i <= $totalCols; $i++) {
                    $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
                }
            }
        }

        // ---- DOWNLOAD / STREAM KE BROWSER ----
        $filename = 'Laporan_Ekspor_Excel_' . preg_replace('/[^A-Za-z0-9_]/', '_', $dinas) . '_' . $tahun . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($objPHPExcel, 'Xlsx');
        $objWriter->save('php://output');

        $objPHPExcel->disconnectWorksheets();
        unset($objPHPExcel);
        exit;
    }
}
