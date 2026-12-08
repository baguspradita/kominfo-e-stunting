<?php
/**
 * Partial View: Inovasi Daerah Sleman & PECAH RANTING & 6 Inovasi
 * Section 4 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 4: INOVASI DAERAH SLEMAN
     ========================================================================= -->
<section id="inovasi-daerah" class="landing-section bg-white">
  <div class="container">
    <!-- Section Title Sleman Style -->
    <div class="section-heading-box text-center mb-4 mb-lg-5">
      <h2 class="sleman-section-title"><?= cms('section_inovasi_title', 'INOVASI DAERAH KABUPATEN SLEMAN') ?></h2>
      <div class="sleman-title-ornament">
        <span class="line"></span>
        <span class="dot" aria-hidden="true">✿</span>
        <span class="line"></span>
      </div>
      <p class="section-subtitle">
        <?= cms('section_inovasi_subtitle', 'Terobosan terpadu berbasis kolaborasi pentahelix Pemkab Sleman bersama akademisi, dunia usaha, komunitas, dan media dalam percepatan penurunan stunting menuju target prevalensi 11,67% tahun 2025.') ?>
      </p>
    </div>

    <!-- Hero Showcase: PECAH RANTING HIBURANE RAKYAT -->
    <div class="inovasi-hero-banner shadow-sm mb-5">
      <div class="row align-items-center">
        <div class="col-lg-7 p-4 p-lg-5">
          <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
            <i class="fas fa-award me-1"></i> <?= cms('inovasi_flagship_badge', 'Inovasi Unggulan Pemkab Sleman') ?>
          </span>
          <h3 class="inovasi-flagship-title"><?= cms('inovasi_flagship_title', 'PECAH RANTING HIBURANE RAKYAT') ?></h3>
          <div class="inovasi-flagship-subtitle mb-3">
            <?= cms('inovasi_flagship_subtitle', '(Pencegahan Rawan Stunting Hilangkan Gizi Buruk Tingkatkan Ekonomi Rakyat)') ?>
          </div>
          <p class="inovasi-flagship-desc">
            <?= cmsRaw('inovasi_pecah_ranting_desc', 'Program inovasi Pemerintah Kabupaten Sleman yang memadukan pencegahan stunting terintegrasi dengan penguatan ketahanan pangan keluarga, edukasi gizi, dan pemberdayaan ekonomi berbasis potensi lokal. Pendekatan ini memutus mata rantai stunting secara mandiri dan berkelanjutan langsung di tingkat rumah tangga.') ?>
          </p>

          <div class="fw-bold text-navy mb-3">
            <i class="fas fa-landmark text-warning me-2"></i> 4 Pilar Fokus Program:
          </div>
          <div class="row g-2 pilar-row">
            <div class="col-sm-6">
              <div class="pilar-badge-box">
                <div class="pilar-icon"><i class="fas fa-apple-whole"></i></div>
                <div class="pilar-text"><?= cms('inovasi_pilar1_text', 'Intervensi Gizi Terpadu') ?></div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="pilar-badge-box">
                <div class="pilar-icon"><i class="fas fa-wheat-awn"></i></div>
                <div class="pilar-text"><?= cms('inovasi_pilar2_text', 'Ketahanan Pangan Keluarga') ?></div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="pilar-badge-box">
                <div class="pilar-icon"><i class="fas fa-book-medical"></i></div>
                <div class="pilar-text"><?= cms('inovasi_pilar3_text', 'Edukasi Gizi &amp; Perilaku') ?></div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="pilar-badge-box">
                <div class="pilar-icon"><i class="fas fa-coins"></i></div>
                <div class="pilar-text"><?= cms('inovasi_pilar4_text', 'Pemberdayaan Ekonomi Lokal') ?></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 p-4 p-lg-5 text-center bg-navy-light rounded-end-lg">
          <div class="inovasi-stat-box p-4 rounded bg-white shadow-sm mb-3">
            <div class="fs-1 fw-extrabold text-navy"><?= cms('stat_tpk_jumlah', '2.088') ?></div>
            <div class="fw-semibold text-muted"><?= cms('stat_tpk_label', 'Kader Tim Pendamping Keluarga (TPK)') ?></div>
            <div class="small text-muted mt-1">Diterjunkan serentak mendampingi calon pengantin, ibu hamil, dan balita di <?= cms('stat_kalurahan', '86') ?> <?= cms('stat_kalurahan_label', 'Kalurahan Terintegrasi') ?>.</div>
          </div>
          <div class="inovasi-stat-box p-4 rounded bg-white shadow-sm mb-3">
            <div class="fs-1 fw-extrabold text-orange"><?= cms('stat_kapanewon', '17') ?></div>
            <div class="fw-semibold text-muted"><?= cms('stat_kapanewon_label', 'Kapanewon Pantauan') ?></div>
            <div class="small text-muted mt-1">Kolaborasi lintas sektor OPD Sleman, TP PKK, Puskesmas, KUA, dan Kalurahan.</div>
          </div>
          <div class="inovasi-stat-box p-3 rounded bg-white shadow-sm">
            <div class="row g-2 align-items-center text-center">
              <!-- Skala Nasional -->
              <div class="col-6 border-end">
                <div class="fs-2 fw-extrabold text-primary"><?= cms('stat_target_nasional_angka', '0,00%') ?></div>
                <div class="fw-bold text-navy small"><?= cms('stat_target_nasional_label', 'Target Nasional') ?></div>
                <div class="text-muted" style="font-size: 0.72rem;"><?= cms('stat_target_nasional_sub', 'Target Prevalensi Nasional') ?></div>
              </div>
              <!-- Skala Kabupaten Sleman -->
              <div class="col-6">
                <div class="fs-2 fw-extrabold text-success"><?= cms('stat_target_prevalensi', '0,00%') ?></div>
                <div class="fw-bold text-navy small"><?= cms('stat_target_label', 'Target Sleman 2025') ?></div>
                <div class="text-muted" style="font-size: 0.72rem;"><?= cms('stat_target_sleman_sub', 'Target Penurunan Stunting Sleman') ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 6 Inovasi Kolaboratif Sleman -->
    <div class="mb-4">
      <h4 class="fw-bold text-navy text-center mb-4"><i class="fas fa-hands-holding-child text-orange me-2"></i> <?= cms('inovasi_kolaboratif_subtitle', '6 Inovasi Kolaboratif & Program Pendukung') ?></h4>
      <div class="row g-4 inovasi-items-grid">
        <!-- Inovasi 1: GENTING -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_genting_name', 'GENTING') . ' ' . cms('inovasi_genting_sub', 'Gerakan Orang Tua Asuh Cegah Stunting') . ' ' . cms('inovasi_genting_tags', 'Kemitraan CSR, PMT Hewani, ASN Peduli')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-hands-holding-child"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_genting_name', 'GENTING') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_genting_sub', 'Gerakan Orang Tua Asuh Cegah Stunting') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_genting_desc', 'Inovasi gotong royong yang menghimpun kepedulian ASN Pemkab Sleman, Baznas, BUMD, dan mitra BUMN (seperti Bank Mandiri) menjadi orang tua asuh balita stunting dengan menyalurkan bantuan PMT protein hewani intensif.') ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_genting_tags', 'Kemitraan CSR, PMT Hewani, ASN Peduli'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>

        <!-- Inovasi 2: AKS -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_aks_name', 'AKS (Audit Kasus Stunting)') . ' ' . cms('inovasi_aks_sub', 'Panel Evaluasi Kasus Medis Berisiko') . ' ' . cms('inovasi_aks_tags', 'Dokter Spesialis, Rekomendasi Klinis, Rujukan Kalurahan')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-user-doctor"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_aks_name', 'AKS (Audit Kasus Stunting)') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_aks_sub', 'Panel Evaluasi Kasus Medis Berisiko') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_aks_desc', 'Identifikasi komprehensif calon pengantin, ibu hamil, nifas, dan baduta stunting yang memiliki penyulit medis melalui sidang panel dokter spesialis anak (Sp.A), spesialis obgyn (Sp.OG), psikolog, dan nutrisionis klinis.') ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_aks_tags', 'Dokter Spesialis, Rekomendasi Klinis, Rujukan Kalurahan'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>

        <!-- Inovasi 3: DASHAT -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_dashat_name', 'DASHAT') . ' ' . cms('inovasi_dashat_sub', 'Dapur Sehat Atasi Stunting') . ' ' . cms('inovasi_dashat_tags', 'Pangan Lokal, Kampung KB, Gizi Seimbang')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-kitchen-set"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_dashat_name', 'DASHAT') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_dashat_sub', 'Dapur Sehat Atasi Stunting') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_dashat_desc', cmsRaw('inovasi_pos_gizi_desc', 'Pemberdayaan masyarakat di tingkat Kalurahan dan Kampung KB untuk pemenuhan gizi seimbang balita dan ibu hamil melalui pemanfaatan bahan pangan lokal Sleman yang terjangkau, bergizi tinggi, dan variatif.')) ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_dashat_tags', 'Pangan Lokal, Kampung KB, Gizi Seimbang'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>

        <!-- Inovasi 4: GAMBANG STUNTING -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_gambang_name', 'GAMBANG STUNTING') . ' ' . cms('inovasi_gambang_sub', 'Gerakan Ajak Menimbang Balita') . ' ' . cms('inovasi_gambang_tags', 'Door to Door, Cakupan D/S, Kader Aktif')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-weight-scale"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_gambang_name', 'GAMBANG STUNTING') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_gambang_sub', 'Gerakan Ajak Menimbang Balita') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_gambang_desc', 'Mobilisasi massal berbasis kalurahan untuk meningkatkan cakupan penimbangan balita bulanan (D/S) di seluruh Posyandu se-Sleman melalui penjemputan door-to-door oleh kader dan Tim Pendamping Keluarga (TPK).') ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_gambang_tags', 'Door to Door, Cakupan D/S, Kader Aktif'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>

        <!-- Inovasi 5: GETARTALA -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_getartala_name', 'GETARTALA') . ' ' . cms('inovasi_getartala_sub', 'Gerakan Tanggulangi Anemia Remaja') . ' ' . cms('inovasi_getartala_tags', 'Sekolah Sehat, TTD Rematri, Bebas Anemia')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-droplet"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_getartala_name', 'GETARTALA') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_getartala_sub', 'Gerakan Tanggulangi Anemia Remaja') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_getartala_desc', 'Intervensi pencegahan di hulu menyasar remaja putri di bangku SMP/SMA/SMK melalui skrining kadar hemoglobin (Hb) massal, edukasi nutrisi gizi seimbang, dan konsumsi mingguan Tablet Tambah Darah (TTD).') ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_getartala_tags', 'Sekolah Sehat, TTD Rematri, Bebas Anemia'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>

        <!-- Inovasi 6: PANDU TEMAN -->
        <div class="col-lg-4 col-md-6 inovasi-item-col" data-title="<?= htmlspecialchars(cms('inovasi_pandu_name', 'PANDU TEMAN') . ' ' . cms('inovasi_pandu_sub', 'ANC Terpadu Menuju Triple Eliminasi') . ' ' . cms('inovasi_pandu_tags', '25 Puskesmas, Triple Eliminasi, USG Terpadu')) ?>">
          <div class="inovasi-card-modern h-100">
            <div class="inovasi-card-header">
              <div class="inovasi-round-icon"><i class="fas fa-hospital-user"></i></div>
              <div>
                <h5 class="inovasi-card-name"><?= cms('inovasi_pandu_name', 'PANDU TEMAN') ?></h5>
                <div class="inovasi-card-sub"><?= cms('inovasi_pandu_sub', 'ANC Terpadu Menuju Triple Eliminasi') ?></div>
              </div>
            </div>
            <p class="inovasi-card-desc">
              <?= cmsRaw('inovasi_pandu_desc', cmsRaw('inovasi_pandu_teman_desc', 'Standar pelayanan Antenatal Care (ANC) komprehensif di 25 Puskesmas se-Sleman (pemeriksaan berkala minimal 6 kali, USG trimester 1 &amp; 3, konseling nutrisi, dan penapisan eliminasi HIV, Sifilis, Hepatitis B).')) ?>
            </p>
            <div class="inovasi-card-tags">
              <?php
              $tags = array_filter(array_map('trim', explode(',', cms('inovasi_pandu_tags', '25 Puskesmas, Triple Eliminasi, USG Terpadu'))));
              foreach ($tags as $t) { echo '<span class="tag-pill">' . htmlspecialchars($t) . '</span> '; }
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
