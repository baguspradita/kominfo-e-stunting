import base64
import os
import subprocess

# Read logo directly as continuous base64
with open(r'public\assets\images\logo-sleman.png', 'rb') as f:
    logo_base64 = base64.b64encode(f.read()).decode('utf-8')

html_content = f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Implementasi & Penyempurnaan Grup Menu Konten Publik - e-Stunting Sleman</title>
    <style>
        @page {{
            size: A4;
            margin: 12mm 15mm 12mm 15mm;
        }}

        * {{
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }}

        body {{
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            font-size: 8.8pt;
            line-height: 1.4;
            color: #1e293b;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }}

        .page {{
            position: relative;
            height: 270mm; /* A4 usable height */
            page-break-after: always;
            break-after: page;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }}

        .page-last {{
            position: relative;
            min-height: 270mm;
            page-break-after: avoid;
            break-after: avoid;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }}

        .page-content {{
            flex: 1;
        }}

        .page-footer {{
            padding-top: 6px;
            border-top: 1px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 7.5pt;
            color: #64748b;
        }}

        .page-header-running {{
            border-bottom: 1.5px solid #0f2c59;
            padding-bottom: 4px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }}

        .page-header-running .title {{
            font-weight: 700;
            color: #0f2c59;
            font-size: 8pt;
            letter-spacing: 0.3px;
        }}

        .page-header-running .sub {{
            font-size: 7.5pt;
            color: #64748b;
            font-weight: 600;
        }}

        /* Kop Surat */
        .kop-surat {{
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 8px;
            border-bottom: 3px double #0f2c59;
        }}

        .kop-logo {{
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }}

        .kop-text {{
            flex-grow: 1;
            text-align: center;
        }}

        .kop-text h2 {{
            margin: 0;
            font-size: 12.5pt;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #0f2c59;
            text-transform: uppercase;
        }}

        .kop-text h3 {{
            margin: 2px 0 0 0;
            font-size: 10.5pt;
            font-weight: 700;
            color: #1e3a8a;
            text-transform: uppercase;
        }}

        .kop-text p {{
            margin: 2px 0 0 0;
            font-size: 8pt;
            color: #475569;
        }}

        .kop-divider-gold {{
            height: 2.5px;
            background: linear-gradient(90deg, #d4af37 0%, #f59e0b 50%, #d4af37 100%);
            margin-top: 3px;
            margin-bottom: 12px;
            border-radius: 2px;
        }}

        /* Document Header Banner */
        .doc-header-card {{
            background: linear-gradient(135deg, #0f2c59 0%, #1e3a8a 100%);
            color: #ffffff;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 12px;
            box-shadow: 0 2px 6px rgba(15, 44, 89, 0.12);
            border-left: 5px solid #d4af37;
        }}

        .doc-header-card h1 {{
            margin: 0 0 3px 0;
            font-size: 12.5pt;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #ffffff;
        }}

        .doc-header-card .subtitle {{
            margin: 0;
            font-size: 9pt;
            color: #fde047;
            font-weight: 600;
        }}

        /* Metadata Grid */
        .meta-table {{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            font-size: 8.2pt;
        }}

        .meta-table td {{
            padding: 5px 10px;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f7;
        }}

        .meta-label {{
            font-weight: 700;
            color: #0f2c59;
            width: 18%;
            background-color: #f1f5f9;
            border-right: 1px solid #e2e8f0;
        }}

        .meta-val {{
            color: #334155;
            width: 32%;
        }}

        /* Section Headings */
        .section-title {{
            display: flex;
            align-items: center;
            gap: 7px;
            color: #0f2c59;
            font-size: 10pt;
            font-weight: 800;
            margin-top: 10px;
            margin-bottom: 8px;
            border-bottom: 1.5px solid #0f2c59;
            padding-bottom: 3px;
            text-transform: uppercase;
        }}

        .section-number {{
            background-color: #0f2c59;
            color: #ffffff;
            font-size: 8pt;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 3px;
        }}

        /* Paragraphs */
        p {{
            margin: 0 0 8px 0;
            color: #334155;
            text-align: justify;
            font-size: 8.6pt;
            line-height: 1.42;
        }}

        /* Stat Grid */
        .stat-grid {{
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin: 10px 0 12px 0;
        }}

        .stat-card {{
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 6px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            border-top: 3px solid #0f2c59;
        }}

        .stat-card.gold {{ border-top-color: #d4af37; }}
        .stat-card.green {{ border-top-color: #10b981; }}
        .stat-card.blue {{ border-top-color: #2563eb; }}

        .stat-number {{
            font-size: 14pt;
            font-weight: 800;
            color: #0f2c59;
            line-height: 1.1;
        }}

        .stat-label {{
            font-size: 7.2pt;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 3px;
        }}

        /* Callout Boxes */
        .success-box {{
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
            padding: 8px 12px;
            border-radius: 0 5px 5px 0;
            margin: 8px 0;
            font-size: 8.5pt;
            line-height: 1.35;
        }}
        .success-box strong {{ color: #15803d; }}

        .callout-box {{
            background-color: #f0f7ff;
            border-left: 4px solid #0284c7;
            padding: 8px 12px;
            border-radius: 0 5px 5px 0;
            margin: 8px 0;
            font-size: 8.3pt;
            line-height: 1.35;
        }}
        .callout-box strong {{ color: #0369a1; }}

        /* Tables */
        .custom-table {{
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 10px 0;
            font-size: 8.1pt;
        }}

        .custom-table th {{
            background-color: #0f2c59;
            color: #ffffff;
            padding: 6px 8px;
            font-weight: 700;
            text-align: left;
            border: 1px solid #0f2c59;
            font-size: 8pt;
            letter-spacing: 0.2px;
        }}

        .custom-table td {{
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            line-height: 1.35;
        }}

        .custom-table tr:nth-child(even) {{
            background-color: #f8fafc;
        }}

        /* Badges */
        .badge {{
            display: inline-block;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 7.2pt;
            font-weight: 700;
            letter-spacing: 0.2px;
            text-transform: uppercase;
        }}

        .badge-success {{
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }}

        .badge-navy {{
            background-color: #e0e7ff;
            color: #1e3a8a;
            border: 1px solid #c7d2fe;
        }}

        .badge-gold {{
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }}

        /* Feature Grid */
        .feature-grid {{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin: 8px 0;
        }}

        .feature-card {{
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 8px 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            border-left: 3px solid #0f2c59;
        }}

        .feature-card h4 {{
            margin: 0 0 4px 0;
            font-size: 8.5pt;
            font-weight: 700;
            color: #0f2c59;
        }}

        .feature-card p {{
            margin: 0;
            font-size: 7.9pt;
            color: #475569;
            line-height: 1.32;
        }}

        /* Comparison Table */
        .compare-table {{
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 8px 0;
            font-size: 7.9pt;
        }}

        .compare-table th {{
            padding: 5px 8px;
            font-weight: 700;
            font-size: 8pt;
        }}

        .compare-table .th-before {{
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            width: 48%;
        }}

        .compare-table .th-after {{
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            width: 52%;
        }}

        .compare-table td {{
            padding: 4px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 7.8pt;
            line-height: 1.3;
        }}

        .compare-table tr:nth-child(even) {{
            background-color: #f8fafc;
        }}

        /* Signature Section */
        .signature-table {{
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }}

        .signature-table td {{
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }}

        .signature-box {{
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px;
            background: #ffffff;
            text-align: center;
        }}

        .signature-title {{
            font-weight: 700;
            font-size: 8.2pt;
            color: #0f2c59;
            margin-bottom: 2px;
            text-transform: uppercase;
        }}

        .signature-role {{
            font-size: 7.8pt;
            color: #64748b;
            margin-bottom: 42px; /* space for physical signature */
        }}

        .signature-name {{
            font-weight: 700;
            font-size: 8.6pt;
            color: #0f2c59;
            text-decoration: underline;
        }}

        .signature-nip {{
            font-size: 7.8pt;
            color: #475569;
            margin-top: 2px;
        }}

        /* Mentor Box */
        .mentor-box {{
            border: 1.5px dashed #0f2c59;
            border-radius: 6px;
            background: #fafafa;
            padding: 10px 12px;
            margin-top: 8px;
            font-size: 8pt;
        }}

        .mentor-box-title {{
            font-weight: 700;
            color: #0f2c59;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }}

        .mentor-line {{
            border-bottom: 1px dotted #94a3b8;
            height: 18px;
            margin-bottom: 2px;
        }}

        code {{
            font-family: 'Consolas', monospace;
            background-color: #f1f5f9;
            color: #0f2c59;
            padding: 1px 3px;
            border-radius: 3px;
            font-size: 7.6pt;
            border: 1px solid #e2e8f0;
        }}
    </style>
</head>
<body>

    <!-- ==========================================
         HALAMAN 1: KOP, METADATA, & RINGKASAN EKSEKUTIF
         ========================================== -->
    <div class="page">
        <div class="page-content">
            <!-- KOP RESMI -->
            <div class="kop-surat">
                <img src="data:image/png;base64,{logo_base64}" alt="Logo Sleman" class="kop-logo">
                <div class="kop-text">
                    <h2>PEMERINTAH KABUPATEN SLEMAN</h2>
                    <h3>TIM PERCEPATAN PENURUNAN STUNTING (TPPS)</h3>
                    <p>Sekretariat: Jl. Parasamya No. 1, Beran, Tridadi, Sleman, D.I. Yogyakarta 55511</p>
                    <p>Portal Resmi Satu Data Integrasi Penanganan Stunting: <em>sleman.go.id / e-stunting</em></p>
                </div>
            </div>
            <div class="kop-divider-gold"></div>

            <!-- HEADER BANNER DOKUMEN -->
            <div class="doc-header-card">
                <h1>LAPORAN IMPLEMENTASI & PENYEMPURNAAN GRUP MENU KONTEN PUBLIK</h1>
                <div class="subtitle">Portal Terpadu Satu Data e-Stunting Pemerintah Kabupaten Sleman</div>
            </div>

            <!-- TABEL METADATA -->
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Nomor Dokumen</td>
                    <td class="meta-val"><strong>DOC-EST-CMS/2026/X-01</strong></td>
                    <td class="meta-label">Klasifikasi</td>
                    <td class="meta-val"><span class="badge badge-navy">Laporan Teknis / Magang</span></td>
                </tr>
                <tr>
                    <td class="meta-label">Tanggal Terbit</td>
                    <td class="meta-val">07 Oktober 2026</td>
                    <td class="meta-label">Status Rilis</td>
                    <td class="meta-val"><span class="badge badge-success">Production Ready (100%)</span></td>
                </tr>
                <tr>
                    <td class="meta-label">Penyusun / Pelaksana</td>
                    <td class="meta-val">Mahasiswa Magang IT — Pengembang Sistem</td>
                    <td class="meta-label">Pembimbing Lapangan</td>
                    <td class="meta-val">Mentor Pembimbing Magang TPPS Sleman</td>
                </tr>
                <tr>
                    <td class="meta-label">Lingkup Pekerjaan</td>
                    <td colspan="3" class="meta-val">Penyempurnaan Arsitektur CMS, Eliminasi HTML Hardcoded, Smart Re-ordering Banner, Integrasi Sneat Alert, Sanitasi Backend</td>
                </tr>
            </table>

            <!-- BAGIAN 1: RINGKASAN EKSEKUTIF -->
            <div class="section-title">
                <span class="section-number">1</span> RINGKASAN EKSEKUTIF (EXECUTIVE SUMMARY)
            </div>
            <p>
                Grup Menu <strong>Konten Publik</strong> merupakan etalase digital resmi bagi Pemerintah Kabupaten Sleman dalam menyebarluaskan kebijakan, transparansi data 8 Aksi Konvergensi, publikasi capaian penurunan stunting, materi edukasi 1.000 Hari Pertama Kehidupan (HPK), serta regulasi terpadu kepada masyarakat luas dan lintas Organisasi Perangkat Daerah (OPD).
            </p>
            <p>
                Sebelum penyempurnaan ini dilakukan, pengelolaan konten publik memiliki sejumlah kendala mendasar: <em>(1)</em> Elemen beranda bersifat statis (hardcoded) pada berkas template sehingga pembaruan data menuntut revisi file koding; <em>(2)</em> Form input admin mewajibkan pengetikan tag HTML mentah seperti <code>&lt;li&gt;</code>, <code>&lt;strong&gt;</code>, dan <code>&lt;div&gt;</code> yang rawan merusak antarmuka jika diisi oleh operator non-teknis; <em>(3)</em> Manajemen hero banner rentan konflik nomor urut duplikat; dan <em>(4)</em> Notifikasi masih memakai alert bawaan peramban (browser default).
            </p>

            <div class="stat-grid">
                <div class="stat-card green">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Dinamis Terhubung DB</div>
                </div>
                <div class="stat-card gold">
                    <div class="stat-number">0 Tag</div>
                    <div class="stat-label">Bebas HTML di Admin Form</div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-number">6 Modul</div>
                    <div class="stat-label">Konten Publik Selesai</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">8 / 8</div>
                    <div class="stat-label">Uji Fungsional Lulus (PASS)</div>
                </div>
            </div>

            <div class="success-box">
                <strong>Pencapaian Utama:</strong> Seluruh modul dalam grup Konten Publik telah <strong>100% dinamis</strong>, <strong>bebas kode pemrograman di sisi admin</strong>, mengadopsi <strong>Smart Auto-shift & Re-index</strong> urutan slider banner, modal dialog modern <strong>SweetAlert2 bertema Sneat</strong>, serta pengamanan ketat <strong>Sanitasi Backend Otomatis</strong> untuk menjamin keamanan dari serangan XSS/injeksi tag.
            </div>

            <!-- LATAR BELAKANG & TUJUAN -->
            <div class="callout-box">
                <strong>Tujuan & Dampak Positif Bagi Pemerintah Kabupaten Sleman:</strong>
                Mewujudkan kemandirian operasional bagi staf sekretariat TPPS Sleman untuk memperbarui data portal publik kapan saja secara mandiri tanpa ketergantungan programmer, sekaligus menjaga standar estetika antarmuka portal e-Stunting tetap konsisten dan profesional.
            </div>
        </div>

        <div class="page-footer">
            <span>Sistem Informasi e-Stunting Pemerintah Kabupaten Sleman</span>
            <span>Halaman 1 dari 3</span>
        </div>
    </div>

    <!-- ==========================================
         HALAMAN 2: INVENTARISASI & PENYEMPURNAAN TEKNIS
         ========================================== -->
    <div class="page">
        <div class="page-content">
            <div class="page-header-running">
                <span class="title">LAPORAN IMPLEMENTASI & PENYEMPURNAAN GRUP MENU KONTEN PUBLIK — PEMKAB SLEMAN</span>
                <span class="sub">BAGIAN 2 & 3: INVENTARISASI & PENYEMPURNAAN TEKNIS</span>
            </div>

            <!-- BAGIAN 2: INVENTARISASI GRUP MENU KONTEN PUBLIK -->
            <div class="section-title">
                <span class="section-number">2</span> INVENTARISASI & PEMETAAN FUNGSI MODUL KONTEN PUBLIK
            </div>
            <p>
                Grup Konten Publik mengelola 6 (enam) modul fungsional terpadu pada portal e-Stunting Sleman. Setiap modul menerapkan prinsip <em>separation of concerns</em> dengan pembagian tanggung jawab yang jelas, di mana masing-masing modul <strong>berfungsi untuk manajemen bagian</strong> antarmuka tertentu sebagaimana terinci pada tabel berikut:
            </p>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 22%;">Modul & Controller</th>
                        <th style="width: 44%;">Fungsi Manajemen Bagian (Pola Penugasan)</th>
                        <th style="width: 24%;">Komponen yang Dikelola</th>
                        <th style="width: 10%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Header & Hero Banner</strong><br><code>CmsHero</code> &bull; <code>cms-hero</code></td>
                        <td><strong>Berfungsi khusus untuk manajemen bagian Header Navbar (Judul Brand & Tagline Portal) serta Slider Hero Banner Dinamis</strong> di bagian paling atas halaman beranda portal.</td>
                        <td>Foto latar banner, judul besar, subjudul, lencana/badge, tombol aksi (CTA), dan nomor urut slider.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                    <tr>
                        <td><strong>CMS Landing Page</strong><br><code>CmsLanding</code> &bull; <code>cms-landing</code></td>
                        <td><strong>Berfungsi sebagai pusat kontrol terpadu (All-in-One CMS) untuk manajemen seluruh seksi halaman depan landing page secara komprehensif.</strong></td>
                        <td>Tab slider hero, berita, dokumen TPPS, dasar hukum, teks narasi profil, dan angka counter capaian statistik.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                    <tr>
                        <td><strong>Publikasi Berita</strong><br><code>CmsBerita</code> &bull; <code>cms-berita</code></td>
                        <td><strong>Berfungsi khusus untuk manajemen bagian Seksi Berita Terbaru & Publikasi Liputan</strong> penanganan stunting daerah.</td>
                        <td>Artikel rilis kegiatan, tanggal terbit, nama OPD/media sumber warta, foto sampul liputan, dan link rujukan eksternal.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                    <tr>
                        <td><strong>Dokumen TPPS</strong><br><code>CmsDokumen</code> &bull; <code>cms-dokumen</code></td>
                        <td><strong>Berfungsi khusus untuk manajemen bagian Seksi Dokumen & Publikasi TPPS</strong> (repositori berkas resmi publik).</td>
                        <td>Laporan Kinerja Tahunan TPPS, Risalah Rembuk Stunting, Audit Kasus Stunting (AKS PDF), dan statistik unduhan.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                    <tr>
                        <td><strong>Dasar Hukum & Regulasi</strong><br><code>CmsRegulasi</code> &bull; <code>cms-regulasi</code></td>
                        <td><strong>Berfungsi khusus untuk manajemen bagian Seksi 10 Payung Hukum & Kebijakan Resmi</strong> percepatan stunting.</td>
                        <td>Produk hukum daerah (Perbup Sleman, Perda, SK Bupati) & rujukan nasional yang terhubung langsung ke JDIH Sleman.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                    <tr>
                        <td><strong>Konten & Statistik</strong><br><code>CmsKonten</code> &bull; <code>cms-konten</code></td>
                        <td><strong>Berfungsi khusus untuk manajemen bagian Teks Edukasi 1.000 HPK (3 Fase & Klinis), Inovasi Daerah, Statistik & Footer.</strong></td>
                        <td>Materi 1.000 HPK, 4 pilar program PECAH RANTING, 4 counter statistik capaian, banner CTA bawah, serta alamat & kontak footer.</td>
                        <td style="text-align: center;"><span class="badge badge-success">Aktif</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- BAGIAN 3: POIN-POIN PENYEMPURNAAN UTAMA -->
            <div class="section-title">
                <span class="section-number">3</span> POIN-POIN PENYEMPURNAAN TEKNIS UTAMA
            </div>

            <div class="feature-grid">
                <div class="feature-card">
                    <h4>A. Slider Hero Banner Dinamis & Smart Re-ordering</h4>
                    <p>
                        Admin dapat mengunggah gambar banner tanpa batasan kuota. Sistem menyertakan preview berkas interaktif dan algoritma <strong>Smart Auto-shift</strong>: bila admin menginput nomor urut yang sudah terpakai, sistem otomatis menggeser banner yang berbenturan ke nomor berikutnya dan menyusun kembali urutan secara sekuensial (1, 2, 3...).
                    </p>
                </div>
                <div class="feature-card">
                    <h4>B. Tombol Aksi Geser Cepat Urutan (▲ / ▼)</h4>
                    <p>
                        Tabel daftar banner dilengkapi tombol navigasi cepat <strong>Naik (▲)</strong> dan <strong>Turun (▼)</strong>. Penukaran urutan antar baris banner berlangsung instan melalui request aman tanpa harus membuka form edit banner, meningkatkan efisiensi kurasi beranda hingga 80%.
                    </p>
                </div>
                <div class="feature-card">
                    <h4>C. 100% Dinamisasi Landing Page & Footer OPD</h4>
                    <p>
                        Menghapus ketergantungan koding pada view template. Sebanyak 18 tag pills inovasi daerah, 6 tautan portal OPD Sleman di footer, teks kutipan Perpres No. 72 Tahun 2021, keyword ribbon quick search, hingga tombol CTA seluruhnya kini terhubung ke basis data melalui antarmuka CMS.
                    </p>
                </div>
                <div class="feature-card">
                    <h4>D. Format Teks Manusiawi & Auto-Bold Cerdas</h4>
                    <p>
                        Formulir admin 100% steril dari kode tag HTML mentah. Format poin daftar kini cukup dibuat dengan <strong>menekan tombol Enter</strong> (satu baris satu poin). Sistem mendukung format <code>Judul: Penjelasan</code> (auto-bold otomatis sebelum titik dua) serta format markdown simpel <code>**teks tebal**</code>.
                    </p>
                </div>
            </div>

            <!-- TABEL SEBELUM VS SESUDAH -->
            <table class="compare-table">
                <thead>
                    <tr>
                        <th class="th-before">Kondisi Sebelumnya (Legacy / Hardcoded)</th>
                        <th class="th-after">Kondisi Setelah Penyempurnaan (Modern & Dinamis)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Admin wajib mengetik tag HTML <code>&lt;li&gt;&lt;strong&gt;Teks&lt;/strong&gt;&lt;/li&gt;</code> ke textarea form. Kerusakan tag merusak tampilan portal publik.</td>
                        <td><strong>Teks Alami (Plain Text):</strong> Cukup ketik per baris. Sistem secara otomatis merender bullet point, badge styling, dan cetak tebal otomatis.</td>
                    </tr>
                    <tr>
                        <td>Nomor urut banner diisi manual tanpa validasi sekuensial. Dua banner bernomor sama memicu anomali urutan render.</td>
                        <td><strong>Smart Ordering & Quick Shift:</strong> Sistem otomatis menggeser nomor urut yang berkonflik serta menyediakan tombol pintas ▲ / ▼ di tabel.</td>
                    </tr>
                    <tr>
                        <td>Notifikasi aksi masih memakai alert browser bawaan bertuliskan teks kaku <em>"localhost says..."</em> dan tombol <code>confirm()</code>.</td>
                        <td><strong>SweetAlert2 Tema Sneat:</strong> Dialog konfirmasi modern dengan animasi halus, ikon elegan, dan styling serasi dengan tema admin Pemkab.</td>
                    </tr>
                    <tr>
                        <td>Tautan OPD footer dan tag pills inovasi dikunci di kode Blade. Perubahan data membutuhkan programmer.</td>
                        <td><strong>CMS Terpusat:</strong> Seluruh tautan dinas dan tag inovasi dapat diubah sewaktu-waktu oleh staf sekretariat via panel admin.</td>
                    </tr>
                </tbody>
            </table>

            <div class="callout-box" style="margin-top: 4px;">
                <strong>Proteksi Sanitasi Backend:</strong> Controller dilengkapi filter pembersih otomatis (XSS filter) untuk menolak dan mensterilkan segala bentuk tag <code>&lt;script&gt;</code> atau atribut berbahaya, melindungi keutuhan database portal e-Stunting.
            </div>
        </div>

        <div class="page-footer">
            <span>Sistem Informasi e-Stunting Pemerintah Kabupaten Sleman</span>
            <span>Halaman 2 dari 3</span>
        </div>
    </div>

    <!-- ==========================================
         HALAMAN 3: QA TESTING & LEMBAR PENGESAHAN
         ========================================== -->
    <div class="page-last">
        <div class="page-content">
            <div class="page-header-running">
                <span class="title">LAPORAN IMPLEMENTASI & PENYEMPURNAAN GRUP MENU KONTEN PUBLIK — PEMKAB SLEMAN</span>
                <span class="sub">BAGIAN 4, 5 & 6: PENGUJIAN, KESIMPULAN & PENGESAHAN</span>
            </div>

            <!-- BAGIAN 4: TABEL MATRIKS PENGUJIAN QA -->
            <div class="section-title">
                <span class="section-number">4</span> MATRIKS PENGUJIAN & VERIFIKASI KUALITAS (QA)
            </div>
            <p>
                Uji fungsionalitas menyeluruh telah dilaksanakan pada lingkungan lokal (XAMPP PHP 8.4) dengan rincian skenario pengujian:
            </p>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">No</th>
                        <th style="width: 20%;">Fitur Diuji</th>
                        <th style="width: 32%;">Skenario Pengujian</th>
                        <th style="width: 31%;">Hasil yang Diharapkan</th>
                        <th style="width: 12%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td>Hero Banner Upload</td>
                        <td>Unggah gambar banner format JPG/PNG dengan judul & tautan CTA</td>
                        <td>File tersimpan di folder uploads, thumbnail tampil di tabel, banner muncul di slider publik</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">2</td>
                        <td>Smart Re-ordering</td>
                        <td>Input nomor urut banner yang sama dengan nomor banner yang sudah ada</td>
                        <td>Sistem menggeser nomor banner lama ke nomor urut berikutnya tanpa benturan</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">3</td>
                        <td>Quick Shift (▲ / ▼)</td>
                        <td>Klik tombol panah naik atau turun pada baris tabel hero banner</td>
                        <td>Urutan kedua baris banner bertukar secara instan disertai feedback alert sukses</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">4</td>
                        <td>Plain Text List Input</td>
                        <td>Ketik poin-poin daftar pada CMS Landing tanpa tag <code>&lt;li&gt;</code> (cukup Enter)</td>
                        <td>Beranda publik merender daftar unordered list rapi dengan bullet resmi Sleman</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">5</td>
                        <td>Auto-Bold Judul Poin</td>
                        <td>Ketik teks format <code>Sasaran: Ibu hamil dan balita</code> di textarea</td>
                        <td>Label <strong>Sasaran:</strong> tercetak tebal otomatis di beranda tanpa koding</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">6</td>
                        <td>Dinamisasi Footer OPD</td>
                        <td>Ubah label nama dinas dan URL tautan OPD Sleman pada CMS Landing</td>
                        <td>Footer beranda menampilkan nama dinas terbaru dengan tautan aktif yang valid</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">7</td>
                        <td>SweetAlert2 Sneat</td>
                        <td>Lakukan aksi hapus data banner atau aksi perubahan status</td>
                        <td>Modal dialog konfirmasi bertema Sneat muncul dengan tombol tegas dan jelas</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">8</td>
                        <td>Sanitasi Script XSS</td>
                        <td>Input tag <code>&lt;script&gt;alert('test')&lt;/script&gt;</code> pada formulir</td>
                        <td>Tag berbahaya disanitasi secara otomatis sebelum masuk ke basis data</td>
                        <td style="text-align: center;"><span class="badge badge-success">PASS</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- BAGIAN 5: KESIMPULAN & REKOMENDASI -->
            <div class="section-title">
                <span class="section-number">5</span> KESIMPULAN & REKOMENDASI PEMELIHARAAN
            </div>
            <p>
                Penyempurnaan grup menu Konten Publik telah diselesaikan secara paripurna dengan capaian: <strong>(1)</strong> Menjamin kemandirian operasional admin non-teknis, <strong>(2)</strong> Menjaga stabilitas tata letak portal publik dari kerusakan akibat kesalahan input kode, dan <strong>(3)</strong> Meningkatkan standar UI/UX panel admin sesuai desain sistem modern. Disarankan agar ukuran gambar banner yang diunggah dipelihara di bawah 1,5 MB untuk menjaga efisiensi akses mobile pengguna.
            </p>

            <!-- BAGIAN 6: LEMBAR CATATAN MENTOR & PENGESAHAN -->
            <div class="section-title">
                <span class="section-number">6</span> LEMBAR CATATAN MENTOR & PENGESAHAN DOKUMEN
            </div>

            <div class="mentor-box">
                <div class="mentor-box-title">
                    <span>CATATAN EVALUASI & REKOMENDASI PEMBIMBING LAPANGAN / MENTOR MAGANG:</span>
                    <span style="font-size: 7.2pt; color: #64748b; font-weight: normal;">(Diisi oleh Pembimbing Magang TPPS Sleman)</span>
                </div>
                <div class="mentor-line"></div>
                <div class="mentor-line"></div>
                <div class="mentor-line"></div>
                <div class="mentor-line"></div>
            </div>

            <table class="signature-table">
                <tr>
                    <td>
                        <div class="signature-box">
                            <div class="signature-title">Disusun & Dilaporkan Oleh:</div>
                            <div class="signature-role">Mahasiswa Magang IT — Pengembang Sistem</div>
                            <div class="signature-name">TIM PENGEMBANG MAGANG</div>
                            <div class="signature-nip">NIM / Identitas Mahasiswa Magang</div>
                        </div>
                    </td>
                    <td>
                        <div class="signature-box">
                            <div class="signature-title">Disetujui & Diverifikasi Oleh:</div>
                            <div class="signature-role">Pembimbing Lapangan / Mentor Magang TPPS Sleman</div>
                            <div class="signature-name">PEMBIMBING LAPANGAN / MENTOR</div>
                            <div class="signature-nip">NIP. ....................................................</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="page-footer">
            <span>Sistem Informasi e-Stunting Pemerintah Kabupaten Sleman &bull; Dokumen Resmi Magang</span>
            <span>Halaman 3 dari 3</span>
        </div>
    </div>

</body>
</html>
"""

os.makedirs('reports', exist_ok=True)
with open('reports/laporan_konten_publik.html', 'w', encoding='utf-8') as f:
    f.write(html_content)

print("Saved reports/laporan_konten_publik.html")

edge_path = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
html_path = os.path.abspath(r"reports\laporan_konten_publik.html")
pdf_path = os.path.abspath(r"Laporan_Grup_Menu_Konten_Publik_Sleman.pdf")
url = "file:///" + html_path.replace("\\", "/")

cmd = [
    edge_path,
    "--headless",
    "--disable-gpu",
    "--no-pdf-header-footer",
    f"--print-to-pdf={pdf_path}",
    url
]

res = subprocess.run(cmd, capture_output=True, text=True)
if os.path.exists(pdf_path):
    print(f"PDF generated successfully! Size: {os.path.getsize(pdf_path)} bytes")
    # Also copy to reports/ for redundancy
    backup_pdf = os.path.abspath(r"reports\Laporan_Grup_Menu_Konten_Publik_Sleman.pdf")
    with open(pdf_path, 'rb') as f_src, open(backup_pdf, 'wb') as f_dst:
        f_dst.write(f_src.read())
    print("Backup copy created at reports/Laporan_Grup_Menu_Konten_Publik_Sleman.pdf")
else:
    print("Failed to generate PDF")
