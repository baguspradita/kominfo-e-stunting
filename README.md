# Portal e-Stunting & Satu Data Kabupaten Sleman (BaseFW)

Platform portal informasi publik, sistem manajemen konten (CMS) modular, serta dashboard analitik dan pemetaan geospasial percepatan penurunan stunting Pemerintah Kabupaten Sleman berbasis **BaseFW** (PHP 8+, MySQL/MariaDB InnoDB, jQuery AJAX, Sneat Bootstrap 5, Leaflet GeoJSON, dan Chart.js).

---

## Daftar Isi

- [Ringkasan Proyek](#ringkasan-proyek)
- [Fitur Utama dan Modul](#fitur-utama-dan-modul)
  - [Portal Publik dan 7 Section Landing Page Dinamis](#portal-publik-dan-7-section-landing-page-dinamis)
  - [Dashboard Analitik dan Peta Geospasial Stunting](#dashboard-analitik-dan-peta-geospasial-stunting)
  - [7 Modul CMS Landing Page Modular](#7-modul-cms-landing-page-modular)
  - [Manajemen Data Stunting, Matriks, dan Penyesuaian Sistem](#manajemen-data-stunting-matriks-dan-penyesuaian-sistem)
  - [Modul Platform, Keamanan, dan API Gateway](#modul-platform-keamanan-dan-api-gateway)
- [Arsitektur dan Tech Stack](#arsitektur-dan-tech-stack)
  - [Alur Permintaan dan Live-Matrix](#alur-permintaan-dan-live-matrix)
  - [Stack Teknologi](#stack-teknologi)
  - [Pengelompokan Tabel Database](#pengelompokan-tabel-database)
- [Struktur Direktori Proyek](#struktur-direktori-proyek)
- [Instalasi dan Setup Lokal](#instalasi-dan-setup-lokal)
  - [Prasyarat Sistem](#prasyarat-sistem)
  - [Langkah Setup di Laragon](#langkah-setup-di-laragon)
  - [URL Akses Lokal dan Keamanan Awal](#url-akses-lokal-dan-keamanan-awal)
- [Panduan Penggunaan Sistem](#panduan-penggunaan-sistem)
- [Kontrol Keamanan dan Caching](#kontrol-keamanan-dan-caching)
- [Panduan Pengembangan BaseFW](#panduan-pengembangan-basefw)
- [Dokumentasi Teknis dan Utilitas CLI](#dokumentasi-teknis-dan-utilitas-cli)

---

## Ringkasan Proyek

Proyek `basefw-stunting` memodernisasi dan mengintegrasikan portal informasi publik serta sistem pengelolaan data terpilah stunting Kabupaten Sleman ke dalam arsitektur framework **BaseFW**:

1. **Dinamisasi Landing Page Publik**: Mengubah halaman awal yang semula statis menjadi **7 section landing page dinamis** yang seluruh konten teks, gambar slider banner, dokumen TPPS, regulasi hukum, berita, hingga status tampil banner CTA dikelola dari panel admin melalui **7 modul CMS mandiri**.
2. **Dashboard Geospasial & Analitik Live-Matrix**: Menyediakan **8 tampilan dashboard publik** berbasis peta interaktif Leaflet GeoJSON (17 Kapanewon dan 86 Kalurahan) serta grafik Chart.js yang membaca data langsung dari matriks (`data_pilah_cell`) melalui `lib/StuntingViewData.php`, dilengkapi validasi cache browser berbasis **ETag CRC32**.
3. **Migrasi Mesin Kalkulasi & Penyesuaian Operasional**: Mendukung pengelolaan matriks data terpilah, perhitungan rumus capaian indikator murni di PHP (`HitungRumus`, `CapaianIndikator`), penyesuaian periode **tahun dan semester** (`SettingTahun`), serta ekspor Excel/PDF.

---

## Fitur Utama dan Modul

### Portal Publik dan 7 Section Landing Page Dinamis

Halaman utama portal (`public/landing.php`) merender konten dari database melalui `lib/CmsHelper.php` dan dipecah menjadi 7 section modular di `public/sections/`:

| Urutan | File Section | Sumber Data | Fungsi Tampilan |
| :---: | :--- | :--- | :--- |
| 1 | `public/sections/hero.php` | `landing_banners` | Slider banner hero dinamis (gambar latar, badge, judul, subjudul, deskripsi, tombol CTA) |
| 2 | `public/sections/profil.php` | `landing_konten` | Definisi stunting, 3 fase 1.000 HPK, dan fakta klinis |
| 3 | `public/sections/regulasi.php` | `landing_regulasi`, `landing_konten` | Daftar payung hukum nasional dan daerah Sleman beserta tautan JDIH |
| 4 | `public/sections/inovasi.php` | `landing_konten` | Inovasi unggulan daerah (*PECAH RANTING*), 4 metrik statistik, dan inovasi kolaboratif |
| 5 | `public/sections/berita.php` | `landing_berita`, `landing_konten` | Menampilkan hingga 9 artikel kegiatan dan rilis pers terbaru yang berstatus aktif |
| 6 | `public/sections/tpps-publikasi.php` | `landing_dokumen`, `landing_konten` | Tabel unduhan dokumen laporan TPPS (file PDF/dokumen lokal atau tautan eksternal) |
| 7 | `public/sections/cta.php` | `landing_konten` | Banner ajakan ke Dashboard Geospasial dengan toggle visibilitas (`cta_tampil`) |

### Dashboard Analitik dan Peta Geospasial Stunting

Seluruh rute publik didefinisikan di `public/routes.php` dan dimuat secara asinkron lewat `public/js/stunting-dashboard.js` dari endpoint `stunting-data.php`:

| Rute Utama | Alias Rute | File View | Cakupan Informasi |
| :--- | :--- | :--- | :--- |
| `/dashboard` | `dashboard/utama`, `stunting` | `public/stunting/utama.php` | Ringkasan prevalensi kabupaten, peta tematik Leaflet GeoJSON, dan tren utama |
| `/dashboard/kapanewon` | `kapanewon` | `public/stunting/kapanewon.php` | Analisis dan perbandingan data stunting pada 17 Kapanewon Kabupaten Sleman |
| `/dashboard/kalurahan` | `kalurahan` | `public/stunting/kalurahan.php` | Peta dan rincian data stunting tingkat 86 Kalurahan |
| `/dashboard/determinan` | `determinan` | `public/stunting/determinan.php` | Faktor determinan dan risiko penyebab stunting berbasis wilayah |
| `/dashboard/pendampingan-krs` | `pendampingan-krs`, `tpk`, `rekap-tpk` | `public/stunting/pendampingan-krs.php` | Cakupan pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh TPK |
| `/dashboard/sasaran` | `sasaran-tpk`, `faktor-resiko` | `public/stunting/sasaran.php` | Data sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) |
| `/dashboard/kb-pascasalin` | `kb-pascapersalinan`, `kb` | `public/stunting/kb-pascasalin.php` | Pelayanan peserta KB baru pasca persalinan berdasarkan metode kontrasepsi |
| `/dashboard/kb-keguguran` | `kb-keguguran` | `public/stunting/kb-keguguran.php` | Pelayanan peserta KB baru pasca keguguran berdasarkan metode kontrasepsi |

Portal publik juga menyediakan halaman `/berita` (`public/berita.php` & `public/post.php`), `/about` (`public/about.php`), serta `/tamu` (`public/tamu.php` + `public-service.php`).

### 7 Modul CMS Landing Page Modular

Pengelolaan konten publik di panel admin dipisahkan ke 7 modul mandiri di bawah menu `015;CMS Landing Page/`:

| Modul | Folder Modul | Fungsi Utama |
| :--- | :--- | :--- |
| `CmsHero` | `modules/CmsHero/` | CRUD slide banner (`landing_banners`), upload gambar media/banner, pengaturan teks header, dan pengurutan otomatis (`reorderBanners()`) |
| `CmsProfil` | `modules/CmsProfil/` | Pengelolaan narasi definisi stunting serta konten 3 fase 1.000 HPK pada `landing_konten` |
| `CmsInovasi` | `modules/CmsInovasi/` | Pengelolaan teks inovasi daerah, 4 pilar program, target prevalensi, dan 6 inovasi kolaboratif |
| `CmsBerita` | `modules/CmsBerita/` | CRUD artikel berita portal, upload gambar thumbnail, serta pengaturan judul/subjudul seksi berita |
| `CmsDokumen` | `modules/CmsDokumen/` | CRUD berkas dokumen laporan TPPS (`.pdf`, `.doc`, `.docx`, `.xls`, `.xlsx`) atau link eksternal |
| `CmsRegulasi` | `modules/CmsRegulasi/` | CRUD produk hukum nasional dan daerah Sleman lengkap dengan pemetaan warna badge jenis regulasi dan tautan JDIH |
| `CmsFooter` | `modules/CmsFooter/` | Pengaturan banner CTA (termasuk toggle tampil/sembunyi `cta_tampil`), kontak instansi, media sosial, tautan OPD, disclaimer, dan copyright |

### Manajemen Data Stunting, Matriks, dan Penyesuaian Sistem

- **Pengelolaan Matriks & Wilayah**: `DataPilah`, `DataPilahCell`, `FormatData`, `FormatDatagenderFix`, `VerifikasiDataMatrix`, `RekapMatrik`, dan `StuntingWilayah` (mendukung pengisian otomatis 17 Kapanewon dan 86 Kalurahan sesuai kode BPS, impor/ekspor CSV, penguncian verifikasi sel, serta unggah GeoJSON).
- **Engine Capaian & Master Referensi**: `CapaianIndikator`, `HitungRumus`, `Aspek`, `SubAspek`, `Kategori`, `Indikator`, `SumberData`, `DataUrusan`, `InstansiSumberdata`, `DataPerInstansi`, `DataUmumPertahun`, dan `ExportExcel`.
- **Menu Penyesuaian & Arsip**:
  - `SettingTahun`: Pengaturan tahun dan **semester** aktif pada `ref_tahun`.
  - `Setting` & `settingsAplikasi`: Pengaturan global termasuk toggle portal publik (`public_front_enabled`, `public_stunting_enabled`), keamanan login, dan mode developer.
  - `StuntingPublikasi`: Pengambilan snapshot arsip opsional ke tabel `stunting_*` untuk kebutuhan arsip historis.

### Modul Platform, Keamanan, dan API Gateway

- **Dashboard Admin & Manajemen Akses**: `Dashboard`, `UserManagement`, `UserOtoritas`, `UserInfo`, `UserInstansi`, `UserUnit`.
- **Audit, Keamanan & Backup**: `LoginLock` (pembatasan gagal login), `LogActivity` (`sessions` & `log_activity`), `DatabaseBackup` (backup SQL terkompresi `.sql.gz`), `CodeModule`, `CrudGenerator`.
- **CMS Berita/Tamu & API Interop**: `Post`, `PublicTamu`, `DataInteropApi`, `ApiClient`, `ApiLog`, `ApiRegistry`.

---

## Arsitektur dan Tech Stack

### Alur Permintaan dan Live-Matrix

```text
+-------------------------------------------------------------------------+
|                              Client Browser                             |
+---------+---------------------------+-------------------------+---------+
          |                           |                         |
          | Portal Publik             | Admin SPA               | REST API
          v                           v                         v
+-------------------+       +-------------------+     +-------------------+
|     index.php     |       |     login.php     |     |      api.php      |
|  public/routes    |       |   loginout.php    |     |  DataInteropApi   |
|  public/landing   |       +---------+---------+     +---------+---------+
|  public/stunting  |                 |                         |
+----+---------+----+                 v                         |
     |         |            +-------------------+               |
     |         |            |     main.php      |               |
     |         |            | Sneat BS5 Shell   |               |
     |         |            +---+-----------+---+               |
     |         |                |           |                   |
     | JSON    | Export/Tamu    | AJAX      | Export            |
     | (ETag)  |                | X-CSRF    | (?id_export)      |
     v         v                v           v                   |
+-------------+--------+   +---------+ +----------+             |
|stunting-data.php     |   |service  | |export.php|             |
|public-service.php    |   |.php     | +----+-----+             |
|public-export.php     |   +----+----+      |                   |
+----------+-----------+        |           |                   |
           |                    +-----+-----+-------------------+
           v                          v
+-------------------------+   +---------------------------------+
|  lib/StuntingViewData   |   | lib/server/class.os.php         |
|  lib/CmsHelper.php      |   | lib/server/class.database.php   |
+------------+------------+   +----------------+----------------+
             |                                 |
             +----------------+----------------+
                              v
             +---------------------------------+
             |      MySQL / MariaDB (InnoDB)   |
             |      DB: basefw-stunting        |
             |  - CMS (landing_*)              |
             |  - Matriks (data_pilah_*)       |
             |  - Geospasial (stunting_geojson)|
             |  - RBAC, Audit, & API Gateway   |
             +---------------------------------+
```

### Stack Teknologi

| Lapisan | Teknologi | Peran di Sistem |
| :--- | :--- | :--- |
| **Backend Runtime** | PHP 8+ | PDO MySQL (`ATTR_EMULATE_PREPARES => false`), arsitektur modular OOP tanpa Composer |
| **Database** | MySQL 8.0+ / MariaDB (InnoDB) | Penyimpanan tunggal (`DB_FW_NAME` = `DB_DATA_NAME`) untuk CMS, matriks data, geospasial, dan RBAC |
| **Template Admin** | Sneat v1.0.0 (Bootstrap 5) | Antarmuka SPA admin di `template/sneat-1.0.0/` dengan Boxicons, DataTables 1.10.19, Select2, Mustache |
| **Portal Publik** | Bootstrap 5.3 + FontAwesome 6.4 | Landing page modular (`public/css/landing.css`) dan 8 halaman analitik stunting |
| **Visualisasi & Peta** | Chart.js 4.4.1, Highcharts JS, Leaflet.js 1.9.4 | Grafik tren/perbandingan indikator serta peta choropleth GeoJSON Kapanewon dan Kalurahan |
| **Dokumen & Ekspor** | TCPDF, mPDF, PHPExcel / PhpSpreadsheet | Ekspor laporan matriks dan dashboard ke format `.pdf` dan `.xlsx` |

### Pengelompokan Tabel Database

Skema database lengkap tersedia di `basefw-stunting.sql` dengan empat kelompok tabel utama:
- **Konten Landing Page (CMS)**: `landing_konten`, `landing_banners`, `landing_berita`, `landing_dokumen`, `landing_regulasi`.
- **Stunting & Referensi Wilayah**: `stunting_geojson`, `stunting_kabupaten`, `stunting_kapanewon_tahun`, `stunting_kalurahan_tahun`, `stunting_determinan`, `stunting_tpk`, `ref_kapanewon`, `ref_kalurahan`, `ref_tahun`.
- **Matriks Data Terpilah & Capaian**: `data_pilah`, `data_pilah_baris`, `data_pilah_kolom`, `data_pilah_cell`, `data_pilah_verifikasi`, `capaian_indikator`, `data_capaian_indikator`, `ref_kategori`, `ref_aspek`, `ref_sub_aspek`, `ref_indikator`, `ref_instansi`, `sumber_data`.
- **Platform, Keamanan & API**: `users`, `groups`, `modules`, `actions`, `group_has_*`, `user_has_*`, `sessions`, `settings`, `log_activity`, `log_login_failed`, `api_clients`, `api_access_logs`, `backup_database`, `schema_migrations`, `posts`, `post_comments`, `tamu`, `kunjungan`.

---

## Struktur Direktori Proyek

```text
basefw-stunting/
+-- .htaccess                  # Proteksi file sensitif (.sql, .env), nonaktifkan index, batasi akses lib/modules/tools
+-- api.php                    # Entry point REST API Gateway (DataInteropApi)
+-- basefw-stunting.sql        # Dump database lengkap (skema + dataset stunting + data CMS)
+-- basefw.sql                 # Dump skema dasar framework BaseFW
+-- download.php               # Handler unduhan berkas terproteksi
+-- export.php                 # Dispatcher ekspor PDF/Excel/HTML admin berbasis tm_export & CSRF
+-- index.php                  # Entry point portal publik (atau redirect ke login jika public_front_enabled=0)
+-- login.php                  # Halaman login admin dengan dukungan captcha
+-- loginout.php               # Autentikasi, lazy rehash MD5->bcrypt, lockout, session cookie, logout
+-- main.php                   # Shell utama Admin SPA (Sneat Bootstrap 5 + Mustache)
+-- public-export.php          # Endpoint ekspor Excel/PDF untuk area publik
+-- public-service.php         # Endpoint AJAX publik (Buku Tamu / layanan publik)
+-- service.php                # Router utama AJAX SPA (_init HTML modul & dispatch {option}_{action})
+-- stunting-data.php          # Endpoint JSON read-only dashboard stunting publik (dengan ETag CRC32)
+-- app/                       # Core JS SPA (main.js, module.js, dashboard.js, datatable-helper.js, util.js)
+-- assets/                    # Aset frontend dan vendor JS/CSS lokal
+-- docs/                      # Dokumentasi PRD, log migrasi, dan laporan teknis implementasi
+-- lib/                       # Helper inti (CmsHelper.php, StuntingViewData.php, SettingsHelper.php, Security.php,
|   |                            Captcha.php, QrHelper.php) & library pihak ketiga (Mustache, TCPDF, mPDF, PHPExcel)
|   +-- server/                # Konfigurasi (config.php, config.localhost.php) & core engine (class.os.php, class.database.php, dll.)
+-- migrations/                # 103 skrip migrasi SQL & PHP kronologis (Mei 2026 - Oktober 2026)
+-- modules/                   # 47 modul aplikasi (7 modul CMS, modul stunting/matriks, serta modul core platform)
+-- plugins/                   # Plugin UI tambahan (select2, mustache, jquery-validate, equation, dll.)
+-- public/                    # Router publik, landing.php, 7 sections/, 8 view stunting/, assets/images/, css/, js/
+-- storage/backups/database/  # Direktori penyimpanan arsip backup SQL terkompresi (.sql.gz)
+-- template/                  # Template UI: sneat-1.0.0/ (admin), public/ (portal publik), smartadmin/ (arsip)
+-- tools/                     # Utilitas CLI (migrate.php, import-stunting.php, publish-stunting.php, regression-crudgenerator.php)
+-- upload/                    # Penyimpanan berkas unggahan (landing-banners, landing-berita, landing-dokumen, landing-media)
```

---

## Instalasi dan Setup Lokal

### Prasyarat Sistem

- **PHP `8.x`** dengan ekstensi aktif: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, dan `zip`.
- **Database**: MySQL `8.0+` atau MariaDB yang mendukung fungsi window (`ROW_NUMBER() OVER (...)`).
- **Web Server**: Apache (Laragon) dengan `mod_rewrite` aktif agar aturan `.htaccess` berjalan penuh.

### Langkah Setup di Laragon

1. **Letakkan repositori di webroot Laragon**
   Tempatkan folder proyek pada direktori webroot (misal `C:\laragon\www\magang3\basefw-stunting`) atau arahkan Virtual Host Laragon ke root folder proyek.

2. **Buat dan impor database**
   - Untuk setup langsung lengkap dengan dataset stunting dan record CMS terbaru, buat database `basefw-stunting` di MySQL lalu impor `basefw-stunting.sql`:

   ```bash
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS \`basefw-stunting\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root basefw-stunting < basefw-stunting.sql
   ```

   - Untuk memeriksa status atau menjalankan migrasi tambahan lewat CLI:

   ```bash
   php tools/migrate.php status
   php tools/migrate.php up
   ```

3. **Sesuaikan konfigurasi lokal (`lib/server/config.localhost.php`)**
   `lib/server/config.php` otomatis memuat `lib/server/config.localhost.php` ketika aplikasi diakses lewat `localhost`, `127.0.0.1`, atau `::1` (lingkungan produksi memakai `lib/server/config.online.php`). Pastikan konstanta berikut sesuai lingkungan lokal Anda:
   - `APP_ROOT_FOLDER`: Sesuaikan dengan nama folder akses URL lokal Anda (atau kosongkan sesuai konfigurasi Virtual Host).
   - `DB_FW_HOST`, `DB_FW_DRIVER`, `DB_FW_NAME` (default `'basefw-stunting'`), `DB_FW_USER`, `DB_FW_PASSWORD`.
   - `DB_DATA_USING_MYSQL` (`true`), `DB_DATA_USING_ORACLE` (`false`), dan `DB_DATA_NAME` (`DB_FW_NAME`).
   - Pastikan kredensial produksi tidak pernah ditulis atau di-commit ke repositori maupun dokumentasi.

### URL Akses Lokal dan Keamanan Awal

Sesuaikan prefix `<base-url>` dengan Virtual Host atau folder Laragon Anda:

- **Landing Page Publik**: `<base-url>/`
- **Dashboard Utama Stunting**: `<base-url>/dashboard`
- **Analisis Kapanewon & Kalurahan**: `<base-url>/dashboard/kapanewon` dan `<base-url>/dashboard/kalurahan`
- **Faktor Determinan, TPK, Sasaran & KB**: `<base-url>/dashboard/determinan`, `<base-url>/dashboard/pendampingan-krs`, `<base-url>/dashboard/sasaran`, `<base-url>/dashboard/kb-pascasalin`, `<base-url>/dashboard/kb-keguguran`
- **Berita & Buku Tamu Publik**: `<base-url>/berita` dan `<base-url>/tamu`
- **Login Panel Admin**: `<base-url>/login.php`
- **API Health Check**: `GET <base-url>/api.php/data-interop/health`

> **Peringatan Keamanan**: Jangan gunakan kredensial bawaan pada lingkungan produksi. Segera ubah kata sandi akun administrator melalui menu `UserInfo` atau `UserManagement` setelah login pertama, serta pastikan `display_errors` dinonaktifkan (`USE_CONFIG_ONLINE = 1` / konfigurasi server produksi).

---

## Panduan Penggunaan Sistem

1. **Mengelola Konten Landing Page (Admin CMS)**:
   - Login ke panel admin (`login.php`), lalu buka kelompok menu **CMS Landing Page**.
   - Pilih section yang ingin diubah (`Hero Banner`, `Profil & 1.000 HPK`, `Inovasi Daerah`, `Berita Stunting`, `Dokumen & Laporan TPPS`, `Dasar Hukum & Regulasi`, atau `CTA, Kontak & Footer`).
   - Pada `Hero Banner`, admin dapat mengunggah gambar baru, mengatur teks tombol, dan mengurutkan slide. Pada `CTA, Kontak & Footer`, admin dapat mengatur tampil/sembunyinya banner ajakan dashboard (`cta_tampil`).
   - Gunakan format baris baru atau sintaks `Label: Uraian` / `**tebal**` pada kolom daftar; `CmsHelper::cmsList()` akan otomatis merendernya menjadi butir daftar rapi di halaman publik.
2. **Menyesuaikan Tahun, Semester & Visibilitas Portal**:
   - Buka modul **Setting Tahun** (`SettingTahun`) untuk menambah atau mengaktifkan tahun dan semester pelaporan.
   - Buka modul **Setting** untuk mengaktifkan atau menonaktifkan tampilan portal publik (`public_front_enabled` dan `public_stunting_enabled`).
3. **Memperbarui Data Matriks & Peta Stunting**:
   - Input atau verifikasi angka per Kapanewon/Kalurahan melalui modul **Data Pilah** (`DataPilah`) atau **Verifikasi** (`VerifikasiDataMatrix`), atau unggah pembaruan poligon melalui **Stunting Wilayah** (`StuntingWilayah`).
   - Setelah tersimpan, perubahan angka langsung tercermin pada 8 tampilan dashboard publik melalui mekanisme *live-matrix* tanpa perlu proses publish manual (gunakan modul **Snapshot Stunting** / `StuntingPublikasi` hanya bila ingin membekukan arsip snapshot historis).

---

## Kontrol Keamanan dan Caching

1. **Hashing Password & Lazy Rehash (`loginout.php`)**: Password baru menggunakan `password_hash(..., PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`, sedangkan akun legacy berhash MD5 otomatis ditingkatkan ke bcrypt secara transparan saat login berhasil pertama kali.
2. **Global CSRF Protection (`lib/Security.php`, `app/main.js`, `service.php`, `export.php`)**: Setiap request AJAX non-`PUBLIC` di panel admin wajib menyertakan header `X-CSRF-Token` yang divalidasi dengan `hash_equals()`.
3. **Keamanan Cookie & Session**: Cookie sesi memakai flag `httponly`, `samesite => 'Lax'`, serta `secure` otomatis saat HTTPS, disertai pembatasan idle timeout melalui `settings`.
4. **Proteksi Brute-Force & Captcha**: Kegagalan login dicatat ke `log_login_failed` dan dikunci sementara melalui konfigurasi `LoginLock`, didukung Captcha gambar lokal (`lib/Captcha.php`) atau Google reCAPTCHA.
5. **HTTP Security Headers & Proteksi Direktori**: `Security::sendHeaders()` mengirim `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, dan `Permissions-Policy`; `.htaccess` memblokir akses langsung ke `.sql`, `.env`, `migrations/`, `tools/`, `lib/*.php`, dan `modules/*.php`.
6. **Sanitasi Konten CMS**: Input pada modul CMS melewati fungsi sanitasi (`sanitizeCleanText()`, `sanitizeRichText()`, `sanitizePlainText()`) untuk membuang `<script>`, `<style>`, dan atribut `javascript:`, sementara output publik diescape melalui `CmsHelper::cms()`.
7. **API Gateway Security (`DataInteropApi`)**: Endpoint terproteksi memeriksa header `Authorization: Bearer <api_key>` terhadap hash `SHA-256`, whitelist IP, whitelist route, serta pembatasan request per menit.
8. **Caching ETag CRC32 (`stunting-data.php`)**: Mengembalikan `Cache-Control: public, no-cache` disertai `ETag` berbasis CRC32 agregat atas `data_pilah_cell`, `stunting_geojson`, `data_pilah`, dan `ref_tahun` sehingga data tetap cepat dimuat (`304 Not Modified`) namun langsung ter-refresh saat ada perubahan di database.

---

## Panduan Pengembangan BaseFW

- **Admin Private by Default**: Semua modul admin harus diakses melalui `service.php`, melewati pengecekan sesi, terdaftar pada `actions`, dan diberi izin pada `group_has_actions`. Gunakan metode `PUBLIC_*` hanya untuk data read-only yang aman dan terdaftar di whitelist `service.php`.
- **Struktur Modul Standar**: Setiap modul berada di `modules/NamaModule/` (`NamaModule.php`, `NamaModule.js`, `NamaModule.html`, `style.css`), mewarisi `class NamaModule extends Database`, dan menamai aksi backend dengan pola `{option}_{action}`.
- **Standar UI Sneat Bootstrap 5**: Gunakan `card`, `row g-*`, `form-label`, `form-control`, `form-select`, `btn-sm`, dan ikon Boxicons (`bx-*`) untuk modul admin; hindari komponen legacy seperti `jarviswidget`, `panel`, atau `fa-*` di area admin.
- **CrudGenerator Private Default**: Generator CRUD secara bawaan memakai `option: 'admin'` (`admin_list`, `admin_add`, `admin_update`, `admin_delete`, `admin_pdf`) dan mendaftarkan aksi otomatis ke grup `admin`.
- **Disiplin Migrasi Database**: Setiap perubahan skema atau metadata modul harus dibuatkan berkas migrasi idempoten di `migrations/` (tanpa blok `DELIMITER`/stored function agar kompatibel dengan `tools/migrate.php`).
- **Prepared Statement Wajib**: Seluruh query yang menerima parameter input pengguna maupun payload API wajib menggunakan PDO prepared binding.

---

## Dokumentasi Teknis dan Utilitas CLI

Referensi teknis lanjutan tersedia di direktori `docs/`:
- `docs/PRD.md`: Dokumen kebutuhan dan arsitektur migrasi sistem SIMDAGENAK ke BaseFW.
- `docs/LOG_MIGRASI.md`: Catatan kronologis migrasi modul dan perbaikan kompatibilitas.
- `docs/LAPORAN-DASHBOARD-LIVE.md`: Penjelasan arsitektur *live-matrix* dashboard publik tanpa gerbang publish manual.
- `docs/LAPORAN-PIVOT-STUNTING.md`, `docs/LAPORAN-SPLIT-MATRIKS.md`, `docs/LAPORAN-KOLOM-KAPANEWON-POPUP.md`: Laporan teknis pemisahan matriks, format kolom Kapanewon/Kalurahan, dan pivot data stunting.

Utilitas CLI di direktori `tools/` (dijalankan dari root proyek):

```bash
# Cek status seluruh skrip migrasi dan cakupan kode BPS wilayah
php tools/migrate.php status

# Jalankan migrasi yang masih pending
php tools/migrate.php up

# Uji regresi generator CRUD
php tools/regression-crudgenerator.php
```
