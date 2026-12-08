<?php
/**
 * Migration & Seeder Data Default CMS Landing Page Kabupaten Sleman
 * Mengisi tabel: landing_berita, landing_dokumen, landing_regulasi, landing_konten
 * Mendaftarkan actions modul CmsLanding untuk group admin
 */

require_once dirname(__DIR__) . '/lib/server/config.php';

try {
    $force = isset($force) ? (bool)$force : false;
    if (!isset($pdo) || !$pdo) {
        $pdo = new PDO(
            'mysql:dbname=' . DB_DATA_NAME . ';host=' . DB_DATA_HOST . ';charset=utf8',
            DB_DATA_USER,
            DB_DATA_PASSWORD,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    echo "Memulai migrasi & seeding data default CMS Landing Page...\n";

    // 1. SEED LANDING BERITA (9 Berita Resmi)
    $beritaList = [
        [
            'judul' => 'Pemkab Sleman Perkuat Sinergi Percepatan Penurunan Stunting',
            'tanggal' => '2026-03-11',
            'sumber' => 'Pemkab Sleman',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Pemkab Sleman',
            'url_link' => 'https://slemankab.go.id/pemkab-sleman-perkuat-sinergi-percepatan-penurunan-stunting/',
            'gambar' => 'public/assets/images/berita/berita_1_X12.png',
            'urutan' => 1,
            'aktif' => 1
        ],
        [
            'judul' => 'Sleman Tekan Prevalensi Stunting, Wakil Bupati: Jangan Terjebak Formalitas Administrasi',
            'tanggal' => '2026-03-12',
            'sumber' => 'Ketik Media',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Ketik Media',
            'url_link' => 'https://ketik.com/sleman/daerah/sleman-tekan-prevalensi-stunting-wakil-bupati-jangan-terjebak-formalitas-administrasi',
            'gambar' => 'public/assets/images/berita/berita_2_X14.png',
            'urutan' => 2,
            'aktif' => 1
        ],
        [
            'judul' => 'Tekan Angka Stunting, Sleman Tingkatkan Intervensi Gizi Keluarga melalui DASHAT',
            'tanggal' => '2026-05-04',
            'sumber' => 'Kemendukbangga',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Kemendukbangga',
            'url_link' => 'https://yogya.kemendukbangga.go.id/posts/063cbeda-b6fd-4670-92e8-4c60875f9b22-tekan-angka-stunting-sleman-tingkatkan-intervensi-gizi-keluarga-melalui-dashat',
            'gambar' => 'public/assets/images/berita/berita_3_X15.png',
            'urutan' => 3,
            'aktif' => 1
        ],
        [
            'judul' => 'Pemkab Sleman terus berupaya tekan angka stunting dan TBC',
            'tanggal' => '2026-06-18',
            'sumber' => 'Antara News',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Antara News',
            'url_link' => 'https://jogja.antaranews.com/berita/836105/pemkab-sleman-terus-berupaya-tekan-angka-stunting-dan-tbc',
            'gambar' => 'public/assets/images/berita/berita_4_X16.png',
            'urutan' => 4,
            'aktif' => 1
        ],
        [
            'judul' => 'Cegah Stunting dari Hulu, 2.088 Tim Pendamping Keluarga Diterjunkan di Sleman',
            'tanggal' => '2026-06-26',
            'sumber' => 'Joglo News',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Joglo News',
            'url_link' => 'https://joglonews.com/2026/06/26/cegah-stunting-dari-hulu-2-088-tim-pendamping-keluarga-diterjunkan-di-sleman/',
            'gambar' => 'public/assets/images/berita/berita_5_X32.png',
            'urutan' => 5,
            'aktif' => 1
        ],
        [
            'judul' => 'Sinergi untuk Kebaikan Negeri: Monitoring SPPG Sendangrejo Minggir dalam Mengawal MBG 3B',
            'tanggal' => '2026-08-21',
            'sumber' => 'Dinas P3AP2KB',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Dinas P3AP2KB',
            'url_link' => 'https://dinp3ap2kb.slemankab.go.id/sinergi-untuk-kebaikan-negeri-monitoring-sppg-sendangrejo-minggir-dalam-mengawal-mbg-3b-untuk-percepatan-penurunan-stunting/',
            'gambar' => 'public/assets/images/berita/berita_6_X33.png',
            'urutan' => 6,
            'aktif' => 1
        ],
        [
            'judul' => 'Sinergi untuk Kebaikan Negeri, Kawal MBG 3B di Kapanewon Mlati',
            'tanggal' => '2026-08-28',
            'sumber' => 'Dinas P3AP2KB',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Dinas P3AP2KB',
            'url_link' => 'https://dinp3ap2kb.slemankab.go.id/sinergi-untuk-kebaikan-negeri-kawal-mbg-3b-di-kapanewon-mlati-untuk-percepatan-penurunan-stunting/',
            'gambar' => 'public/assets/images/berita/berita_7_X34.png',
            'urutan' => 7,
            'aktif' => 1
        ],
        [
            'judul' => 'Bank Mandiri Dukung Program GENTING, Salurkan Bantuan Bagi 200 Keluarga Berisiko Stunting',
            'tanggal' => '2026-09-15',
            'sumber' => 'Kemendukbangga',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Kemendukbangga',
            'url_link' => 'https://yogya.kemendukbangga.go.id/posts/c1e6d034-e3dd-4025-a350-fe7aa764bc1b-bank-mandiri-dukung-program-genting-salurkan-bantuan-bagi-200-keluarga-berisiko-stunting-di-sleman-',
            'gambar' => 'public/assets/images/berita/berita_8_X49.png',
            'urutan' => 8,
            'aktif' => 1
        ],
        [
            'judul' => 'Bupati Sleman Tandatangani Komitmen Pencegahan dan Percepatan Penurunan Stunting 2026',
            'tanggal' => '2026-09-23',
            'sumber' => 'Dinas P3AP2KB',
            'badge_icon' => 'far fa-calendar-alt',
            'badge_label' => 'Dinas P3AP2KB',
            'url_link' => 'https://dinp3ap2kb.slemankab.go.id/bupati-sleman-tandatangani-komitmen-pencegahan-dan-percepatan-penurunan-stunting-tahun-2026/',
            'gambar' => 'public/assets/images/berita/berita_9_X50.png',
            'urutan' => 9,
            'aktif' => 1
        ]
    ];

    $countBerita = $pdo->query("SELECT COUNT(*) FROM landing_berita")->fetchColumn();
    if ($countBerita == 0 || $force) {
        if ($force) {
            $pdo->exec("TRUNCATE TABLE landing_berita");
        }
        $stmtBerita = $pdo->prepare("INSERT INTO landing_berita (judul, tanggal, sumber, badge_icon, badge_label, url_link, gambar, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($beritaList as $b) {
            $stmtBerita->execute([
                $b['judul'], $b['tanggal'], $b['sumber'], $b['badge_icon'], $b['badge_label'],
                $b['url_link'], $b['gambar'], $b['urutan'], $b['aktif']
            ]);
        }
        echo "✓ Berhasil memasukkan " . count($beritaList) . " berita ke landing_berita\n";
    } else {
        echo "- landing_berita sudah berisi {$countBerita} baris. Tidak diubah.\n";
    }

    // 2. SEED LANDING DOKUMEN (5 Dokumen TPPS)
    $dokumenList = [
        [
            'judul' => 'Laporan Kinerja Tahunan Penyelenggaraan Percepatan Penurunan Stunting 2024',
            'deskripsi' => 'Laporan komprehensif implementasi 8 Aksi Konvergensi Kabupaten Sleman',
            'opd' => 'TPPS Kab. Sleman',
            'tahun' => 2024,
            'file_path' => '',
            'url_eksternal' => '',
            'urutan' => 1,
            'aktif' => 1
        ],
        [
            'judul' => 'Laporan Semester I Kinerja Pelaksanaan Intervensi Stunting Tahun 2025',
            'deskripsi' => 'Hasil monitoring intervensi gizi spesifik dan sensitif semester 1',
            'opd' => 'Bappeda & Dinkes Sleman',
            'tahun' => 2025,
            'file_path' => '',
            'url_eksternal' => '',
            'urutan' => 2,
            'aktif' => 1
        ],
        [
            'judul' => 'Berita Acara & Komitmen Bersama Rembuk Stunting Kabupaten Sleman 2024',
            'deskripsi' => 'Kesepakatan Forkopimda, lintas sektor, Kapanewon, dan Kalurahan',
            'opd' => 'Sekretariat TPPS Sleman',
            'tahun' => 2024,
            'file_path' => '',
            'url_eksternal' => '',
            'urutan' => 3,
            'aktif' => 1
        ],
        [
            'judul' => 'Laporan Pelaksanaan Audit Kasus Stunting (AKS) Siklus 1 & 2 Sleman',
            'deskripsi' => 'Rekomendasi panel pakar dokter spesialis anak, obgyn, psikolog, dan ahli gizi',
            'opd' => 'Dinas P3AP2KB Sleman',
            'tahun' => 2024,
            'file_path' => '',
            'url_eksternal' => '',
            'urutan' => 4,
            'aktif' => 1
        ],
        [
            'judul' => 'Buku Saku Petunjuk Aksi Konvergensi Penurunan Stunting Kalurahan',
            'deskripsi' => 'Buku panduan teknis bagi Lurah, Carik, KPM, dan Kader Posyandu',
            'opd' => 'Dinas P3AP2KB Sleman',
            'tahun' => 2024,
            'file_path' => '',
            'url_eksternal' => '',
            'urutan' => 5,
            'aktif' => 1
        ]
    ];

    $countDokumen = $pdo->query("SELECT COUNT(*) FROM landing_dokumen")->fetchColumn();
    if ($countDokumen == 0 || $force) {
        if ($force) {
            $pdo->exec("TRUNCATE TABLE landing_dokumen");
        }
        $stmtDokumen = $pdo->prepare("INSERT INTO landing_dokumen (judul, deskripsi, opd, tahun, file_path, url_eksternal, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($dokumenList as $d) {
            $stmtDokumen->execute([
                $d['judul'], $d['deskripsi'], $d['opd'], $d['tahun'],
                $d['file_path'], $d['url_eksternal'], $d['urutan'], $d['aktif']
            ]);
        }
        echo "✓ Berhasil memasukkan " . count($dokumenList) . " dokumen ke landing_dokumen\n";
    } else {
        echo "- landing_dokumen sudah berisi {$countDokumen} baris. Tidak diubah.\n";
    }

    // 3. SEED LANDING REGULASI (1 Rujukan Nasional + 10 Regulasi Sleman)
    $regulasiList = [
        [
            'nomor_urut' => '00',
            'jenis_regulasi' => 'Peraturan Presiden',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama_regulasi' => 'Peraturan Presiden Republik Indonesia Nomor 72 Tahun 2021',
            'tentang' => 'Percepatan Penurunan Stunting',
            'ringkasan' => 'Landasan hukum nasional utama yang mengamanatkan strategi 5 pilar percepatan penurunan stunting dan mengoordinasikan kementerian/lembaga bersama pemerintah daerah di seluruh Indonesia.',
            'url_jdih' => 'https://peraturan.bpk.go.id/Details/174964/perpres-no-72-tahun-2021',
            'is_national' => 1,
            'urutan' => 0,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '01',
            'jenis_regulasi' => 'Peraturan Daerah',
            'badge_class' => 'bg-success-subtle text-success',
            'nama_regulasi' => 'Peraturan Daerah Sleman Nomor 10 Tahun 2024',
            'tentang' => 'Tentang Penanggulangan Stunting',
            'ringkasan' => 'Regulasi daerah tertinggi di Kabupaten Sleman yang secara komprehensif mengatur tata kelola, pendanaan APBD, intervensi spesifik & sensitif, serta peran aktif masyarakat dan kalurahan.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 1,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '02',
            'jenis_regulasi' => 'Peraturan Daerah',
            'badge_class' => 'bg-success-subtle text-success',
            'nama_regulasi' => 'Peraturan Daerah Sleman Nomor 75 Tahun 2023',
            'tentang' => 'Tentang Jaring Pengaman Sosial',
            'ringkasan' => 'Landasan hukum perlindungan sosial bagi keluarga rentan dan prasejahtera, mencakup bantuan sosial pemenuhan kebutuhan dasar gizi dan kesehatan bagi keluarga berisiko stunting.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 2,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '03',
            'jenis_regulasi' => 'Peraturan Bupati',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama_regulasi' => 'Peraturan Bupati Sleman Nomor 39 Tahun 2022',
            'tentang' => 'Tentang Perubahan Perbup No. 28.3 Tahun 2021 Kewenangan Kalurahan dalam Penanggulangan Stunting',
            'ringkasan' => 'Memberikan kepastian kewenangan hukum bagi pemerintah Kalurahan untuk mengalokasikan APBKal, mengerahkan Kader Pembangunan Manusia (KPM), dan membiayai intervensi di tingkat akar rumput.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 3,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '04',
            'jenis_regulasi' => 'Peraturan Bupati',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama_regulasi' => 'Peraturan Bupati Sleman Nomor 4 Tahun 2020',
            'tentang' => 'Tentang Sanitasi Total Berbasis Masyarakat (STBM)',
            'ringkasan' => 'Pedoman penguatan 5 pilar STBM untuk mewujudkan lingkungan sehat, higienitas air minum, dan jamban keluarga guna mencegah infeksi berulang penyebab gangguan penyerapan nutrisi.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 4,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '05',
            'jenis_regulasi' => 'Peraturan Bupati',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama_regulasi' => 'Peraturan Bupati Sleman Nomor 31 Tahun 2019',
            'tentang' => 'Tentang Pencegahan Perkawinan pada Usia Anak',
            'ringkasan' => 'Upaya preventif stunting dari hulu melalui edukasi kesehatan reproduksi remaja, pencegahan dispensasi kawin dini, serta kesiapan fisik maupun psikologis calon pengantin.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 5,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '06',
            'jenis_regulasi' => 'Peraturan Bupati',
            'badge_class' => 'bg-primary-subtle text-primary',
            'nama_regulasi' => 'Peraturan Bupati Sleman Nomor 4 Tahun 2017',
            'tentang' => 'Tentang Pengelolaan Tanggung Jawab Sosial Kewirausahaan (TJSLP/CSR)',
            'ringkasan' => 'Mendorong kolaborasi pentahelix dunia usaha (swasta, BUMN, BUMD) melalui CSR untuk mendanai program gizi, PMT balita, dan bantuan sanitasi keluarga berisiko stunting.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 6,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '07',
            'jenis_regulasi' => 'Keputusan Bupati',
            'badge_class' => 'bg-warning-subtle text-warning-emphasis',
            'nama_regulasi' => 'Keputusan Bupati Sleman No. 1.34/Kep.KDH/A/2024',
            'tentang' => 'Tentang Kalurahan Lokasi Fokus Prioritas Penurunan Stunting 2025',
            'ringkasan' => 'Penetapan daftar kalurahan lokus prioritas intervensi konvergensi stunting 2025 di Sleman berdasarkan indikator analisis situasi dan data sebaran prevalensi antropometri.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 7,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '08',
            'jenis_regulasi' => 'Keputusan Bupati',
            'badge_class' => 'bg-warning-subtle text-warning-emphasis',
            'nama_regulasi' => 'Keputusan Bupati Sleman No. 49.7/Kep.KDH/A/2023',
            'tentang' => 'Tentang Tim Percepatan Penurunan Stunting (TPPS) Kabupaten Sleman',
            'ringkasan' => 'Dasar hukum resmi pembentukan dan susunan keanggotaan kelembagaan TPPS Sleman yang dipimpin jajaran pimpinan daerah untuk penguatan koordinasi lintas OPD & stakeholder.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 8,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '09',
            'jenis_regulasi' => 'Keputusan Bupati',
            'badge_class' => 'bg-warning-subtle text-warning-emphasis',
            'nama_regulasi' => 'Keputusan Bupati Sleman No. 46.3/Kep.KDH/A/2019',
            'tentang' => 'Tentang Satuan Tugas Kawasan Tanpa Rokok (KTR)',
            'ringkasan' => 'Pengendalian paparan asap rokok pada ibu hamil dan balita sebagai faktor risiko lingkungan yang menghambat asupan gizi serta memicu infeksi pernapasan kronis.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 9,
            'aktif' => 1
        ],
        [
            'nomor_urut' => '10',
            'jenis_regulasi' => 'Keputusan Bupati',
            'badge_class' => 'bg-warning-subtle text-warning-emphasis',
            'nama_regulasi' => 'Keputusan Bupati Sleman No. 124/Kep.KDH/A/2017',
            'tentang' => 'Tentang Deklarasi Stop Buang Air Besar Sembarangan (ODF)',
            'ringkasan' => 'Deklarasi bebas ODF (Open Defecation Free) Kabupaten Sleman untuk menjamin sanitasi lingkungan keluarga, mencegah penyakit berbasis lingkungan, serta mendukung penurunan stunting.',
            'url_jdih' => 'https://jdih.slemankab.go.id/',
            'is_national' => 0,
            'urutan' => 10,
            'aktif' => 1
        ]
    ];

    $countRegulasi = $pdo->query("SELECT COUNT(*) FROM landing_regulasi")->fetchColumn();
    if ($countRegulasi == 0 || $force) {
        if ($force) {
            $pdo->exec("TRUNCATE TABLE landing_regulasi");
        }
        $stmtRegulasi = $pdo->prepare("INSERT INTO landing_regulasi (nomor_urut, jenis_regulasi, badge_class, nama_regulasi, tentang, ringkasan, url_jdih, is_national, urutan, aktif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($regulasiList as $r) {
            $stmtRegulasi->execute([
                $r['nomor_urut'], $r['jenis_regulasi'], $r['badge_class'], $r['nama_regulasi'],
                $r['tentang'], $r['ringkasan'], $r['url_jdih'], $r['is_national'], $r['urutan'], $r['aktif']
            ]);
        }
        echo "✓ Berhasil memasukkan " . count($regulasiList) . " regulasi ke landing_regulasi\n";
    } else {
        echo "- landing_regulasi sudah berisi {$countRegulasi} baris. Tidak diubah.\n";
    }

    // 4. SEED LANDING KONTEN (Seluruh Kategori Lengkap)
    $kontenList = [
        // --- HEADER & NAVBAR BRAND ---
        ['header_brand_title', 'PORTAL e-STUNTING', 'Judul Brand Navbar', 'header', 'teks', 'Nama brand/portal yang tampil pada navbar logo atas'],
        ['header_brand_tagline', 'PEMERINTAH KABUPATEN SLEMAN', 'Tagline Brand Navbar', 'header', 'teks', 'Sub-teks tagline instansi di bawah judul brand navbar'],

        // --- HERO ---
        ['hero_badge', 'Portal Resmi Pemerintah Kabupaten Sleman', 'Badge Header Hero', 'hero', 'teks', 'Teks lencana di atas judul utama hero banner'],
        ['hero_judul', 'SATU DATA STUNTING SLEMAN', 'Judul Utama Hero', 'hero', 'teks', 'Judul heading H1 pada hero banner slider'],
        ['hero_subjudul', 'Portal Resmi Pemantauan & Percepatan Penurunan Stunting Kabupaten Sleman', 'Sub-Judul Hero', 'hero', 'teks', 'Sub-heading di bawah judul utama hero'],
        ['hero_deskripsi', 'Platform konvergensi terpadu pemantauan indikator stunting, sebaran prevalensi kalurahan lokus, serta pendampingan keluarga berisiko stunting berbasis Satu Data Geospasial.', 'Deskripsi Hero', 'hero', 'html', 'Paragraf narasi pengantar pada hero banner'],
        ['hero_btn_dashboard', 'Buka Dashboard Interaktif', 'Teks Tombol Dashboard', 'hero', 'teks', 'Label teks tombol utama menuju dashboard'],
        ['hero_btn_edukasi', 'Pelajari 1.000 HPK', 'Teks Tombol Edukasi', 'hero', 'teks', 'Label teks tombol kedua menuju edukasi HPK'],

        // --- STATISTIK ---
        ['stat_tpk_jumlah', '2.088', 'Jumlah Kader TPK', 'statistik', 'angka', 'Total kader Tim Pendamping Keluarga se-Kabupaten Sleman'],
        ['stat_tpk_label', 'Kader Tim Pendamping Keluarga (TPK)', 'Label Kader TPK', 'statistik', 'teks', 'Deskripsi label kader TPK'],
        ['stat_kalurahan', '86', 'Jumlah Kalurahan', 'statistik', 'angka', 'Jumlah kalurahan/desa di Kabupaten Sleman'],
        ['stat_kalurahan_label', 'Kalurahan Terintegrasi', 'Label Kalurahan', 'statistik', 'teks', 'Deskripsi label kalurahan'],
        ['stat_kapanewon', '17', 'Jumlah Kapanewon', 'statistik', 'angka', 'Jumlah kapanewon/kecamatan di Kabupaten Sleman'],
        ['stat_kapanewon_label', 'Kapanewon Pantauan', 'Label Kapanewon', 'statistik', 'teks', 'Deskripsi label kapanewon'],
        ['stat_target_prevalensi', '11,67%', 'Target Prevalensi Stunting', 'statistik', 'teks', 'Target penurunan angka prevalensi stunting Sleman'],
        ['stat_target_label', 'Target Prevalensi 2025', 'Label Target Prevalensi', 'statistik', 'teks', 'Label tahun target prevalensi'],

        // --- DEFINISI STUNTING (PERPRES 72/2021) ---
        ['definisi_stunting_badge', 'Landasan Konseptual Nasional', 'Badge Definisi Stunting', 'definisi', 'teks', 'Badge/lencana di atas judul definisi stunting'],
        ['definisi_stunting_title', 'Definisi Resmi Stunting Menurut Perpres No. 72 Tahun 2021', 'Judul Definisi Stunting', 'definisi', 'teks', 'Judul resmi acuan definisi stunting nasional'],
        ['definisi_stunting_quote', 'Stunting adalah gangguan pertumbuhan dan perkembangan anak akibat kekurangan gizi kronis dan infeksi berulang, yang ditandai dengan panjang atau tinggi badannya berada di bawah standar yang ditetapkan oleh menteri yang menyelenggarakan urusan pemerintahan di bidang kesehatan.', 'Kutipan Perpres No. 72/2021', 'definisi', 'html', 'Bunyi pasal kutipan resmi definisi stunting menurut Perpres No. 72 Tahun 2021'],
        ['definisi_stunting_penjelasan', 'Stunting bukan sekadar masalah fisik pendek, melainkan indikator kegagalan tumbuh kembang otak dan imunitas tubuh anak pada 1.000 Hari Pertama Kehidupan (HPK).', 'Catatan Penjelasan Definisi', 'definisi', 'html', 'Uraian penjelasan dampak stunting pada kognitif dan imunitas anak'],

        // --- EDUKASI HPK & FAKTA KLINIS ---
        ['hpk_section_title', 'Periode Kritis: 1.000 Hari Pertama Kehidupan (1.000 HPK)', 'Judul Seksi 1.000 HPK', 'edukasi_hpk', 'teks', 'Judul utama seksi edukasi golden period'],
        ['hpk_section_subtitle', '1.000 HPK adalah masa sejak pembuahan janin dalam kandungan hingga anak berusia 2 tahun. Kerusakan otak dan organ akibat kekurangan nutrisi pada periode ini bersifat **permanen dan tidak dapat diperbaiki (irreversible)**.', 'Sub-Judul Seksi 1.000 HPK', 'edukasi_hpk', 'teks', 'Penjelasan urgensi periode 1.000 HPK (gunakan **teks tebal**)'],
        ['hpk_fase1_title', 'Masa Kehamilan', 'Fase 1: Judul', 'edukasi_hpk', 'teks', 'Nama fase pertama HPK'],
        ['hpk_fase1_tag', '270 HARI', 'Fase 1: Durasi / Tag', 'edukasi_hpk', 'teks', 'Tag durasi hari fase 1'],
        ['hpk_fase1_desc', 'Trimester 1 - 3 (Janin dalam Kandungan)', 'Fase 1: Keterangan', 'edukasi_hpk', 'teks', 'Keterangan waktu janin'],
        ['hpk_fase1_points', "Pemeriksaan Antenatal Care (ANC) terpadu minimal 6 kali dengan dokter/bidan.\nKonsumsi minimal 90 butir Tablet Tambah Darah (TTD) selama masa kehamilan.\nPemenuhan asupan protein hewani, asam folat, kalsium, dan kalori seimbang bagi ibu hamil.\nPenapisan USG dini dan triple eliminasi (HIV, Sifilis, Hepatitis B).", 'Fase 1: Butir Edukasi', 'edukasi_hpk', 'teks', 'Daftar intervensi kunci pada fase 1 (satu butir per baris, format teks bersih)'],
        ['hpk_fase2_title', 'Usia 0 - 6 Bulan', 'Fase 2: Judul', 'edukasi_hpk', 'teks', 'Nama fase kedua HPK'],
        ['hpk_fase2_tag', '180 HARI', 'Fase 2: Durasi / Tag', 'edukasi_hpk', 'teks', 'Tag durasi hari fase 2'],
        ['hpk_fase2_desc', 'Masa Emas ASI Eksklusif', 'Fase 2: Keterangan', 'edukasi_hpk', 'teks', 'Keterangan masa ASI eksklusif'],
        ['hpk_fase2_points', "Inisiasi Menyusu Dini (IMD) segera dalam 1 jam pertama setelah persalinan.\nPemberian ASI Eksklusif murni tanpa tambahan makanan maupun minuman formula.\nPemberian kolostrum (cairan emas pertama ASI) sebagai perlindungan imun alami.\nPenimbangan bulanan, pengukuran panjang badan, dan imunisasi dasar lengkap.", 'Fase 2: Butir Edukasi', 'edukasi_hpk', 'teks', 'Daftar intervensi kunci pada fase 2 (satu butir per baris, format teks bersih)'],
        ['hpk_fase3_title', 'Usia 6 - 24 Bulan', 'Fase 3: Judul', 'edukasi_hpk', 'teks', 'Nama fase ketiga HPK'],
        ['hpk_fase3_tag', '550 HARI', 'Fase 3: Durasi / Tag', 'edukasi_hpk', 'teks', 'Tag durasi hari fase 3'],
        ['hpk_fase3_desc', 'Pemberian MP-ASI & Pemantauan Tumbuh', 'Fase 3: Keterangan', 'edukasi_hpk', 'teks', 'Keterangan masa MP-ASI'],
        ['hpk_fase3_points', "Pemberian Makanan Pendamping ASI (MP-ASI) padat gizi kaya protein hewani (telur, ikan lokal, daging).\nMelanjutkan pemberian ASI hingga anak berusia genap 2 tahun.\nPemberian kapsul Vitamin A, obat cacing berkala, dan pemantauan stimulasi motorik di Posyandu.\nPenerapan perilaku hidup bersih dan sehat (PHBS) serta sanitasi keluarga.", 'Fase 3: Butir Edukasi', 'edukasi_hpk', 'teks', 'Daftar intervensi kunci pada fase 3 (satu butir per baris, format teks bersih)'],
        ['klinis_penyebab_title', 'Faktor Penyebab Gizi Kronis', 'Klinis: Judul Faktor Penyebab', 'edukasi_hpk', 'teks', 'Judul kotak faktor penyebab'],
        ['klinis_penyebab_desc', "Asupan Nutrisi Tidak Adekuat: Rendahnya konsumsi protein hewani, zat besi, zinc, dan mikronutrien penting dalam jangka waktu panjang.\nPola Asuh Kurang Optimal: Keterbatasan wawasan praktik Pemberian Makan Bayi dan Anak (PMBA) serta inisiasi menyusu dini.\nSanitasi & Air Bersih Terbatas: Lingkungan rumah tanpa jamban sehat memicu kontaminasi bakteri fekal.\nInfeksi Berulang: Balita sering mengalami diare kronis, cacingan, atau ISPA sehingga zat gizi terserap hilang.", 'Klinis: Poin Faktor Penyebab', 'edukasi_hpk', 'teks', 'Butir rincian penyebab gizi kronis (satu butir per baris, format Judul: Penjelasan)'],
        ['klinis_gejala_title', 'Tanda & Gejala Stunting', 'Klinis: Judul Tanda & Gejala', 'edukasi_hpk', 'teks', 'Judul kotak tanda dan gejala klinis'],
        ['klinis_gejala_desc', "Tinggi/Panjang Badan: Berada di bawah garis merah (< -2 Standar Deviasi kurva pertumbuhan WHO).\nErupsi Gigi Terlambat: Waktu tumbuh gigi susu balita lebih lambat dibandingkan tolok ukur usia.\nPerkembangan Motorik Tertinggal: Terlambat berguling, duduk, merangkak, hingga berjalan dibanding kurva KMS.\nTanda Wajah: Wajah anak tampak lebih muda dibanding anak seusianya secara kronologis.\nKapasitas Fokus Rendah: Daya ingat, daya konsentrasi, dan respons stimulus lingkungan cenderung pasif.", 'Klinis: Poin Tanda & Gejala', 'edukasi_hpk', 'teks', 'Butir karakteristik klinis anak stunting (satu butir per baris, format Judul: Penjelasan)'],
        ['klinis_dampak_pendek_title', 'Dampak Jangka Pendek', 'Klinis: Judul Dampak Pendek', 'edukasi_hpk', 'teks', 'Judul dampak balita'],
        ['klinis_dampak_pendek_desc', "Daya tahan tubuh rendah sehingga anak gampang sakit dan lambat sembuh.\nHambatan pembentukan miliaran sinaps sel saraf otak.\nGangguan metabolisme glukosa dan pembentukan massa otot tubuh.", 'Klinis: Poin Dampak Pendek', 'edukasi_hpk', 'teks', 'Poin dampak langsung balita (satu butir per baris, tanpa tag HTML)'],
        ['klinis_dampak_panjang_title', 'Dampak Jangka Panjang', 'Klinis: Judul Dampak Panjang', 'edukasi_hpk', 'teks', 'Judul dampak masa depan/dewasa'],
        ['klinis_dampak_panjang_desc', "Penurunan kapasitas intelektual (IQ) dan daya saing produktivitas kerja di masa depan.\nPostur tubuh tidak optimal yang membatasi peluang profesi tertentu.\nKerentanan tinggi terhadap penyakit degeneratif (diabetes, obesitas sentral, penyakit jantung, stroke).", 'Klinis: Poin Dampak Panjang', 'edukasi_hpk', 'teks', 'Poin dampak permanen jangka panjang (satu butir per baris, tanpa tag HTML)'],

        // --- INOVASI DAERAH ---
        ['inovasi_flagship_badge', 'Inovasi Unggulan Pemkab Sleman', 'Badge Inovasi Unggulan', 'inovasi', 'teks', 'Badge inovasi utama Sleman'],
        ['inovasi_flagship_title', 'PECAH RANTING HIBURANE RAKYAT', 'Judul Inovasi Unggulan', 'inovasi', 'teks', 'Nama inovasi flagship Sleman'],
        ['inovasi_flagship_subtitle', '(Pencegahan Rawan Stunting Hilangkan Gizi Buruk Tingkatkan Ekonomi Rakyat)', 'Sub-Judul Inovasi Unggulan', 'inovasi', 'teks', 'Kepanjangan akronim inovasi'],
        ['inovasi_pecah_ranting_desc', 'Program inovasi Pemerintah Kabupaten Sleman yang memadukan pencegahan stunting terintegrasi dengan penguatan ketahanan pangan keluarga, edukasi gizi, dan pemberdayaan ekonomi berbasis potensi lokal. Pendekatan ini memutus mata rantai stunting secara mandiri dan berkelanjutan langsung di tingkat rumah tangga.', 'Deskripsi Inovasi PECAH RANTING', 'inovasi', 'html', 'Uraian lengkap inovasi PECAH RANTING'],
        ['inovasi_pilar1_text', 'Intervensi Gizi Terpadu', 'Pilar 1: Teks / Nama', 'inovasi', 'teks', 'Fokus pilar pertama program'],
        ['inovasi_pilar1_nama', 'Intervensi Gizi Terpadu', 'Pilar 1: Nama', 'inovasi', 'teks', 'Nama pilar pertama program'],
        ['inovasi_pilar1_desc', 'Intervensi gizi spesifik dan sensitif secara terpadu bagi keluarga sasaran.', 'Pilar 1: Deskripsi', 'inovasi', 'teks', 'Deskripsi pilar pertama'],
        ['inovasi_pilar2_text', 'Ketahanan Pangan Keluarga', 'Pilar 2: Teks / Nama', 'inovasi', 'teks', 'Fokus pilar kedua program'],
        ['inovasi_pilar2_nama', 'Ketahanan Pangan Keluarga', 'Pilar 2: Nama', 'inovasi', 'teks', 'Nama pilar kedua program'],
        ['inovasi_pilar2_desc', 'Pemanfaatan pekarangan dan lumbung pangan keluarga berbasis potensi lokal.', 'Pilar 2: Deskripsi', 'inovasi', 'teks', 'Deskripsi pilar kedua'],
        ['inovasi_pilar3_text', 'Edukasi Gizi & Perilaku', 'Pilar 3: Teks / Nama', 'inovasi', 'teks', 'Fokus pilar ketiga program'],
        ['inovasi_pilar3_nama', 'Edukasi Gizi & Perilaku', 'Pilar 3: Nama', 'inovasi', 'teks', 'Nama pilar ketiga program'],
        ['inovasi_pilar3_desc', 'Peningkatan literasi gizi, praktik PMBA, dan perilaku hidup bersih sehat.', 'Pilar 3: Deskripsi', 'inovasi', 'teks', 'Deskripsi pilar ketiga'],
        ['inovasi_pilar4_text', 'Pemberdayaan Ekonomi Lokal', 'Pilar 4: Teks / Nama', 'inovasi', 'teks', 'Fokus pilar keempat program'],
        ['inovasi_pilar4_nama', 'Pemberdayaan Ekonomi Lokal', 'Pilar 4: Nama', 'inovasi', 'teks', 'Nama pilar keempat program'],
        ['inovasi_pilar4_desc', 'Penguatan kemandirian ekonomi keluarga rentan melalui program kewirausahaan.', 'Pilar 4: Deskripsi', 'inovasi', 'teks', 'Deskripsi pilar keempat'],
        ['inovasi_genting_name', 'GENTING', 'GENTING: Nama Singkat', 'inovasi', 'teks', 'Nama program GENTING'],
        ['inovasi_genting_sub', 'Gerakan Orang Tua Asuh Cegah Stunting', 'GENTING: Sub-Judul', 'inovasi', 'teks', 'Kepanjangan GENTING'],
        ['inovasi_genting_desc', 'Inovasi gotong royong yang menghimpun kepedulian ASN Pemkab Sleman, Baznas, BUMD, dan mitra BUMN (seperti Bank Mandiri) menjadi orang tua asuh balita stunting dengan menyalurkan bantuan PMT protein hewani intensif.', 'GENTING: Deskripsi', 'inovasi', 'html', 'Deskripsi program orang tua asuh'],
        ['inovasi_aks_name', 'AKS (Audit Kasus Stunting)', 'AKS: Nama Singkat', 'inovasi', 'teks', 'Nama program Audit Kasus Stunting'],
        ['inovasi_aks_sub', 'Panel Evaluasi Kasus Medis Berisiko', 'AKS: Sub-Judul', 'inovasi', 'teks', 'Sub-judul panel audit medis'],
        ['inovasi_aks_desc', 'Identifikasi komprehensif calon pengantin, ibu hamil, nifas, dan baduta stunting yang memiliki penyulit medis melalui sidang panel dokter spesialis anak (Sp.A), spesialis obgyn (Sp.OG), psikolog, dan nutrisionis klinis.', 'AKS: Deskripsi', 'inovasi', 'html', 'Uraian sidang audit kasus spesialis'],
        ['inovasi_dashat_name', 'DASHAT', 'DASHAT: Nama Singkat', 'inovasi', 'teks', 'Nama program DASHAT'],
        ['inovasi_dashat_sub', 'Dapur Sehat Atasi Stunting', 'DASHAT: Sub-Judul', 'inovasi', 'teks', 'Kepanjangan DASHAT'],
        ['inovasi_pos_gizi_desc', 'Pemberdayaan masyarakat di tingkat Kalurahan dan Kampung KB untuk pemenuhan gizi seimbang balita dan ibu hamil melalui pemanfaatan bahan pangan lokal Sleman yang terjangkau, bergizi tinggi, dan variatif.', 'DASHAT: Deskripsi', 'inovasi', 'html', 'Uraian pengolahan pangan lokal Kampung KB'],
        ['inovasi_gambang_name', 'GAMBANG STUNTING', 'GAMBANG: Nama Singkat', 'inovasi', 'teks', 'Nama inovasi GAMBANG'],
        ['inovasi_gambang_sub', 'Gerakan Ajak Menimbang Balita', 'GAMBANG: Sub-Judul', 'inovasi', 'teks', 'Kepanjangan GAMBANG'],
        ['inovasi_gambang_desc', 'Mobilisasi massal berbasis kalurahan untuk meningkatkan cakupan penimbangan balita bulanan (D/S) di seluruh Posyandu se-Sleman melalui penjemputan door-to-door oleh kader dan Tim Pendamping Keluarga (TPK).', 'GAMBANG: Deskripsi', 'inovasi', 'html', 'Uraian penjemputan balita door-to-door'],
        ['inovasi_getartala_name', 'GETARTALA', 'GETARTALA: Nama Singkat', 'inovasi', 'teks', 'Nama inovasi GETARTALA'],
        ['inovasi_getartala_sub', 'Gerakan Tanggulangi Anemia Remaja', 'GETARTALA: Sub-Judul', 'inovasi', 'teks', 'Kepanjangan GETARTALA'],
        ['inovasi_getartala_desc', 'Intervensi pencegahan di hulu menyasar remaja putri di bangku SMP/SMA/SMK melalui skrining kadar hemoglobin (Hb) massal, edukasi nutrisi gizi seimbang, dan konsumsi mingguan Tablet Tambah Darah (TTD).', 'GETARTALA: Deskripsi', 'inovasi', 'html', 'Uraian pencegahan anemia rematri'],
        ['inovasi_pandu_name', 'PANDU TEMAN', 'PANDU TEMAN: Nama Singkat', 'inovasi', 'teks', 'Nama inovasi PANDU TEMAN'],
        ['inovasi_pandu_sub', 'ANC Terpadu Menuju Triple Eliminasi', 'PANDU TEMAN: Sub-Judul', 'inovasi', 'teks', 'Sub-judul layanan ANC terpadu'],
        ['inovasi_pandu_teman_desc', 'Standar pelayanan Antenatal Care (ANC) komprehensif di 25 Puskesmas se-Sleman (pemeriksaan berkala minimal 6 kali, USG trimester 1 & 3, konseling nutrisi, dan penapisan eliminasi HIV, Sifilis, Hepatitis B).', 'PANDU TEMAN: Deskripsi', 'inovasi', 'html', 'Uraian standar ANC 25 Puskesmas'],

        // --- REGULASI ---
        ['regulasi_badge_header', 'JDIH Kabupaten Sleman', 'Badge Header Regulasi', 'regulasi', 'teks', 'Label badge header bagian regulasi'],
        ['regulasi_title_header', '10 Payung Hukum & Kebijakan Resmi Pemerintah Kabupaten Sleman', 'Judul Header Regulasi', 'regulasi', 'teks', 'Judul utama seksi dasar hukum'],
        ['regulasi_subtitle_header', 'Dasar hukum terintegrasi yang menjamin komitmen penganggaran daerah, penugasan kelembagaan TPPS, intervensi spesifik/sensitif, dan regulasi kewenangan tingkat Kalurahan.', 'Sub-Judul Header Regulasi', 'regulasi', 'html', 'Pengantar narasi komitmen hukum daerah'],

        // --- TPPS & 8 AKSI KONVERGENSI ---
        ['tpps_sk_badge', 'Keputusan Bupati Sleman No. 49.7/Kep.KDH/A/2023', 'Badge SK TPPS', 'tpps_aksi', 'teks', 'Nomor SK Bupati payung hukum TPPS'],
        ['tpps_judul', 'Dokumen Publikasi & Laporan TPPS Kabupaten Sleman', 'Judul TPPS', 'tpps_aksi', 'teks', 'Judul blok laporan TPPS'],
        ['tpps_deskripsi', 'Tim Percepatan Penurunan Stunting (TPPS) Kabupaten Sleman menyajikan transparansi capaian 8 Aksi Konvergensi dan repositori laporan resmi yang dapat diunduh publik.', 'Deskripsi TPPS', 'tpps_aksi', 'html', 'Pengantar akuntabilitas kinerja TPPS'],
        ['tpps_status_badge', '8 Aksi Konvergensi Tuntas', 'Badge Status TPPS', 'tpps_aksi', 'teks', 'Label status pencapaian konvergensi'],
        ['tpps_pengarah', 'Bupati & Wakil Bupati Sleman', 'Tim Pengarah TPPS', 'tpps_aksi', 'teks', 'Pimpinan pengarah kelembagaan TPPS'],
        ['tpps_pelaksana', 'Sekretaris Daerah & Lintas OPD Sleman', 'Pelaksana Teknis TPPS', 'tpps_aksi', 'teks', 'Ketua pelaksana teknis TPPS'],
        ['tpps_aksi1_singkat', 'Analisis Situasi', 'Aksi 1: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 1'],
        ['tpps_aksi1_nama', 'Aksi 1: Analisis Situasi', 'Aksi 1: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 1'],
        ['tpps_aksi1_desc', 'Pemetaan sebaran prevalensi stunting, cakupan intervensi esensial gizi spesifik & sensitif, serta alokasi program lintas kalurahan di 17 Kapanewon.', 'Aksi 1: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 1'],
        ['tpps_aksi2_singkat', 'Rencana Kegiatan', 'Aksi 2: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 2'],
        ['tpps_aksi2_nama', 'Aksi 2: Rencana Kegiatan', 'Aksi 2: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 2'],
        ['tpps_aksi2_desc', 'Penyusunan rencana tindak lanjut kegiatan konvergensi penurunan stunting yang diintegrasikan ke dalam RKPD dan Renja OPD Sleman.', 'Aksi 2: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 2'],
        ['tpps_aksi3_singkat', 'Rembuk Stunting', 'Aksi 3: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 3'],
        ['tpps_aksi3_nama', 'Aksi 3: Rembuk Stunting', 'Aksi 3: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 3'],
        ['tpps_aksi3_desc', 'Pertemuan koordinasi dan penandatanganan komitmen bersama Forkopimda, Panewu, Lurah, dan pemangku kepentingan dalam percepatan penurunan stunting.', 'Aksi 3: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 3'],
        ['tpps_aksi4_singkat', 'Perbup Kewenangan', 'Aksi 4: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 4'],
        ['tpps_aksi4_nama', 'Aksi 4: Perbup Kewenangan Kalurahan', 'Aksi 4: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 4'],
        ['tpps_aksi4_desc', 'Penerbitan payung regulasi penetapan kewenangan kalurahan dan penguatan pemanfaatan APBKal untuk pencegahan stunting di tingkat komunitas.', 'Aksi 4: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 4'],
        ['tpps_aksi5_singkat', 'Pembinaan Kader', 'Aksi 5: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 5'],
        ['tpps_aksi5_nama', 'Aksi 5: Pembinaan Kader Pembangunan Manusia', 'Aksi 5: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 5'],
        ['tpps_aksi5_desc', 'Penguatan kapasitas Kader Pembangunan Manusia (KPM), Tim Pendamping Keluarga (TPK), dan kader Posyandu kalurahan secara berkelanjutan.', 'Aksi 5: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 5'],
        ['tpps_aksi6_singkat', 'Manajemen Data', 'Aksi 6: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 6'],
        ['tpps_aksi6_nama', 'Aksi 6: Sistem Manajemen Data', 'Aksi 6: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 6'],
        ['tpps_aksi6_desc', 'Pengelolaan Satu Data stunting terintegrasi, pemutakhiran data keluarga sasaran berisiko, serta integrasi e-PPGBM dan Satu Data Sleman.', 'Aksi 6: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 6'],
        ['tpps_aksi7_singkat', 'Pengukuran Status', 'Aksi 7: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 7'],
        ['tpps_aksi7_nama', 'Aksi 7: Pengukuran & Publikasi Data Stunting', 'Aksi 7: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 7'],
        ['tpps_aksi7_desc', 'Pengukuran antropometri berkala (TB/U, BB/U) seluruh balita serta diseminasi publikasi status gizi Sleman kepada masyarakat.', 'Aksi 7: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 7'],
        ['tpps_aksi8_singkat', 'Reviu Kinerja', 'Aksi 8: Label Singkat', 'tpps_aksi', 'teks', 'Label singkat Aksi 8'],
        ['tpps_aksi8_nama', 'Aksi 8: Reviu Kinerja Tahunan', 'Aksi 8: Nama Lengkap', 'tpps_aksi', 'teks', 'Nama lengkap Aksi 8'],
        ['tpps_aksi8_desc', 'Evaluasi tahunan pelaksanaan 8 Aksi Konvergensi penurunan stunting Kabupaten Sleman oleh Pemda DIY dan penentuan rekomendasi perbaikan.', 'Aksi 8: Deskripsi', 'tpps_aksi', 'html', 'Uraian kegiatan Aksi 8'],

        // --- CTA BANNER ---
        ['cta_badge', 'Sistem Satu Data Geospasial', 'Badge CTA', 'cta', 'teks', 'Teks lencana banner CTA'],
        ['cta_judul', 'Jelajahi Peta Geospasial & Analitik Prevalensi Stunting Sleman', 'Judul Banner CTA', 'cta', 'teks', 'Judul ajakan buka dashboard analitik'],
        ['cta_deskripsi', 'Akses peta tematik 17 Kapanewon & 86 Kalurahan, analisis determinan gizi, rekapitulasi Tim Pendamping Keluarga (TPK), serta data layanan KB secara real-time dan interaktif.', 'Deskripsi CTA', 'cta', 'html', 'Penjelasan fitur analitik dashboard'],
        ['cta_btn_text', 'Buka Dashboard Data', 'Teks Tombol CTA', 'cta', 'teks', 'Label tombol utama CTA'],

        // --- FOOTER ---
        ['footer_instansi', 'PEMERINTAH KABUPATEN SLEMAN', 'Nama Instansi', 'footer', 'teks', 'Nama pemerintah daerah di footer'],
        ['footer_alamat', 'Jalan Parasamya, Beran, Tridadi, Sleman, Daerah Istimewa Yogyakarta, Kode Pos 55511.', 'Alamat Kantor', 'footer', 'teks', 'Alamat resmi kantor bupati'],
        ['footer_tagline', 'PORTAL RESMI e-STUNTING SLEMAN', 'Tagline Footer', 'footer', 'teks', 'Tagline identitas situs di footer'],
        ['footer_telepon', '(0274) 868405', 'Nomor Telepon Kantor', 'footer', 'teks', 'Nomor telepon kontak resmi kantor Pemerintah Kabupaten Sleman'],
        ['footer_fax', '(0274) 868945', 'Nomor Fax', 'footer', 'teks', 'Nomor faksimili kantor instansi'],
        ['footer_email', 'dinsos@slemankab.go.id', 'Email Resmi', 'footer', 'teks', 'Alamat surat elektronik resmi instansi'],
        ['footer_website', 'slemankab.go.id', 'Website Resmi', 'footer', 'teks', 'Domain portal resmi Pemerintah Kabupaten Sleman'],
        ['footer_social_ig', 'https://instagram.com/kabupatensleman', 'Tautan Instagram', 'footer', 'teks', 'URL akun Instagram resmi Pemkab Sleman'],
        ['footer_social_yt', 'https://youtube.com/@humaslemankab', 'Tautan YouTube', 'footer', 'teks', 'URL saluran YouTube resmi Humas Sleman'],
        ['footer_social_tw', 'https://twitter.com/kabupatensleman', 'Tautan Twitter / X', 'footer', 'teks', 'URL akun Twitter/X resmi Pemkab Sleman'],
        ['footer_social_fb', 'https://facebook.com/kabupatensleman', 'Tautan Facebook', 'footer', 'teks', 'URL halaman Facebook resmi Pemkab Sleman'],
        ['footer_disclaimer', 'Isi situs bersifat informatif bukan merupakan legal opinion dari Pemerintah Kabupaten Sleman. Apabila terdapat perbedaan antara data elektronik pada portal ini dengan data resmi fisik (cetak), maka data resmi fisik yang menjadi acuan pengesahan. Kebijakan Privasi.', 'Disclaimer Hukum Footer', 'footer', 'teks', 'Pernyataan disklaimer hukum resmi di bagian bawah footer (teks murni)'],
        ['footer_copyright', 'PEMERINTAH KABUPATEN SLEMAN. ALL RIGHTS RESERVED.', 'Teks Hak Cipta (Copyright)', 'footer', 'teks', 'Teks copyright instansi resmi di pojok kanan bawah footer']
    ];

    $stmtKonten = $pdo->prepare("
        INSERT INTO landing_konten (kunci, nilai, label, kategori, tipe, keterangan)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            nilai = VALUES(nilai),
            label = VALUES(label),
            kategori = VALUES(kategori),
            tipe = VALUES(tipe),
            keterangan = VALUES(keterangan)
    ");

    $insertedKonten = 0;
    foreach ($kontenList as $k) {
        $stmtKonten->execute($k);
        $insertedKonten++;
    }
    echo "✓ Berhasil memproses {$insertedKonten} entri ke landing_konten\n";

    // 5. REGISTRASI ACTIONS & PERMISSIONS UNTUK MODUL CmsLanding
    $cmsActions = [
        ['listBerita', 'admin', 'Daftar Berita Landing Page'],
        ['addBerita', 'admin', 'Tambah Berita Landing Page'],
        ['updateBerita', 'admin', 'Ubah Berita Landing Page'],
        ['deleteBerita', 'admin', 'Hapus Berita Landing Page'],
        ['listDokumen', 'admin', 'Daftar Dokumen TPPS Landing Page'],
        ['addDokumen', 'admin', 'Tambah Dokumen TPPS Landing Page'],
        ['updateDokumen', 'admin', 'Ubah Dokumen TPPS Landing Page'],
        ['deleteDokumen', 'admin', 'Hapus Dokumen TPPS Landing Page'],
        ['listRegulasi', 'admin', 'Daftar Regulasi Landing Page'],
        ['addRegulasi', 'admin', 'Tambah Regulasi Landing Page'],
        ['updateRegulasi', 'admin', 'Ubah Regulasi Landing Page'],
        ['deleteRegulasi', 'admin', 'Hapus Regulasi Landing Page'],
        ['getKonten', 'admin', 'Ambil Konten Landing Page'],
        ['saveKonten', 'admin', 'Simpan Konten Landing Page'],
        ['seedDefaultData', 'admin', 'Seed Data Default Landing Page'],
    ];

    $stmtAction = $pdo->prepare("
        INSERT INTO actions (module_id, action_id, `option`, `action`, description, log)
        VALUES ('CmsLanding', ?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE
            `option` = VALUES(`option`),
            `action` = VALUES(`action`),
            description = VALUES(description),
            log = 1
    ");

    $stmtGroupAction = $pdo->prepare("
        INSERT INTO group_has_actions (group_id, module_id, action_id)
        SELECT 'admin', 'CmsLanding', ?
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM group_has_actions
            WHERE group_id = 'admin' AND module_id = 'CmsLanding' AND action_id = ?
        )
    ");

    foreach ($cmsActions as $act) {
        $actionName = $act[0];
        $optionName = $act[1];
        $desc = $act[2];
        $actionId = $optionName . '_' . $actionName;

        $stmtAction->execute([$actionId, $optionName, $actionName, $desc]);
        $stmtGroupAction->execute([$actionId, $actionId]);
    }
    echo "✓ Berhasil mendaftarkan " . count($cmsActions) . " action CmsLanding dan hak akses group admin\n";

    echo "\n=== MIGRASI SELESAI SUKSES! ===\n";

} catch (Exception $e) {
    echo "ERROR MIGRASI: " . $e->getMessage() . "\n";
    exit(1);
}
