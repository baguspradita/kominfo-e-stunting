<?php
/**
 * Migration Seeder: Registrasi 100% Konten Dinamis Landing Page Portal e-Stunting Sleman
 * 
 * Melengkapi elemen statis:
 * 1. 18 Badge tags pada 6 inovasi kolaboratif + Subtitle Inovasi
 * 2. Tautan Layanan OPD Sleman di footer, disclaimer hukum, dan copyright
 * 3. Meta title browser, tombol CTA & Login Navbar, Quick search bar & ribbon
 * 4. Section headings (Profil, Inovasi, Berita, Golden Period HPK)
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    if (!isset($pdo) || !$pdo) {
        $pdo = new PDO(
            'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
            DB_DATA_USER,
            DB_DATA_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    $fields = [
        // --- 1. HEADER, NAVBAR & QUICK SEARCH ---
        [
            'meta_title',
            'Portal e-Stunting Kabupaten Sleman | Gerakan Terpadu Penurunan Stunting',
            'Judul Browser (Meta Title)',
            'header',
            'teks',
            'Teks judul pada tab peramban/browser web saat membuka landing page'
        ],
        [
            'header_cta_text',
            'Buka Dashboard Peta & Data',
            'Teks Tombol CTA Navbar',
            'header',
            'teks',
            'Label teks tombol aksi utama di kanan navbar atas'
        ],
        [
            'header_cta_url',
            './dashboard',
            'URL Tombol CTA Navbar',
            'header',
            'teks',
            'Tautan URL tujuan tombol aksi utama di navbar atas'
        ],
        [
            'header_login_text',
            'Login',
            'Teks Tombol Login Navbar',
            'header',
            'teks',
            'Label teks tombol login administrator di navbar atas'
        ],
        [
            'header_login_url',
            './login.php',
            'URL Tombol Login Navbar',
            'header',
            'teks',
            'Tautan URL tujuan tombol login administrator di navbar atas'
        ],
        [
            'search_placeholder',
            'Temukan informasi stunting, regulasi, inovasi, atau berita Sleman...',
            'Placeholder Pencarian Cepat',
            'header',
            'teks',
            'Teks petunjuk (placeholder) di dalam bilah pencarian cepat landing page'
        ],
        [
            'search_btn_text',
            'Cari',
            'Teks Tombol Cari',
            'header',
            'teks',
            'Label teks tombol pada bilah pencarian cepat landing page'
        ],
        [
            'quick_access_label',
            'Akses Cepat:',
            'Label Pita Akses Cepat',
            'header',
            'teks',
            'Label teks pengantar pita navigasi akses cepat di bawah pencarian'
        ],

        // --- 2. EDUKASI & PROFIL REGULASI ---
        [
            'section_profil_title',
            'PROFIL STUNTING & DASAR HUKUM',
            'Judul Section Profil & Regulasi',
            'edukasi_hpk',
            'teks',
            'Judul utama heading section Profil Stunting & Dasar Hukum'
        ],
        [
            'hpk_badge_header',
            'Jendela Kesempatan Emas (Golden Period)',
            'Badge Golden Period HPK',
            'edukasi_hpk',
            'teks',
            'Badge lencana di atas judul 1.000 Hari Pertama Kehidupan'
        ],

        // --- 3. INOVASI DAERAH & 6 PROGRAM KOLABORATIF ---
        [
            'section_inovasi_title',
            'INOVASI DAERAH KABUPATEN SLEMAN',
            'Judul Section Inovasi Daerah',
            'inovasi',
            'teks',
            'Judul utama heading section Inovasi Daerah Sleman'
        ],
        [
            'inovasi_kolaboratif_subtitle',
            '6 Inovasi Kolaboratif & Program Pendukung',
            'Sub-Judul 6 Inovasi Kolaboratif',
            'inovasi',
            'teks',
            'Sub-judul pengantar kartu 6 program inovasi kolaboratif'
        ],
        [
            'inovasi_genting_tags',
            'Kemitraan CSR, PMT Hewani, ASN Peduli',
            'Badge Tags Inovasi GENTING',
            'inovasi',
            'html',
            'Daftar badge tags inovasi GENTING (pisahkan dengan tanda koma)'
        ],
        [
            'inovasi_aks_tags',
            'Dokter Spesialis, Rekomendasi Klinis, Rujukan Kalurahan',
            'Badge Tags Inovasi AKS',
            'inovasi',
            'html',
            'Daftar badge tags inovasi AKS (pisahkan dengan tanda koma)'
        ],
        [
            'inovasi_dashat_tags',
            'Pangan Lokal, Kampung KB, Gizi Seimbang',
            'Badge Tags Inovasi DASHAT',
            'inovasi',
            'html',
            'Daftar badge tags inovasi DASHAT (pisahkan dengan tanda koma)'
        ],
        [
            'inovasi_gambang_tags',
            'Door to Door, Cakupan D/S, Kader Aktif',
            'Badge Tags Inovasi GAMBANG',
            'inovasi',
            'html',
            'Daftar badge tags inovasi GAMBANG (pisahkan dengan tanda koma)'
        ],
        [
            'inovasi_getartala_tags',
            'Sekolah Sehat, TTD Rematri, Bebas Anemia',
            'Badge Tags Inovasi GETARTALA',
            'inovasi',
            'html',
            'Daftar badge tags inovasi GETARTALA (pisahkan dengan tanda koma)'
        ],
        [
            'inovasi_pandu_tags',
            '25 Puskesmas, Triple Eliminasi, USG Terpadu',
            'Badge Tags Inovasi PANDU TEMAN',
            'inovasi',
            'html',
            'Daftar badge tags inovasi PANDU TEMAN (pisahkan dengan tanda koma)'
        ],

        // --- 4. BERITA & PUBLIKASI ---
        [
            'section_berita_title',
            'BERITA TERBARU & PUBLIKASI',
            'Judul Section Berita',
            'berita',
            'teks',
            'Judul utama heading section Berita Terbaru & Publikasi'
        ],

        // --- 5. FOOTER & TAUTAN TERKAIT OPD SLEMAN ---
        [
            'footer_opd_links',
            "JDIH Kabupaten Sleman|https://jdih.slemankab.go.id\nSP4N Lapor Sleman|https://lapor.go.id\nGeoportal Sleman|https://geoportal.slemankab.go.id\nDinas P3AP2KB Sleman|https://p3ap2kb.slemankab.go.id\nDinas Kesehatan Sleman|https://dinkes.slemankab.go.id\nBappeda Kabupaten Sleman|https://bappeda.slemankab.go.id",
            'Daftar Tautan Layanan OPD Sleman',
            'footer',
            'html',
            'Daftar tautan layanan OPD terkait Sleman di footer (format: Label|URL per baris)'
        ],
        [
            'footer_disclaimer',
            'Isi situs bersifat informatif bukan merupakan legal opinion dari Pemerintah Kabupaten Sleman. Apabila terdapat perbedaan antara data elektronik pada portal ini dengan data resmi fisik (cetak), maka data resmi fisik yang menjadi acuan pengesahan. Kebijakan Privasi.',
            'Disclaimer Hukum Footer',
            'footer',
            'teks',
            'Pernyataan disklaimer hukum resmi di bagian bawah footer (teks murni)'
        ],
        [
            'footer_copyright',
            'PEMERINTAH KABUPATEN SLEMAN. ALL RIGHTS RESERVED.',
            'Teks Hak Cipta (Copyright)',
            'footer',
            'teks',
            'Teks copyright instansi resmi di pojok kanan bawah footer'
        ],
    ];

    $stmt = $pdo->prepare("
        INSERT INTO landing_konten (kunci, nilai, label, kategori, tipe, keterangan)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            nilai = VALUES(nilai),
            label = VALUES(label),
            kategori = VALUES(kategori),
            tipe = VALUES(tipe),
            keterangan = VALUES(keterangan)
    ");

    $count = 0;
    foreach ($fields as $f) {
        $stmt->execute($f);
        $count++;
    }

    echo "Sukses mendaftarkan / memperbarui {$count} field dinamis landing page ke tabel landing_konten.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
