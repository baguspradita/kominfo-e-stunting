<?php
/**
 * public/stunting/pendampingan-krs.php
 * View Modular: Cakupan Pendampingan KRS oleh TPK
 */
$stuntingTabTitle = 'CAKUPAN PENDAMPINGAN KRS OLEH TPK';
$stuntingTabSub = 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 5: PENDAMPINGAN KRS OLEH TPK -->
    <div id="tab-pendampingan-krs" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectPendampinganKrsYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectPendampinganKrsYear" class="stunting-select-control">
                    <!-- Populated by JS -->
                </select>
            </div>
        </div>

        <div class="stunting-kpi-grid">
            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Pendampingan Catin</span>
                    <div class="stunting-kpi-icon-badge text-danger"><i class="fa-solid fa-heart-circle-check"></i></div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKrsCatin">-</span>
                </div>
                <div class="stunting-kpi-sub" id="subKrsCatin">Sasaran: - | Damping: -</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Pendampingan Bumil</span>
                    <div class="stunting-kpi-icon-badge text-primary"><i class="fa-solid fa-person-pregnant"></i></div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKrsBumil">-</span>
                </div>
                <div class="stunting-kpi-sub" id="subKrsBumil">Sasaran: - | Damping: -</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Pendampingan Bufas</span>
                    <div class="stunting-kpi-icon-badge text-success"><i class="fa-solid fa-person-breastfeeding"></i></div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKrsBufas">-</span>
                </div>
                <div class="stunting-kpi-sub" id="subKrsBufas">Sasaran: - | Damping: -</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Pendampingan Baduta</span>
                    <div class="stunting-kpi-icon-badge text-warning"><i class="fa-solid fa-baby"></i></div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKrsBaduta">-</span>
                </div>
                <div class="stunting-kpi-sub" id="subKrsBaduta">Sasaran: - | Damping: -</div>
            </div>

            <div class="stunting-kpi-card">
                <div class="stunting-kpi-header-row">
                    <span class="stunting-kpi-title">Pendampingan Balita</span>
                    <div class="stunting-kpi-icon-badge text-info"><i class="fa-solid fa-child"></i></div>
                </div>
                <div class="stunting-kpi-value-row">
                    <span class="stunting-kpi-value" id="kpiKrsBalita">-</span>
                </div>
                <div class="stunting-kpi-sub" id="subKrsBalita">Sasaran: - | Damping: -</div>
            </div>
        </div>

        <div class="stunting-charts-grid-2">
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>Persentase Pendampingan Catin (%)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKrsCatin"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="tpk">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>Persentase Pendampingan Bumil (%)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKrsBumil"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="tpk">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>Persentase Pendampingan Bufas (%)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKrsBufas"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="tpk">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
            <div class="stunting-chart-card">
                <div class="stunting-chart-title">
                    <span>Persentase Pendampingan Baduta (%)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKrsBaduta"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="tpk">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
            <div class="stunting-chart-card" style="grid-column: 1 / -1;">
                <div class="stunting-chart-title">
                    <span>Persentase Pendampingan Balita (%)</span>
                </div>
                <div class="stunting-chart-container">
                    <canvas id="chartKrsBalita"></canvas>
                </div>
                <div class="stunting-chart-footnote" data-source-key="tpk">
                    <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
                </div>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span id="krsTableTitle">Tabel Rekapitulasi Sasaran dan Pendampingan KRS oleh TPK Per Kapanewon</span>
            </div>
            <div class="stunting-table-container">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle">Kapanewon</th>
                            <th colspan="3" class="text-center">Catin</th>
                            <th colspan="3" class="text-center">Bumil</th>
                            <th colspan="3" class="text-center">Bufas</th>
                            <th colspan="3" class="text-center">Baduta</th>
                            <th colspan="3" class="text-center">Balita</th>
                        </tr>
                        <tr>
                            <th class="text-center">Sasaran</th><th class="text-center">Damping</th><th class="text-center">%</th>
                            <th class="text-center">Sasaran</th><th class="text-center">Damping</th><th class="text-center">%</th>
                            <th class="text-center">Sasaran</th><th class="text-center">Damping</th><th class="text-center">%</th>
                            <th class="text-center">Sasaran</th><th class="text-center">Damping</th><th class="text-center">%</th>
                            <th class="text-center">Sasaran</th><th class="text-center">Damping</th><th class="text-center">%</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyPendampinganKrs">
                    </tbody>
                </table>
            </div>
            <div class="stunting-chart-footnote" data-source-key="tpk">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
