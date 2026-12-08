<?php
/**
 * Partial View: Berita Terbaru & Publikasi
 * Section 5 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 5: PUBLIKASI & BERITA STUNTING SLEMAN
     ========================================================================= -->
<section id="publikasi-stunting" class="landing-section bg-light">
  <div class="container">
    <!-- Section Title Sleman Style -->
    <div class="section-heading-box text-center mb-4 mb-lg-5">
      <h2 class="sleman-section-title"><?= cms('section_berita_title', 'BERITA TERBARU &amp; PUBLIKASI') ?></h2>
      <div class="sleman-title-ornament">
        <span class="line"></span>
        <span class="dot" aria-hidden="true">✿</span>
        <span class="line"></span>
      </div>
      <p class="section-subtitle">
        <?= cms('section_berita_subtitle', 'Dokumentasi kegiatan resmi, liputan media, dan publikasi akuntabilitas kinerja penanggulangan stunting Pemerintah Kabupaten Sleman.') ?>
      </p>
    </div>

    <!-- Berita Cards Grid -->
    <div class="row g-4 berita-cards-container">
<?php if (!empty($_cms_berita)): ?>
    <?php foreach($_cms_berita as $berita): ?>
        <div class="col-lg-4 col-md-6 berita-item-col" data-title="<?= htmlspecialchars($berita['judul'] . ' ' . ($berita['badge_label'] ?: $berita['sumber'])) ?>">
            <div class="berita-card-sleman h-100 shadow-sm">
                <div class="berita-card-img-box">
                    <?php if(!empty($berita['gambar'])): ?>
                    <img src="<?= htmlspecialchars($berita['gambar']) ?>" alt="<?= htmlspecialchars($berita['judul']) ?>" class="berita-card-img" loading="lazy">
                    <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center h-100 text-muted">
                        <i class="far fa-newspaper fs-1 text-secondary opacity-50"></i>
                    </div>
                    <?php endif; ?>
                    <span class="berita-category-badge"><?= htmlspecialchars($berita['badge_label'] ?: $berita['sumber']) ?></span>
                </div>
                <div class="berita-card-body d-flex flex-column">
                    <div class="berita-date-line">
                        <i class="<?= htmlspecialchars($berita['badge_icon'] ?: 'far fa-calendar-alt') ?> text-orange me-1"></i> <?= date('d M Y', strtotime($berita['tanggal'])) ?>
                    </div>
                    <h5 class="berita-card-title"><?= htmlspecialchars($berita['judul']) ?></h5>
                    <?php if(!empty($berita['url_link'])): ?>
                    <div class="berita-card-footer mt-auto pt-3">
                        <a href="<?= htmlspecialchars($berita['url_link']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-baca-berita">
                            <span>Lihat Berita</span> <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-5 text-muted">
                <i class="far fa-newspaper fs-1 text-secondary mb-3 d-block"></i>
                <h6 class="text-dark fw-bold">Belum Ada Publikasi Berita</h6>
                <p class="small text-muted mb-0">Publikasi dan liputan berita percepatan penurunan stunting akan segera diperbarui.</p>
            </div>
        </div>
<?php endif; ?>
    </div>
  </div>
</section>
