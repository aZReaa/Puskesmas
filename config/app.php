<?php

declare(strict_types=1);

return [
    'app_name' => 'Aplikasi Manajemen Kesehatan Ibu Hamil',
    'institution' => 'UPT Puskesmas Walenrang Barat',
    'location' => 'Jl. Poros Batusitanduk - Toraja Utara, Desa Ilanbatu, Kecamatan Walenrang Barat, Kabupaten Luwu, Sulawesi Selatan',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_DATABASE') ?: 'project_nurtiana',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
];
