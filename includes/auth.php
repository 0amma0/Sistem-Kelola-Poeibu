<?php
/**
 * Validasi session & role — wajib dipanggil di setiap halaman terproteksi
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

/**
 * @param list<string> $allowedRoles
 */
function require_roles(array $allowedRoles): void
{
    require_login();
    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $allowedRoles, true)) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman tersebut.';
        redirect('dashboard.php');
    }
}

function current_user_id(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function current_role(): string
{
    return (string) ($_SESSION['role'] ?? '');
}

function is_bendahara(): bool
{
    return current_role() === 'bendahara';
}
