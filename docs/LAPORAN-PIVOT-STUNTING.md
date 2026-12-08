# Laporan Implementasi — Pivot Data Dashboard Stunting ke SIMDAGENAK

Tanggal: 16 September 2026 · Basis: `basefw-stunting` (BaseFW + migrasi SIGAS) · DB: `basefw-stunting` (MariaDB 10.4)

## 1. Ringkasan

Sesuai arahan, **seluruh isi modul SIMDAGENAK (warisan SIGAS) diganti dengan data dashboard stunting** tanpa mengubah nama modul, logika, maupun alur sistem:

- Alur lama tetap: **input matriks (FormatData/DataPilah) → verifikasi (VerifikasiDataMatrix) → rekap (RekapMatrik) → indikator & rumus (Kategori…CapaianIndikator, HitungRumus) → export (ExportExcel) → dashboard publik**.
- Data dashboard stunting (prevalensi, stunting, KRS, penimbangan, determinan, TPK, geojson) kini menjadi **isi matriks modular** dengan kode dataset `ST91–ST95`, dapat diedit admin melalui modul existing, lalu **diterbitkan** ke tabel `stunting_*` yang dibaca dashboard.
- Satu-satunya modul baru: **`StuntingPublikasi`** (menu `035;Stunting/`) — tombol publish + upload geojson. `StuntingViewData.php` dan seluruh aset dashboard (admin & publik) **tidak diubah satu baris pun**.

## 2. Pemetaan dataset (kode tetap)

| Kode | Dataset | Baris | Kolom | Sumber awal |
| --- | --- | --- | --- | --- |
| ST91 | Data Stunting Kabupaten (rekap) | 1 (Sleman) | prevalensi, total stunting, stunting baru, KRS, sasaran KRS | `stunting_kabupaten` |
| ST92 | Data Stunting per Kapanewon | 17 | + krs_sasaran, krs_tidak_berisiko, penimbangan | `stunting_kapanewon_tahun` |
| ST93 | Data Stunting per Kalurahan | 86 | stunting, stunting_l, stunting_p, prevalensi, new, krs, penimbangan | `stunting_kalurahan_tahun` |
| ST94 | Determinan per Kalurahan | 86 | 13 determinan (rokok, JKN, jamban, air, cacing, imunisasi, KEK, penyakit, KTD, BBLR, prematur, asupan, stunting) | `stunting_determinan` |
| ST95 | Cakupan Pendampingan TPK per Kapanewon | 17 | catin, bumil, bufas, baduta, balita | `stunting_tpk` |

Tahun terverifikasi awal: ST91/ST92 2023–2025, ST93/ST94 2024–2025, ST95 2026. Total 3.272 sel; pemilik dataset Dinas Kesehatan (`ref_instansi` 8). Atribut `puskesmas` & nama kecamatan warisan sumber dipindah ke master `ref_kalurahan` (kolom baru). Sistem indikator diisi konten stunting: kategori `09 Penurunan Stunting` → 3 aspek → 7 sub-aspek → 24 indikator + 19 sumber data `STxxx` + 24 baris capaian; rumus disusun admin via HitungRumus seperti semula.

## 3. File yang dibuat / diubah

**Migration baru (di-commit ke `migrations/`, sudah dijalankan via `php tools/migrate.php up`):**
1. `2026_09_26_01_replace_gender_with_stunting.sql` — hapus data gender (reversibel: arsip dump) + seed matriks ST91–ST95 + verif 'system' + kolom atribut `ref_kalurahan`. Guard sentinel `settings.stunting_pilah_seed_done` agar tidak destruktif saat re-run.
2. `2026_09_26_02_register_stunting_publikasi.sql` — modul + 4 aksi + grant grup admin.
3. `2026_09_26_03_seed_stunting_indikator.sql` — sumber data, `data_per_tahun`, hierarki indikator, `capaian_indikator` (re-runnable untuk refresh).
4. `2026_09_26_04_fix_capaian_hitung_rumus_actions.sql` — pemulihan 18 aksi `admin_*` capaian/hitung-rumus yang tidak ikut ter-buat dump + tampilkan menu Sistem Indikator relevan stunting.

**Tooling:**
- `tools/stunting/StuntingPilahPublisher.php` — publisher pilah→`stunting_*`, hanya tahun terverifikasi, prune tahun tak terverifikasi, resolusi wilayah id→nama→skip.
- `tools/publish-stunting.php` — CLI (`--only=ST91|...|ALL`, `--dry-run`).
- `tools/stunting/fix_stunting_function_width.sql` — perluasan parameter `genQueryDataPilah`/`getCellValue` VARCHAR(10)→255 (di luar migrations karena runner melarang stored function; dijalankan manual via mysql client).

**Modul baru:** `modules/StuntingPublikasi/` (`.php/.html/.js`) — status 5 dataset + versi geojson + publish-all/one + upload geojson (validasi penuh + strip properti angka A7) + hapus versi lama.

**Diubah (label minor saja, tanpa logika):** `modules/DataPilah/DataPilah.html` & `.js` ("Kecamatan" → "Kecamatan/Kapanewon"), `modules/Dashboard/Dashboard.html` (subtitle). **Tabel & data gender lama dihapus** sesuai keputusan "hapus & ganti"; arsip = `basefw-sigas-export.sql` + backup pra-pivot (`%TEMP%\opencode\backup_basefw-stunting_pre_stunting_pivot.sql`).

## 4. Hasil pengujian

### 4.1 Round-trip byte-identik (kriteria akurasi 100%)
Payload `StuntingViewData` (± 10.150.562 byte, termasuk geojson) dibandingkan baseline sebelum pipeline:

| Skenario | Diff |
| --- | --- |
| Klon DB: truncate `stunting_*` → seed (mig 01) → publish | **0 byte** |
| Dev DB: publish penuh dari matriks | **0 byte** |
| Dev DB: siklus edit nyata (lihat 4.3) lalu pulihkan | **0 byte** |

### 4.2 Aksi modul via HTTP nyata (sesi admin + `X-CSRF-Token`)
| Uji | Hasil |
| --- | --- |
| `StuntingPublikasi.status` | success; 5 dataset, 2 geojson |
| `publish ALL` | 3+51+172+172+17 baris terbit |
| Upload geojson valid (versi 2027) | tersimpan 17 feature + warning A7 |
| Upload geojson invalid | ditolak: "bukan FeatureCollection valid" |
| `deleteGeojson` 2027 | terhapus (guard minimal 1 versi/jenis aktif) |
| `CapaianIndikator.list` / `HitungRumus.listIndikator` | 24 indikator |
| `Kategori/Aspek/SubAspek/Indikator.list` | 1/3/7/24 |
| `RekapMatrik.list` | 1 instansi (Dinas Kesehatan, 5 matriks) |
| `ExportExcel.getDinas` | `Dinas Kesehatan` |
| `FormatData.getDataFormat` ST92/2025 | 17×7 sel terisi penuh |
| `/` dan `/stunting-data.php` publik | HTTP 200 |

### 4.3 Alur verifikasi terbukti memengaruhi publikasi
1. `toggleVerif ST92/2025 off` → `publish` → **2025 tidak diterbitkan** (hanya 2023–2024) ✔
2. `updateDataFormat` saat terverifikasi → **ditolak** ("sudah diverifikasi") ✔
3. unverify → ubah prevalensi Berbah 3.23 → 3.55 → verify → publish → `stunting_kapanewon_tahun(1,2025)=3.55` ✔ → kembalikan → publish → payload identik baseline ✔

### 4.4 Perbaikanlingkungan问题 yang ditemukan & diselesaikan saat implementasi
- Tabrakan kode dataset `9%` dengan kode gender lama (`90–99`) → prefix `ST`.
- Dump DB kehilangan 17 migration lama di `schema_migrations` → rekonsiliasi batch `reconciled` (dampak diverifikasi per-tabel); aksi capaian/hitung-rumus ikut hilang → mig 04.
- BOM UTF-8 pada file baru → diluruhkan (penulisan tanpa BOM).
- Konvensi parameter framework: key assoc **tanpa** titik dua & tidak menerima `?` positional (`createQueryParams`).
- `service.php` tidak merge GET+POST — pemanggil POST harus menaruh `Module/option/action` di body (sesuai pola `MyApp.ajax`).
- Stored function lama memotong kode >10 char → file perbaikan terpisah.

## 5. Batasan & saran tindak lanjut

1. **Print/PDF per modul stunting** belum dibuat (keputusan: fase ini dilewati) — menyusul mengikuti pola `tpl_pdf.html`.
2. ~~Atribut wilayah determinan diedit via DB~~ — **SUDAH DIATASI (16/09)**: modul `StuntingWilayah` (menu `035;Stunting/`, migration `2026_09_26_05`) mengelola master kapanewon/kalurahan + atribut puskesmas/kecamatan_legacy, dengan guard hapus, `nama_key` readonly, dan tombol "Sinkronkan Baris Matriks" untuk wilayah baru.
3. `data_per_tahun` indikator adalah snapshot tahunan (bulan 12) hasil mirror dari matriks terverifikasi; bila butuh angka bulanan riil, isi lewat modul SumberData per bulan kemudian jalankan mig 03 ulang.
4. Publik `/data-gender` masih dapat diakses via URL (nav sudah tidak menampilkannya); halaman lama itu membaca matriks yang kini berisi data stunting — pertimbangkan menyembunyikan route `data-gender` dari `public/routes.php` bila tidak diinginkan.
5. Rekomendasi commit terpisah per fase (migration+tool, modul, label) agar mudah di-rollback.

## 6. Cara operasional harian (singkat)

```text
(Catatan 16/09: filter "Instansi" pada menu Input/Lihat/Verifikasi Matriks telah diganti menjadi "Tipe Matriks Wilayah": Semua / Kapanewon / Kalurahan, memfilter data_pilah.header_baris.)

Admin buka menu Stunting > Publikasi Stunting
  - matrix lama (FormatData/Verifikasi) untuk input & koreksi data stunting
  - tombol Publish (per dataset atau semua) -> dashboard publik/admin langsung ter-update
  - tab GeoJSON untuk upload peta versi baru (versi lama = arsip, bisa dihapus)
CLI:  php tools/migrate.php up
      php tools/publish-stunting.php [--only=ST92] [--dry-run]
      mysql -u root basefw-stunting < tools/stunting/fix_stunting_function_width.sql   (sekali per server baru)
```
