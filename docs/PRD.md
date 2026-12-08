# PRD — Migrasi SIMDAGENAK (SIGAS) ke Framework BaseFW

## 1. Ringkasan Eksekutif

Migrasi **SIMDAGENAK — Sistem Informasi Data Gender dan Anak Kabupaten Sleman** (aplikasi warisan, "SIGAS") ke framework **BaseFW** di `D:\Project\SIMDAGenak\SIMDAGenak` (branch `develop`). Target: **paritas fungsional penuh** dengan dua buah engine kalkulasi — **Matrix Engine** (untuk pivot matriks data) dan **Capaian Engine** (untuk rumus capaian indikator) — **ditulis ulang murni di PHP tanpa stored function**. Hasil divalidasi lewat **benchmark langsung terhadap database SIGAS lama**.

Strategi migrasi mengikuti mekanisme resmi BaseFW:

- **CrudGenerator** untuk seluruh modul CRUD master,
- **CodeModule** untuk pendaftaran metadata modul,
- **Migration system** untuk skema database,
- **Manual porting** untuk Type B (mesin kalkulasi & fitur kompleks),
- **Whitelist aksi publik** untuk fitur publik.

---

## 2. Latar Belakang

- SIGAS adalah sistem informasi yang dikembangkan untuk Pemerintah Kabupaten Sleman guna mengelola **data tersegmentasi berdasarkan gender dan anak**.
- Sistem ini mendukung proses pengumpulan, verifikasi, serta pembuatan laporan data gender dari berbagai sumber instansi.
- Dibangun di atas arsitektur lama (framework kustom, PHP 7.x, MySQL/MariaDB), sistem ini mulai terpinggirkan karena dependensi teknis yang sudah usang dan tantangan pemeliharaan.

---

## 3. Tujuan & Keputusan Kunci

| No  | Keputusan                             | Pilihan                                         |
| --- | ------------------------------------- | ----------------------------------------------- |
| 1   | Modul CRUD master (Type A, ≈15)       | Dibuat ulang via **CrudGenerator**              |
| 2   | Tabrakan instansi (`reff_unit_kerja`) | **Rename jadi `ref_instansi`**                  |
| 3   | Skema database                        | **Satu DB `basefw`** (DB_FW = DB_DATA = basefw) |
| 4   | Password 63 user SIGAS (MD5)          | **Re-hash MD5→bcrypt saat login pertama**       |

---

## 4. Pemahaman Sistem

### 4.1 Domain

- **Matriks Data Gender & Anak (pivot dinamis):** `data_pilah`, `data_pilah_baris` (17 kecamatan otomatis), `data_pilah_kolom` (kolom dinamis), `data_pilah_cell` (nilai sel per tahun), `data_pilah_verifikasi`, `mapping_matrix_unit`.
- **Capaian Indikator:** `ref_kategori` → `ref_aspek` → `ref_sub_aspek` → `ref_indikator`; kolom `capaian_indikator`, `data_capaian_indikator`.
- **Sumber Data & Instansi:** `sumber_data`, `indikator_has_sumberdata`, `instansi_has_indikator`, `instansi_has_sumberdata`, `format_datagender`, `data_per_format`, `data_per_instansi`, `data_per_tahun`, `data_gender_umum`, `tr_urusan`.

### 4.2 Dua Engine Kalkulasi (Harus Ditulis Ulang di PHP)

1. **MatrixEngine (Pivot Dinamis Gender)**
   - Ganti: `genQueryDataPilah()` + `getCellValue()`
   - Fungsi: Bangun query pivot dinamis berdasarkan kolom dan baris aktif pada setiap tahun.

2. **CapaianEngine (Rumus Indikator)**
   - Ganti: `HitungRumus()` / `capaian_indikator`
   - Kolom yang terlibat:
     - `operasi_math_query` — query SQL asli
     - `json_rumus` — struktur JSON aturan rumus
     - `canvas` — visual ekspresi
   - Hasil harus disimpan ke `data_capaian_indikator.data_fix`

### 4.3 Kondisi Aplikasi Lama

- Login MD5 polos, cookie + session
- 48 modul terdaftar (`module_id` huruf kecil, sebagian ber-hyphen seperti `sub-aspek`)
- Banyak folder arsip (`*-old`, `UserInfo__`, `UserManagement2`, dll)
- 53 tabel + 6 fungsi + 4 prosedur di DB
- 63 user (sebagian dummy/arsip)

---

## 5. Alur Kerja Sistem

```
[Admin] → Setting Tahun, Kelola Instansi, Mapping Matrix, Set Formula
[Operator Instansi] → Input Data Matrix, Verifikasi
[System Engine] → Hitung Capaian, Simpan data_fix
[Public Web] → Dashboard, Unduh Laporan
```

- Admin mengatur referensi + tahun
- Operator (per instansi) input/verifikasi sel matriks
- Setelah diverifikasi, sistem kunci data
- Engine otomatis hitung capaian tiap bulan
- Publik lihat dashboard dinamis (dropdown instansi + tahun)

---

## 6. Arsitektur BaseFW & Mekanisme Pembuatan Fitur

### 6.1 Struktur Modul

- Folder `modules/<Modul>/` = `<Modul>.html` + `<Modul>.js` (pola `MyApp`) + `<Modul>.php` (`class extends Database`, method `option_action`) + `template/`
- Metadata di tabel `modules` + `actions` (struktur **identik** di SIGAS & BaseFW)

### 6.2 Tiga Jalur Pembuatan Fitur

| Jalur             | Cara                                         | Dipakai Untuk            |
| ----------------- | -------------------------------------------- | ------------------------ |
| **CrudGenerator** | Dari 1 tabel → generate otomatis             | **Type A** (CRUD master) |
| **CodeModule**    | Insert/update metadata `modules` + `actions` | Pendaftaran modul        |
| **Manual (Port)** | Salin/deskripsikan kode lama                 | **Type B** + engine      |

### 6.3 Runtime Service

`service.php?Module=X&option=Y&action=Z` → dispatch `X_Y_Z`.  
BaseFW menambah: CSRF non-PUBLIC (token otomatis via header `X-CSRF-Token` di `MyApp.ajax`), **whitelist aksi publik** (`list, detail, listPrint, pdf, moduleList, actionList, sample, cekNomorHp, saveKunjungan, addComment`).

---

## 7. Migration System

- **Runner:** `php tools/migrate.php status | up | mark-applied`
- **File:** `migrations/*.sql`, urut alfabet
- **Eksekusi:** tiap file = 1 transaksi, split per `;`, tidak boleh ada DELIMITER/stored function/procedure
- **Format:** `CREATE TABLE IF NOT EXISTS`, `INSERT ... ON DUPLICATE KEY UPDATE`, `INSERT ... SELECT ... WHERE NOT EXISTS`, ALTER ber-guard `information_schema` + PREPARE → **idempoten**

---

## 8. Ruang Lingkup

### ✅ Type A — Dibuat via CrudGenerator (~15)

- `ref_kategori`, `ref_aspek`, `ref_sub_aspek`, `ref_indikator`
- `ref_instansi`, `user_has_instansi`, `user_has_unit`
- `ref_tahun`, `tr_urusan`, `sumber_data`, `indikator_has_sumberdata`
- `data_pilah`, `data_pilah_baris`, `data_pilah_kolom`, `data_pilah_cell`
- `mapping_matrix_unit`, `data_pilah_verifikasi`

### 🧩 Type B — Port Manual (~15 + engine)

- `VerifikasiDataMatrix` (entry + verifikasi)
- `InputDataMatrix`
- `ViewDataMatrix`
- `TambahKolom`
- `RekapMatrik`
- `FormatDatagender` (+Fix, +Post)
- `ExportExcel`
- `HitungRumus`
- `CapaianIndikator`
- `SkpeHasIndikator`
- `Dashboard`
- `PublicPage` (dropdown dinamis)

### 🧱 Type C — Gunakan Asli BaseFW

- `UserManagement`, `UserOtoritas`, `UserInfo`
- `LogActivity`, `LogLoginFailed`
- `Setting`, `settingsAplikasi`
- `DatabaseBackup`, `LoginLock`, `CodeModule`, `CrudGenerator`
- `ApiClient`, `ApiRegistry`, `ApiLog`, `PublicTamu`, `Post`

### ❌ Dibuang

- Chat: `message*`, `message_private`, `user_has_messages` (0 data)
- Registrasi publik: `member`, `public_tamu`
- Tabel sampah: `tmp_*`, `*_backup*`, `*_old`, `queryku`
- Folder arsip/dev: `*-old*`, `EntryDataPilah`, `DetailEvent`, `VikaModul`, dll

---

## 9. Pemetaan Data SIGAS → BaseFW

| Grup               | Asal                                                                                                                 | Tujuan                                                                                                                                   |
| ------------------ | -------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| **Framework**      | —                                                                                                                    | Sudah ada di `basefw.sql`: `users`, `modules`, `actions`, `groups`, `user_has_modules`, `sessions`, `settings`, `schema_migrations`, dll |
| **Bisnis**         | `ref_*`, `data_pilah*`, `mapping_matrix_unit`, `format_datagender`, `data_per_*`                                     | `CREATE TABLE` + `INSERT INTO ... SELECT FROM sigas.*`                                                                                   |
| **Instansi**       | `reff_unit_kerja` (31 row)                                                                                           | `ref_instansi` (rename logis, tidak rename skema langsung)                                                                               |
| **User**           | `users` (63, MD5)                                                                                                    | `basefw.users`; re-hash bcrypt saat login pertama                                                                                        |
| **Metadata modul** | `modules/actions` (47/554)                                                                                           | Seed selektif; Type A action dibuat CrudGenerator; Type B manual                                                                         |
| **Dibuang**        | `message*`, `queryku`, `tmp_*`, `*_backup`, `*_old`, `log_activity` lama, `sessions` lama, stored function/procedure | Tidak dimigrasi                                                                                                                          |

---

## 10. Rencana Implementasi (Fase 0–6)

| Fase | Aktivitas                            | Deliverable                                                        |
| ---- | ------------------------------------ | ------------------------------------------------------------------ |
| 0    | Studi + PRD final                    | `docs/PRD.md`                                                      |
| 1    | Skema & migrasi DB                   | 4 file migrasi `2026_08_04_*`, `php tools/migrate.php up`          |
| 2    | Type A (CRUD via CrudGenerator)      | CrudGenerator + CodeModule untuk ~15 modul                         |
| 3    | Engine (MatrixEngine, CapaianEngine) | PHP engine, benchmark vs DB SIGAS                                  |
| 4    | Type B (port modul)                  | VerifikasiDataMatrix, InputDataMatrix, ViewDataMatrix, RekapMatrik |
| 5    | Public + Output                      | FormatDatagender, ExportExcel/PDF, PublicPage dinamis              |
| 6    | Integrasi                            | Dashboard, menu, otoritas, log, backup, audit                      |

---

## 11. Kriteria Penerimaan

1. Semua modul inti berfungsi di BaseFW (Sneat)
2. Akurasi kalkulasi: **100% vs DB SIGAS**
3. Login 63 user lama sukses (bcrypt)
4. Dropdown publik instansi + tahun dinamis
5. Export Excel/PDF jalan di PHP 8.2
6. **Tanpa stored function**
7. Chat & registrasi dibuang
8. DB terkelola via `tools/migrate.php`, dan tabel `schema_migrations` lengkap & konsisten

---

## 12. Risiko & Mitigasi

| Risiko                                      | Dampak                            | Mitigasi                                                     |
| ------------------------------------------- | --------------------------------- | ------------------------------------------------------------ |
| Query rumus sulit direwrite (nested SELECT) | Kegagalan engine capaian          | Buat parser ekspresi aman; fallback ke `data_fix`            |
| Konflik nama kolom/user                     | Duplikasi data / kegagalan import | Gunakan alias; buat script pemisahan konflik                 |
| Librari PDF/Excel lama rusak di PHP 8.2     | Output laporan gagal              | Ganti ke PhpSpreadsheet (Excel), mPDF7/FPDI (PDF)            |
| Migrasi data dobel                          | Inginnya: data konsisten          | Gunakan `WHERE NOT EXISTS`, cek batch di `schema_migrations` |
| `schema_migrations` tidak konsisten         | Migrasi tertindih / terlewat      | Rekonsiliasi manual sebelum `up`                             |
| `INSERT...SELECT` butuh DB `sigas` aktif    | Deployment di server baru gagal   | Dokumentasikan; alternatif: export → import via dump         |
| Whitelist aksi publik membatasi `PUBLIC_*`  | Fitur publik error                | Tambahkan aksi ke `$PUBLIC_ACTIONS` di `service.php`         |
| Nama modul ber-hyphen / case sensitif       | Error routing                     | Pertahankan apa adanya sesuai konvensi BaseFW                |

---

## 13. Lampiran A — Struktur Query Rumus Asli (SIGAS)

Dari tabel `capaian_indikator`:

- `operasi_math_query`: query SQL fragment (SELECT ... WHERE ...)
- `json_rumus`: struktur aturan rumus dalam JSON
- `canvas`: visual ekspresi (digunakan frontend)

Contoh struktur JSON:

```json
{
  "fields": ["kolom_a", "kolom_b"],
  "operator": "+",
  "round": true
}
```

---

## 14. Lampiran B — Contoh Struktur SQL (migration format)

```sql
-- 01_create_sigas_business_tables.sql
CREATE TABLE IF NOT EXISTS ref_instansi (
    id INT NOT NULL AUTO_INCREMENT,
    id_instansi INT NOT NULL,
    nama_instansi VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 15. Lampiran C — Migration Runner

Lokasi: `D:\Project\SIMDAGenak\SIMDAGenak\tools/migrate.php`

Perintah:

```bash
php tools/migrate.php status
php tools/migrate.php up
php tools/migrate.php mark-applied
```

Format file:

```
migrations/
├── 2026_08_04_01_create_sigas_business_tables.sql
├── 2026_08_04_02_import_sigas_business_data.sql
├── 2026_08_04_03_migrate_users.sql
└── 2026_08_04_04_seed_basefw_modules_actions.sql
```

---

## 16. Timeline Estimasi

| Fase   | Estimasi Waktu | Target Selesai |
| ------ | -------------- | -------------- |
| Fase 0 | 1 hari         | Hari 1         |
| Fase 1 | 2 hari         | Hari 3         |
| Fase 2 | 5 hari         | Hari 8         |
| Fase 3 | 5 hari         | Hari 13        |
| Fase 4 | 5 hari         | Hari 18        |
| Fase 5 | 3 hari         | Hari 21        |
| Fase 6 | 2 hari         | Hari 23        |

---

## 17. Tim & Tanggung Jawab

| Peran              | Tugas                             |
| ------------------ | --------------------------------- |
| Arsitek Sistem     | Rancangan teknis, pemilihan modul |
| Backend Developer  | Migrasi DB, engine PHP            |
| Frontend Developer | Desain ulang UI/UX (Sneat)        |
| QA Engineer        | Test akurasi, benchmark           |
| DevOps             | Deployment, backup, monitor       |

---

## 📌 Penutup

Rancangan ini akan menjadi **dokumen hidup** selama proses migrasi. Setiap perubahan signifikan akan dicatat di sini.
