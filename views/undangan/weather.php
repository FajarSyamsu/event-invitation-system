<?php
require __DIR__ . '/../layouts/header.php';
?>

<div class="mb-4">

    <a
        href="index.php?page=undangan"
        class="text-decoration-none"
    >
        &larr; Kembali ke daftar undangan
    </a>

    <h3 class="mt-3">
        Informasi Cuaca Acara
    </h3>

    <p class="text-muted">
        Prakiraan cuaca berdasarkan lokasi dan tanggal acara.
    </p>

</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <div class="mb-4">

            <h5>
                <?= e($item['nama_acara']) ?>
            </h5>

            <p class="text-muted mb-1">
                Lokasi: <?= e($item['lokasi']) ?>
            </p>

            <p class="text-muted mb-0">
                Tanggal: <?= e($item['tanggal']) ?>
                | Waktu: <?= e(substr($item['waktu'], 0, 5)) ?>
            </p>

        </div>

        <hr>

        <?php if (!empty($error)): ?>

            <div class="alert alert-warning">

                <strong>Informasi cuaca belum tersedia.</strong>

                <p class="mb-0 mt-1">
                    <?= e($error) ?>
                </p>

            </div>

        <?php elseif (!empty($forecast)): ?>

            <?php
            $weatherCode = isset($forecast['weather_code'])
                ? (int) $forecast['weather_code']
                : null;

            $weatherDescription = $this->weather->getWeatherDescription(
                $weatherCode
            );
            ?>

            <div class="text-center py-4">

                <div class="display-3 mb-3">
                    🌤️
                </div>

                <h4>
                    <?= e($weatherDescription) ?>
                </h4>

                <p class="text-muted">
                    <?= e($forecast['location'] ?? $item['lokasi']) ?>,
                    <?= e($forecast['country'] ?? '') ?>
                </p>

                <h2 class="my-4">

                    <?= e($forecast['temperature_min'] ?? '-') ?>°C

                    <span class="text-muted">–</span>

                    <?= e($forecast['temperature_max'] ?? '-') ?>°C

                </h2>

            </div>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="card bg-light border-0 h-100">

                        <div class="card-body text-center">

                            <div class="fs-3">
                                🌧️
                            </div>

                            <p class="text-muted mb-1">
                                Peluang Hujan
                            </p>

                            <h4 class="mb-0">

                                <?php if (isset($forecast['rain_probability'])): ?>

                                    <?= e($forecast['rain_probability']) ?>%

                                <?php else: ?>

                                    Tidak tersedia

                                <?php endif; ?>

                            </h4>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card bg-light border-0 h-100">

                        <div class="card-body text-center">

                            <div class="fs-3">
                                🌡️
                            </div>

                            <p class="text-muted mb-1">
                                Rentang Suhu
                            </p>

                            <h4 class="mb-0">
                                <?= e($forecast['temperature_min'] ?? '-') ?>
                                –
                                <?= e($forecast['temperature_max'] ?? '-') ?>°C
                            </h4>

                        </div>

                    </div>

                </div>

            </div>

            <div class="alert alert-info mt-4 mb-0">

                Data ini merupakan prakiraan cuaca, bukan kondisi cuaca
                yang pasti. Sebaiknya periksa kembali mendekati hari acara.

            </div>

        <?php else: ?>

            <div class="alert alert-warning mb-0">
                Data prakiraan cuaca belum tersedia.
            </div>

        <?php endif; ?>

    </div>

</div>

<p class="small text-muted mt-3">

    Sumber data:

    <a
        href="https://open-meteo.com/"
        target="_blank"
        rel="noopener noreferrer"
    >
        Open-Meteo
    </a>

</p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>