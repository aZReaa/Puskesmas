<?php

declare(strict_types=1);

require __DIR__ . '/config/bootstrap.php';

$page = $_GET['page'] ?? 'home';

$routes = [
    'home' => __DIR__ . '/modules/public/home.php',
    'login' => __DIR__ . '/auth/login.php',
    'logout' => __DIR__ . '/auth/logout.php',
    'dashboard' => __DIR__ . '/modules/dashboard.php',
    'patients' => __DIR__ . '/modules/ibu_hamil/index.php',
    'patient-form' => __DIR__ . '/modules/ibu_hamil/form.php',
    'patient-view' => __DIR__ . '/modules/ibu_hamil/show.php',
    'anc-form' => __DIR__ . '/modules/anc/form.php',
    'reports' => __DIR__ . '/modules/reports/index.php',
    'portal' => __DIR__ . '/modules/portal/dashboard.php',
];

if (!isset($routes[$page])) {
    http_response_code(404);
    render('Halaman Tidak Ditemukan', __DIR__ . '/modules/public/404.php');
    exit;
}

require $routes[$page];
