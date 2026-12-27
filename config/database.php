<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/helpers/env.php';

/**
 * Membuat koneksi database menggunakan PDO.
 * Mendukung DATABASE_URL dari hosting dan .env lokal.
 */
function getDatabaseConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // Hosting dapat memberikan koneksi dalam bentuk DATABASE_URL.
    $databaseUrl = app_env('DATABASE_URL');

    if (is_string($databaseUrl) && $databaseUrl !== '') {
        $db = parse_url($databaseUrl);

        if (
            $db === false ||
            empty($db['host']) ||
            empty($db['user']) ||
            !isset($db['pass']) ||
            empty($db['path'])
        ) {
            throw new RuntimeException(
                'Format DATABASE_URL tidak valid.'
            );
        }

        $host = $db['host'];
        $port = $db['port'] ?? 3306;
        $name = ltrim($db['path'], '/');
        $user = rawurldecode($db['user']);
        $password = rawurldecode($db['pass']);
    } else {
        // Konfigurasi database lokal dari .env.
        $host = app_env('DB_HOST', '127.0.0.1');
        $port = app_env('DB_PORT', '3307');
        $name = app_env('DB_NAME');
        $user = app_env('DB_USER');
        $password = app_env('DB_PASSWORD', '');
    }

    if (
        !is_string($host) || $host === '' ||
        !is_numeric($port) ||
        !is_string($name) || $name === '' ||
        !is_string($user) || $user === ''
    ) {
        throw new RuntimeException(
            'Konfigurasi database belum lengkap.'
        );
    }

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    try {
        $pdo = new PDO(
            $dsn,
            $user,
            (string) $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return $pdo;
    } catch (PDOException $error) {
        error_log(
            'Database connection error: ' . $error->getMessage()
        );

        throw new RuntimeException(
            'Koneksi database gagal. Periksa konfigurasi database.'
        );
    }
}