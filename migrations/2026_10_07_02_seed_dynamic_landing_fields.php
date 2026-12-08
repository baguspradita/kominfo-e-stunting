<?php
/**
 * Migration: Registrasi Field Konten Dinamis Landing Page Sleman
 * Menambahkan field header brand, definisi stunting Perpres 72/2021, dan kontak footer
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
        // Header & Navbar Brand
        [
            'header_brand_title',
            'PORTAL e-STUNTING',
            'Judul Brand Navbar',
            'header',
            'teks',
            'Nama brand/portal yang tampil pada navbar logo atas'
        ],
        [
            'header_brand_tagline',
            'PEMERINTAH KABUPATEN SLEMAN',
            'Tagline Brand Navbar',
            'header',
            'teks',
            'Sub-teks tagline instansi di bawah judul brand navbar'
        ],

        // Definisi Stunting (Perpres 72/2021)
        [
            'definisi_stunting_badge',
            'Landasan Konseptual Nasional',
            'Badge Definisi Stunting',
            'definisi',
            'teks',
            'Badge/lencana di atas judul definisi stunting'
        ],
        [
            'definisi_stunting_title',
            'Definisi Resmi Stunting Menurut Perpres No. 72 Tahun 2021',
            'Judul Definisi Stunting',
            'definisi',
            'teks',
            'Judul resmi acuan definisi stunting nasional'
        ],
        [
            'definisi_stunting_quote',
            'Stunting adalah gangguan pertumbuhan dan perkembangan anak akibat kekurangan gizi kronis dan infeksi berulang, yang ditandai dengan panjang atau tinggi badannya berada di bawah standar yang ditetapkan oleh menteri yang menyelenggarakan urusan pemerintahan di bidang kesehatan.',
            'Kutipan Perpres No. 72/2021',
            'definisi',
            'html',
            'Bunyi pasal kutipan resmi definisi stunting menurut Perpres No. 72 Tahun 2021'
        ],
        [
            'definisi_stunting_penjelasan',
            'Stunting bukan sekadar masalah fisik pendek, melainkan indikator kegagalan tumbuh kembang otak dan imunitas tubuh anak pada 1.000 Hari Pertama Kehidupan (HPK).',
            'Catatan Penjelasan Definisi',
            'definisi',
            'html',
            'Uraian penjelasan dampak stunting pada kognitif dan imunitas anak'
        ],

        // Footer & Kontak
        [
            'footer_telepon',
            '(0274) 868405',
            'Nomor Telepon Kantor',
            'footer',
            'teks',
            'Nomor telepon kontak resmi kantor Pemerintah Kabupaten Sleman'
        ],
        [
            'footer_fax',
            '(0274) 868945',
            'Nomor Fax',
            'footer',
            'teks',
            'Nomor faksimili kantor instansi'
        ],
        [
            'footer_email',
            'dinsos@slemankab.go.id',
            'Email Resmi',
            'footer',
            'teks',
            'Alamat surat elektronik resmi instansi'
        ],
        [
            'footer_website',
            'slemankab.go.id',
            'Website Resmi',
            'footer',
            'teks',
            'Domain portal resmi Pemerintah Kabupaten Sleman'
        ],
        [
            'footer_social_ig',
            'https://instagram.com/kabupatensleman',
            'Tautan Instagram',
            'footer',
            'teks',
            'URL akun Instagram resmi Pemkab Sleman'
        ],
        [
            'footer_social_yt',
            'https://youtube.com/@humaslemankab',
            'Tautan YouTube',
            'footer',
            'teks',
            'URL saluran YouTube resmi Humas Sleman'
        ],
        [
            'footer_social_tw',
            'https://twitter.com/kabupatensleman',
            'Tautan Twitter / X',
            'footer',
            'teks',
            'URL akun Twitter/X resmi Pemkab Sleman'
        ],
        [
            'footer_social_fb',
            'https://facebook.com/kabupatensleman',
            'Tautan Facebook',
            'footer',
            'teks',
            'URL halaman Facebook resmi Pemkab Sleman'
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

    echo "Sukses mendaftarkan / memperbarui {$count} field dinamis landing page.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
