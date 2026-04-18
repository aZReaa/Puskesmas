<?php

declare(strict_types=1);

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/app.php';
    }

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? $default;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset_url(string $path): string
{
    return $path;
}

function route(string $page, array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect_to(string $page, array $params = []): never
{
    header('Location: ' . route($page, $params));
    exit;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function remember_old_input(array $data): void
{
    $_SESSION['old_input'] = $data;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old_input'][$key] ?? $default;
}

function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

function format_date(?string $date, string $format = 'd M Y'): string
{
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    return date($format, $timestamp);
}

function calculate_age(?string $birthDate): ?int
{
    if (!$birthDate) {
        return null;
    }

    try {
        $born = new DateTimeImmutable($birthDate);
        $now = new DateTimeImmutable('today');
    } catch (Throwable) {
        return null;
    }

    return $born->diff($now)->y;
}

function render(string $title, string $view, array $data = []): void
{
    $flash = get_flash();
    extract($data, EXTR_SKIP);
    $GLOBALS['__render_view'] = true;
    require __DIR__ . '/../templates/header.php';
    require $view;
    require __DIR__ . '/../templates/footer.php';
    unset($GLOBALS['__render_view']);
    clear_old_input();
}

function validation_errors(array $required, array $input, array $labels = []): array
{
    $errors = [];

    foreach ($required as $field) {
        if (trim((string) ($input[$field] ?? '')) === '') {
            $errors[] = ($labels[$field] ?? ucfirst(str_replace('_', ' ', $field))) . ' wajib diisi.';
        }
    }

    return $errors;
}
