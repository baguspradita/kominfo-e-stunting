<?php
/**
 * public/stunting.php
 * Halaman PUBLIK Dashboard Stunting (Backward Compatibility Dispatcher).
 *
 * Mengarahkan ke file view modular di public/stunting/*.php berdasarkan
 * parameter tab atau route yang aktif.
 */
$tab = isset($routeParams['tab']) ? $routeParams['tab'] : (isset($_GET['tab']) ? $_GET['tab'] : 'tab-utama');

$tabViewMap = array(
    'tab-utama'             => __DIR__ . '/stunting/utama.php',
    'tab-kapanewon'         => __DIR__ . '/stunting/kapanewon.php',
    'tab-kalurahan'         => __DIR__ . '/stunting/kalurahan.php',
    'tab-determinan'        => __DIR__ . '/stunting/determinan.php',
    'tab-pendampingan-krs'  => __DIR__ . '/stunting/pendampingan-krs.php',
    'tab-tpk'               => __DIR__ . '/stunting/pendampingan-krs.php',
    'tab-rekap-tpk'         => __DIR__ . '/stunting/pendampingan-krs.php',
    'tab-sasaran'           => __DIR__ . '/stunting/sasaran.php',
    'tab-kb'                => __DIR__ . '/stunting/kb-pascasalin.php',
    'tab-kb-keguguran'      => __DIR__ . '/stunting/kb-keguguran.php',
);

$targetFile = isset($tabViewMap[$tab]) ? $tabViewMap[$tab] : $tabViewMap['tab-utama'];

if (file_exists($targetFile)) {
    include $targetFile;
} else {
    include __DIR__ . '/stunting/utama.php';
}
