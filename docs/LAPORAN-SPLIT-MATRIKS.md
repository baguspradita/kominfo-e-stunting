# Laporan Implementasi — Split Matriks Stunting per Metrik (ST921–ST925 / ST931–ST935)

Tanggal: 16 September 2026 · Rujukan bentuk: panel "DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN" (halaman publik) · Rencana disetujui lewat konfirmasi 4 keputusan (5 dataset kalurahan, KRS 3 kolom, ganti ST92/ST93, TPK & determinan tetap gabungan).

## 1. Hasil yang diminta

Pada menu **Input Matriks Stunting**, filter "Tipe Matriks Wilayah":

- **Matriks Kapanewon** kini memunculkan 5 matriks sesuai judul persis panel dashboard + TPK:
  1. ST921 — JUMLAH ANAK STUNTING PER KAPANEWON
  2. ST922 — PREVALENSI STUNTING (%) PER KAPANEWON
  3. ST923 — ANAK STUNTING BARU PER KAPANEWON
  4. ST924 — KELUARGA RISIKO STUNTING (KRS) PER KAPANEWON (3 kolom: KRS, Sasaran KRS, KRS Tidak Berisiko)
  5. ST925 — CAKUPAN PENIMBANGAN BALITA POSYANDU (D/S) (%) PER KAPANEWON
  6. ST95 — CAKUPAN PENDAMPINGAN TPK PER KAPANEWON (tetap gabungan 5 kolom)
- **Matriks Kalurahan**: ST931 (Jumlah + L/P) – ST935 + ST94 determinan (13 kolom tetap gabungan).
- **Semua Matriks**: 13 dataset (termasuk ST91 rekap Kabupaten).

Pop-up Aksi tiap dataset menampilkan matriks kolom-tunggal/3-kolom: baris = 17 kapanewon / 86 kalurahan, kolom = metrik, tahun via dropdown — sama persis alur lama (input → verifikasi → publish).

## 2. Perubahan

| File | Isi |
| --- | --- |
| `migrations/2026_09_26_09_split_stunting_matrices.sql` | Split SQL murni + guard sentinel `stunting_matrix_split_done`: insert 10 dataset/kolom/baris, sel & verifikasi diturunkan dari ST92/ST93 lama (tanpa input ulang), lalu ST92/ST93 lama dihapus (hanya sekali, re-run aman) |
| `tools/stunting/StuntingPilahPublisher.php` | Refactor grup-merge: `stunting_kapanewon_tahun` = gabungan kolom ST921–925, `stunting_kalurahan_tahun` = ST931–935, per (wilayah, tahun); publish satu anggota grup = seluruh grup (hindari kolom saling timpa sebagian); kolom dari dataset tak terverifikasi → NULL; prune tahun hanya bila SEMUA anggota grup tidak terverifikasi; ST91/ST94/ST95 tetap mode tunggal; `datasetCodes()`/`groupOfDataset()` API baru |
| `modules/StuntingWilayah/StuntingWilayah.php` | `$kapDatasets`/`$kalDatasets` statis → selCount, guard hapus, delete baris, dan syncBaris otomatis mencakup semua dataset split (wilayah baru mendapat baris di ke-6 dataset terkait) |
| Tanpa perubahan | FormatData/Fix/Verifikasi/DataPilah (kerja generik per dataset), `StuntingViewData`, dashboard publik, `StuntingPublikasi` (status & publish otomatis mengikuti `datasetCodes`), CLI `publish-stunting.php` (validasi `--only` pakai datasetCodes) |

## 3. Verifikasi (semua nyata)

**Di klon DB (`basefw_splittest`, lalu dihapus):** split → truncate 5 tabel stunting_* → publish grup → payload `StuntingViewData` **10.150.562 B, diff 0 byte vs baseline**.

**Di DB dev:**
1. `php tools/migrate.php up` → done. Konservasi sel: ST92 170 + ST93 774 = 944 → tersebar persis (ST921 51 / ST922 34 / ST923 17 / ST924 51 / ST925 17 / ST931 344 / ST932 172 / ST933 86 / ST934 86 / ST935 86); total sel ST 3.272 tidak berubah; ST92/ST93 lama tersisa 0.
2. `php tools/publish-stunting.php` (ALL) → 415 baris (3+51+172+172+17) → **payload dev byte-identik vs baseline (diff 0)** termasuk properti geojson `krs_sasaran`/`krs_tidak_berisiko` 2025.
3. HTTP (sesi admin + CSRF):
   - Filter `FormatData.list`: Semua=13; Kapanewon=[ST95,ST921..925]; Kalurahan=[ST94,ST931..935].
   - Pop-up `getDataFormat` ST921/2025: 1 kolom "Jumlah Anak Stunting", 17 baris, Berbah=95; ST924: 3 kolom KRS.
   - **Granularitas verifikasi**: unverify ST922/2025 → publish ST921 → payload kehilangan tepat `prevalensi_2025` (Berbah) sementara `stunting_2025=95` & `krs_2025=1133` utuh → verify+publish → kembali identik (diff 0).
   - `StuntingPublikasi.status` = 13 dataset; `StuntingWilayah.kapList` Berbah 15 sel (akumulasi 6 dataset).
4. Publik `/stunting-dashboard` HTTP 200; PHP lint & `node --check` semua file terubah lolos; DB uji klon dihapus; `LOG_MIGRASI.md` §4 baris 10 ditambahkan.

## 4. Efek samping yang diantisipasi (dan terbukti netral)

- **Verifikasi kini per metrik×tahun** (lebih granular dari sebelumnya per dataset-wide): publikasi grup tetap konsisten karena publish anggota menarik seluruh grup.
- `kode_baris` dataset baru `ST92x.<id>`/`ST93x.<id>` tetap kompatibel `genQueryDataPilah` (parameter sudah dilebarkan ke VARCHAR(255)) dan regex `ST%` di modul.
- Dataset TPK & determinan (ST95/ST94) tidak di-split sesuai keputusan — tetap tampil di filter level wilayahnya.

## 5. Belum / susulan

- Commit perubahan (belum dilakukan atas request terpisah).
- Pop-up judul kolom L/P memakai label "Anak Stunting L/P"; bisa disamakan notasi dashboard ("Laki-laki"/"Perempuan") bila diminta.
