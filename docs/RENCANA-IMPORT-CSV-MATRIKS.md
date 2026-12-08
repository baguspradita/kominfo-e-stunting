# Rencana Implementasi — Import/Export Template CSV pada Menu Input Matriks Stunting

Tanggal: 16 September 2026 · Status: **sudah diimplementasikan** (lolos uji HTTP end-to-end) · Pemilik fitur: modul `FormatData`

## 1. Ringkasan yang diminta

Pada menu **Input Matriks Stunting**, tiap matriks (dataset `data_pilah`) menyediakan **template CSV sendiri**:

1. User membuka matriks → modal menampilkan grid + tombol **Download Template CSV**.
2. User mengunduh template → mengisi nilai pada template (nama baris sudah terisi, kolom nilai kosong).
3. User mengunggah template yang sudah diisi → data CSV langsung masuk ke database matriks (`data_pilah_cell`).

## 2. Keputusan desain (dikonfirmasi)

| Aspek | Keputusan |
| --- | --- |
| Cakupan tahun | **Semua tahun aktif dalam satu template** (`ref_tahun WHERE aktif=1`) |
| Isi template saat unduh | **Nama baris terisi, kolom nilai kosong** (bukan prefill data lama) |
| Letak tombol | **Di dalam modal matriks**, sebaris dengan dropdown tahun |
| Alur simpan | **Import langsung simpan ke DB** — upload CSV → server parse → upsert `data_pilah_cell` (pola sama `admin_updateDataFormat`) |
| Delimiter | `;` saat generate + `BOM UTF-8`; saat import **auto-detect** (`;`, `,`, `\t`) |
| Format angka | Desimal titik (`.`), kompatibel `(float)str_replace(',', '.', $val)` seperti save manual |
| Sel kosong pada impor | **Dilewati** (tidak menimpa data lama) |
| Verifikasi | Reset `is_verified=0` untuk (matriks, tahun) yang terdampak — kebijakan "edit = re-verify" |

## 3. Contoh format template CSV

Dataset **ST926 — SASARAN RESIKO STUNTING PER KAPANEWON** (kolom: `bumil_kek`, `bumil_anemia`, `bblr`), tahun aktif 2023–2026:

```csv
sep=,
Tahun,Kapanewon,Bumil KEK (%),Bumil Anemia (%),BBLR (%)
2023,Berbah,,,
2023,Cangkringan,,,
2023,Depok,,,
...
2024,Berbah,,,
...
2025,Berbah,,,
```

Catatan template:

- Delimiter **koma (`,`)** + baris pertama deklarasi **`sep=,`** agar Excel secara tegas memecah tiap nilai ke kolom sendiri (1 kolom = 1 data) apa pun locale/regional system. File tetap berekstensi `.csv` ber-BOM UTF-8.
- Baris nama kolom **tidak dibungkus kutip** (susunan baris dibentuk manual, hanya field yang memuat koma/kutip/baris-baru yang di-quote — bukan `fputcsv` yang mengutip semua field ber-spasi di PHP 8.4).
- Kolom pertama **`Tahun`** (isi otomatis & berulang per baris×tahun).
- Kolom baris dinamai sesuai nilai `header_baris` dataset:
  - `Kapanewon` (untuk dataset `header_baris='Kapanewon'`, 17 baris),
  - `Kalurahan` (untuk dataset `header_baris='Kalurahan'`, 86 baris) — ditambah kolom keterangan `Kapanewon` (induk) agar user tahu kalurahan masuk wilayah mana (kolom ini tidak dibaca saat impor).
- Kolom data berikutnya = makna `nama_kolom` dari `data_pilah_kolom` (diurutkan `kode_kolom ASC`), hanya yang `aktif = 1`.
- Jumlah baris = (jumlah baris matriks) × (jumlah tahun dalam template). Contoh ST926: 17 × 4 = 68 baris data + 1 baris header **bila tanpa filter tahun**; **dengan param `tahun` hanya 1 tahun** → 17 baris data + 1 header (contoh Kalurahan ST931: 86 + 1 = 87 baris).
- **Template mengikuti tahun terpilih di dropdown modal.** Tombol download mengirim param `tahun` (mis. `tahun=2023`); backend memvalidasi tahun itu aktif (`ref_tahun WHERE aktif=1`) lalu menyusun hanya baris tahun tersebut. Tanpa param → semua tahun aktif (perilaku lama).
- Nama file memakai **judul matriks** (sanitasi: karakter selain `[A-Za-z0-9]` → `_`, dipangkas ≤ 70 char) + tahun: `template_<judul sanitasi>_<tahun>.csv`. Contoh: `template_CAKUPAN_PENDAMPINGAN_TPK_PER_KAPANEWON_2023.csv`, `template_JUMLAH_ANAK_STUNTING_PER_KALURAHAN_2023.csv`. Tanpa param tahun → nama lama `template_<kode_data_pilah>.csv`.
- Header diberi `BOM UTF-8` (`\xEF\xBB\xBF`) agar karakter aksen terbaca di Excel.

## 4. Perubahan yang akan dibuat

### 4.1 `modules/FormatData/FormatData.php`

Tambah 2 action publik (`option=admin`) + helper:

**a. `admin_templateCsv()`** — unduh template:

1. Baca `kode_data_pilah` dari param; cek `isDataInScope()`.
2. Ambil:
   - kolom aktif: `data_pilah_kolom WHERE kode_data_pilah=:k AND aktif=1 ORDER BY kode_kolom`
   - baris: `data_pilah_baris WHERE kode_data_pilah=:k ORDER BY no_urut` (termasuk `nama_baris`)
   - tahun aktif: `ref_tahun WHERE aktif=1 ORDER BY CAST(tahun AS UNSIGNED)`
   - `header_baris` & `judul_data_pilah` dari `data_pilah`
3. **Filter tahun:** bila param `tahun` terisi → validasi termasuk tahun aktif, gunakan hanya 1 tahun itu; bila tidak → semua tahun aktif.
4. Bila `header_baris = 'Kalurahan'`, sisipkan kolom induk `Kapanewon` dari `ref_kalurahan JOIN ref_kapanewon` (hanya keterangan).
5. Susun CSV (baris header + baris data), output:
   - `header('Content-Type: text/csv; charset=utf-8')`
   - `header('Content-Disposition: attachment; filename="template_<judul sanitasi>_<tahun>.csv"')` (judul via `sanitasiNamaFile()`; tanpa tahun → `template_<kode>.csv`)
   - cetak `\xEF\xBB\xBF` lalu `sep=,` baris pertama lalu isi CSV (delimiter `,`), lalu `exit`.
   - Baris disusun manual (`buildCsvLine`) — bukan `fputcsv` — agar nama kolom ber-spasi tidak dikutip.

**b. `admin_importDataFormat()`** — impor langsung ke DB:

1. Terima `$_FILES['csv_file']` + param `kode_data_pilah`; cek scope `isDataInScope()`.
2. Validasi upload: `error === UPLOAD_ERR_OK`, ekstensi `.csv`, ukuran ≤ ~10 MB.
3. Baca isi file, buang `BOM`; bila baris pertama diawali `sep=`, jadikan deklarasi delimiter lalu di-skip; bila tidak, auto-detect delimiter (`;`, `,`, `\t` — hitung kemunculan di baris header).
4. Parse per baris dengan pemrosesan nilai bertanda kutip (`"..."`).
5. Bangun peta header → kolom:
   - kolom `Tahun`,
   - kolom baris (`Kapanewon` / `Kalurahan` / `Nama`),
   - kolom data → dicocokkan ke `nama_kolom` dari `data_pilah_kolom` (aktif).
6. Untuk tiap baris data:
   - ambil `tahun` (int)
   - lookup `nama_baris` → `kode_baris`
   - nama tidak dikenali → taruh ke daftar `skipped`
   - untuk tiap kolom data yang terisi (non-empty): `$val = (float)str_replace(',', '.', $cell)`
   - sel kosong → **skip** (tidak timpa)
   - upsert sel (pola sama `admin_updateDataFormat`):
     - `SELECT COUNT(*) WHERE tahun,kode_data_pilah,kode_kolom,kode_baris`
     - `0` → `INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_kolom, kode_baris, val)`
     - else → `UPDATE data_pilah_cell SET val=:val WHERE ...`
7. Kumpulkan tahun yang terdampak; untuk tiap tahun: `UPDATE data_pilah_verifikasi SET is_verified=0 WHERE kode_data_pilah=:k AND tahun=:t AND is_verified=1`.
8. Return JSON:
   ```json
   {
     "success": true,
     "msg": "Import selesai: X baris, Y sel ditambah, Z sel diperbarui, W baris dilewati (nama tak dikenal)",
     "rows": X, "inserted": Y, "updated": Z, "skipped": [...]
   }
   ```

### 4.2 `modules/FormatData/FormatData.html`

Dalam modal `#myModalFormatForm`, sebaris dengan element dropdown tahun (`#idTahun`):

- Tambahkan tombol **"Download Template CSV"** (id `btTemplateCsv`, class `btn btn-outline-primary btn-sm`).
- Tambahkan tombol **"Import CSV"** (id `btImportCsv`, class `btn btn-outline-success btn-sm`).
- Tambahkan hidden `<input type="file" id="fileImportCsv" accept=".csv" style="display:none">`.
- Tombol dinonaktifkan (`disabled`) sampai modal memuat matriks via `loadFormFormat()`.

### 4.3 `modules/FormatData/FormatData.js`

Dalam `loadFormFormat()` (di dalam `.done(...)`), tambah wiring:

1. **Download template** — *implementasi memakai form POST ber-_csrf_token_ ke iframe tersembunyi (pola `ExportExcel`), BUKAN GET `window.location`, karena `service.php` mewajibkan CSRF untuk semua request non-publik termasuk GET:*
   ```js
   var $iframe = $('<iframe>', { name: 'formatCsvFrame', style: 'display:none' }).appendTo('body');
   var $form = $('<form>', { method: 'POST', action: 'service.php', target: 'formatCsvFrame' });
   $('<input>', { type: 'hidden', name: 'Module', value: MyApp.curMod }).appendTo($form);
   $('<input>', { type: 'hidden', name: 'option', value: 'admin' }).appendTo($form);
   $('<input>', { type: 'hidden', name: 'action', value: 'templateCsv' }).appendTo($form);
   $('<input>', { type: 'hidden', name: 'kode_data_pilah', value: kode }).appendTo($form);
   $('<input>', { type: 'hidden', name: '_csrf_token', value: MyApp.csrfToken }).appendTo($form);
   $('body').append($form);
   $form.submit();
   $form.remove();
   setTimeout(function () { $iframe.remove(); }, 60000);
   ```
2. **Pilih file import** (`fileImportCsv` `change`):
   ```js
   var fd = new FormData();
   fd.append('Module', MyApp.curMod);
   fd.append('option', 'admin');
   fd.append('action', 'importDataFormat');
   fd.append('kode_data_pilah', MyApp.$me.dataRowFormat.kode_data_pilah);
   fd.append('csv_file', file);
   $.ajax({ url: 'service.php', type: 'POST', data: fd,
            processData: false, contentType: false, dataType: 'json' })
     .done(function (resp) {
        if (resp && resp.success) { alert(resp.msg); loadFormFormat(MyApp.$me.dataRowFormat, idTahun.val()); oTable.ajax.reload(); }
        else { alert((resp && resp.msg) || 'Import gagal'); }
     });
   ```
   - CSRF otomatis oleh `$.ajaxSetup` di `app/main.js` (header `X-CSRF-Token`).
   - Setelah sukses: reset `fileImportCsv.value = ''`.

## 5. Hal yang tidak diubah

- Modul `VerifikasiDataMatrix` dan `FormatDatagenderFix` (pola serupa, bukan lingkup permintaan).
- `admin_updateDataFormat`, `genQueryDataPilah`, struktur tabel — kerja ulang hanya ditambahkan.
- Logika dashboard publik / publisher.

## 6. Verifikasi (setelah implementasi)

> Status: **SUDAH LULUS**. Hasil terverifikasi langsung:
> - `php -l` & `node --check` bersih.
> - CLI harness session admin palsu: template ST926 (Kapanewon) 70 baris & ST931 (Kalurahan) 346 baris — dimulai `sep=,`, header koma tanpa kutip (mis. `Tahun,Kapanewon,BBLR (%),Bumil Anemia (%),Bumil KEK (%)`), BOM `EF BB BF`; sandbox `TMPCSV` uji round-trip (update/insert/skip/verifikasi) untuk delimit `,` (dgn/tanpa `sep=`) dan `;` — sukses; nilai desimal koma yang di-quote Excel (`"1,5"`) terbaca benar.
> - HTTP nyata via Apache + `service.php` (session + CSRF): POST form ber-_csrf_token_ → `templateCsv` ST926 terunduh 70 baris (baris pertama `sep=,`); multipart `importDataFormat` pada sandbox `TMPCSV` (file format baru `sep=,` + koma, BOM): `inserted 1, updated 1, skipped 1 (Prajen), unverified 1 (2023 1→0)` — lalu sandbox dibersihkan; data asli tak tersentuh.
> - **Bugfix mapping kolom baris (template Kalurahan):** impor `template_ST931.csv` asli (baris pertama `sep=,`, header `Tahun,Kalurahan,Kapanewon,...`) ke sandbox level Kalurahan → **344 baris dikenali, `skipped: []`**, 0 sel ditulis; sebelumnya semua 344 baris ter-skip karena kolom `Kapanewon` (info) tertimpa sebagai kolom baris. Uji negatif (template Kapanewon diimpor ke dataset Kalurahan) → error eksplisit "Struktur kolom CSV tidak dikenali"; regresi dataset Kapanewon tetap sukses.

1. `php -l modules/FormatData/FormatData.php` dan `node --check modules/FormatData/FormatData.js`.
2. Buka modul → klik aksi tiap matriks → tombol muncul → unduh `template_ST926.csv` → buka di Excel → tiap nilai di kolom sendiri (baris pertama `sep=,`, header tanpa kutip) + 68 baris data (nama terisi, nilai kosong).
3. Isi beberapa nilai → impor → cek:
   - nilai muncul di grid modal & `data_pilah_cell` di DB,
   - sel kosong tidak menimpa data lama,
   - `is_verified` turun jadi 0 utk tahun terdampak,
   - nama baris salah → muncul di ringkasan `skipped`.
4. File `.txt`/bukan CSV → ditolak; ukuran > 10 MB → ditolak.

## 7. Catatan implementasi (deviasi dari rencana)

- **Template CSV mengikuti tahun terpilih + nama file berbasis judul:** tombol download mengirim param `tahun` dari dropdown modal; `admin_templateCsv()` memfilter ke 1 tahun aktif itu (tanpa param → semua tahun aktif). Nama file `template_<judul sanitasi>_<tahun>.csv` (huruf besar, non-alfanumerik→`_`, ≤70 char) — revisi dari `template_<kode>.csv`.
- **Templat CSV memakai delimiter koma + deklarasi `sep=,` di baris pertama** (dengan BOM UTF-8) — hasil revisi dari `;` karena Excel di mesin user tidak memecah file `;` (semua data menumpuk di 1 kolom). Baris disusun manual (`buildCsvLine`) bukan `fputcsv` agar nama kolom ber-spasi tidak dikutip. Importer otomatis menerima file `sep=,` dan tetap auto-detect `;`/`,`/tab untuk file lama.
- **Download memakai hidden form POST + `_csrf_token`** (bukan `window.location` GET) karena `service.php` mewajibkan CSRF untuk semua request non-publik termasuk GET; pola menyusul `ExportExcel`.
- **Aksi terdaftar lewat migrasi** `2026_09_27_02_register_formatdata_csv_actions.sql` (tabel `actions` module `format-datagender`, grup `admin` & `operator`) — wajib, karena dispatcher `service.php` memeriksa `getAction()`/`isAllowed()`.
- **Upsert** memakai `kode_kolom`/`kode_baris` penuh dari tabel (mis. `ST926.bblr`, `ST926.1`) — sama identik dengan komponen matcher `admin_updateDataFormat`.
- **Filter tahun template + nama file judul:** unduh per-tahun via HTTP → `tahun=2023` ST95 = 19 baris (header + 17 kapanewon) dengan nama `template_CAKUPAN_PENDAMPINGAN_TPK_PER_KAPANEWON_2023.csv`; ST931 = 88 baris (header + 86 kalurahan) nama `template_JUMLAH_ANAK_STUNTING_PER_KALURAHAN_2023.csv`; tanpa `tahun` → tetap 70 baris `template_ST926.csv`; `tahun=2015` (non-aktif) → error eksplisit. Impor single-year round-trip (sandbox, 2 baris) → `1 sel baru, 1 sel diperbarui, skipped:[]`.
- **Bugfix mapping header impor:** saat menyusun peta kolom, kolom `Kapanewon` di-skip sebagai kolom info KALURAHAN terlebih dahulu (hanya untuk dataset `header_baris != 'Kapanewon'`) sebelum label baris generik; kolom baris dipilih dari label persis (`Kalurahan`/`Kapanewon`/`Nama`) dan fallback ke label generik. Tanpa ini, template Kalurahan (`Tahun,Kalurahan,Kapanewon,...`) membuat kolom `Kapanewon` menimpa kolom baris → semua baris "nama tidak dikenali".
- **Reset verifikasi** hanya menghitung & menonaktifkan tahun yang BENAR-BENAR `is_verified=1` (menyusul semantik jalur simpan manual).

## 8. File yang terlibat

| File | Aksi |
| --- | --- |
| `modules/FormatData/FormatData.php` | Edit — tambah `admin_templateCsv`, `admin_importDataFormat`, `detectCsvDelimiter`, `parseCsvLines` |
| `modules/FormatData/FormatData.html` | Edit — tombol download/import + hidden file input di modal |
| `modules/FormatData/FormatData.js` | Edit — wiring tombol download (form POST iframe) & import (FormData ajax) |
| `migrations/2026_09_27_02_register_formatdata_csv_actions.sql` | Baru — daftarkan 2 aksi + grant admin/operator |
| `docs/RENCANA-IMPORT-CSV-MATRIKS.md` | Acuan pembuatan ini |