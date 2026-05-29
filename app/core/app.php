<?php

declare(strict_types=1);

 

define('APP_NAME', 'BlueBank DSS');
define('APP_VERSION', '1.0');

 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

 

spl_autoload_register(function (string $class): void {

    $paths = [
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/models/' . $class . '.php',
    ];

    foreach ($paths as $path) {

        if (file_exists($path)) {

            require_once $path;

            return;
        }
    }
});

 

function redirect(string $url): void
{
    header('Location: ' . BASE_URL . $url);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return isset($_SESSION['role']) &&
           $_SESSION['role'] === 'admin';
}

function flash(string $key, ?string $msg = null): ?string
{
    if ($msg !== null) {

        $_SESSION['flash'][$key] = $msg;

        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;

    unset($_SESSION['flash'][$key]);

    return $value;
}

function sanitize(string $str): string
{
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('/auth/login');
    }
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        flash('error', 'Akses ditolak. Anda bukan admin.');
        redirect('/dashboard');
    }
}