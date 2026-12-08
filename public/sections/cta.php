<?php
/**
 * Partial View: Banner CTA Dashboard Geospasial
 * Section 7 dari 7 Landing Page Portal e-Stunting Sleman
 */
if (function_exists('cms') && (string)cms('cta_tampil', '1') === '0') {
    return;
}
?>
<!-- =========================================================================
     SECTION 7: CTA BANNER TO GEOSPATIAL ANALYTIC DASHBOARD
     ========================================================================= -->
<section class="landing-section landing-cta-banner bg-light">
  <div class="container">
    <div class="cta-inner-card shadow-lg">
      <div class="row align-items-center">
        <div class="col-lg-8 mb-4 mb-lg-0">
          <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
            <i class="fas fa-map-location-dot me-1"></i> <?= cms('cta_badge', 'Sistem Satu Data Geospasial') ?>
          </span>
          <h2 class="cta-banner-title"><?= cms('cta_judul', 'Jelajahi Peta Geospasial &amp; Analitik Prevalensi Stunting Sleman') ?></h2>
          <p class="cta-banner-sub mb-0">
            <?= cmsRaw('cta_deskripsi', 'Akses peta tematik 17 Kapanewon &amp; 86 Kalurahan, analisis determinan gizi, rekapitulasi Tim Pendamping Keluarga (TPK), serta data layanan KB secara real-time dan interaktif.') ?>
          </p>
        </div>
        <div class="col-lg-4 text-lg-end text-center">
          <a href="<?= cms('cta_btn_url', './dashboard') ?>" class="btn btn-cta-giant shadow">
            <i class="fas fa-chart-column me-2"></i> <?= cms('cta_btn_text', 'Buka Dashboard Data') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
