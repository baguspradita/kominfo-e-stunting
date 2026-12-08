<?php
/**
 * public/stunting/kb-keguguran.php
 * View Modular: Data KB Pasca Keguguran
 */
$stuntingTabTitle = 'DATA KB PASCA KEGUGURAN';
$stuntingTabSub = 'Jumlah Pelayanan Peserta KB Baru Pasca Keguguran Berdasarkan Metode Kontrasepsi';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 8: DATA KB PASCA KEGUGURAN (ST97) -->
    <div id="tab-kb-keguguran" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectKbKeguguranYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectKbKeguguranYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js -->
                </select>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span id="kbKeguguranTableTitle">Tabel Data KB Pasca Keguguran Per Kapanewon</span>
            </div>
            <div class="stunting-table-container">
                <table id="tableKbKeguguran">
                    <thead id="theadKbKeguguran">
                        <!-- Header dinamis ST97 -->
                    </thead>
                    <tbody id="tbodyKbKeguguran">
                        <!-- Dynamic -->
                    </tbody>
                </table>
            </div>
            <!-- Placeholder saat data/kolom belum tersedia -->
            <div id="kbKeguguranPlaceholder" style="display:none; padding: 48px 0; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 12px;">📋</div>
                <p style="color: #6c757d; margin: 0;">Data KB Pasca Keguguran belum tersedia. Silakan input data melalui menu admin.</p>
            </div>
            <div class="stunting-chart-footnote" data-source-key="kb_keguguran">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
