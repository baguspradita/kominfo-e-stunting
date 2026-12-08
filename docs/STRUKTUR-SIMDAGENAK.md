# Struktur Project SIMDAGENAK (BaseFW) — Inventaris Folder, File & Menu

> Dokumen hasil investigasi repository `basefw-stunting` (migrasi SIMDAGENAK/SIGAS ke BaseFW) sebagai dasar penerapan **Sistem Informasi Stunting**.
> Tanggal: 15 September 2026

---

## 1. Gambaran Umum

Project ini adalah hasil **migrasi SIMDAGENAK** (Sistem Informasi Data Gender dan Anak Kab. Sleman, aplikasi lama "SIGAS") ke framework **BaseFW** (PHP + MySQL + jQuery AJAX + SPA + template Sneat).

- Referensi teknis: `docs/PRD.md` (PRD migrasi), `docs/LOG_MIGRASI.md` (log implementasi modul 1–26), `reports/system_analysis_simdagenak.pdf` (analisis sistem lama).
- Database dump:
  - `basefw.sql` — seed framework awal.
  - `simdagenak.sql` — dump DB `basefw` pasca migrasi framework (23 tabel, belum ada tabel bisnis SIGAS).
  - `basefw-sigas-export.sql` — dump lengkap termasuk **tabel bisnis SIGAS** (43 tabel) — ini acuan kondisi runtime saat ini.
- Stunting sudah mulai masuk: migrasi F1–F7 (`2026_09_14` s.d. `2026_09_20`), dashboard publik (F9, `2026_09_25`), `lib/StuntingViewData.php`, `tools/stunting/*`, dan aset `modules/Dashboard/dashboard-stunting.{js,css}`. **Belum ada modul admin Stunting tersendiri.**

---

## 2. Struktur Folder Root

```text
basefw-stunting/
├── app/                  # JS inti SPA framework
│   ├── main.js           # Bootstrap MyApp, CSRF header global
│   ├── module.js         # Router/load modul, MyApp.ajax, openModuleWindow
│   ├── dashboard.js      # Script halaman dashboard admin
│   ├── util.js, extend.jsgrid.js, login.js, s.js
├── assets/legacy/        # Aset warisan SIGAS (css/js/img lama, jQuery UI, DataTables legacy)
├── docs/                 # PRD.md, LOG_MIGRASI.md, Panduan Penggunaan SIGAS.pdf
├── home/                 # Landing/prototipe statis terpisah (assets, tabs.html)
├── img/                  # Gambar (logo, favicon, dashboard.png)
├── lib/                  # Library & kelas inti server
│   ├── server/           # class.os.php (session/auth/menu), class.database.php,
│   │                     # class.module.php (renderer sidebar menu), class.query.builder.php,
│   │                     # class.export.xls/html.php, class.html2pdf.php, config*.php
│   ├── Mustache/         # Templating engine
│   ├── tcpdf/            # Export PDF standar BaseFW
│   ├── phpexcel/         # Export Excel lama (fallback; modular baru pakai PhpSpreadsheet vendor)
│   ├── mpdf57, mpdf-7.0.0, pdfmerger/  # PDF legacy dari SIGAS
│   ├── StuntingViewData.php   # Builder payload STUNTING_DATA + GEOJSON (admin & publik)
│   ├── SettingsHelper.php     # Akses tabel settings (public_front_enabled, public_stunting_enabled, dll)
│   ├── Security.php, Captcha*.php, QrHelper.php, ApiClient.php
├── migrations/           # Migration SQL idempoten (dijalankan via tools/migrate.php)
├── modules/              # ★ Semua modul aplikasi (41 folder, daftar di §4)
├── plugins/              # Plugin UI warisan SIGAS (equation, highcharts, select2, jsgrid, dll)
├── public/               # Area publik tanpa login
│   ├── routes.php        # Peta route publik
│   ├── stunting.php      # ★ Halaman publik Dashboard Stunting
│   ├── data-gender.php   # Halaman publik Data Gender (hasil migrasi SIGAS)
│   ├── home.php, about.php, berita.php, post.php, tamu.php
│   └── js/               # stunting-dashboard.js, data-gender.js, post.js, tamu.js
├── reports/audit/        # Laporan audit lama (HTML/PDF)
├── storage/backups/      # Hasil backup database
├── template/
│   ├── sneat-1.0.0/      # ★ Template admin (dashboard.html = shell SPA + sidebar)
│   ├── smartadmin/       # Template lama SIGAS (arsip)
│   └── public/template.php  # Shell halaman publik
├── tools/
│   ├── migrate.php       # Runner migration (status | up | mark-applied)
│   ├── stunting/         # ★ Importer data stunting (StuntingExtractor/ImportRunner/Verifier,
│   │                     #   datasets/, source/)
│   ├── import-stunting.php  # CLI import data dashboard stunting
│   ├── generate_report.php, regression-crudgenerator.php
├── upload/, uploads/     # Folder upload file modul
├── index.php             # Front controller area publik
├── login.php / loginout.php / main.php / service.php / api.php
├── stunting-data.php     # ★ Endpoint JSON read-only dashboard stunting publik
├── public-service.php / public-export.php  # Endpoint publik data gender
├── export.php, download.php, _i.php
└── *.sql                 # Dump database (lihat §1)
```

---

## 3. Runtime Framework (Pola Wajib)

| Mekanisme | Penjelasan |
| --- | --- |
| SPA admin | `main.php` → render `template/sneat-1.0.0/dashboard.html` (Mustache) → `app/main.js` + `app/module.js` memuat modul via `_i` |
| Service call | `service.php?Module=X&option=Y&action=Z` → dispatch method `X_Y_Z` di `modules/X/X.php`, otorisasi via tabel `actions` + `group_has_actions`, CSRF via header `X-CSRF-Token` |
| Aksi publik | Whitelist `$PUBLIC_ACTIONS` di `service.php` (list, detail, listPrint, pdf, moduleList, actionList, sample, cekNomorHp, saveKunjungan, addComment) |
| Sidebar menu | Dibangun dari kolom `modules.menu` format `NNN;Nama Folder/`; urutan = prefix angka (reorder resmi di `migrations/2026_08_25_02_reorder_sidebar_menu.sql`) |
| Modul standar | `modules/NamaModule/` berisi `NamaModule.php + .js + .html + style.css` |
| API gateway | `api.php` → route di `modules/DataInteropApi/Config/routes.php`, API key via menu API Client |
| Migration | `php tools/migrate.php up`, file urut alfabet di `migrations/`, wajib idempoten & tanpa stored function |

---

## 4. Modul & Menu Bawaan

### 4.1 Menu Bawaan BaseFW (framework inti)

| Menu (kolom `modules.menu`) | Modul | Folder | Keterangan |
| --- | --- | --- | --- |
| `011;Dashboard/` | Dashboard | `modules/Dashboard/` | Dashboard admin (rekap instansi, log, PDF) |
| `020;Konten/` | Post | `modules/Post/` | Post/Berita + komentar publik |
| `040;Administrator/` | UserManagement | `modules/UserManagement/` | Kelola user |
| `040;Administrator/` | UserOtoritas | `modules/UserOtoritas/` | Grup & otoritas |
| `040;Administrator/` | UserInfo (window) | `modules/UserInfo/` | Profil user login |
| `040;Administrator/` | LogActivity | `modules/LogActivity/` | Audit log |
| `040;Administrator/` | LoginLock | `modules/LoginLock/` | Manajemen lock login |
| `040;Administrator/` | settingsAplikasi | `modules/settingsAplikasi/` | Setting berbasis DB |
| `040;Administrator/` | DatabaseBackup | `modules/DatabaseBackup/` | Backup/download/clean DB |
| `030;API Management/` | ApiClient / ApiRegistry / ApiLog | `modules/ApiClient|ApiRegistry|ApiLog/` | Manajemen API gateway |
| `050;Developer/` | CodeModule | `modules/CodeModule/` | Pendaftaran modul & action |
| `050;Developer/` | CrudGenerator | `modules/CrudGenerator/` | Generator CRUD (Type A) |
| `050;Developer/` | Setting | `modules/Setting/` | Setting teknis |
| `050;Developer/` | SampleModule / SampleUpload / SampleWindow | `modules/Sample*/` | Contoh template modul |
| — (publik) | PublicTamu | `modules/PublicTamu/` | Form tamu publik (`/tamu`) |
| — | DataInteropApi | `modules/DataInteropApi/` | Config routes + Services API |

### 4.2 Menu Hasil Migrasi SIMDAGENAK/SIGAS (domain gender & anak)

| Menu | module_id | Folder | Tabel utama | Tipe port |
| --- | --- | --- | --- | --- |
| `010;Master Data/` | format-datagender | `modules/FormatData/` | `data_pilah*` | Manual |
| `010;Master Data/` | format-datagenderfix | `modules/FormatDatagenderFix/` | `data_pilah*` | Manual (read-only) |
| `010;Master Data/` | export-excel | `modules/ExportExcel/` | `data_pilah_cell` | Manual (PhpSpreadsheet) |
| `020;Rekap/` | rekap-matrik | `modules/RekapMatrik/` | `data_pilah` | Manual |
| `030;Manajemen Tabel/` | datapilah | `modules/DataPilah/` | `data_pilah`, `_baris`, `_kolom`, `_cell` | Manual (matrix engine) |
| `030;Manajemen Tabel/` | data-pilah-cell | `modules/DataPilahCell/` | `data_pilah_cell` | Manual |
| `030;Manajemen Tabel/` | verifikasi-data-matrix | `modules/VerifikasiDataMatrix/` | `data_pilah_verifikasi` | Manual |
| `030;Manajemen Tabel/` | settingstahun | `modules/SettingTahun/` | `ref_tahun` | CRUD |
| `033;Sistem Indikator/` | kategori | `modules/Kategori/` | `ref_kategori` | CrudGenerator |
| `033;Sistem Indikator/` | aspek | `modules/Aspek/` | `ref_aspek` | CrudGenerator |
| `033;Sistem Indikator/` | sub-aspek | `modules/SubAspek/` | `ref_sub_aspek` | CrudGenerator |
| `033;Sistem Indikator/` | indikator | `modules/Indikator/` | `ref_indikator` | CrudGenerator + dropdown berjenjang |
| `033;Sistem Indikator/` | capaian-indikator | `modules/CapaianIndikator/` | `capaian_indikator`, `data_capaian_indikator` | Manual (capaian engine) |
| `033;Sistem Indikator/` | hitung-rumus (window) | `modules/HitungRumus/` | `operasi_math_query`, `json_rumus`, `canvas` | Manual + plugin equation |
| `033;Sistem Indikator/` | data-per-instansi | `modules/DataPerInstansi/` | `data_per_instansi` | Manual |
| `033;Sistem Indikator/` | data-umum-pertahun | `modules/DataUmumPertahun/` | `data_gender_umum` | Manual |
| `033;Sistem Indikator/` | data-urusan | `modules/DataUrusan/` | `tr_urusan` | CrudGenerator |
| `033;Sistem Indikator/` | sumber-data | `modules/SumberData/` | `sumber_data` | CRUD + input tahunan |
| `033;Sistem Indikator/` | instansi-sumberdata | `modules/InstansiSumberdata/` | `instansi_has_sumberdata` | Manual |
| `040;Administrator/` | user-instansi | `modules/UserInstansi/` | `user_has_instansi` | Manual |
| `040;Administrator/` | userunit | `modules/UserUnit/` | `user_has_unit`, `ref_instansi` | Manual |
| — (nonaktif) | skpd-has-indikator | (dihapus dari menu, `2026_08_10_01`) | `instansi_has_indikator` | pengganti: `skpd-indikator` |

> Catatan: folder `modules/SkpdIndikator/`, `TambahKolom/`, `EntryDataPilah/`, `DataPilahBaris/`, `DataPilahKolom/` tercatat di LOG_MIGRASI namun tidak ada di working tree saat ini — cek ulang sebelum dipakai. Modul lama SIGAS yang **dibuang**: chat (`message*`), registrasi publik (`member`), tabel sampah (`tmp_*`, `*_backup`, `*_old`).

### 4.3 Halaman Publik Bawaan (`public/routes.php`)

| Route | View | Status |
| --- | --- | --- |
| `/` dan `/home` | `public/stunting.php` | ★ **Dashboard Stunting kini menjadi home publik** |
| `/data-gender` | `public/data-gender.php` | Publik data gender (migrasi SIGAS) |
| `/berita`, `/berita/{slug}` | `public/berita.php`, `public/post.php` | CMS ringan |
| `/tamu` | `public/tamu.php` | Form tamu contoh |
| `/about` | `public/about.php` | Tentang |
| `/stunting-dashboard`, `/dashboard-stunting` | `public/stunting.php` | Alias dashboard stunting |
| `/stunting-data.php` (root) | Endpoint JSON read-only | Guard: `public_front_enabled` + `public_stunting_enabled` |

---

## 5. Fondasi Stunting yang Sudah Ada

### 5.1 Migration (tabel bisnis stunting)

| File | Isi |
| --- | --- |
| `2026_09_14_stunting_ref_wilayah.sql` | `ref_kapanewon`, `ref_kalurahan` (+`ref_bps_kalurahan`) |
| `2026_09_15_stunting_kabupaten_tahun.sql` | `stunting_kabupaten` (prevalensi, new_stunting, krs per tahun) |
| `2026_09_16_stunting_kapanewon_tahun.sql` | `stunting_kapanewon_tahun` (wide per tahun) |
| `2026_09_17_stunting_kalurahan_tahun.sql` | `stunting_kalurahan_tahun` (L/P, determinan) |
| `2026_09_18_stunting_determinan.sql` | `stunting_determinan` (rokok, JKN, sanitasi, dll per kalurahan) |
| `2026_09_19_stunting_tpk.sql` | `stunting_tpk` (cakupan pendampingan TPK per kapanewon) |
| `2026_09_20_stunting_geojson.sql` | `stunting_geojson` (batas wilayah kapanewon/kalurahan) |
| `2026_09_25_public_stunting_dashboard.sql` | Setting `public_stunting_enabled` |

### 5.2 Komponen lain

- `lib/StuntingViewData.php` — builder payload `STUNTING_DATA`, `GEOJSON_KAP`, `GEOJSON_KAL` (mode sesi admin & apiCall publik).
- `tools/stunting/` + `tools/import-stunting.php` — import/re-import data dari dashboard sumber (ekstraktor, runner, verifier, datasets).
- `modules/Dashboard/dashboard-stunting.js` / `.css` — renderer chart + peta Leaflet (dipakai pane admin `#dash-tab-stunting` dan disalin 1:1 oleh `public/stunting.php`).
- `public/stunting.php` + `public/js/stunting-dashboard.js` — dashboard publik.

### 5.3 Celah yang kosong → **SUDAH DIIMPLEMENTASIKAN (16/09/2026)**

Lihat `docs/LAPORAN-PIVOT-STUNTING.md`: konten modul gender diganti data stunting lewat seed `ST91–ST95` di skema `data_pilah` (migration `2026_09_26_01`), publisher `tools/publish-stunting.php` / modul `StuntingPublikasi` (menu `035;Stunting/`, migration `2026_09_26_02`), sistem indikator terisi konten stunting (migration `2026_09_26_03`), aksi capaian/hitung-rumus dipulihkan (`2026_09_26_04`).

---

## 6. Konvensi Penting untuk Pengembangan Stunting

1. Modul admin: private by default lewat `service.php` + pola `admin_*` (`option=admin`), jangan pakai `PUBLIC_*` untuk ubah data.
2. Setiap action didaftarkan ke `actions` + `group_has_actions` (grup `admin`) lewat migration idempoten.
3. UI ikuti Sneat: `card`, `form-label`, `form-control`, `form-select`, `btn-sm`, ikon Boxicons; hindari pola lama `box/panel/fa-*`.
4. Data stunting per wilayah sebaiknya diberi guard unit/otoritas mengikuti pola `getUserUnitData()` bila diperlukan.
5. Endpoint read-only publik: daftarkan ke whitelist `$PUBLIC_ACTIONS` di `service.php` atau buat endpoint standalone berpola `stunting-data.php` (guarded `SettingsHelper`).
6. Perubahan skema → file baru di `migrations/` (tanpa stored function, `CREATE TABLE IF NOT EXISTS`, `INSERT ... WHERE NOT EXISTS`).
