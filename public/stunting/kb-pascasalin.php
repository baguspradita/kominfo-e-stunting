<?php
/**
 * public/stunting/kb-pascasalin.php
 * View Modular: Data KB Pasca Persalinan
 */
$stuntingTabTitle = 'DATA KB PASCA PERSALINAN';
$stuntingTabSub = 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi';
include __DIR__ . '/_header.php';
if ($stuntingPublicEnabled):
?>
    <!-- PAGE 7: DATA KB (ST96) -->
    <div id="tab-kb" class="stunting-tab-page active">
        <div class="stunting-filter-toolbar">
            <div class="stunting-filter-group">
                <label for="selectKbYear">Pilihan Periode / Tahun Data:</label>
                <select id="selectKbYear" class="stunting-select-control">
                    <!-- Opsi diisi oleh dashboard-stunting.js dari tahun_aktif -->
                </select>
            </div>
        </div>

        <div class="stunting-chart-card">
            <div class="stunting-chart-title">
                <span id="kbTableTitle">Tabel Data KB Pasca Persalinan Per Kapanewon</span>
            </div>
            <div class="stunting-table-container">
                <table id="tableKb">
                    <thead id="theadKb">
                        <!-- Header diisi oleh dashboard-stunting.js sesuai kolom ST96 -->
                    </thead>
                    <tbody id="tbodyKb">
                        <!-- Dynamic -->
                    </tbody>
                </table>
            </div>
            <!-- Placeholder saat data/kolom belum tersedia -->
            <div id="kbPlaceholder" style="display:none; padding: 48px 0; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 12px;">📋</div>
                <p style="color: #6c757d; margin: 0;">Data KB belum tersedia. Silakan input data melalui menu admin.</p>
            </div>
            <div class="stunting-chart-footnote" data-source-key="kb">
                <i class="fa-solid fa-database"></i> <span>Sumber data: <strong class="source-text">-</strong></span>
            </div>
        </div>
    </div>
<?php
include __DIR__ . '/_footer.php';
endif;
?>
