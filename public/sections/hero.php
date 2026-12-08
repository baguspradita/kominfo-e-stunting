<?php
/**
 * Partial View: Hero Banner Slider
 * Section 1 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 1: HERO BANNER SLIDER
     ========================================================================= -->
<section id="beranda" class="landing-hero-section">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
    <!-- Indicators -->
    <div class="carousel-indicators">
      <?php if (!empty($_cms_banners)): ?>
        <?php foreach ($_cms_banners as $index => $banner): ?>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $index ?>" <?= $index === 0 ? 'class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $index + 1 ?>"></button>
        <?php endforeach; ?>
      <?php else: ?>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <?php endif; ?>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
      <?php if (!empty($_cms_banners)): ?>
        <?php foreach ($_cms_banners as $index => $banner): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="background-image: linear-gradient(180deg, rgba(15, 45, 74, 0.72) 0%, rgba(15, 45, 74, 0.45) 50%, rgba(10, 29, 54, 0.82) 100%), url('<?= htmlspecialchars($banner['gambar'] ?: 'public/assets/images/hero-prambanan.jpg') ?>');">
            <div class="container hero-content-container">
              <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                  <?php if (!empty($banner['badge_text'])): ?>
                  <span class="hero-badge">
                    <?php if (!empty($banner['badge_icon'])): ?><i class="<?= htmlspecialchars($banner['badge_icon']) ?> me-1.5 opacity-75"></i><?php endif; ?> 
                    <?= htmlspecialchars($banner['badge_text']) ?>
                  </span>
                  <?php endif; ?>
                  
                  <?php if (!empty($banner['judul'])): ?>
                  <h1 class="hero-title"><?= htmlspecialchars($banner['judul']) ?></h1>
                  <?php endif; ?>
                  
                  <?php if (!empty($banner['subjudul'])): ?>
                  <p class="hero-subtitle">
                    <?= htmlspecialchars($banner['subjudul']) ?>
                  </p>
                  <?php endif; ?>
                  
                  <?php if (!empty($banner['deskripsi'])): ?>
                  <p class="hero-desc-lead mx-auto mb-4">
                    <?= nl2br(htmlspecialchars($banner['deskripsi'])) ?>
                  </p>
                  <?php endif; ?>
                  
                  <div class="hero-actions">
                    <?php if (!empty($banner['btn_primary_text'])): ?>
                    <a href="<?= htmlspecialchars($banner['btn_primary_url'] ?: '#') ?>" class="btn btn-hero-primary">
                      <?= htmlspecialchars($banner['btn_primary_text']) ?>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($banner['btn_secondary_text'])): ?>
                    <a href="<?= htmlspecialchars($banner['btn_secondary_url'] ?: '#') ?>" class="btn btn-hero-secondary">
                      <?= htmlspecialchars($banner['btn_secondary_text']) ?>
                    </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
          <!-- Fallback Slide jika tidak ada banner aktif -->
          <div class="carousel-item active" style="background-image: linear-gradient(180deg, rgba(15, 45, 74, 0.72) 0%, rgba(15, 45, 74, 0.45) 50%, rgba(10, 29, 54, 0.82) 100%), url('public/assets/images/hero-prambanan.jpg');">
            <div class="container hero-content-container">
              <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                  <span class="hero-badge"><i class="fas fa-building-columns me-1.5 opacity-75"></i> Portal Resmi Pemerintah Kabupaten Sleman</span>
                  <h1 class="hero-title">SATU DATA STUNTING SLEMAN</h1>
                  <p class="hero-subtitle">
                    Portal Resmi Pemantauan &amp; Percepatan Penurunan Stunting Kabupaten Sleman
                  </p>
                  <p class="hero-desc-lead mx-auto mb-4">
                    Platform konvergensi terpadu pemantauan indikator stunting, sebaran prevalensi kalurahan lokus, serta pendampingan keluarga berisiko stunting berbasis Satu Data Geospasial.
                  </p>
                </div>
              </div>
            </div>
          </div>
      <?php endif; ?>
    </div>

    <!-- Carousel Nav Arrows -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-label="Previous"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-label="Next"></span>
    </button>
  </div>
</section>
