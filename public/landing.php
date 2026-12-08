<?php
/**
 * Landing Page Portal e-Stunting Kabupaten Sleman
 * Clean Main Loader Modular Architecture per-Section
 * Gaya Resmi Pemkab Sleman: Navy #133863, Aksen #f97316, Ornamen -- ✿ --
 */

// === CMS LANDING PAGE - Load konfigurasi & helper ===
require_once dirname(__DIR__) . '/lib/server/config.php';
require_once dirname(__DIR__) . '/lib/CmsHelper.php';

try {
    if (!isset($_cms_pdo) || !$_cms_pdo) {
        $_cms_pdo = new PDO(
            'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
            DB_DATA_USER,
            DB_DATA_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT]
        );
    }
    
    // Load konten key-value jika belum termuat
    if (!isset($_cms_konten) || empty($_cms_konten)) {
        $_cms_konten = [];
        $stmt = $_cms_pdo->query('SELECT kunci, nilai FROM landing_konten WHERE 1');
        if ($stmt) {
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $_cms_konten[$row['kunci']] = $row['nilai'];
            }
        }
    }
    
    // Load berita aktif (maksimal 9 artikel)
    $stmt = $_cms_pdo->query('SELECT * FROM landing_berita WHERE aktif = 1 ORDER BY tanggal DESC, id DESC LIMIT 9');
    $_cms_berita = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    
    // Load dokumen aktif
    $stmt = $_cms_pdo->query('SELECT * FROM landing_dokumen WHERE aktif = 1 ORDER BY urutan ASC, tahun DESC');
    $_cms_dokumen = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    
    // Load regulasi rujukan nasional
    $stmt = $_cms_pdo->query('SELECT * FROM landing_regulasi WHERE aktif = 1 AND is_national = 1 LIMIT 1');
    $_cms_reg_nasional = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;

    // Load regulasi daerah Sleman
    $stmt = $_cms_pdo->query('SELECT * FROM landing_regulasi WHERE aktif = 1 AND is_national = 0 ORDER BY urutan ASC, id ASC');
    $_cms_reg_daerah = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

    // Load dynamic hero banners
    $stmt = $_cms_pdo->query('SELECT * FROM landing_banners WHERE aktif = 1 ORDER BY urutan ASC, id ASC');
    $_cms_banners = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    
} catch (Exception $e) {
    if (!isset($_cms_konten)) $_cms_konten = []; 
    $_cms_berita = [];
    $_cms_dokumen = [];
    $_cms_reg_nasional = null;
    $_cms_reg_daerah = [];
    $_cms_banners = [];
}

// Fallback Helper Functions jika belum didefinisikan
if (!function_exists('cms')) {
    function cms($key, $fallback = '') {
        global $_cms_konten;
        return isset($_cms_konten[$key]) && $_cms_konten[$key] !== '' ? htmlspecialchars($_cms_konten[$key], ENT_QUOTES) : $fallback;
    }
}
if (!function_exists('cmsRaw')) {
    function cmsRaw($key, $fallback = '') {
        global $_cms_konten;
        return isset($_cms_konten[$key]) && $_cms_konten[$key] !== '' ? $_cms_konten[$key] : $fallback;
    }
}
?>
<div class="landing-page-wrapper">
  <?php
  // Include 7 Modular Landing Page Sections
  include __DIR__ . '/sections/hero.php';
  include __DIR__ . '/sections/profil.php';
  include __DIR__ . '/sections/regulasi.php';
  include __DIR__ . '/sections/inovasi.php';
  include __DIR__ . '/sections/berita.php';
  include __DIR__ . '/sections/tpps-publikasi.php';
  include __DIR__ . '/sections/cta.php';
  ?>
</div>
