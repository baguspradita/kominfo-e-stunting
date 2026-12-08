<?php
/**
 * public/stunting/kalurahan.php
 * View Modular: Analisis Level Kalurahan
 */
$stuntingTabTitle = 'ANALISIS STUNTING TINGKAT KALURAHAN';
$stuntingTabSub = 'Peta dan Data Stunting Berbasis Kalurahan di Kabupaten Sleman';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 3: HALAMAN KALURAHAN -->
    <div id="tab-kalurahan" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectKalKap">Pilih Kapanewon:</label>
                <select id="selectKalKap" class="stunting-select-control">
                    <!-- Dynamic -->
                </select>
            </div>
            <div class="stunting-filter-group">
                <label for="selectKalYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectKalYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js dari tahun_aktif (ref_tahun) -->
                </select>
            </div>
        </div>

        <div class="stunting-charts-grid-2">
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKalStunting">Anak Stunting per Kalurahan</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKalStunting"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kal_stunting">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKalPrev">Prevalensi Stunting (%) per Kalurahan</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKalPrev"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kal_prev">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKalNew">Stunting Baru per Kalurahan</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKalNew"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kal_new">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKalKrs">Keluarga Risiko Stunting (KRS) per Kalurahan</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKalKrs"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kal_krs">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card" style="grid-column: 1 / -1;">
                <div class="stunting-chart-title">
                    <span id="titleKalPenimbangan">Cakupan Penimbangan Balita Posyandu (D/S) (%) per Kalurahan</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKalPenimbangan"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kal_penimbangan">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span id="titleTableKal">Tabel Rincian Kalurahan</span>
            </div>
            <div class="stunting-table-container">
                <table id="tableKalurahan">
                    <thead>
                        <tr id="tableKalurahanHead">
                            <!-- Header diisi ulang oleh dashboard-stunting.js sesuai tahun aktif (ref_tahun) -->
                            <th>Kalurahan</th>
                            <th>Stunting</th>
                            <th>Prevalensi (%)</th>
                            <th>Stunting Baru</th>
                            <th>Jumlah KRS</th>
                            <th>Penimbangan Balita Posyandu (%)</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKalurahan">
                        <!-- Dynamic -->
                    </tbody>
                </table>
            </div>
            <div class="stunting-chart-footnote" data-source-key="kal_tabel">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
