<?php
/**
 * public/stunting/utama.php
 * View Modular: Ringkasan Utama & Peta Leaflet
 */
$stuntingTabTitle = 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN';
$stuntingTabSub = 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 1: HALAMAN UTAMA -->
    <div id="tab-utama" class="stunting-tab-page active">
        <?php if (!empty($_GET['focus']) && $_GET['focus'] === 'map'): ?>
        <style>
            .stunting-kpi-grid,
            #cardChartPrev3Yr {
                display: none !important;
            }
            @media (min-width: 769px) {
                .stunting-dashboard-wrapper #mapOverview {
                    height: 680px !important;
                }
            }
            @media (max-width: 768px) {
                .stunting-dashboard-wrapper #mapOverview {
                    height: 420px !important;
                }
            }
        </style>
        <?php endif; ?>
        <div class="stunting-kpi-grid">
            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Prevalensi Sleman (<span id="kabPrevTitleYear"></span>)</span>
                    <div class="stunting-kpi-icon-badge">📊</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kabPrevVal">-</span>
                    <span class="stunting-kpi-trend" id="kabPrevTrend"></span>
                </div>
                <div class="stunting-kpi-sub" id="kabPrevSub">Memuat data…</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Total Anak Stunting (<span id="kabTotalTitleYear"></span>)</span>
                    <div class="stunting-kpi-icon-badge">👶</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kabTotalVal">-</span>
                </div>
                <div class="stunting-kpi-sub" id="kabTotalSub">Usia 0-59 Bulan</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Stunting Baru (<span id="kabNewTitleYear"></span>)</span>
                    <div class="stunting-kpi-icon-badge">⚠️</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kabNewVal">-</span>
                </div>
                <div class="stunting-kpi-sub" id="kabNewSub"></div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Keluarga Risiko Stunting</span>
                    <div class="stunting-kpi-icon-badge">🏠</div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kabKrsVal">-</span>
                </div>
                <div class="stunting-kpi-sub" id="kabKrsSub"></div>
            </div>
        </div>

        <div class="stunting-chart-card" id="cardChartPrev3Yr">
            <div class="stunting-chart-title">
                <span>Prevalensi Stunting 3 Tahun Terakhir<span id="prev3YrTitleRange"></span></span>
            </div>
            <div class="stunting-chart-container">
                <canvas id="chartPrev3Yr"></canvas>
            </div>
            <div class="stunting-chart-footnote" data-source-key="ringkasan_utama">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span>Peta Sebaran Stunting Kabupaten Sleman</span>
                
                <div class="stunting-map-filter-toolbar">
                    <div class="stunting-filter-group">
                        <label for="selectMapLevel" style="font-size:0.8rem;">Level Map:</label>
                        <select id="selectMapLevel" class="stunting-select-control">
                            <option value="kapanewon">Tingkat Kapanewon</option>
                            <option value="kalurahan">Tingkat Kalurahan</option>
                        </select>
                    </div>

                    <div class="stunting-filter-group">
                        <label for="selectMapZoomKap" style="font-size:0.8rem;">Fokus Kapanewon:</label>
                        <select id="selectMapZoomKap" class="stunting-select-control">
                            <option value="ALL">&#8212; Seluruh Sleman &#8212;</option>
                        </select>
                    </div>

                    <button class="stunting-btn-action" id="btnResetMap">
                        ↩️ Reset Map
                    </button>
                </div>
            </div>

            <div class="stunting-map-container-card">
                <div id="mapOverview"></div>

                <div class="map-hover-info-panel" id="mapHoverPanel">
                    <h4 id="panelTitle">KABUPATEN SLEMAN</h4>
                    <table>
                        <tr><td>Prevalensi <span id="panelPrev23L"></span></td><td class="val" id="panelPrev23">-</td></tr>
                        <tr><td>Prevalensi <span id="panelPrev24L"></span></td><td class="val" id="panelPrev24">-</td></tr>
                        <tr><td>Prevalensi <span id="panelPrev25L"></span></td><td class="val" id="panelPrev25">-</td></tr>
                        <tr><td>Anak Stunting (<span id="panelStuntingL"></span>)</td><td class="val" id="panelStunting">-</td></tr>
                        <tr><td>Stunting Baru (<span id="panelNewL"></span>)</td><td class="val" id="panelNewStunting">-</td></tr>
                        <tr><td>Keluarga Risiko (KRS)</td><td class="val" id="panelKrs">-</td></tr>
                        <tr><td>Penimbangan Balita Posyandu (<span id="panelPenL"></span>)</td><td class="val" id="panelPenimbangan">-</td></tr>
                    </table>
                    <div class="hint-text" id="panelHint">💡 Ketuk atau sorot wilayah untuk lihat rincian</div>
                </div>
            </div>
            <div class="stunting-chart-footnote" data-source-key="peta">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
