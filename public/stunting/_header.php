<?php
/**
 * public/stunting/_header.php
 * Header bersama untuk modul halaman publik stunting.
 */
require_once dirname(dirname(__DIR__)) . '/lib/SettingsHelper.php';
$stuntingPublicEnabled = SettingsHelper::isPublicStuntingEnabled() && SettingsHelper::isPublicFrontEnabled();

$pageTitle = isset($routeParams['title']) ? $routeParams['title'] : ($stuntingTabTitle ?? 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN');
$pageSub = isset($routeParams['subtitle']) ? $routeParams['subtitle'] : ($stuntingTabSub ?? 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan');
?>
<?php if (!$stuntingPublicEnabled): ?>
<div class="container py-5 text-center">
  <div class="alert alert-warning d-inline-block">Halaman publik Dashboard Stunting sedang dinonaktifkan.</div>
</div>
<?php else: ?>
<div id="stuntingPublicRoot" class="container-fluid px-0">
  <div id="stuntingPublicNotice" class="alert alert-secondary m-3" role="status">Memuat data stunting…</div>
  <div class="stunting-dashboard-wrapper" style="display:none">
    <!-- Main Header -->
    <header class="stunting-header">
        <div class="stunting-header-top">
            <div class="stunting-header-title">
                <h1 id="stuntingPageMainTitle"><?= htmlspecialchars($pageTitle) ?></h1>
                <p id="stuntingPageSubTitle"><?= htmlspecialchars($pageSub) ?></p>
            </div>
        </div>
    </header>
<?php endif; ?>
