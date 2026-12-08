<?php
/**
 * stunting-data.php
 * Endpoint JSON read-only untuk halaman Dashboard Stunting PUBLIK (tanpa login).
 * Payload IDENTIK dengan aksi admin `dashboard_stunting` (window.STUNTING_DATA,
 * GEOJSON_KAP, GEOJSON_KAL), dibangun oleh lib/StuntingViewData.php mode apiCall.
 *
 * Gerbang: settings public_front_enabled + public_stunting_enabled (lihat Setting).
 * Read-only; TIDAK menyentuh tabel apa pun (query ETag hanya SELECT).
 *
 * Cache policy: `Cache-Control: public, no-cache` + ETag fingerprint agregat
 * dari data_pilah_cell ST9% dan stunting_geojson. Setiap perubahan sel matriks
 * akan mengubah ETag, sehingga dashboard publik selalu menampilkan data
 * terbaru setelah user menyimpan lewat menu Input Matriks Stunting.
 */
require_once dirname(__FILE__) . '/lib/server/class.os.php';
require_once dirname(__FILE__) . '/lib/SettingsHelper.php';
require_once dirname(__FILE__) . '/lib/StuntingViewData.php';

header('Content-Type: application/json; charset=utf-8');

function stunting_public_denied($msg, $code = 403)
{
    http_response_code($code);
    echo json_encode(array('success' => false, 'msg' => $msg));
    exit();
}

if (!SettingsHelper::isPublicFrontEnabled() || !SettingsHelper::isPublicStuntingEnabled()) {
    stunting_public_denied('Halaman publik Dashboard Stunting tidak diaktifkan.');
}

// Rotasi kunci API gateway (jika aktif) tidak wajib; respons tetap sama.
$st = @ini_set('memory_limit', '256M');

try {
    $view = new StuntingViewData(true); // mode apiCall: tanpa sesi login
    $payload = $view->build();
} catch (Exception $e) {
    stunting_public_denied($e->getMessage(), 500);
}

// Cache: ETag fingerprint harus SENSITIF terhadap perubahan data sel matriks
// (ST91/ST92x/ST93x/ST94/ST95 di data_pilah_cell) dan reupload geojson.
// ETag lama (hash dari jumlah fitur geojson + jumlah tahun prevalensi kabupaten)
// TIDAK berubah saat user mengedit matriks -> browser selamanya dapat 304
// dan tidak melihat data baru. Perbaikan: fingerprint CRC32 agregat.
$etagSrc = array('cell' => array('c'=>0,'mx'=>0,'h'=>0), 'gj' => 0, 'dp' => 0);
try {
    $osEtag = new Os(true);
    $pdoEtag = $osEtag->conn;
    if ($pdoEtag) {
        $r1 = $pdoEtag->query(
            "SELECT COUNT(*) AS c,
                    COALESCE(MAX(id_data_pilah_cell), 0) AS mx,
                    COALESCE(SUM(CRC32(CONCAT_WS('#', kode_data_pilah, kode_baris, kode_kolom, tahun, semester, val))), 0) AS h
               FROM data_pilah_cell
              WHERE kode_data_pilah LIKE 'ST9%'
                AND val IS NOT NULL"
        );
        if ($r1) { $etagSrc['cell'] = $r1->fetch(PDO::FETCH_ASSOC) ?: $etagSrc['cell']; }
        $r2 = $pdoEtag->query(
            "SELECT COALESCE(SUM(CRC32(CONCAT(jenis, ':', IFNULL(versi_tahun, '')))), 0)
               FROM stunting_geojson"
        );
        if ($r2) { $etagSrc['gj'] = (int)$r2->fetchColumn(); }
        $r3 = $pdoEtag->query(
            "SELECT COALESCE(SUM(CRC32(CONCAT_WS('#', kode_data_pilah, IFNULL(sumber_data, ''), IFNULL(instansi, ''), aktif))), 0)
               FROM data_pilah
              WHERE kode_data_pilah LIKE 'ST%'"
        );
        if ($r3) { $etagSrc['dp'] = (int)$r3->fetchColumn(); }
        $r4 = $pdoEtag->query(
            "SELECT COALESCE(SUM(CRC32(CONCAT_WS('#', id_tahun, tahun, semester, aktif))), 0)
               FROM ref_tahun"
        );
        if ($r4) { $etagSrc['rt'] = (int)$r4->fetchColumn(); }
    }
} catch (Exception $e) {
    // biarkan fingerprint default; respons tetap valid (fallback ke hash payload)
}
$etagHash = md5(implode('|', array(
    isset($etagSrc['cell']['c']) ? $etagSrc['cell']['c'] : 0,
    isset($etagSrc['cell']['mx']) ? $etagSrc['cell']['mx'] : 0,
    isset($etagSrc['cell']['h']) ? $etagSrc['cell']['h'] : 0,
    $etagSrc['gj'],
    isset($etagSrc['dp']) ? $etagSrc['dp'] : 0,
    isset($etagSrc['rt']) ? $etagSrc['rt'] : 0,
    // Fallback bila query gagal: hash struktur payload saat ini (count features
    // + jumlah tahun kabupaten) agar tetap punya ETag non-konstan.
    isset($payload['GEOJSON_KAP']['features']) ? count($payload['GEOJSON_KAP']['features']) : 0,
    isset($payload['GEOJSON_KAL']['features']) ? count($payload['GEOJSON_KAL']['features']) : 0,
    isset($payload['STUNTING_DATA']['kabupaten']) ? count($payload['STUNTING_DATA']['kabupaten']['prevalensi_3_tahun']) : 0,
)));
header('ETag: W/"' . $etagHash . '"');
// no-cache: browser WAJIB revalidate tiap load; 304 tetap bisa cepat bila
// fingerprint tidak berubah. max-age=300 dulu menyebabkan data baru tertahan
// hingga 5 menit + ETag lama tidak sensitif data -> tidak pernah refresh.
header('Cache-Control: public, no-cache');
if (isset($_SERVER['HTTP_IF_NONE_MATCH'])) {
    $inm = trim($_SERVER['HTTP_IF_NONE_MATCH']);
    if (strpos($inm, 'W/') === 0) {
        $inm = substr($inm, 2);
    }
    $inm = trim($inm, " \t\"'");
    if ($inm !== '' && $inm === $etagHash) {
        http_response_code(304);
        exit();
    }
}

echo json_encode(array(
    'success' => true,
    'stunting' => $payload['STUNTING_DATA'],
    'geoKap' => $payload['GEOJSON_KAP'],
    'geoKal' => $payload['GEOJSON_KAL'],
), JSON_UNESCAPED_UNICODE);
