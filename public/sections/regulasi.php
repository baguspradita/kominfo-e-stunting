<?php
/**
 * Partial View: Dasar Hukum & 10 Regulasi Sleman JDIH
 * Section 3 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 3: DASAR HUKUM & REGULASI DAERAH SLEMAN
     ========================================================================= -->
<section id="regulasi-hukum" class="landing-section bg-light">
  <div class="container">
    <div class="section-subheading text-center mb-4 mb-lg-5">
      <span class="badge-sleman-subtle"><i class="fas fa-scale-balanced me-1"></i> <?= cms('regulasi_badge_header', 'JDIH Kabupaten Sleman') ?></span>
      <h3 class="mt-2 fw-bold text-navy"><?= cms('regulasi_title_header', '10 Payung Hukum &amp; Kebijakan Resmi Pemerintah Kabupaten Sleman') ?></h3>
      <p class="text-muted mx-auto" style="max-width: 800px;">
        <?= cmsRaw('regulasi_subtitle_header', 'Dasar hukum terintegrasi yang menjamin komitmen penganggaran daerah, penugasan kelembagaan TPPS, intervensi spesifik/sensitif, dan regulasi kewenangan tingkat Kalurahan.') ?>
      </p>
    </div>

    <!-- Regulasi Rujukan Nasional -->
    <div class="regulasi-card national-ref mb-4">
      <div class="row align-items-center">
        <div class="col-lg-9 col-md-8">
          <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
            <span class="badge bg-primary px-3 py-1 rounded-pill">Rujukan Nasional</span>
            <span class="regulasi-badge-type"><?= htmlspecialchars(!empty($_cms_reg_nasional['jenis_regulasi']) ? $_cms_reg_nasional['jenis_regulasi'] : 'Peraturan Presiden') ?></span>
          </div>
          <h5 class="regulasi-title text-navy"><?= htmlspecialchars($_cms_reg_nasional['nama_regulasi'] ?? 'Peraturan Presiden Republik Indonesia Nomor 72 Tahun 2021') ?></h5>
          <div class="regulasi-about"><strong>Tentang:</strong> <?= htmlspecialchars($_cms_reg_nasional['tentang'] ?? 'Percepatan Penurunan Stunting') ?></div>
          <p class="regulasi-desc text-muted mb-0">
            <?= htmlspecialchars($_cms_reg_nasional['ringkasan'] ?? 'Landasan hukum nasional utama yang mengamanatkan strategi 5 pilar percepatan penurunan stunting dan mengoordinasikan kementerian/lembaga bersama pemerintah daerah di seluruh Indonesia.') ?>
          </p>
        </div>
        <div class="col-lg-3 col-md-4 text-md-end mt-3 mt-md-0">
          <a href="<?= htmlspecialchars($_cms_reg_nasional['url_jdih'] ?? 'https://peraturan.bpk.go.id/Details/174964/perpres-no-72-tahun-2021') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-jdih">
            <i class="fas fa-external-link-alt me-1"></i> Buka JDIH BPK
          </a>
        </div>
      </div>
    </div>

    <!-- Grid Regulasi Sleman -->
    <div class="row g-4 regulasi-items-grid">
<?php if (!empty($_cms_reg_daerah)): ?>
  <?php foreach($_cms_reg_daerah as $reg): ?>
      <div class="col-lg-6 regulasi-item-col" data-title="<?= htmlspecialchars($reg['nama_regulasi'] . ' ' . $reg['tentang']) ?>">
        <div class="regulasi-card-sleman h-100">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="reg-number">#<?= htmlspecialchars($reg['nomor_urut']) ?></span>
            <span class="badge <?= htmlspecialchars(!empty($reg['badge_class']) ? $reg['badge_class'] : 'bg-primary-subtle text-primary') ?>">
                <?= htmlspecialchars(!empty($reg['jenis_regulasi']) ? $reg['jenis_regulasi'] : 'Peraturan') ?>
            </span>
          </div>
          <h6 class="reg-name"><?= htmlspecialchars($reg['nama_regulasi']) ?></h6>
          <div class="reg-about"><?= htmlspecialchars($reg['tentang']) ?></div>
          <p class="reg-summary">
            <?= htmlspecialchars($reg['ringkasan']) ?>
          </p>
          <?php if (!empty($reg['url_jdih'])): ?>
          <div class="reg-footer">
            <a href="<?= htmlspecialchars($reg['url_jdih']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success">
              <i class="fas fa-file-pdf me-1"></i> Buka Dokumen JDIH
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>
  <?php endforeach; ?>
<?php else: ?>
      <div class="col-12">
        <div class="alert alert-light border text-center py-4 text-muted">
          <i class="fas fa-folder-open fs-3 text-secondary mb-2 d-block"></i>
          Belum ada data regulasi daerah yang dipublikasikan.
        </div>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>
