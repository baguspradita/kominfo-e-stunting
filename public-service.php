<?php
require_once dirname(__FILE__) . '/lib/server/class.os.php';
require_once dirname(__FILE__) . '/lib/server/class.database.php';
require_once dirname(__FILE__) . '/modules/PublicTamu/PublicTamu.php';

$publicTamu = new PublicTamu();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'cekNomorHp') {
    $publicTamu->PUBLIC_cekNomorHp();
    exit;
}

if ($action === 'saveKunjungan') {
    $publicTamu->PUBLIC_saveKunjungan();
    exit;
}

// ---------------------------------------------------------------------
// Data Gender — endpoint publik (halaman public/data-gender.php)
// Port dari SIGAS public-service.php (listInstansi/listTahun/loadJenisData/show_data)
// ---------------------------------------------------------------------
$os = new Os(true);
$db = $os->conn;

function getMenu() {
    global $db;
    if (!$db) return array();
    $sqlDataPilah = 'SELECT * FROM data_pilah WHERE aktif = 1';
    $stmt = $db->prepare($sqlDataPilah);
    $stmt->execute();
    $menu = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (!isset($menu[$row['instansi']])) {
            $menu[$row['instansi']] = array();
        }
        $menu[$row['instansi']][] = $row;
    }
    return $menu;
}

if ($action === '') {
    $menu = getMenu();
}

if ($action === 'listInstansi') {
    $stmt = $db->query("SELECT DISTINCT instansi FROM data_pilah
                        WHERE aktif = 1 AND instansi IS NOT NULL AND instansi != ''
                        ORDER BY instansi ASC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action === 'listTahun') {
    $stmt = $db->query("SELECT tahun FROM ref_tahun WHERE aktif = 1 ORDER BY CAST(tahun AS UNSIGNED) ASC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action === 'loadJenisData') {
    $instansi = isset($_POST['instansi']) ? (string)$_POST['instansi'] : '';
    $stmt = $db->prepare("SELECT kode_data_pilah, judul_data_pilah FROM data_pilah
                          WHERE instansi = :instansi ORDER BY kode_data_pilah ASC");
    $stmt->execute(array(':instansi' => $instansi));
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if (isset($_POST['show_data']) && (int)$_POST['show_data'] === 1) {
    $kodeDatapilah = isset($_POST['kode_data_pilah']) ? (string)$_POST['kode_data_pilah'] : '';
    $tahun = isset($_POST['tahun']) ? (string)$_POST['tahun'] : '';

    if ($kodeDatapilah === '' || $tahun === '') {
        echo json_encode(array('success' => false, 'msg' => 'Parameter kode_data_pilah/tahun tidak lengkap'));
        exit;
    }

    $thn = array($tahun, $tahun);

    // Kolom + colspan/rowspan per header group (port SIGAS)
    $sqlKolom = "SELECT a.*,
                    (SELECT COUNT(*) FROM data_pilah_kolom
                      WHERE kode_data_pilah = a.kode_data_pilah AND header_kolom = a.header_kolom) AS colspan,
                    (SELECT COUNT(*) FROM data_pilah_kolom
                      WHERE kode_data_pilah = a.kode_data_pilah) AS colspanTahun
                 FROM data_pilah_kolom a
                 WHERE a.kode_data_pilah = :kode
                 ORDER BY a.kode_kolom";
    $stmt = $db->prepare($sqlKolom);
    $stmt->execute(array(':kode' => $kodeDatapilah));
    $koloms = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $kolomsingle = array();
    foreach ($koloms as $kolom) {
        $kolomsingle[] = trim($kolom['header_kolom'] . ' ' . $kolom['nama_kolom']);
    }

    // Header baris dinamis (perbaikan dari SIGAS yang hardcode "Kecamatan")
    $stmtH = $db->prepare("SELECT judul_data_pilah, instansi, header_baris FROM data_pilah WHERE kode_data_pilah = :kode LIMIT 1");
    $stmtH->execute(array(':kode' => $kodeDatapilah));
    $dataPilahInfo = $stmtH->fetch(PDO::FETCH_ASSOC);
    $headerBaris = ($dataPilahInfo && !empty($dataPilahInfo['header_baris'])) ? $dataPilahInfo['header_baris'] : 'Kecamatan';

    $th1 = '';
    $th2 = '';
    $curHeader = '';
    $namaKolomArr = array();

    $hasSubheaders = false;
    foreach ($koloms as $k) {
        if (!empty($k['header_kolom']) && $k['header_kolom'] !== '0') {
            $hasSubheaders = true;
            break;
        }
    }

    $totalRows = $hasSubheaders ? 3 : 2;

    foreach ($thn as $th) {
        $colspanTahun = (count($koloms) > 0) ? (int)$koloms[0]['colspanTahun'] : 1;
        $th0 = "<th class='th-format' colspan='" . $colspanTahun . "'>" . htmlspecialchars($th) . "</th>";
        foreach ($koloms as $val) {
            $namaKolomArr[str_replace('.', '_', $val['kode_kolom'])] = $val['nama_kolom'];

            $hasSub = !empty($val['header_kolom']) && $val['header_kolom'] !== '0';
            $namaKolomUpper = strtoupper($val['nama_kolom']);

            if (!$hasSubheaders) {
                $th1 .= "<th class='th-format'>" . htmlspecialchars($val['nama_kolom']) . "</th>";
            } else {
                if ($hasSub) {
                    if ($curHeader != $val['header_kolom']) {
                        $th1 .= "<th class='th-format' colspan='" . (int)$val['colspan'] . "'>" . htmlspecialchars($val['header_kolom']) . "</th>";
                        $curHeader = $val['header_kolom'];
                    }
                } elseif ($namaKolomUpper !== 'L' && $namaKolomUpper !== 'P' && $namaKolomUpper !== 'L+P') {
                    $thSpan = $totalRows - 1;
                    if ($thSpan > 0) {
                        $th1 .= "<th class='th-format' rowspan='" . $thSpan . "'>" . htmlspecialchars($val['nama_kolom']) . "</th>";
                    } else {
                        $th1 .= "<th class='th-format'>" . htmlspecialchars($val['nama_kolom']) . "</th>";
                    }
                    $curHeader = $val['header_kolom'];
                }
                if ($hasSub || $namaKolomUpper === 'L' || $namaKolomUpper === 'P' || $namaKolomUpper === 'L+P') {
                    $th2 .= "<th class='th-format'>" . htmlspecialchars($val['nama_kolom']) . "</th>";
                }
            }
        }
        if ($thn[0] == $thn[1]) {
            break;
        }
    }

    $tr1 = ($th1 !== '') ? "<tr class='bg-color-greenLight'>" . $th1 . "</tr>" : '';
    $tr2 = ($th2 !== '') ? "<tr class='bg-color-greenLight'>" . $th2 . "</tr>" : '';

    $rowspan = $totalRows;
    $head = "<tr class='bg-color-greenLight'>
                    <th valign='middle' class='th-format' rowspan='" . $rowspan . "' style='width:50px;vertical-align:middle'>No</th>
                    <th valign='middle' class='th-format' rowspan='" . $rowspan . "' style='width:150px;vertical-align:middle'>" . htmlspecialchars($headerBaris) . "</th>
                    " . $th0 . "
                </tr>
                " . $tr1 . "
                " . $tr2;

    // Baris + sel (pivot manual menggantikan genQueryDataPilah)
    $stmtB = $db->prepare("SELECT * FROM data_pilah_baris WHERE kode_data_pilah = :kode ORDER BY IFNULL(kapanewon_id, 0) ASC, kode_baris ASC");
    $stmtB->execute(array(':kode' => $kodeDatapilah));
    $barisList = $stmtB->fetchAll(PDO::FETCH_ASSOC);

    $stmtC = $db->prepare("SELECT * FROM data_pilah_cell WHERE kode_data_pilah = :kode AND tahun = :tahun");
    $stmtC->execute(array(':kode' => $kodeDatapilah, ':tahun' => $tahun));
    $cells = $stmtC->fetchAll(PDO::FETCH_ASSOC);

    $cellMap = array();
    foreach ($cells as $c) {
        $cellMap[$c['kode_baris'] . '|' . $c['kode_kolom']] = $c['val'];
    }

    $data = array();
    foreach ($barisList as $b) {
        $row = array();
        $row['nama_baris'] = $b['nama_baris'];
        $row['kode_baris'] = $b['kode_baris'];
        $row['kode_data_pilah'] = $kodeDatapilah;

        foreach ($koloms as $k) {
            $key = $b['kode_baris'] . '|' . $k['kode_kolom'];
            $row[$k['kode_kolom']] = isset($cellMap[$key]) ? $cellMap[$key] : 0;
        }
        $data[] = $row;
    }

    echo json_encode(array(
        'success' => true,
        'head_table' => $head,
        'kolom' => $namaKolomArr,
        'kolomsingle' => $kolomsingle,
        'result' => $data,
    ));
    exit;
}

if ($action !== '') {
    echo json_encode(array('success' => false, 'msg' => 'Aksi publik tidak dikenal'));
    exit;
}