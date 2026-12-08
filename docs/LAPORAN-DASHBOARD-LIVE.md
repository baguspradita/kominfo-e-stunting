# Laporan Implementasi — Dashboard Stunting Publik LIVE dari Matriks

Tanggal: 16 September 2026 · Keputusan: live penuh (tanpa gate verifikasi) + `stunting_*`/publish menjadi arsip opsional.

## 1. Perubahan arsitektur

```
SEBELUM : matriks data_pilah --[harus Publish]--> stunting_* --> StuntingViewData --> grafik
SEKARANG: matriks data_pilah --------------------------------> StuntingViewData --> grafik   (langsung)
                                    \--> [Simpan Snapshot] --> stunting_*  (arsip opsional)
```

Ubah angka di Input/Lihat/Verifikasi Matriks → **grafik dashboard publik ikut berubah seketika** saat data disimpan, tanpa langkah publish. Verifikasi tetap berfungsi sebagai kunci-edit (data terkunci tidak bisa diubah lagi), bukan sebagai gerbang tayang.

## 2. Perubahan kode

| File | Isi |
| --- | --- |
| `lib/StuntingViewData.php` | Reader matriks baru (`matrixLoad/matrixWide/matrixRegion`): 6 fetcher kini menyusun baris wide dari `data_pilah_cell` ST91/ST921–925/ST931–935/ST94/ST95 — peta kolom mirror publisher, wilayah via `ref_kapanewon/ref_kalurahan` (id → fallback match nama), atribut determinan dari `ref_kalurahan`, 1 query sel di-cache per build. Method hilir (pivot, penimbangan, geojson re-attach, tpk) TIDAK disentuh → bentuk & urutan kunci payload identik. |
| `modules/StuntingPublikasi/*` | Re-labeled jadi "Snapshot Dashboard Stunting (Arsip)" — fungsi tetap (publish snapshot terverifikasi), pesan & tombol disesuaikan. |
| `migrations/2026_09_26_10` (sudah `up`) | Menu di sidebar: `Publikasi Stunting` → **`Snapshot Stunting (Arsip)`** (icon save). |
| Tidak berubah | JS chart/dashboard, `public/stunting.php`, `stunting-data.php`, publisher, alur input/verifikasi, `stunting_geojson` (peta memang di-upload lewat modul, bukan matriks). |

## 3. Hasil pengujian (HTTP nyata, sesi admin + CSRF)

1. **Kesetiaan angka**: payload reader-matriks vs baseline wide-table — blok `kabupaten`, `kapanewon` (17), `kalurahan` (86), `determinan.2024/.2025` (86×2), `tpk_2026`, `GEOJSON_KAP/KAL` semuanya **IDENTIK**. Satu-satunya delta: blok baru `determinan.2026` — yaitu data yang memang sudah Anda isikan di matriks (bukti live bekerja, dan bukan regresi).
2. **Siklus LIVE end-to-end**: dashboard menunjukkan prevalensi Berbah 2024 = 2.96 → unverify ST922/2024 → ubah sel +1.5 → **tanpa publish, `/stunting-data.php` langsung menampilkan 4.46** → kembalikan 2.96 → verify → payload akhir **diff 0** terhadap snapshot canonical (10.259.156 B).
3. **Regresi arsip**: `publish-stunting.php` (tombol Snapshot) tetap menulis `stunting_*`; determinan 2026 tidak ikut ke arsip karena belum terverifikasi — gerbang lama arsip tetap utuh dan tidak mengganggu jalur live.
4. **Performa**: build payload dari matriks ± 1 query sel (~5.500 baris) — `/stunting-data.php` 200 ±3,4 s (didominasi geojson 9,8 MB, sudah ada ETag cache 300 s), `/stunting-dashboard` 200.

## 4. Perilaku baru yang perlu diketahui operator

- **Semua nilai yang tersimpan langsung tayang**, termasuk tahun yang belum diverifikasi dan sel yang masih dalam pengerjaan → simpan secukupnya; gunakan Verifikasi untuk mengunci, bukan untuk "menyetujui tayang".
- Tahun/数据集 baru otomatis muncul di grafik selama `header_baris` & kode kolom mengikuti peta `ST9x` yang ada (dikelola modul Master Wilayah + generator).
- Tombol "Simpan Snapshot" kini opsional — hanya untuk membekukan angka periode tertentu (laporan/PDF historis).

## 5. Catatan insiden saat pengujian (transparan)

Skrip uji PowerShell pertama mati di baris cast sebelum langkah restore, meninggalkan ST922/2024 tidak-terpulihkan sebentar; dipulihkan persis dari tabel arsip `stunting_kapanewon_tahun` 2024 (17 sel) lalu diverifikasi diff 0 — sekaligus membuktikan arsip snapshot berfungsi sebagai safety net.

## 6. Status file

Belum di-commit (sesuai alur request Anda): `lib/StuntingViewData.php`, `modules/StuntingPublikasi/` (3 file), `migrations/2026_09_26_10`, docs. Tidak ada perubahan struktur DB.
