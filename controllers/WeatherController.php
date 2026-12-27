<?php

declare(strict_types=1);

class WeatherController
{
    private Invitation $invitation;
    private WeatherService $weather;

    public function __construct()
    {
        $this->invitation = new Invitation();
        $this->weather = new WeatherService();
    }

    public function show(): void
    {
        requireLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $item = $this->invitation->findById($id);

        if (!$item || $item['deleted_at'] !== null) {
            http_response_code(404);
            exit('Undangan tidak ditemukan.');
        }

        $user = currentUser();

        // Pengundang hanya boleh melihat cuaca undangannya sendiri.
        // Admin dan Member boleh melihat semua undangan aktif.
        if (
            $user['role'] === 'pengundang'
            && (int) $item['user_id'] !== (int) $user['id']
        ) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses.');
        }

        $forecast = null;
        $error = null;

        try {
            $forecast = $this->weather->getForecast(
                $item['lokasi'],
                $item['tanggal']
            );
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }

        require __DIR__ . '/../views/undangan/weather.php';
    }
}