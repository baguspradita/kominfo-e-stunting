<?php
/**
 * public/stunting/sasaran.php
 * View Modular: Faktor Resiko Stunting
 */
$stuntingTabTitle = 'FAKTOR RESIKO STUNTING';
$stuntingTabSub = 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 6: SASARAN RESIKO STUNTING -->
    <div id="tab-sasaran" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectSasaranYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectSasaranYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js dari tahun_aktif (ref_tahun), sama seperti tab lain -->
                </select>
            </div>
        </div>

        <div class="stunting-charts-grid-2">
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleSasaranKek">% Bumil KEK Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartSasaranKek"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="sasaran">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span id="titleSasaranAnemia">BUMIL ANEMIA Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartSasaranAnemia"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="sasaran">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>

            <div class="stunting-chart-card" style="grid-column: 1 / -1;">
                <div class="stunting-chart-title">
                    <span id="titleSasaranBblr">% BBLR Per Kapanewon</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartSasaranBblr"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="sasaran">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span id="sasaranTableTitle">Tabel Faktor Resiko Stunting Per Kapanewon</span>
            </div>
            <div class="stunting-table-container">
                <table id="tableSasaran">
                    <thead id="theadSasaran">
                        <!-- Header diisi ulang oleh dashboard-stunting.js sesuai tahun terpilih -->
                    </thead>
                    <tbody id="tbodySasaran">
                        <!-- Dynamic -->
                    </tbody>
                </table>
            </div>
            <div class="stunting-chart-footnote" data-source-key="sasaran">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
