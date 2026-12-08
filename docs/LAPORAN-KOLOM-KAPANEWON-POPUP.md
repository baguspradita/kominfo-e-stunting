# Laporan Implementasi — Kolom "Kapanewon" pada Pop-up Matriks Kalurahan

Tanggal: 16 September 2026 · Cakupan: pop-up Aksi di 3 modul matriks (keputusan: ketiga modul).

## 1. Hasil

Pop-up Aksi untuk dataset ber-level Kalurahan — **ST931–ST935 (Input/Lihat/Verifikasi Matriks) dan ST94 Determinan** — kini menampilkan:

```
No | Kapanewon | Kalurahan | <metrik per tahun...>
```

- Nilai Kapanewon dibaca live dari `ref_kalurahan JOIN ref_kapanewon` (via suffix `kode_baris`, mis. `ST931.23` → id 23 → Ambarketawang → Gamping) — **kolom informasional murni**: dirender sebagai teks statis (bukan input), tidak pernah ikut disimpan/dikirim, dan tidak menyentuh logika `updateDataFormat`.
- Dataset Kapanewon (ST921–925, ST95) dan Kabupaten (ST91) tidak berubah sama sekali (flag false → struktur respons identik).
- Master yang berubah (mis. pemindahan kalurahan antar kapanewon via menu Master Wilayah) otomatis tercermin di pop-up karena dibaca langsung dari ref.

## 2. Perubahan (6 file, tanpa migration)

| File | Isi |
| --- | --- |
| `FormatData.php`, `FormatDatagenderFix.php`, `VerifikasiDataMatrix.php` | Helper `lengkapiKapanewonKalurahan()` dipanggil di `admin_getDataFormat`: bila `header_baris = 'Kalurahan'`, sisipkan key `kapanewon` sebelum `nama_baris` per baris + flag `tampilkan_kapanewon` |
| `FormatData.js`, `FormatDatagenderFix.js`, `VerifikasiDataMatrix.js` | Render `<th rowspan=3>Kapanewon</th>` (hanya saat flag) dan sel `<td nowrap>` untuk key `kapanewon` sebelum cabang input metrik |

## 3. Verifikasi

1. **Struktur respons (HTTP nyata, sesi admin + CSRF):** ST931/2025 → baris pertama `kode_baris ST931.1` berpasangan `kapanewon: "Moyudan"` sebelum `nama_baris: "Sumberrahayu"`; ST94 ber-flag; Fix ST934 → Gamping/Ambarketawang; Verif ST935 → 86 baris ber-flag; ST921 → 0 key `kapanewon`, flag false.
2. **Uji simpan penuh:** unverify ST931/2025 → ubah 1 sel lewat `updateDataFormat` (nilai 12) → DB berubah → kembalikan → verify → publish → **payload `stunting-data.php` byte-identik vs baseline (10.150.562 B, diff 0)** — membuktikan kolom baru tidak mencemari jalur save maupun publikasi.
3. Lint: `php -l` 3 file ✓, `node --check` 3 file ✓.

## 4. Catatan insiden pengujian (transparan)

Saat uji tulis, indeks baris sempat diasumsikan = suffix `kode_baris` (padahal indeks kirim = urutan `no_urut`), sehingga nilai uji `14/94` sempat tertulis ke Ambarketawang (`ST931.23`, no_urut 1). Nilai telah **dikembalikan ke baseline 32**, diverifikasi per-baris terhadap `baseline_payload.json` (Sukoharjo dkk utuh 29) dan uji byte-diff total = 0. Tidak ada data lain yang tersentuh.

## 5. Status file

Belum di-commit: 11 file modifikasi + 2 untracked (termasuk laporan split sebelumnya & migration `2026_09_26_09`). Entri `docs/LOG_MIGRASI.md` §4 baris 11 sudah ditambahkan.
