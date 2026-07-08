<?php
/**
 * Konfigurasi umum aplikasi PUIBU
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sesuaikan jika folder project tidak di root web server (misal: http://localhost/puibu/)
define('BASE_URL', '/puibu');

// Path absolut ke root project (folder yang berisi index.php)
define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/config/database.php';

/**
 * URL relatif ke root aplikasi untuk link & redirect
 */
function base_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $base = rtrim(BASE_URL, '/');
    return ($base === '' ? '' : $base) . ($path !== '' ? '/' . $path : '');
}

/**
 * Redirect aman ke halaman dalam aplikasi
 */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}
