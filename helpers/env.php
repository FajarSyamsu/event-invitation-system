<?php

declare(strict_types=1);

/**
 * Membaca konfigurasi dari file .env
 */

function app_env(string $key, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {

        $envFile = dirname(__DIR__) . '/.env';

        if (!file_exists($envFile)) {
            throw new RuntimeException(
                'File .env tidak ditemukan.'
            );
        }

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
    }

    return $config[$key] ?? $default;
}