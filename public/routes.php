<?php
if (!function_exists('public_url')) {
    function public_url($path = '')
    {
        global $publicBasePath;
        $path = ltrim((string) $path, '/');
        $base = isset($publicBasePath) ? $publicBasePath : '';
        if ($base === '' || $base === '.') {
            $base = '/';
        }
        return rtrim($base, '/') . '/' . $path;
    }
}

function public_route_map()
{
    return array(
        '' => array('view' => 'public/landing.php', 'script' => 'public/js/landing.js'),
        'home' => array('view' => 'public/landing.php', 'script' => 'public/js/landing.js'),
        'landing' => array('view' => 'public/landing.php', 'script' => 'public/js/landing.js'),
        
        // 1. Dashboard Utama (Ringkasan Utama & Peta Leaflet)
        'dashboard' => array(
            'view' => 'public/stunting/utama.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-utama',
                'route' => 'dashboard',
                'title' => 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
                'subtitle' => 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
            )
        ),
        'dashboard/utama' => array(
            'view' => 'public/stunting/utama.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-utama',
                'route' => 'dashboard/utama',
                'title' => 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
                'subtitle' => 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
            )
        ),
        
        // 2. Analisis Level Kapanewon
        'dashboard/kapanewon' => array(
            'view' => 'public/stunting/kapanewon.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kapanewon',
                'route' => 'dashboard/kapanewon',
                'title' => 'ANALISIS STUNTING TINGKAT KAPANEWON',
                'subtitle' => 'Data Pemantauan Stunting Berdasarkan 17 Kapanewon di Kabupaten Sleman'
            )
        ),
        'kapanewon' => array(
            'view' => 'public/stunting/kapanewon.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kapanewon',
                'route' => 'kapanewon',
                'title' => 'ANALISIS STUNTING TINGKAT KAPANEWON',
                'subtitle' => 'Data Pemantauan Stunting Berdasarkan 17 Kapanewon di Kabupaten Sleman'
            )
        ),
        
        // 3. Analisis Level Kalurahan
        'dashboard/kalurahan' => array(
            'view' => 'public/stunting/kalurahan.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kalurahan',
                'route' => 'dashboard/kalurahan',
                'title' => 'ANALISIS STUNTING TINGKAT KALURAHAN',
                'subtitle' => 'Peta dan Data Stunting Berbasis Kalurahan di Kabupaten Sleman'
            )
        ),
        'kalurahan' => array(
            'view' => 'public/stunting/kalurahan.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kalurahan',
                'route' => 'kalurahan',
                'title' => 'ANALISIS STUNTING TINGKAT KALURAHAN',
                'subtitle' => 'Peta dan Data Stunting Berbasis Kalurahan di Kabupaten Sleman'
            )
        ),
        
        // 4. Faktor Determinan Stunting
        'dashboard/determinan' => array(
            'view' => 'public/stunting/determinan.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-determinan',
                'route' => 'dashboard/determinan',
                'title' => 'DETERMINAN PENYEBAB STUNTING',
                'subtitle' => 'Faktor Determinan dan Risiko Stunting Berdasarkan Wilayah'
            )
        ),
        'determinan' => array(
            'view' => 'public/stunting/determinan.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-determinan',
                'route' => 'determinan',
                'title' => 'DETERMINAN PENYEBAB STUNTING',
                'subtitle' => 'Faktor Determinan dan Risiko Stunting Berdasarkan Wilayah'
            )
        ),
        
        // 5. Cakupan Pendampingan KRS oleh TPK
        'dashboard/pendampingan-krs' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'dashboard/pendampingan-krs',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        'pendampingan-krs' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'dashboard/pendampingan-krs',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        'dashboard/tpk' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'dashboard/tpk',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        'tpk' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'tpk',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        'dashboard/rekap-tpk' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'dashboard/rekap-tpk',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        'rekap-tpk' => array(
            'view' => 'public/stunting/pendampingan-krs.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-pendampingan-krs',
                'route' => 'rekap-tpk',
                'title' => 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
                'subtitle' => 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
            )
        ),
        
        // 6. Faktor Resiko Stunting
        'dashboard/sasaran' => array(
            'view' => 'public/stunting/sasaran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-sasaran',
                'route' => 'dashboard/sasaran',
                'title' => 'FAKTOR RESIKO STUNTING',
                'subtitle' => 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon'
            )
        ),
        'sasaran-tpk' => array(
            'view' => 'public/stunting/sasaran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-sasaran',
                'route' => 'sasaran-tpk',
                'title' => 'FAKTOR RESIKO STUNTING',
                'subtitle' => 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon'
            )
        ),
        'dashboard/faktor-resiko' => array(
            'view' => 'public/stunting/sasaran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-sasaran',
                'route' => 'dashboard/faktor-resiko',
                'title' => 'FAKTOR RESIKO STUNTING',
                'subtitle' => 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon'
            )
        ),
        'faktor-resiko' => array(
            'view' => 'public/stunting/sasaran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-sasaran',
                'route' => 'faktor-resiko',
                'title' => 'FAKTOR RESIKO STUNTING',
                'subtitle' => 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon'
            )
        ),
        
        // 7. Data KB Pasca Persalinan
        'dashboard/kb-pascasalin' => array(
            'view' => 'public/stunting/kb-pascasalin.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb',
                'route' => 'dashboard/kb-pascasalin',
                'title' => 'DATA KB PASCA PERSALINAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
            )
        ),
        'dashboard/kb-pascapersalinan' => array(
            'view' => 'public/stunting/kb-pascasalin.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb',
                'route' => 'dashboard/kb-pascapersalinan',
                'title' => 'DATA KB PASCA PERSALINAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
            )
        ),
        'dashboard/kb' => array(
            'view' => 'public/stunting/kb-pascasalin.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb',
                'route' => 'dashboard/kb',
                'title' => 'DATA KB PASCA PERSALINAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
            )
        ),
        'kb-pascasalin' => array(
            'view' => 'public/stunting/kb-pascasalin.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb',
                'route' => 'kb-pascasalin',
                'title' => 'DATA KB PASCA PERSALINAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
            )
        ),
        'kb-pascapersalinan' => array(
            'view' => 'public/stunting/kb-pascasalin.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb',
                'route' => 'kb-pascapersalinan',
                'title' => 'DATA KB PASCA PERSALINAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
            )
        ),
        
        // 8. Data KB Pasca Keguguran
        'dashboard/kb-keguguran' => array(
            'view' => 'public/stunting/kb-keguguran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb-keguguran',
                'route' => 'dashboard/kb-keguguran',
                'title' => 'DATA KB PASCA KEGUGURAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Keguguran Berdasarkan Metode Kontrasepsi'
            )
        ),
        'kb-keguguran' => array(
            'view' => 'public/stunting/kb-keguguran.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-kb-keguguran',
                'route' => 'kb-keguguran',
                'title' => 'DATA KB PASCA KEGUGURAN',
                'subtitle' => 'Jumlah Pelayanan Peserta KB Baru Pasca Keguguran Berdasarkan Metode Kontrasepsi'
            )
        ),
        
        // Legacy Aliases
        'stunting' => array(
            'view' => 'public/stunting/utama.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-utama',
                'route' => 'stunting',
                'title' => 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
                'subtitle' => 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
            )
        ),
        'stunting-dashboard' => array(
            'view' => 'public/stunting/utama.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-utama',
                'route' => 'stunting-dashboard',
                'title' => 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
                'subtitle' => 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
            )
        ),
        'dashboard-stunting' => array(
            'view' => 'public/stunting/utama.php',
            'script' => 'public/js/stunting-dashboard.js',
            'params' => array(
                'tab' => 'tab-utama',
                'route' => 'dashboard-stunting',
                'title' => 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
                'subtitle' => 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
            )
        ),
        
        'data-gender' => array('view' => 'public/data-gender.php', 'script' => 'public/js/data-gender.js'),
        'about' => array('view' => 'public/about.php'),
        'berita' => array('view' => 'public/berita.php'),
        'post' => array('view' => 'public/berita.php'),
        'tamu' => array('view' => 'public/tamu.php', 'script' => 'public/js/tamu.js'),
        'tamu/daftar' => array('view' => 'public/tamu.php', 'script' => 'public/js/tamu.js'),
    );
}

function public_resolve_route($route)
{
    $route = trim(strtolower((string) $route), '/');
    $map = public_route_map();

    if (isset($map[$route])) {
        return $map[$route];
    }

    if (preg_match('#^berita/([a-z0-9\-]+)$#', $route, $matches)) {
        return array(
            'view' => 'public/post.php',
            'script' => 'public/js/post.js',
            'params' => array('slug' => $matches[1]),
        );
    }

    return $map[''];
}