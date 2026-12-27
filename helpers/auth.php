<?php

declare(strict_types=1);

// Pengaturan keamanan session
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Memeriksa apakah pengguna sudah login
function isLoggedIn(): bool
{
    return isset($_SESSION['user'])
        && is_array($_SESSION['user']);
}

// Mengambil data pengguna yang sedang login
function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    return $_SESSION['user'];
}

// Menyimpan data pengguna setelah login
function loginUser(array $user): void
{
    session_regenerate_id(true);

    // Token lama tidak digunakan kembali setelah login.
    unset($_SESSION['csrf_token']);

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
}

// Menghapus session ketika logout
function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ]);
    }

    session_destroy();
}

// Memastikan pengguna sudah login
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit;
    }
}

// Memastikan pengguna memiliki role yang sesuai
function requireRole(array $roles): void
{
    requireLogin();

    $user = currentUser();

    if (
        !$user ||
        !isset($user['role']) ||
        !in_array($user['role'], $roles, true)
    ) {
        http_response_code(403);
        exit('Kamu tidak memiliki akses ke halaman ini.');
    }
}

// Mengarahkan pengguna ke dashboard
function redirectByRole(): never
{
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit;
    }

    header('Location: index.php?page=dashboard');
    exit;
}