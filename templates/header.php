<?php

$user = current_user();
$appName = app_config('app_name');
$institution = app_config('institution');
$location = app_config('location');
$currentPage = $_GET['page'] ?? 'home';

$navClass = static function (array $pages) use ($currentPage): string {
    return in_array($currentPage, $pages, true) ? 'is-active' : '';
};

$ariaCurrent = static function (array $pages) use ($currentPage): string {
    return in_array($currentPage, $pages, true) ? ' aria-current="page"' : '';
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | <?= e($appName) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <div class="header-top">
            <div class="header-main">
                <div class="brand-mark">PKM</div>
                <div class="brand-copy">
                    <p class="eyebrow">Pemerintah Kabupaten Luwu</p>
                    <h1><?= e($institution) ?></h1>
                    <p class="location-text">Kecamatan Walenrang Barat, Kabupaten Luwu</p>
                </div>
            </div>
            <div class="header-meta">
                <p class="meta-label">Portal Layanan Kesehatan Daerah</p>
                <strong class="meta-title">Sistem Informasi Kesehatan Ibu Hamil</strong>
                <p class="meta-subtext">Pelayanan pencatatan ANC, pemantauan imunisasi, dan laporan pemeriksaan</p>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi Utama">
            <a class="<?= e($navClass(['home'])) ?>" href="<?= e(route('home')) ?>"<?= $ariaCurrent(['home']) ?>>Beranda</a>
            <?php if ($user && $user['role'] === 'bidan'): ?>
                <a class="<?= e($navClass(['dashboard'])) ?>" href="<?= e(route('dashboard')) ?>"<?= $ariaCurrent(['dashboard']) ?>>Dashboard Bidan</a>
                <a class="<?= e($navClass(['patients', 'patient-form', 'patient-view', 'anc-form'])) ?>" href="<?= e(route('patients')) ?>"<?= $ariaCurrent(['patients', 'patient-form', 'patient-view', 'anc-form']) ?>>Data Ibu Hamil</a>
                <a class="<?= e($navClass(['reports'])) ?>" href="<?= e(route('reports')) ?>"<?= $ariaCurrent(['reports']) ?>>Laporan</a>
            <?php elseif ($user && $user['role'] === 'ibu_hamil'): ?>
                <a class="<?= e($navClass(['portal'])) ?>" href="<?= e(route('portal')) ?>"<?= $ariaCurrent(['portal']) ?>>Portal Ibu Hamil</a>
            <?php endif; ?>
            <div class="nav-spacer"></div>
            <?php if ($user): ?>
                <span class="nav-user"><?= e($user['nama_lengkap']) ?> (<?= e(str_replace('_', ' ', $user['role'])) ?>)</span>
                <a class="button-link secondary" href="<?= e(route('logout')) ?>">Keluar</a>
            <?php else: ?>
                <a class="button-link" href="<?= e(route('login')) ?>">Masuk Sistem</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="content-area">
        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
