<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

date_default_timezone_set('Asia/Makassar');

require __DIR__ . '/functions.php';
require __DIR__ . '/database.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/repositories.php';
