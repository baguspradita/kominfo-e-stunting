<?php
/**
 * public/stunting/kapanewon.php
 * View Modular: Analisis Level Kapanewon
 */
$stuntingTabTitle = 'ANALISIS STUNTING TINGKAT KAPANEWON';
$stuntingTabSub = 'Data Pemantauan Stunting Berdasarkan 17 Kapanewon di Kabupaten Sleman';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 2: HALAMAN KAPANEWON -->
    <div id="tab-kapanewon" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectKapYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectKapYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js dari tahun_aktif (ref_tahun) -->
                </select>
            </div>
        </div>

        <div class="stunting-charts-grid-2">
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKapStunting">Jumlah Anak Stunting Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKapStunting"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kap_stunting">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKapPrev">Prevalensi Stunting (%) Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKapPrev"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kap_prev">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKapNew">Anak Stunting Baru Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKapNew"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kap_new">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleKapKrs">Keluarga Risiko Stunting (KRS) Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKapKrs"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kap_krs">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card" style="grid-column: 1 / -1;">
                <div class="stunting-chart-title">
                    <span id="titleKapPenimbangan">Cakupan Penimbangan Balita Posyandu (D/S) (%) Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKapPenimbangan"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="kap_penimbangan">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
