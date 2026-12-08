<?php
/**
 * Partial View: Profil Stunting & 1.000 HPK
 * Section 2 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 2: PROFIL STUNTING & 1.000 HPK
     ========================================================================= -->
<section id="profil-regulasi" class="landing-section bg-white">
  <div class="container">
    <!-- Section Title Sleman Style -->
    <div class="section-heading-box text-center mb-4 mb-lg-5">
      <h2 class="sleman-section-title"><?= cms('section_profil_title', 'PROFIL STUNTING & DASAR HUKUM') ?></h2>
      <div class="sleman-title-ornament">
        <span class="line"></span>
        <span class="dot" aria-hidden="true">✿</span>
        <span class="line"></span>
      </div>
      <p class="section-subtitle">
        <?= cms('section_profil_subtitle', 'Pemahaman mendasar stunting berdasarkan regulasi nasional serta komitmen payung hukum Pemerintah Kabupaten Sleman.') ?>
      </p>
    </div>

    <!-- Definisi Perpres 72/2021 -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-11">
        <div class="definisi-card shadow-sm">
          <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
              <div class="definisi-icon-circle">
                <i class="fas fa-book-open-reader"></i>
              </div>
              <span class="badge-sleman-navy mt-2"><?= cms('definisi_stunting_badge', 'Landasan Konseptual Nasional') ?></span>
            </div>
            <div class="col-md-9">
              <h4 class="definisi-title"><?= cms('definisi_stunting_title', 'Definisi Resmi Stunting Menurut Perpres No. 72 Tahun 2021') ?></h4>
              <blockquote class="definisi-quote">
                <?= cmsRaw('definisi_stunting_quote', 'Stunting adalah gangguan pertumbuhan dan perkembangan anak akibat kekurangan gizi kronis dan infeksi berulang, yang ditandai dengan panjang atau tinggi badannya berada di bawah standar yang ditetapkan oleh menteri yang menyelenggarakan urusan pemerintahan di bidang kesehatan.') ?>
              </blockquote>
              <div class="definisi-note text-muted mb-0 d-flex align-items-start gap-2">
                <i class="fas fa-info-circle text-primary mt-1 flex-shrink-0"></i>
                <div class="definisi-note-text flex-grow-1">
                  <?= cmsRaw('definisi_stunting_penjelasan', 'Stunting bukan sekadar masalah fisik pendek, melainkan indikator kegagalan tumbuh kembang otak dan imunitas tubuh anak pada 1.000 Hari Pertama Kehidupan (HPK).') ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Visual 1.000 Hari Pertama Kehidupan (1.000 HPK) -->
    <div class="hpk-container mb-0">
      <div class="hpk-header text-center mb-4">
        <span class="hpk-badge-main"><i class="fas fa-clock-rotate-left me-1"></i> <?= cms('hpk_badge_header', 'Jendela Kesempatan Emas (Golden Period)') ?></span>
        <h3 class="hpk-main-title mt-2"><?= cms('hpk_section_title', 'Periode Kritis: 1.000 Hari Pertama Kehidupan (1.000 HPK)') ?></h3>
        <p class="text-muted mx-auto" style="max-width: 780px;">
          <?= cmsFormat('hpk_section_subtitle', '1.000 HPK adalah masa sejak pembuahan janin dalam kandungan hingga anak berusia 2 tahun. Kerusakan otak dan organ akibat kekurangan nutrisi pada periode ini bersifat <strong>permanen dan tidak dapat diperbaiki (irreversible)</strong>.') ?>
        </p>
      </div>

      <div class="row g-4">
        <!-- Stage 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="hpk-card h-100">
            <div class="hpk-card-top stage-1">
              <span class="hpk-day-badge"><?= cms('hpk_fase1_tag', '270 HARI') ?></span>
              <i class="fas fa-person-pregnant hpk-card-icon"></i>
            </div>
            <div class="hpk-card-body">
              <h5 class="hpk-stage-name"><?= cms('hpk_fase1_title', 'Masa Kehamilan') ?></h5>
              <span class="hpk-stage-range"><?= cms('hpk_fase1_desc', 'Trimester 1 - 3 (Janin dalam Kandungan)') ?></span>
              <ul class="hpk-list">
                <?= cmsList('hpk_fase1_points', '<li>Pemeriksaan Antenatal Care (ANC) terpadu minimal 6 kali dengan dokter/bidan.</li><li>Konsumsi minimal 90 butir Tablet Tambah Darah (TTD) selama masa kehamilan.</li><li>Pemenuhan asupan protein hewani, asam folat, kalsium, dan kalori seimbang bagi ibu hamil.</li><li>Penapisan USG dini dan triple eliminasi (HIV, Sifilis, Hepatitis B).</li>') ?>
              </ul>
            </div>
          </div>
        </div>

        <!-- Stage 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="hpk-card h-100">
            <div class="hpk-card-top stage-2">
              <span class="hpk-day-badge"><?= cms('hpk_fase2_tag', '180 HARI') ?></span>
              <i class="fas fa-person-breastfeeding hpk-card-icon"></i>
            </div>
            <div class="hpk-card-body">
              <h5 class="hpk-stage-name"><?= cms('hpk_fase2_title', 'Usia 0 - 6 Bulan') ?></h5>
              <span class="hpk-stage-range"><?= cms('hpk_fase2_desc', 'Masa Emas ASI Eksklusif') ?></span>
              <ul class="hpk-list">
                <?= cmsList('hpk_fase2_points', '<li>Inisiasi Menyusu Dini (IMD) segera dalam 1 jam pertama setelah persalinan.</li><li>Pemberian ASI Eksklusif murni tanpa tambahan makanan maupun minuman formula.</li><li>Pemberian kolostrum (cairan emas pertama ASI) sebagai perlindungan imun alami.</li><li>Penimbangan bulanan, pengukuran panjang badan, dan imunisasi dasar lengkap.</li>') ?>
              </ul>
            </div>
          </div>
        </div>

        <!-- Stage 3 -->
        <div class="col-lg-4 col-md-12">
          <div class="hpk-card h-100">
            <div class="hpk-card-top stage-3">
              <span class="hpk-day-badge"><?= cms('hpk_fase3_tag', '550 HARI') ?></span>
              <i class="fas fa-bowl-food hpk-card-icon"></i>
            </div>
            <div class="hpk-card-body">
              <h5 class="hpk-stage-name"><?= cms('hpk_fase3_title', 'Usia 6 - 24 Bulan') ?></h5>
              <span class="hpk-stage-range"><?= cms('hpk_fase3_desc', 'Pemberian MP-ASI &amp; Pemantauan Tumbuh') ?></span>
              <ul class="hpk-list">
                <?= cmsList('hpk_fase3_points', '<li>Pemberian Makanan Pendamping ASI (MP-ASI) padat gizi kaya protein hewani (telur, ikan lokal, daging).</li><li>Melanjutkan pemberian ASI hingga anak berusia genap 2 tahun.</li><li>Pemberian kapsul Vitamin A, obat cacing berkala, dan pemantauan stimulasi motorik di Posyandu.</li><li>Penerapan perilaku hidup bersih dan sehat (PHBS) serta sanitasi keluarga.</li>') ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
