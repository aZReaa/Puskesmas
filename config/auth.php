<?php

declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function login_user(array $user): void
{
    $_SESSION['auth_user'] = [
        'id' => (int) $user['id'],
        'nama_lengkap' => $user['nama_lengkap'],
        'username' => $user['username'],
        'role' => $user['role'],
        'ibu_hamil_id' => $user['ibu_hamil_id'] ? (int) $user['ibu_hamil_id'] : null,
    ];
}

function logout_user(): void
{
    unset($_SESSION['auth_user']);
}

function require_login(array|string|null $roles = null): void
{
    $user = current_user();

    if ($user === null) {
        set_flash('error', 'Silakan masuk untuk melanjutkan.');
        redirect_to('login');
    }

    if ($roles === null) {
        return;
    }

    if (!in_array($user['role'], (array) $roles, true)) {
        http_response_code(403);
        render('Akses Ditolak', __DIR__ . '/../modules/public/403.php');
        exit;
    }
}
