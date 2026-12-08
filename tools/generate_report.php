<?php
/**
 * tools/generate_report.php
 * Generate PDF "System Analysis Report" untuk project SIMDAGENAK (BaseFW, sistem data gender nasional).
 * Memakai TCPDF (lib/tcpdf) — standar BaseFW, sudah patuh PHP 8.2.
 *
 * Cara pakai:  php tools/generate_report.php
 * Output      : reports/system_analysis_simdagenak.pdf
 */
require_once dirname(__DIR__) . '/lib/tcpdf/tcpdf.php';

$pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('SIMDAGENAK');
$pdf->SetTitle('System Analysis Report - SIMDAGENAK');
$pdf->SetSubject('Arsitektur & Modul BaseFW');
$pdf->SetMargins(15, 20, 10);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);
$pdf->SetAutoPageBreak(true, 25);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$bg = '#f4f6f9';

$html = '<html><head><style>
  body { font-family: "helvetica", "dejavusans", sans-serif; font-size: 9.5pt; color: #222; line-height: 1.45; }
  h1 { font-size: 18pt; color: #1e3a8a; border-bottom: 2px solid #696cff; padding-bottom: 5px; }
  h2 { font-size: 13pt; color: #1e3a8a; border-bottom: 1px solid #c3c4ff; padding-bottom: 3px; margin-top: 16px; }
  h3 { font-size: 10.5pt; color: #3730a3; margin-bottom: 2px; }
  table { border-collapse: collapse; width: 100%; margin: 5px 0; font-size: 8.5pt; }
  th, td { border: 1px solid #cbd5e1; padding: 4px 5px; vertical-align: top; }
  th { background: #eef0ff; color: #3730a3; font-weight: 700; }
  tr:nth-child(even) td { background: #f8fafc; }
  .pill { display:inline-block; padding:1px 6px; border-radius:999px; font-size:7.5pt; }
  .ok { background:#dcfce7; color:#166534; }
  .wip { background:#fef9c4; color:#854d0e; }
  .dead { background:#fee2e2; color:#991b1b; }
  .sample { background:#fce7ff; color:#8522a8; }
  code { background:#f1f5f9; padding:0 3px; border-radius:3px; font-size:8pt; color:#be123c; }
  .note { font-size:8pt; color:#555; font-style:italic; }
  ul { margin:2px 0 2px 16px; padding:0; }
  li { margin:1px 0; }
  .sec { page-break-inside: avoid; }
</style></head><body>';

function sec($t){ return '<h2>'.$t.'</h2>'; }
function sub($t){ return '<h3>'.$t.'</h3>'; }

$html .= '<h1>System Analysis Report</h1>';
$html .= '<h3>Projek: SIMDAGENAK — Sistem Informasi Data Gender Nasional (DAGENAK Kab. Sleman)</h3>';
$html .= '<p class="note">Framework: BaseFW (Mustache templating, DataTables 1.10.x, Bootstrap 5 "sneat-1.0.0"). Database aplikasi: MySQL. Dua layer DB: <code>dbFw*</code> (framework) vs <code>dbData*</code> (data bisnis). Routing tunggal via <code>service.php?Module=.&option=.&action=.</code> (atau <code>?_init=.</code> untuk load modul). Dokumen ini mensummary arsitektur, tiap modul (tujuan, fitur, tabel, status), skema DB, dan aksi terdaftar.</p>';
$html .= '<p class="note">Tanggal laporan: '.date('d/m/Y H:i').'</p>';

// ============================================================
$html .= sec('1. Ikhtisar & Arsitektur Framework BaseFW');
$html .= '<div class="sec">';
$html .= '<ul>
<li><b>Alur request:</b> browser (DataTables ajax / MyApp.ajax) &rarr; <code>service.php?Module=X&option=admin&action=...</code>. service.php memetakan <code>$method = option."_action"</code> (mis. <code>admin_list</code>), require <code>modules/X/X.php</code>, verifikasi CSRF + <code>actions</code> terdaftar + <code>isAllowed</code> (group_has_actions &cup; user_has_actions), lalu panggil method.</li>
<li><b>Inisialisasi modul:</b> <code>MyApp.openModule(moduleId)</code> &rarr; <code>service.php?_init=moduleId</code> (CSRF wajib) &rarr; <code>Module::checkOtoritas</code> &rarr; kirim template <code>modules/X/X.html</code> + data modul; lalu load <code>X.js</code> (cache:false) dan panggil <code>MyApp.renderMainTpl()</code> + <code>initTable()</code>.</li>
<li><b>DataTables server-side pattern:</b> POST <code>service.php</code> dengan <code>{Module, option:"admin", action:"list", draw, start, length, search[value]}</code>. <code>admin_list</code> memakai <code>createQueryParams($sql, params)</code> (binding <code>:nama</code>) &rarr; <code>buildSqlSearchingCriteria</code> (LIKE) &rarr; <code>LIMIT start,length</code>.</li>
<li><b>CSRF:</b> token dari <code>&lt;meta name="csrf-token"&gt;</code> (main.php), dikirim lewat header <code>X-CSRF-Token</code> via <code>$.ajaxSetup.beforeSend</code> (app/main.js). Dilewati utk route <code>PUBLIC</code> whitelabel.</li>
<li><b>Sesi:</b> berbasis DB tabel <code>sessions</code> (bukan PHP $_SESSION), cookie <code>COOKIE_KEY=basefw-base-key</code>; valid bila <code>NOW() &lt; time_logout AND logout_status IS NULL</code>; tiap request menggeser <code>time_logout = NOW() + session_idle_timeout_minutes (90)</code>.</li>
<li><b>Permission:</b> grup &rarr; <code>group_has_users</code>; aksi &rarr; <code>group_has_actions</code> (basis isAllowed) + <code>user_has_actions</code> (override).</li>
<li><b>Export stream:</b> <code>export_type=stream</code> &rarr; INSERT <code>tm_export</code> &rarr; balas filename <code>export.php?id_export=N</code> (TCPDF PDF / PhpSpreadsheet Excel).</li>
<li><b>Framework CSS/JS:</b> sneat-1.0.0, legacy DataTables/jsgrid/select2/equation, plus <code>basefw-sneat.css</code> berisi custom (pagination, toolbar, shim jQuery 3.x size/andSelf).</li>
</ul>';
$html .= '<h3>Helper DB penting</h3><ul>
<li><code>createQueryParams($sql,$allParams)</code>: baca placeholder <code>:\w+</code> di SQL, hanya kirim yang ada pasangannya; <b>fatal die</b> bila ada placeholder tanpa nilai. Key must exact match (tanpa <code>:</code>). Bug: key <code>:search_</code> (dgn <code>:</code>) gagal.</li>
<li><code>dbDataSelectAndReturnAll($sql,$params,$returnAsArray=true)</code>: MySQL <code>fetchAll(PDO::FETCH_OBJ)</code>; jika <code>returnAsArray=false</code> kirim <b>JSON string</b> <code>{success,total,result}</code>; 0 baris &rarr; <code>success:false</code>.</li>
<li><code>dbDataGetValue($sql,$params)</code>: <code>fetchColumn()</code> &rarr; <b>kembalikan false</b> bila tak ada baris (bukan null) — sumber bug nilai literal "false" di admin_list CapaianIndikator.</li>
<li><code>objKeysToLower</code>: lowercase key object (wajib di jalur Oracle; MySQL dibiarkan).</li>
</ul></div>';

// ============================================================
$html .= sec('2. Modul Sistem & API');
$html .= '<table><tr><th>Modul</th><th>Tujuan / Fitur</th><th>Tabel DB</th><th>Aksi (method)</th><th>Status</th></tr>';
$html .= '<tr><td>Dashboard</td><td>Halaman beranda; render menu navigasi modul via <code>Module::get_user_modules</code>; highlight sidebar (setActiveMenu)</td><td>modules, groups, sessions</td><td>dashboard_view</td><td>prod</td></tr>';
$html .= '<tr><td>UserManagement</td><td>Manajemen grup & user; form user/grup add/edit/delete, reset password &amp; password check, assign unit, import bulk</td><td>users, groups, group_has_users, user_has_unit, user_has_instansi, log_login_failed</td><td>group_list, user_list, user_unitList, user_available, group_add, group_edit, group_delete, user_addExisting, user_add, user_edit, user_password, user_checkPassword, user_delete</td><td>prod</td></tr>';
$html .= '<tr><td>UserInfo</td><td>Profil akun login: lihat &amp; simpan data pribadi, ganti password (verify current), cek kekuatan password</td><td>users</td><td>userinfo_getDataUser, userinfo_saveProfile, userinfo_savePassword, userinfo_checkPassword</td><td>prod</td></tr>';
$html .= '<tr><td>UserInstansi</td><td>Mengaitkan user ke instansi; pilih instansi via checkbox</td><td>user_has_instansi, ref_instansi</td><td>admin_userList, admin_list, admin_listPrint, admin_tampilCheckbox, admin_tambahkan, admin_delete, admin_add, admin_update, admin_delInstansi, admin_pdf</td><td>prod</td></tr>';
$html .= '<tr><td>UserUnit</td><td>Mengaitkan user ke unit kerja</td><td>user_has_unit, reff_unit_kerja</td><td>admin_userList, admin_list, admin_list2, admin_tambahkan, admin_delete, admin_pdf</td><td>prod</td></tr>';
$html .= '<tr><td>UserOtoritas</td><td>(file .php kosong — <i>no implementation</i>)</td><td>-</td><td>-</td><td class="dead">mati (stub kosong)</td></tr>';
$html .= '<tr><td>Setting</td><td>Pengaturan global via tabel <code>settings</code>; list & CRUD setting (kunci/nilai/ket)</td><td>settings</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>prod</td></tr>';
$html .= '<tr><td>settingsAplikasi</td><td>Buka/menyimpan setting aplikasi publik (captcha, front, dsb.) via SettingsHelper; ada endpoint PUBLIC</td><td>settings</td><td>settings_get, settings_save, PUBLIC_list, settings_list, PUBLIC_listPrint, settings_listPrint, PUBLIC_add, settings_add, PUBLIC_update, settings_update, PUBLIC_delete, settings_pdf</td><td>prod</td></tr>';
$html .= '<tr><td>LogActivity</td><td>Lihat riwayat aktivitas user & daftar sesi aktif; non-aktif sesi (force logout)</td><td>log_activity, sessions</td><td>session_list, log_list</td><td>prod</td></tr>';
$html .= '<tr><td>LoginLock</td><td>Daftar &amp; reset/akukan pemblokiran login gagal (lockout berdasar log_login_failed)</td><td>log_login_failed</td><td>lock_list, lock_reset, lock_clearExpired</td><td>prod</td></tr>';
$html .= '<tr><td>DatabaseBackup</td><td>Backup DB (dump) + download file; kirim email notifikasi (SMTP)</td><td>backup_database</td><td>backup_list, table_list, backup_run, backup_delete, backup_clean, backup_download</td><td>prod</td></tr>';
$html .= '<tr><td>CodeModule</td><td>Inspeksi/kelola modul & aksi; generate class/template CRUD</td><td>modules, actions</td><td>module_list, action_list, insert_module, insert_action, module_edit, action_edit, module_delete, action_delete</td><td>prod</td></tr>';
$html .= '<tr><td>CrudGenerator</td><td>Generator kode modul CRUD (HTML+JS+PHP) dari tabel; <b>alat developer</b> (<code>menu=Developer/</code>)</td><td>modules, actions</td><td>generator_getModul, generator_getTable, PUBLIC_list, PUBLIC_detail, generator_generate</td><td class="wip">dev-only</td></tr>';
$html .= '<tr><td>Post</td><td>Blog/post publik + komentar (CMS statis); admin & PUBLIC</td><td>posts, post_comments</td><td>post_list, post_get, post_save, post_delete, post_settings, post_settings_save, post_comments, post_comment_update, post_comment_delete, commentsEnabled, publicPosts, publicPostBySlug, publicComments, PUBLIC_list, PUBLIC_detail, PUBLIC_addComment</td><td>prod</td></tr>';
$html .= '<tr><td>ApiClient</td><td>Kelola klien API & token (API gateway); log tiap aksi klien</td><td>api_clients</td><td>client_list, client_create, client_update, client_regenerate, log_list</td><td>prod</td></tr>';
$html .= '<tr><td>ApiLog</td><td>Lihat log akses API (request log & ringkasan)</td><td>api_access_logs</td><td>log_list, log_summary</td><td>prod</td></tr>';
$html .= '<tr><td>ApiRegistry</td><td>Manajemen registry rute API publik (DataInterop)</td><td>-</td><td>registry_list</td><td>prod</td></tr>';
$html .= '<tr><td>DataInteropApi</td><td>(file .php <i>missing</i> — hanya HTML; tidak ada logika)</td><td>-</td><td>-</td><td class="dead">mati (stub)</td></tr>';
$html .= '<tr><td>SampleModule</td><td>Contoh modul: list + edit data sample, + PUBLIC (moduleList/actionList) untuk demo</td><td>table sample (dummy)</td><td>sample_list, sample_edit, PUBLIC_moduleList, PUBLIC_actionList</td><td class="sample">sample</td></tr>';
$html .= '<tr><td>SampleUpload</td><td>Contoh unggah file</td><td>-</td><td>sampleupload_config, sampleupload_list, sampleupload_upload, sampleupload_delete</td><td class="sample">sample</td></tr>';
$html .= '<tr><td>SampleWindow</td><td>(file .php kosong)</td><td>-</td><td>-</td><td class="dead">mati (stub kosong)</td></tr>';
$html .= '<tr><td>PublicTamu</td><td>Buku tamu publik: cek nomor HP &amp; simpan kunjungan (buku tamu/botol) — PUBLIC</td><td>tamu, kunjungan</td><td>PUBLIC_cekNomorHp, PUBLIC_saveKunjungan</td><td>prod</td></tr>';
$html .= '</table>';
$html .= '<p class="note">Modul <b>DataInteropApi</b> dan <b>SampleWindow</b> tidak mempunyai file PHP implementasi → tidak berfungsi. <b>UserOtoritas</b> juga file kosong. <b>CrudGenerator</b> & <b>Sample*</b> hanya untuk developer/demo (disembunyikan bila bukan mode developer).</p></div>';

// ============================================================
$html .= sec('3. Modul Bisnis Data (Matriks Data Gender)');
$html .= '<table><tr><th>Modul</th><th>Tujuan / Fitur</th><th>Tabel DB</th><th>Aksi</th><th>Hub. Modul Lain</th></tr>';
$html .= '<tr><td>DataPilah</td><td>Buat & kelola "data pilah" (matriks) master: judul, instansi, header baris (default "Kecamatan/Wilayah"); generate 17 baris kecamatan otomatis; tombol Export PDF/Print/Print Preview; search via HAVING</td><td>data_pilah</td><td>21 aksi (admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_updateDataFormat, admin_pdf, dsb)</td><td>Dasar semua modul matriks; dijadikan oleh DataPilahBaris/Kolom/Cell; konsumsi FormatData/ExportExcel/Capaian</td></tr>';
$html .= '<tr><td>DataPilahBaris</td><td>CRUD baris matriks per data pilah</td><td>data_pilah_baris</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_getKodePilah, admin_pdf</td><td>DataPilah</td></tr>';
$html .= '<tr><td>DataPilahKolom</td><td>CRUD kolom dinamis matriks (header_kolom grup, nama_kolom L/P/L+P, tipe_kolom, urutan, aktif)</td><td>data_pilah_kolom</td><td>admin_list, admin_add, admin_update, admin_delete, admin_pdf</td><td>DataPilah; kolom dipakai pivot</td></tr>';
$html .= '<tr><td>DataPilahCell</td><td>CRUD sel nilai matriks (komposit tahun+kode_baris+kode_kolom+val)</td><td>data_pilah_cell</td><td>admin_list, admin_add, admin_update, admin_delete, admin_pdf</td><td>DataPilah (baris+kolom)</td></tr>';
$html .= '<tr><td>EntryDataPilah</td><td>Input/verifikasi nilai sel matriks (17 kecamatan &times; kolom) per tahun; dipakai operator</td><td>data_pilah_cell, data_pilah_verifikasi</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataEntry, admin_saveCell, admin_setVerif, admin_pdf</td><td>DataPilahBaris/Kolom/Cell; trigger HitungRumus (auto-sum L+P)</td></tr>';
$html .= '<tr><td>VerifikasiDataMatrix</td><td>Verifikasi / mode baca matrix: lihat nilai semua sel, toggle is_verified (kunci &times; sudah diverifikasi), export PDF/Print</td><td>data_pilah_cell, data_pilah_verifikasi</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_setVerif, admin_pdf</td><td>DataPilah; kunci pengejaran verifikasi</td></tr>';
$html .= '<tr><td>RekapMatrik</td><td>Rekap jumlah data_pilah (aktif=1) per instansi</td><td>data_pilah</td><td>admin_list, admin_listPrint, admin_pdf</td><td>DataPilah</td></tr>';
$html .= '<tr><td>DataPerInstansi</td><td>Lihat data gender per instansi (filter instansi+tahun)</td><td>data_pilah, data_pilah_cell, data_pilah_baris, data_pilah_kolom</td><td>admin_list, admin_instansi, admin_tahun</td><td>DataPilah, EntryDataPilah</td></tr>';
$html .= '<tr><td>DataUmumPertahun</td><td>Data umum/ringkasan per tahun per instansi</td><td>data_per_instansi, data_gender_umum</td><td>admin_list, admin_instansi, admin_tahun</td><td>DataPilah</td></tr>';
$html .= '<tr><td>TambahKolom</td><td>Tambah kolom dinamis ke matriks DataPilah (mis. kolom "Total" / kolom tahun baru)</td><td>data_pilah_kolom</td><td>admin_list, admin_getKodePilah, admin_add</td><td>DataPilahKolom</td></tr>';
$html .= '<tr><td>InstansiSumberdata</td><td>Mapping instansi &harr; sumber data (indikator sumber)</td><td>instansi_has_sumberdata, sumber_data, ref_instansi</td><td>admin_list, admin_listPrint, admin_sumber, admin_add, admin_update, admin_delete, admin_pdf</td><td>SumberData, CapaianIndikator</td></tr>';
$html .= '<tr><td>SumberData</td><td>CRUD master "sumber data" (variabel data gender: L, P, lahir, meninggal, dll.)</td><td>sumber_data</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>Indikator→has_sumberdata→SumberData (simbol a/b/c…)</td></tr>';
$html .= '</table>';
$html .= '<p class="note">Alur end-to-end: buat master <b>(Kategori&rarr;Aspek&rarr;SubAspek&rarr;Indikator, Instansi, Tahun)</b> &rarr; <b>DataPilah</b> (17 baris otomatis) &rarr; <b>DataPilahKolom/Cell/Baris</b> &rarr; <b>EntryDataPilah/Valuekasi &rarr; Verifikasi &rarr; HitungRumus → <b>CapaianIndikator</b> (rumus/kumulatif) &rarr; publik/ekspor.</p></div>';

// ============================================================
$html .= sec('4. Modul Bisnis Indikator (Capaian &amp; Laporan)');
$html .= '<table><tr><th>Modul</th><th>Tujuan / Fitur</th><th>Tabel DB</th><th>Aksi</th><th>Hub. Modul Lain</th></tr>';
$html .= '<tr><td>Kategori</td><td>CRUD master kategori (root hierarki indikator)</td><td>ref_kategori</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>dipakai Aspek, SubAspek, Indikator</td></tr>';
$html .= '<tr><td>Aspek</td><td>CRUD master aspek per kategori</td><td>ref_aspek</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>ref_kategori</td></tr>';
$html .= '<tr><td>SubAspek</td><td>CRUD master sub-aspek per aspek (dropdown Kategori+Aspek)</td><td>ref_sub_aspek</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>ref_kategori, ref_aspek</td></tr>';
$html .= '<tr><td>Indikator</td><td>CRUD master indikator (rantai kode kategori/aspek/sub-aspek, level, satuan)</td><td>ref_indikator</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>SumberData via indikator_has_sumberdata; CapaianIndikator; dropdown urusan level-1</td></tr>';
$html .= '<tr><td>CapaianIndikator</td><td>Manajemen indikator + nilai kumulatif (bulan 12) per tahun; dropdown Urusan (level 1); modal view per bulan (12 kolom); export PDF landscape</td><td>capaian_indikator, data_capaian_indikator, ref_tahun, ref_instansi, ref_indikator</td><td>9 aksi: admin_list, admin_listPrint, admin_tahun, admin_getUrusan, admin_add, admin_update, admin_delete, admin_listViewDataBulan, admin_pdf</td><td>HitungRumus (rumus), SettingTahun (tahun), Indikator (urusan/indikator)</td></tr>';
$html .= '<tr><td>HitungRumus</td><td>Compiler rumus simbolik &rarr; SQL executable; backfill data_capaian_indikator bulan 1–12; equation editor plugin legacy + shim jQuery 3.x</td><td>capaian_indikator, data_capaian_indikator, data_per_tahun, indikator_has_sumberdata, sumber_data</td><td>admin_list, admin_tahun, admin_updateRumus, admin_cekData, admin_pdf, admin_export</td><td>CapaianIndikator (operasi_math_query); equation plugin shim di dashboard.html</td></tr>';
$html .= '<tr><td>SkpdIndikator</td><td>Pemetaan indikator &harr; instansi (SKPD); dual DataTable tersedia/terpilih; perlu pilih instansi; kolom FK id_instansi</td><td>ref_indikator, ref_instansi, instansi_has_indikator</td><td>admin_list, admin_list_terpilih, admin_tambahkan, admin_update, admin_delete, admin_listPrint, admin_pdf (+ alias admin_admin_*)</td><td>Indikator, ref_instansi; dipakai laporan SKPD</td></tr>';
$html .= '<tr><td>ExportExcel</td><td>Ekspor matriks data_pilah ke XLSX (1 sheet per matriks aktif) per instansi+tahun</td><td>data_pilah, ref_tahun</td><td>admin_list (stub), admin_getDinas, admin_getTahun, admin_excel</td><td>DataPilah, SettingTahun</td></tr>';
$html .= '<tr><td>FormatData</td><td>Lihat &amp; edit matriks data_pilah per instansi/tahun (kolom via genQueryDataPilah/getCellValue); input nilai per sel</td><td>data_pilah, data_pilah_cell, ref_instansi, ref_tahun</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_updateDataFormat, admin_pdf</td><td>DataPilah, SumberData; port ke DataGenderFix & public</td></tr>';
$html .= '<tr><td>FormatDatagenderFix</td><td>Versi read-only FormatData (verifikasi); semua input readonly, tombol hapus/disable</td><td>data_pilah, data_pilah_cell, ref_instansi, ref_tahun</td><td>admin_list, admin_tahun, admin_instansi, admin_getDataFormat, admin_getVerifStatus, admin_pdf</td><td>FormatData, VerifikasiDataMatrix</td></tr>';
$html .= '<tr><td>SettingTahun</td><td>CRUD master tahun + tandai tahun aktif; dropdown tahun di semua modul</td><td>ref_tahun</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>Dipakai CapaianIndikator, ExportExcel, FormatData, EntryDataPilah, DataPerInstansi, DataUmumPertahun</td></tr>';
$html .= '<tr><td>DataUrusan</td><td>CRUD master urusan (satuan ukur)</td><td>tr_urusan</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>Dipakai capaian_indikator.id_urusan, data_pilah</td></tr>';
$html .= '</table>';
$html .= '<p class="note"><b>Dua engine kalkulasi (PRD):</b> <b>MatrixEngine</b> — pivot manual PHP (public-service.php show_data) menggantikan stored function <code>genQueryDataPilah</code>/<code>getCellValue</code>; <b>CapaianEngine</b> — nilai kumulatif desember via <code>coalesce(data_fix, rumus)</code> placeholder <code>paramtahun/parambulan</code> (HitungRumus). Catatan: modul admin FormatData/VerifikasiDataMatrix/FormatDatagenderFix masih memakai stored function SQL asli, belum diganti PHP.</p>';
$html .= '<p class="note"><b>Catatan migrasi skema:</b> skema migration (2026_08_04_01) lebih sederhana (tanpa kolom judul_data_pilah, instansi, header_baris, aktif, no_urut, id_instansi, dll). Live DB sudah disinkron ke skema SIGAS manual; tools/migrate.php dari DB kosong menghasilkan skema tak cocok dengan kode.</p></div>';

// ============================================================
$html .= sec('5. Skema Database (ringkasan)');
$html .= '<h3>Tabel sistem (basefw.sql)</h3>';
$html .= '<table><tr><th>Tabel</th><th>PK</th><th>Peran</th></tr>';
$html .= '<tr><td>modules</td><td>module_id</td><td>Registri modul (module_id, module folder, name, menu, active, onmenu)</td></tr>';
$html .= '<tr><td>actions</td><td>(module_id, action_id)</td><td>Registri aksi; action_id = nama method (admin_list)</td></tr>';
$html .= '<tr><td>groups</td><td>group_id</td><td>Grup user (admin, operator)</td></tr>';
$html .= '<tr><td>group_has_users</td><td>(group_id, user_id)</td><td>Keanggotaan user &rarr; grup</td></tr>';
$html .= '<tr><td>group_has_modules / group_has_actions</td><td>compound</td><td>Grant grup ke modul/aksi (basis isAllowed)</td></tr>';
$html .= '<tr><td>user_has_modules / user_has_actions</td><td>compound</td><td>Override grant per-user</td></tr>';
$html .= '<tr><td>users</td><td>user_id</td><td>Akun (username uniq, password bcrypt)</td></tr>';
$html .= '<tr><td>sessions</td><td>session_id</td><td>Sesi DB; time_logout; cookie basefw-base-key</td></tr>';
$html .= '<tr><td>settings</td><td>nama_setting</td><td>Konfigurasi (public_front_enabled, captcha_enabled, developer_mode_enabled, session_idle_timeout_minutes, dll)</td></tr>';
$html .= '<tr><td>log_activity / log_login_failed</td><td>auto</td><td>Audit trail & rekam gagal login (lockout)</td></tr>';
$html .= '<tr><td>tm_export</td><td>id_export</td><td>Parameter export sementara &rarr; export.php?id_export=N</td></tr>';
$html .= '<tr><td>posts / post_comments / tamu / kunjungan</td><td>auto</td><td>CMS (Post, PublicTamu)</td></tr>';
$html .= '</table>';

$html .= '<h3>Tabel bisnis + PK</h3>';
$html .= '<table><tr><th>Tabel</th><th>PK</th><th>UK unik kunci</th><th>Peran</th></tr>';
$html .= '<tr><td>ref_kategori</td><td>id</td><td>kode_kategori</td><td>Master kategori (root indikator)</td></tr>';
$html .= '<tr><td>ref_aspek</td><td>id</td><td>kode_aspek</td><td>Aspek per kategori</td></tr>';
$html .= '<tr><td>ref_sub_aspek</td><td>id</td><td>kode_sub_aspek</td><td>Sub-aspek per aspek</td></tr>';
$html .= '<tr><td>ref_indikator</td><td>id</td><td>kode_indikator</td><td>Indikator (nama, satuan, level)</td></tr>';
$html .= '<tr><td>ref_instansi</td><td>id</td><td>id_instansi</td><td>Master instansi/SKPD (31 baris)</td></tr>';
$html .= '<tr><td>ref_tahun</td><td>id</td><td>tahun</td><td>Tahun + aktif (11 baris)</td></tr>';
$html .= '<tr><td>tr_urusan</td><td>id</td><td>kode_urusan</td><td>Urusan (satuan ukur), 1 baris</td></tr>';
$html .= '<tr><td>sumber_data</td><td>id</td><td>kode_sumberdata</td><td>Variabel data (L/P/lahir/meninggal/dsb.)</td></tr>';
$html .= '<tr><td>indikator_has_sumberdata</td><td>id</td><td>-(kode_indikator,kode_sumberdata)</td><td>Pivot indikator&rarr;sumberdata + simbol_temp (a/b/c...) + offset_tahun</td></tr>';
$html .= '<tr><td>instansi_has_indikator</td><td>id</td><td>-(id_instansi,kode_indikator)</td><td>Mapping instansi&rarr;indikator (SKPD)</td></tr>';
$html .= '<tr><td>instansi_has_sumberdata</td><td>id</td><td>-(id_instansi,kode_sumberdata)</td><td>Mapping instansi&rarr;sumberdata</td></tr>';
$html .= '<tr><td>data_pilah</td><td>id</td><td>kode_data_pilah</td><td>Header matriks (judul, instansi, header_baris)</td></tr>';
$html .= '<tr><td>data_pilah_baris</td><td>id</td><td>kode_baris</td><td>Baris matriks (17 kecamatan)</td></tr>';
$html .= '<tr><td>data_pilah_kolom</td><td>id</td><td>kode_kolom</td><td>Kolom dinamis (header_kolom grup, tipe 0/jumlah)</td></tr>';
$html .= '<tr><td>data_pilah_cell</td><td>id</td><td>-(tahun,kode_baris,kode_kolom)</td><td>Sel nilai (val decimal)</td></tr>';
$html .= '<tr><td>data_pilah_verifikasi</td><td>id</td><td>-(kode_data_pilah,tahun)</td><td>Flag is_verified per matriks/tahun</td></tr>';
$html .= '<tr><td>capaian_indikator</td><td>id</td><td>kode_indikator</td><td>Definisi indikator capaian + operasi_math/json_rumus/canvas</td></tr>';
$html .= '<tr><td>data_capaian_indikator</td><td>id</td><td>-(kode_indikator,bulan,tahun)</td><td>Nilai bulanan + data_fix (kalkulasi)</td></tr>';
$html .= '<tr><td>data_per_tahun</td><td>id</td><td>-(kode_sumberdata,tahun,bulan)</td><td>Data mentah sumber per bulan</td></tr>';
$html .= '<tr><td>data_per_instansi / data_gender_umum / format_datagender / data_per_format</td><td>id</td><td>-</td><td>Vestigial (diimport, tidak/pakai)</td></tr>';
$html .= '</table>';
$html .= '<h3>Relasi (logis, tanpa FK constraint)</h3>
<ul><li>ref_kategori &rarr; ref_aspek (kode_kategori) &rarr; ref_sub_aspek (kode_aspek) &rarr; ref_indikator (kode_sub_aspek)</li>
<li>ref_indikator &rarr; indikator_has_sumberdata &rarr; sumber_data (simbol a,b,c…)</li>
<li>ref_instansi &rarr; instansi_has_indikator / instansi_has_sumberdata / user_has_instansi</li>
<li>data_pilah(kode_data_pilah) &rarr; data_pilah_baris / _kolom / _cell / _verifikasi</li>
<li>data_pilah_cell: komposit (tahun, kode_baris, kode_kolom); dipetakan via cellMap "kode_baris|kode_kolom"</li>
<li>capaian_indikator(kode_indikator) &rarr; data_capaian_indikator; operasi_math_query dipakai HitungRumus & CapaianIndikator</li></ul></div>';

// ============================================================
$html .= sec('6. Ringkasan Aksi Terdaftar per Modul Bisnis');
$html .= '<p class="note">Source: migrations 2026_08_06_* & 2026_08_08_* (+ alias admin_admin_* SkpdIndikator). Aksi lama ACTION_* di tabel <code>actions</code> tidak diproses service.php (hanya option admin + action admin_* berikut).</p>';
$html .= '<table><tr><th>Modul (module_id)</th><th># aksi</th><th>Aksi terdaftar</th><th>Catatan</th></tr>';
$html .= '<tr><td>data-pilah</td><td>21</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_saveDataPilah, admin_updateDataFormat, admin_exportPdf, admin_exportExcel, admin_pdf, admin_listPrint, admin_getKodePilah, admin_baris, admin_kolom, admin_cell, admin_add, admin_update, admin_delete, admin_viewBulan, admin_cekKode</td><td>CRUD + import/export matriks</td></tr>';
$html .= '<tr><td>data-pilah-baris</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_getKodePilah, admin_pdf</td><td>-</td></tr>';
$html .= '<tr><td>data-pilah-kolom</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>-</td></tr>';
$html .= '<tr><td>data-pilah-cell</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>-</td></tr>';
$html .= '<tr><td>entrydatapilah</td><td>7+</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataEntry, admin_saveCell, admin_setVerif, admin_pdf</td><td>input/verifikasi nilai sel</td></tr>';
$html .= '<tr><td>verifikasi-data-matrix</td><td>5+</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_setVerif, admin_pdf</td><td>read-only verifikasi</td></tr>';
$html .= '<tr><td>rekap-matrik</td><td>1</td><td>admin_list</td><td>rekap jumlah matriks per instansi</td></tr>';
$html .= '<tr><td>data-per-instansi</td><td>3</td><td>admin_list, admin_instansi, admin_tahun</td><td>lihat data per instansi</td></tr>';
$html .= '<tr><td>data-umum-pertahun</td><td>3+</td><td>admin_list, admin_instansi, admin_tahun</td><td>data umum/ringkasan per tahun</td></tr>';
$html .= '<tr><td>tambah-kolom</td><td>3</td><td>admin_list, admin_getKodePilah, admin_add</td><td>tambah kolom dinamis</td></tr>';
$html .= '<tr><td>instansi-sumberdata</td><td>7</td><td>admin_list, admin_listPrint, admin_sumber, admin_add, admin_update, admin_delete, admin_pdf</td><td>mapping instansi&rarr;sumber</td></tr>';
$html .= '<tr><td>sumber-data</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>master sumber data</td></tr>';
$html .= '<tr><td>capaian-indikator</td><td>9</td><td>admin_list, admin_listPrint, admin_tahun, admin_getUrusan, admin_add, admin_update, admin_delete, admin_listViewDataBulan, admin_pdf</td><td>capaian per tahun + kumulatif</td></tr>';
$html .= '<tr><td>hitung-rumus</td><td>6</td><td>admin_list, admin_tahun, admin_updateRumus, admin_cekData, admin_pdf, admin_export</td><td>compiler rumus + backfill</td></tr>';
$html .= '<tr><td>skpd-indikator</td><td>7+alias</td><td>admin_list, admin_list_terpilih, admin_tambahkan, admin_update, admin_delete, admin_listPrint, admin_pdf (alias admin_admin_*)</td><td>pemetaan indikator&rarr;instansi; 28 baris di DB termasuk alias (LOG 96)</td></tr>';
$html .= '<tr><td>export-excel</td><td>4</td><td>admin_list(stub), admin_getDinas, admin_getTahun, admin_excel</td><td>ekspor XLSX</td></tr>';
$html .= '<tr><td>format-datagender</td><td>6</td><td>admin_list, admin_instansi, admin_tahun, admin_getDataFormat, admin_updateDataFormat, admin_pdf</td><td>lihat/edit matriks</td></tr>';
$html .= '<tr><td>format-datagenderfix</td><td>5+</td><td>admin_list, admin_tahun, admin_instansi, admin_getDataFormat, admin_getVerifStatus, admin_pdf</td><td>read-only verifikasi</td></tr>';
$html .= '<tr><td>settingstahun</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>master tahun</td></tr>';
$html .= '<tr><td>aspek / sub-aspek / kategori / indikator / data-urusan</td><td>7</td><td>admin_list, admin_listPrint, admin_add, admin_update, admin_delete, admin_pdf</td><td>CRUD master (generator)</td></tr>';
$html .= '<tr><td>user-instansi / user-unit</td><td>9–10</td><td>admin_list, admin_listPrint, admin_userList, admin_tambahkan/admin_add, admin_update, admin_delete, admin_delInstansi, admin_pdf, ...</td><td>user&rarr;instansi/unit mapping</td></tr>';
$html .= '</table></div>';

// ============================================================
$html .= sec('7. Fitur / Modul / Aksi Tidak Berguna / Duplikat / Mati');
$html .= '<table><tr><th>No</th><th>Target</th><th>Masalah</th><th>Dampak</th><th>Rekomendasi</th></tr>';
$html .= '<tr><td>1</td><td>SkpdIndikator: admin_update, admin_listPrint, admin_pdf</td><td>Didaftarkan di migration 2026_08_08_04 (28 row termasuk alias) <b>tapi tidak ada method PHP dan tidak dipanggil JS</b></td><td>Aksi terdaftar tanpa implementasi — tak berguna, bisa menyesatkan</td><td>Hapus dari tabel actions/group_has_actions</td></tr>';
$html .= '<tr><td>2</td><td>FormatData: tombol "Simpan" (.btSimpanDataFormat)</td><td>Tidak ada handler klik di FormatData.js; admin_updateDataFormat ada di PHP tapi tidak pernah dipanggil dari UI</td><td>Fitur edit matriks tidak berfungsi</td><td>Beri handler klik yang panggil admin_updateDataFormat</td></tr>';
$html .= '<tr><td>3</td><td>UserOtoritas</td><td>File .php kosong (hanya __construct?</td><td>Tidak ada fitur</td><td>Hapus modul & menu (jika ada)</td></tr>';
$html .= '<tr><td>4</td><td>DataInteropApi</td><td>File .php tidak ada (hanya .html)</td><td>Tak berfungsi</td><td>Implementasikan atau hapus</td></tr>';
$html .= '<tr><td>5</td><td>SampleWindow</td><td>File .php kosong</td><td>Tak berfungsi</td><td>Hapus</td></tr>';
$html .= '<tr><td>6</td><td>format_datagender, data_per_format, data_per_instansi(1 row), data_gender_umum(0 row)</td><td>Diimport tapi tidak dirujung query modul mana pun</td><td>Orphan / vestigial</td><td>Tidak perlu dimigrasi kecil; tabel kosong bisa dihapus</td></tr>';
$html .= '<tr><td>7</td><td>data_pilah_kolom.jml_l/jml_p/jml_lp</td><td>Semua NULL (sisa skema lama SIGAS)</td><td>Vestigial kolom</td><td>Boleh dibiarkan (data import)</td></tr>';
$html .= '<tr><td>8</td><td>mapping_matrix_unit</td><td>Orphan penuh (modul mappingmatrixunit pernah di-rollback)</td><td>Tak dipakai</td><td>Hapus jika tidak dipakai</td></tr>';
$html .= '<tr><td>9</td><td>settingstahun (module_id)</td><td>Nama kecil/tanpa pemisah (vs folder SettingTahun) — berbeda dengan pola module_id lain</td><td>Konsistensi konvensi (masih berfungsi karena mapping eksplisit)</td><td>Opsional normalisasi</td></tr>';
$html .= '<tr><td>10</td><td>action_id legacy ACTION_* di tabel actions</td><td>Didaftarkan lewat SIGAS seed, tidak pernah dipanggil (router hanya option admin + action admin_*)</td><td>Baris dsb. di tabel aksi</td><td>Boleh dibersihkan; tidak genting</td></tr>';
$html .= '<tr><td>11</td><td>CrudGenerator, SampleModule, SampleUpload</td><td>Alat dev/demo (menu Developer/) — tidak tampil bila non-dev</td><td>Bukan modul bisnis</td><td>Simpan; sembunyikan di non-dev</td></tr>';
$html .= '</table>';
$html .= '<p class="note"><b>Catatan: "false" value bug</b> — CapaianIndikator sebelumnya menampilkan literal "false" di sel tahun kosong karena <code>dbDataGetValue</code> (fetchColumn) mengembalikan <code>false</code> dan cek hanya <code>!== null && !== ""</code>; sudah diperbaiki dengan menambahkan <code>!== false</code> (CapaianIndikator.php). Ini contoh bug lintas modul yang sama polanya (cek nilai tunggal dari DB).</p></div>';

$html .= '</body></html>';

$pdf->AddPage();
$pdf->writeHTML($html, true, 0, true, 0);
$out = dirname(__DIR__) . '/reports/system_analysis_simdagenak.pdf';
$pdf->Output($out, 'F');
echo "PDF generated: $out (" . number_format(filesize($out)) . " bytes)\n";
