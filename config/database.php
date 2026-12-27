<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/helpers/env.php';

/**
 * Membuat koneksi database menggunakan PDO.
 */

function getDatabaseConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = app_env('DB_HOST', '127.0.0.1');
    $port = app_env('DB_PORT', '3306');
    $name = app_env('DB_NAME');
    $user = app_env('DB_USER');
    $password = app_env('DB_PASSWORD', '');

    // Memastikan konfigurasi utama tidak kosong.
    if (
        !is_string($host) || $host === '' ||
        !is_string($port) || $port === '' ||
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