<?php
/**
 * public/stunting/determinan.php
 * View Modular: Faktor Determinan Stunting
 */
$stuntingTabTitle = 'DETERMINAN PENYEBAB STUNTING';
$stuntingTabSub = 'Faktor Determinan dan Risiko Stunting Berdasarkan Wilayah';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 4: DETERMINAN STUNTING -->
    <div id="tab-determinan" class="stunting-tab-page active">
        <?php if (!empty($_GET['focus']) && $_GET['focus'] === 'table'): ?>
        <style>
            .stunting-kpi-grid,
            .stunting-charts-grid-2 {
                display: none !important;
            }
        </style>
        <?php endif; ?>
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectDetYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectDetYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js dari tahun_aktif (ref_tahun) -->
                </select>
            </div>
            <div class="stunting-filter-group">
                <label for="selectDetKap">Pilih Kapanewon:</label>
                <select id="selectDetKap" class="stunting-select-control">
                    <option value="ALL">&#8212; Seluruh Sleman &#8212;</option>
                </select>
            </div>
        </div>

        <div id="detEmptyNotice" class="alert alert-info m-3" style="display:none" role="status">
            Belum ada data determinan untuk tahun <strong id="detEmptyYear"></strong>.
            Silakan isi lewat menu <strong>Input Matriks Stunting</strong> (matriks DETERMINAN STUNTING PER KALURAHAN / ST94).
        </div>

        <div class="stunting-kpi-grid">
            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Anggota Merokok</span>
                    <div class="stunting-kpi-icon-badge">🚬</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiRokokVal">0</span>
                    <span class="stunting-kpi-trend" id="kpiRokokPct">0%</span>
                </div>
                <div class="stunting-kpi-sub">Ada anggota keluarga merokok di rumah</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Tanpa JKN / BPJS</span>
                    <div class="stunting-kpi-icon-badge">💳</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiJknVal">0</span>
                    <span class="stunting-kpi-trend" id="kpiJknPct">0%</span>
                </div>
                <div class="stunting-kpi-sub">Tidak memiliki jaminan kesehatan JKN</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Tanpa Jamban Sehat</span>
                    <div class="stunting-kpi-icon-badge">🚽</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiJambanVal">0</span>
                    <span class="stunting-kpi-trend" id="kpiJambanPct">0%</span>
                </div>
                <div class="stunting-kpi-sub">Belum memiliki jamban keluarga sehat</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Riwayat BBLR / KEK</span>
                    <div class="stunting-kpi-icon-badge">🤱</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKekVal">0</span>
                    <span class="stunting-kpi-trend" id="kpiKekPct">0%</span>
                </div>
                <div class="stunting-kpi-sub">Riwayat Ibu KEK / Berat Lahir Rendah</div>
            </div>
        </div>

        <div class="stunting-charts-grid-2">
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>8 Faktor Determinan Utama Stunting</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartDetUtama"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="determinan">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>4 Faktor Tambahan (Berdasarkan Jurnal)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartDetTambahan"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="determinan">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span>Tabel Rincian Faktor Determinan per Kalurahan</span>
            </div>
            <div class="stunting-table-container">
                <table id="tableDeterminan">
                    <thead>
                        <tr>
                            <th>Kapanewon</th>
                            <th>Kalurahan</th>
                            <th>Stunting</th>
                            <th>Anggota Merokok</th>
                            <th>Tanpa BPJS</th>
                            <th>Tanpa Jamban</th>
                            <th>Tanpa Air Bersih</th>
                            <th>Ibu KEK</th>
                            <th>Penyakit Penyerta</th>
                            <th>Riwayat BBLR</th>
                            <th>Asupan Inadekuat</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyDeterminan">
                        <!-- Dynamic -->
                    </tbody>
                </table>
            </div>
            <div class="stunting-chart-footnote" data-source-key="determinan">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
