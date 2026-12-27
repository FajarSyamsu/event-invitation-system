<?php

declare(strict_types=1);

/**
 * Membaca konfigurasi dari environment variable
 * atau file .env untuk penggunaan lokal.
 */
function app_env(string $key, mixed $default = null): mixed
{
    static $config = null;

    // Membaca environment variable dari hosting.
    $value = getenv($key);

    if ($value !== false) {
        return $value;
    }

    // Membaca file .env ketika aplikasi berjalan lokal.
    if ($config === null) {
        $envFile = dirname(__DIR__) . '/.env';

        if (file_exists($envFile)) {
            $config = parse_ini_file(
                $envFile,
                false,
                INI_SCANNER_RAW
            );

            if ($config === false) {
                throw new RuntimeException(
                    'Gagal membaca konfigurasi .env.'
                );
            }
        } else {
            $config = [];
        }
    }

    return $config[$key] ?? $default;
}