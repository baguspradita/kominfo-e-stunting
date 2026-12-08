<?php
/**
 * Partial View: Laporan TPPS & 8 Aksi Konvergensi
 * Section 6 dari 7 Landing Page Portal e-Stunting Sleman
 */
?>
<!-- =========================================================================
     SECTION 6: PUBLIKASI DOKUMEN & LAPORAN TPPS SLEMAN
     ========================================================================= -->
<section id="laporan-tpps" class="landing-section bg-white">
  <div class="container">
    <div class="tpps-publication-box p-4 p-lg-5 rounded-4 shadow-sm border">
      <div class="row mb-4">
        <div class="col-lg-10">
          <span class="badge-sleman-navy mb-2 d-inline-block">
            <i class="fas fa-file-shield me-1"></i> <?= cms('tpps_sk_badge', 'Keputusan Bupati Sleman No. 49.7/Kep.KDH/A/2023') ?>
          </span>
          <h3 class="fw-bold text-navy mb-2"><?= cms('tpps_judul', 'Dokumen Publikasi &amp; Laporan TPPS Kabupaten Sleman') ?></h3>
          <p class="text-muted mb-0">
            <?= cmsRaw('tpps_deskripsi', 'Tim Percepatan Penurunan Stunting (TPPS) Kabupaten Sleman menyajikan transparansi capaian 8 Aksi Konvergensi dan repositori laporan resmi yang dapat diunduh publik.') ?>
          </p>
        </div>
      </div>

      <!-- Tabel Unduhan Dokumen TPPS -->
      <div class="table-responsive bg-white rounded-3 border">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width: 50px;" class="text-center">No</th>
              <th>Nama Dokumen Laporan TPPS</th>
              <th style="width: 170px;">Tahun / Periode</th>
              <th style="width: 200px;">Penerbit / Sumber</th>
              <th class="text-center" style="width: 150px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
<?php if (!empty($_cms_dokumen)): ?>
  <?php $no=1; foreach($_cms_dokumen as $dok): ?>
            <tr>
              <td class="text-center font-monospace fw-bold"><?= $no++ ?></td>
              <td>
                <div class="fw-bold text-navy"><?= htmlspecialchars($dok['judul']) ?></div>
                <div class="small text-muted"><?= htmlspecialchars($dok['deskripsi']) ?></div>
              </td>
              <td><span class="badge-sleman-subtle"><?= htmlspecialchars($dok['tahun']) ?></span></td>
              <td class="small"><?= htmlspecialchars($dok['opd']) ?></td>
              <td class="text-center">
                <?php if(!empty($dok['file_path'])): ?>
                <a href="<?= htmlspecialchars($dok['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-download me-1"></i> Unduh PDF
                </a>
                <?php elseif(!empty($dok['url_eksternal'])): ?>
                <a href="<?= htmlspecialchars($dok['url_eksternal']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-external-link-alt me-1"></i> Buka Link
                </a>
                <?php else: ?>
                <a href="https://jdih.slemankab.go.id" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary" title="Buka portal arsip regulasi & publikasi resmi Sleman">
                  <i class="fas fa-file-lines me-1"></i> Buka Arsip
                </a>
                <?php endif; ?>
              </td>
            </tr>
  <?php endforeach; ?>
<?php else: ?>
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                <i class="fas fa-folder-open fs-3 text-secondary mb-2 d-block"></i>
                Belum ada dokumen publikasi TPPS yang tersedia.
              </td>
            </tr>
<?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
