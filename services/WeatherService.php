<?php
declare(strict_types=1);

class WeatherService
{
    // Mengirim request ke API dan mengambil data JSON.
    private function request(string $url): array
    {
        $curl = curl_init($url);

        if ($curl === false) {
            throw new RuntimeException(
                'Gagal menghubungkan ke layanan cuaca.'
            );
        }

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($response === false || $status !== 200) {
            throw new RuntimeException(
                'Layanan cuaca sedang tidak dapat diakses. Coba lagi nanti.'
            );
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            throw new RuntimeException(
                'Data cuaca yang diterima tidak valid.'
            );
        }

        // Memeriksa apakah API mengirim pesan kesalahan.
        if (isset($data['error']) && $data['error'] === true) {
            throw new RuntimeException(
                'Layanan cuaca tidak dapat memproses permintaan.'
            );
        }

        return $data;
    }

    // Mengambil prakiraan cuaca berdasarkan lokasi dan tanggal acara.
    public function getForecast(string $location, string $date): array
    {
        // Mencari koordinat lokasi menggunakan Geocoding API.
        $geoUrl = 'https://geocoding-api.open-meteo.com/v1/search?' .
            http_build_query([
                'name' => $location,
                'count' => 1,
                'language' => 'id',
                'format' => 'json'
            ]);

        $geoData = $this->request($geoUrl);

        if (empty($geoData['results'][0])) {
            throw new RuntimeException(
                'Lokasi tidak ditemukan. Coba masukkan nama kota atau kabupaten.'
            );
        }

        $place = $geoData['results'][0];

        // Mengambil prakiraan cuaca berdasarkan koordinat.
        $forecastUrl = 'https://api.open-meteo.com/v1/forecast?' .
            http_build_query([
                'latitude' => $place['latitude'],
                'longitude' => $place['longitude'],
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                'timezone' => 'auto',
                'forecast_days' => 16
            ]);

        $forecast = $this->request($forecastUrl);

        $daily = $forecast['daily'] ?? [];
        $dates = $daily['time'] ?? [];

        // Mencari tanggal acara di dalam data prakiraan.
        $index = array_search($date, $dates, true);

        if ($index === false) {
            throw new RuntimeException(
                'Prakiraan untuk tanggal ini belum tersedia. ' .
                'Data prakiraan Open-Meteo tersedia hingga 16 hari.'
            );
        }

        // Mengambil data cuaca pada tanggal yang ditemukan.
        return [
            'location' => $place['name'] ?? $location,
            'country' => $place['country'] ?? '',
            'date' => $date,
            'weather_code' => $daily['weather_code'][$index] ?? null,
            'temperature_max' => $daily['temperature_2m_max'][$index] ?? null,
            'temperature_min' => $daily['temperature_2m_min'][$index] ?? null,
            'rain_probability' => $daily['precipitation_probability_max'][$index] ?? null
        ];
    }

    // Mengubah kode cuaca menjadi keterangan yang mudah dibaca.
    public function getWeatherDescription(?int $code): string
    {
        return match ($code) {
            0 => 'Cerah',
            1 => 'Cerah berawan',
            2 => 'Berawan sebagian',
            3 => 'Mendung',
            45, 48 => 'Berkabut',
            51, 53, 55 => 'Gerimis',
            56, 57 => 'Gerimis membeku',
            61, 63, 65 => 'Hujan',
            66, 67 => 'Hujan membeku',
            71, 73, 75 => 'Salju',
            77 => 'Butiran salju',
            80, 81, 82 => 'Hujan deras sesaat',
            85, 86 => 'Hujan salju',
            95 => 'Badai petir',
            96, 99 => 'Badai petir disertai hujan es',
            default => 'Kondisi cuaca tidak diketahui'
        };
    }
}