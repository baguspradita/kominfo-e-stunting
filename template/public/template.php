<?php
require_once dirname(dirname(__DIR__)) . '/lib/CmsHelper.php';
$appTitleText = trim(preg_replace('/\s+/', ' ', strip_tags(str_ireplace(array('<br>', '<br/>', '<br />'), ' ', APP_TITLE))));
$activePage = $page ?? '';
$initialTab = $routeParams['tab'] ?? 'tab-utama';
$currentRoute = $route ?? '';
$isLanding = ($activePage === 'landing' && empty($currentRoute));

$isTabUtama = ($initialTab === 'tab-utama' || in_array($currentRoute, array('dashboard', 'dashboard/utama', 'stunting', 'stunting-dashboard', 'dashboard-stunting')));
$isTabKapanewon = ($initialTab === 'tab-kapanewon' || in_array($currentRoute, array('dashboard/kapanewon', 'kapanewon')));
$isTabKalurahan = ($initialTab === 'tab-kalurahan' || in_array($currentRoute, array('dashboard/kalurahan', 'kalurahan')));
$isTabDeterminan = ($initialTab === 'tab-determinan' || in_array($currentRoute, array('dashboard/determinan', 'determinan')));
$isGroup1Active = !$isLanding && ($isTabUtama || $isTabKapanewon || $isTabKalurahan || $isTabDeterminan);

$isTabKrs = ($initialTab === 'tab-pendampingan-krs' || in_array($currentRoute, array('dashboard/pendampingan-krs', 'pendampingan-krs', 'dashboard/tpk', 'tpk', 'dashboard/rekap-tpk', 'rekap-tpk')));
$isTabSasaran = ($initialTab === 'tab-sasaran' || in_array($currentRoute, array('dashboard/sasaran', 'sasaran-tpk', 'dashboard/faktor-resiko', 'faktor-resiko')));
$isTabKb = ($initialTab === 'tab-kb' || in_array($currentRoute, array('dashboard/kb-pascasalin', 'dashboard/kb-pascapersalinan', 'dashboard/kb', 'kb-pascasalin', 'kb-pascapersalinan')));
$isTabKbKeguguran = ($initialTab === 'tab-kb-keguguran' || in_array($currentRoute, array('dashboard/kb-keguguran', 'kb-keguguran')));
$isGroup2Active = !$isLanding && ($isTabKrs || $isTabSasaran || $isTabKb || $isTabKbKeguguran);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isLanding ? (function_exists('cms') ? cms('meta_title', 'Portal e-Stunting Kabupaten Sleman | Gerakan Terpadu Penurunan Stunting') : 'Portal e-Stunting Kabupaten Sleman | Gerakan Terpadu Penurunan Stunting') : htmlspecialchars($appTitleText) ?></title>
  <base href="<?= htmlspecialchars($publicBasePath ?? '/') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php if ($isLanding): ?>
  <link rel="stylesheet" href="public/css/landing.css?v=<?= @filemtime(dirname(dirname(__DIR__)) . '/public/css/landing.css') ?: '20260929' ?>">
  <?php endif; ?>
  <style>
    body {
      background: #f4f7f6;
      color: #243332;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .content { min-height: calc(100vh - 145px); }
    .navbar-public {
      background: #ffffff;
      border-bottom: 1px solid rgba(19, 56, 99, 0.08);
      box-shadow: 0 2px 10px -2px rgba(19, 56, 99, 0.06);
      transition: all 0.25s ease;
    }
    .brand-title {
      color: #133863;
      font-weight: 700;
      text-decoration: none;
      font-size: 1.15rem;
      letter-spacing: -0.01em;
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
    }
    .brand-title:hover { color: #ea580c; }

    /* Landing Brand Style */
    .landing-brand-link {
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      text-decoration: none;
    }
    .landing-brand-title {
      color: #133863;
      font-weight: 800;
      font-size: 1.15rem;
      line-height: 1.15;
      letter-spacing: -0.02em;
    }
    .landing-brand-sub {
      color: #64748b;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }

    .navbar-public .nav-link {
      color: #334155;
      font-weight: 600;
      font-size: 0.92rem;
      padding: 0.5rem 0.85rem;
      border-radius: 6px;
      transition: all 0.2s ease;
    }
    .navbar-public .nav-link:hover,
    .navbar-public .nav-link:focus,
    .navbar-public .nav-link.show,
    .navbar-public .nav-link.active {
      color: #133863;
      background-color: rgba(19, 56, 99, 0.06);
    }
    .navbar-public .dropdown-menu {
      border: 1px solid rgba(19, 56, 99, 0.08);
      border-radius: 10px;
      box-shadow: 0 10px 25px -5px rgba(19, 56, 99, 0.08), 0 4px 10px -4px rgba(19, 56, 99, 0.04);
      padding: 0.5rem;
      min-width: 255px;
    }
    .navbar-public .dropdown-item {
      color: #334155;
      font-size: 0.885rem;
      font-weight: 500;
      padding: 0.55rem 0.95rem;
      border-radius: 6px;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      transition: all 0.15s ease-in-out;
    }
    .navbar-public .dropdown-item:hover,
    .navbar-public .dropdown-item:focus {
      background-color: rgba(19, 56, 99, 0.06);
      color: #133863;
    }
    .navbar-public .dropdown-item.active,
    .navbar-public .dropdown-item:active {
      background-color: #133863;
      color: #ffffff;
      font-weight: 600;
      padding-left: 0.95rem;
    }
    .btn-public-login {
      border: 1.5px solid #133863;
      color: #133863;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 0.42rem 1.15rem;
      border-radius: 20px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .btn-public-login:hover {
      background-color: #133863;
      color: #ffffff;
      box-shadow: 0 4px 12px -2px rgba(19, 56, 99, 0.22);
    }
    .btn-public-login:active {
      transform: scale(0.98) translateY(1px) !important;
    }
    .btn-public-login:focus-visible {
      box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px #133863;
      outline: none;
    }
    .btn-nav-cta {
      background-color: #ea580c;
      color: #ffffff !important;
      font-weight: 700;
      font-size: 0.88rem;
      padding: 0.45rem 1.15rem;
      border-radius: 20px;
      text-decoration: none;
      border: 1px solid #ea580c;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      box-shadow: 0 2px 6px -1px rgba(19, 56, 99, 0.15);
      transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .btn-nav-cta:hover {
      background-color: #c2410c;
      border-color: #c2410c;
      color: #ffffff !important;
      transform: translateY(-1px);
      box-shadow: 0 4px 14px -2px rgba(234, 88, 12, 0.35);
    }
    .btn-nav-cta:active {
      transform: scale(0.98) translateY(1px) !important;
    }
    .btn-nav-cta:focus-visible {
      box-shadow: 0 0 0 3px #ffffff, 0 0 0 5px #133863;
      outline: none;
    }

    /* Sleman Footer Master */
    .sleman-master-footer {
      background: #133863;
      color: #e2e8f0;
      font-size: 0.9rem;
      border-top: 3px solid #f97316;
    }
    .sleman-master-footer a {
      color: #cbd5e1;
      text-decoration: none;
      transition: color 0.15s ease;
    }
    .sleman-master-footer a:hover {
      color: #f97316;
    }
    .sleman-master-footer .footer-title {
      color: #ffffff;
      font-weight: 700;
      font-size: 1.05rem;
      margin-bottom: 1.1rem;
      position: relative;
      padding-bottom: 0.5rem;
    }
    .sleman-master-footer .footer-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 32px;
      height: 3px;
      background: #f97316;
      border-radius: 2px;
    }

  </style>
  <script>window.INITIAL_STUNTING_TAB = <?= json_encode($initialTab) ?>; window.CURRENT_STUNTING_ROUTE = <?= json_encode($currentRoute) ?>;</script>
</head>
<body>
  <!-- Header Navbar -->
  <header class="navbar navbar-expand-lg navbar-light navbar-public sticky-top py-2">
    <div class="container-fluid px-lg-4">
      <?php if ($isLanding): ?>
        <a class="navbar-brand landing-brand-link" href="./">
          <img src="public/assets/images/logo-sleman.png" alt="Logo Kabupaten Sleman" height="46" class="sleman-logo">
          <div class="d-flex flex-column">
            <span class="landing-brand-title"><?= function_exists('cms') ? cms('header_brand_title', 'PORTAL e-STUNTING') : 'PORTAL e-STUNTING' ?></span>
            <span class="landing-brand-sub"><?= function_exists('cms') ? cms('header_brand_tagline', 'PEMERINTAH KABUPATEN SLEMAN') : 'PEMERINTAH KABUPATEN SLEMAN' ?></span>
          </div>
        </a>
      <?php else: ?>
        <a class="navbar-brand brand-title h4 mb-0" href="./">
          <img src="public/assets/images/logo-sleman.png" alt="Logo Sleman" height="38" class="align-middle">
          <span><?= APP_TITLE ?></span>
        </a>
      <?php endif; ?>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublicNav" aria-controls="navbarPublicNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarPublicNav">
        <?php if ($isLanding): ?>
          <!-- Navbar Links for Landing Page -->
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-1">
            <li class="nav-item">
              <a class="nav-link" href="#beranda"><i class="fa-solid fa-house me-1.5 opacity-75"></i> Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profil-regulasi"><i class="fa-solid fa-book-bookmark me-1.5 opacity-75"></i> Profil &amp; Regulasi</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#inovasi-daerah"><i class="fa-solid fa-lightbulb me-1.5 opacity-75"></i> Inovasi</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#publikasi-stunting"><i class="fa-solid fa-newspaper me-1.5 opacity-75"></i> Publikasi</a>
            </li>
          </ul>
          <div class="d-flex align-items-center ms-lg-auto mt-2 mt-lg-0 gap-2 flex-wrap">
            <?php if (!function_exists('cms') || (string)cms('header_cta_tampil', '1') !== '0'): ?>
            <a class="btn-nav-cta" href="<?= function_exists('cms') ? cms('header_cta_url', './dashboard') : './dashboard' ?>">
              <i class="fa-solid fa-chart-column me-1.5"></i> <?= function_exists('cms') ? cms('header_cta_text', 'Buka Dashboard Peta & Data') : 'Buka Dashboard Peta &amp; Data' ?>
            </a>
            <?php endif; ?>
            <a class="btn-public-login" href="<?= function_exists('cms') ? cms('header_login_url', './login.php') : './login.php' ?>">
              <i class="fa-solid fa-right-to-bracket me-1.5"></i> <?= function_exists('cms') ? cms('header_login_text', 'Login') : 'Login' ?>
            </a>
          </div>
        <?php else: ?>
          <!-- Navbar Links for Dashboard & Other Pages -->
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
            <li class="nav-item">
              <a class="nav-link text-primary fw-bold" href="<?= htmlspecialchars(public_url('')) ?>">
                <i class="fa-solid fa-arrow-left me-1.5 opacity-75"></i> Beranda
              </a>
            </li>
            <!-- Dropdown 1: Dashboard Utama -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?= $isGroup1Active ? 'active' : '' ?>" href="#" id="dropDashUtama" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-chart-pie me-1.5 opacity-75"></i> Dashboard Utama
              </a>
              <ul class="dropdown-menu shadow-sm" aria-labelledby="dropDashUtama">
                <li><a class="dropdown-item <?= $isTabUtama ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard')) ?>" data-tab="tab-utama"><i class="fa-solid fa-gauge-high fa-fw me-2 opacity-75"></i> Ringkasan Utama</a></li>
                <li><a class="dropdown-item <?= $isTabKapanewon ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/kapanewon')) ?>" data-tab="tab-kapanewon"><i class="fa-solid fa-layer-group fa-fw me-2 opacity-75"></i> Level Kapanewon</a></li>
                <li><a class="dropdown-item <?= $isTabKalurahan ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/kalurahan')) ?>" data-tab="tab-kalurahan"><i class="fa-solid fa-location-dot fa-fw me-2 opacity-75"></i> Level Kalurahan</a></li>
                <li><a class="dropdown-item <?= $isTabDeterminan ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/determinan')) ?>" data-tab="tab-determinan"><i class="fa-solid fa-chart-line fa-fw me-2 opacity-75"></i> Determinan Stunting</a></li>
              </ul>
            </li>
            <!-- Dropdown 2: Data Pendukung -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?= $isGroup2Active ? 'active' : '' ?>" href="#" id="dropDataPendukung" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-folder-tree me-1.5 opacity-75"></i> Data Pendukung
              </a>
              <ul class="dropdown-menu shadow-sm" aria-labelledby="dropDataPendukung">
                <li><a class="dropdown-item <?= $isTabKrs ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/pendampingan-krs')) ?>" data-tab="tab-pendampingan-krs"><i class="fa-solid fa-users-viewfinder fa-fw me-2 opacity-75"></i> Cakupan Pendampingan KRS oleh TPK</a></li>
                <li><a class="dropdown-item <?= $isTabSasaran ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/sasaran')) ?>" data-tab="tab-sasaran"><i class="fa-solid fa-clipboard-check fa-fw me-2 opacity-75"></i> Faktor Resiko Stunting</a></li>
                <li><a class="dropdown-item <?= $isTabKb ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/kb-pascasalin')) ?>" data-tab="tab-kb"><i class="fa-solid fa-notes-medical fa-fw me-2 opacity-75"></i> Data KB Pasca Persalinan</a></li>
                <li><a class="dropdown-item <?= $isTabKbKeguguran ? 'active' : '' ?>" href="<?= htmlspecialchars(public_url('dashboard/kb-keguguran')) ?>" data-tab="tab-kb-keguguran"><i class="fa-solid fa-file-waveform fa-fw me-2 opacity-75"></i> Data KB Pasca Keguguran</a></li>
              </ul>
            </li>
          </ul>
          <div class="d-flex align-items-center ms-lg-auto mt-2 mt-lg-0">
            <a class="btn-public-login" href="./login.php"><i class="fa-solid fa-right-to-bracket me-1.5"></i> Login</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="content">
    <?php
    if (isset($contentView) && file_exists($contentView)) {
        include $contentView;
    }
    ?>
  </main>

  <!-- Footer Adaptif -->
  <?php if ($isLanding): ?>
  <footer class="sleman-master-footer pt-5 pb-3">
    <div class="container">
      <div class="row g-4">
        <!-- Col 1: Kontak & Instansi -->
        <div class="col-lg-7 col-md-7">
          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="public/assets/images/logo-sleman.png" alt="Logo Sleman" height="52">
            <div>
              <div class="fw-bold text-white fs-5 lh-1"><?= function_exists('cms') ? cms('footer_instansi', 'PEMERINTAH KABUPATEN SLEMAN') : 'PEMERINTAH KABUPATEN SLEMAN' ?></div>
              <div class="small text-warning fw-semibold mt-1"><?= function_exists('cms') ? cms('footer_tagline', 'PORTAL RESMI e-STUNTING SLEMAN') : 'PORTAL RESMI e-STUNTING SLEMAN' ?></div>
            </div>
          </div>
          <p class="small text-light mb-3">
            <i class="fas fa-map-marker-alt text-warning me-2"></i>
            <?= function_exists('cms') ? cms('footer_alamat', 'Jalan Parasamya, Beran, Tridadi, Sleman, Daerah Istimewa Yogyakarta, Kode Pos 55511.') : 'Jalan Parasamya, Beran, Tridadi, Sleman, Daerah Istimewa Yogyakarta, Kode Pos 55511.' ?>
          </p>
          <div class="small text-light mb-2">
            <i class="fas fa-phone-alt text-warning me-2"></i> <?= function_exists('cms') ? cms('footer_telepon', '(0274) 868405') : '(0274) 868405' ?> &nbsp;|&nbsp;
            <i class="fas fa-fax text-warning me-2"></i> <?= function_exists('cms') ? cms('footer_fax', '(0274) 868945') : '(0274) 868945' ?>
          </div>
          <div class="small text-light mb-3">
            <?php 
              $footerEmail = function_exists('cms') ? cms('footer_email', 'dinsos@slemankab.go.id') : 'dinsos@slemankab.go.id';
              $footerWeb = function_exists('cms') ? cms('footer_website', 'slemankab.go.id') : 'slemankab.go.id';
            ?>
            <i class="fas fa-envelope text-warning me-2"></i> <a href="mailto:<?= htmlspecialchars($footerEmail) ?>"><?= htmlspecialchars($footerEmail) ?></a> &nbsp;|&nbsp;
            <i class="fas fa-globe text-warning me-2"></i> <a href="https://<?= htmlspecialchars($footerWeb) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($footerWeb) ?></a>
          </div>
          <div class="d-flex gap-2 align-items-center mt-3">
            <span class="small text-light me-1">Media Sosial:</span>
            <a href="<?= function_exists('cms') ? cms('footer_social_tw', 'https://twitter.com/kabupatensleman') : 'https://twitter.com/kabupatensleman' ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:32px; height:32px; padding:0; line-height:30px; text-align:center;"><i class="fab fa-twitter"></i></a>
            <a href="<?= function_exists('cms') ? cms('footer_social_fb', 'https://facebook.com/kabupatensleman') : 'https://facebook.com/kabupatensleman' ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:32px; height:32px; padding:0; line-height:30px; text-align:center;"><i class="fab fa-facebook-f"></i></a>
            <a href="<?= function_exists('cms') ? cms('footer_social_ig', 'https://instagram.com/kabupatensleman') : 'https://instagram.com/kabupatensleman' ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:32px; height:32px; padding:0; line-height:30px; text-align:center;"><i class="fab fa-instagram"></i></a>
            <a href="<?= function_exists('cms') ? cms('footer_social_yt', 'https://youtube.com/@humaslemankab') : 'https://youtube.com/@humaslemankab' ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-circle" style="width:32px; height:32px; padding:0; line-height:30px; text-align:center;"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Col 2: Tautan Terkait Sleman -->
        <div class="col-lg-4 col-md-5 ms-lg-auto">
          <div class="footer-title">Layanan Terkait Sleman</div>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <?php
            $defaultOpd = "JDIH Kabupaten Sleman|https://jdih.slemankab.go.id\nSP4N Lapor Sleman|https://lapor.go.id\nGeoportal Sleman|https://geoportal.slemankab.go.id\nDinas P3AP2KB Sleman|https://p3ap2kb.slemankab.go.id\nDinas Kesehatan Sleman|https://dinkes.slemankab.go.id\nBappeda Kabupaten Sleman|https://bappeda.slemankab.go.id";
            $opdRaw = function_exists('cmsRaw') ? cmsRaw('footer_opd_links', $defaultOpd) : $defaultOpd;
            $opdLines = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $opdRaw))));
            foreach ($opdLines as $line) {
                $parts = explode('|', $line, 2);
                $label = trim($parts[0]);
                $url = isset($parts[1]) ? trim($parts[1]) : '#';
                echo '<li><a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener noreferrer"><i class="fas fa-chevron-right me-1 text-warning small"></i> ' . htmlspecialchars($label) . '</a></li>';
            }
            ?>
          </ul>
        </div>
      </div>

      <hr class="my-4" style="border-color: rgba(255,255,255,0.15);">

      <div class="row align-items-center small text-light opacity-75">
        <div class="col-md-8 text-center text-md-start mb-2 mb-md-0">
          <?= function_exists('cmsRaw') ? cmsRaw('footer_disclaimer', 'Isi situs bersifat informatif bukan merupakan legal opinion dari Pemerintah Kabupaten Sleman. Apabila terdapat perbedaan antara data elektronik pada portal ini dengan data resmi fisik (cetak), maka data resmi fisik yang menjadi acuan pengesahan. Kebijakan Privasi.') : 'Isi situs bersifat informatif bukan merupakan legal opinion dari Pemerintah Kabupaten Sleman. Apabila terdapat perbedaan antara data elektronik pada portal ini dengan data resmi fisik (cetak), maka data resmi fisik yang menjadi acuan pengesahan. Kebijakan Privasi.' ?>
        </div>
        <div class="col-md-4 text-center text-md-end">
          &copy; <?= date('Y') ?> <?= function_exists('cms') ? cms('footer_copyright', 'PEMERINTAH KABUPATEN SLEMAN. ALL RIGHTS RESERVED.') : 'PEMERINTAH KABUPATEN SLEMAN. ALL RIGHTS RESERVED.' ?>
        </div>
      </div>
    </div>
  </footer>
  <?php else: ?>
  <footer class="text-center py-3 bg-white border-top">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars($appTitleText) ?> - Pemerintah Kabupaten Sleman</div>
      <div><a href="./" class="text-decoration-none text-primary"><i class="fas fa-home me-1"></i> Halaman Depan</a></div>
    </div>
  </footer>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <?php
  if (!empty($pageScript) && file_exists(dirname(dirname(__DIR__)) . '/' . $pageScript)) {
      $scriptRealPath = dirname(dirname(__DIR__)) . '/' . $pageScript;
      $scriptVer = 'v=' . (@filemtime($scriptRealPath) ?: '20260929-public');
      $assetJs = dirname(dirname(__DIR__)) . '/modules/Dashboard/dashboard-stunting.js';
      $assetCss = dirname(dirname(__DIR__)) . '/modules/Dashboard/dashboard-stunting.css';
      $assetVer = @filemtime($assetJs) ?: (@filemtime($assetCss) ?: 'public');
      echo '<script>window.STUNTING_ASSET_VER=' . json_encode((string)$assetVer) . ';</script>' . "\n";
      echo '<script src="' . htmlspecialchars($pageScript) . '?' . $scriptVer . '"></script>';
  }
  ?>
</body>
</html>