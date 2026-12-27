<?php
$pageTitle = 'Dashboard';

require __DIR__ . '/layouts/header.php';

$user = currentUser();
$stats = $data['stats'];
?>

<div class="mb-4">
    <h2 class="fw-bold">
        Selamat datang, <?= e($user['name']) ?>!
    </h2>

    <p class="text-secondary">
        Berikut ringkasan aktivitas undangan kamu.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Total Undangan</p>

                <h2 class="fw-bold">
                    <?= (int) ($stats['total'] ?? 0) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Undangan Aktif</p>

                <h2 class="fw-bold text-success">
                    <?= (int) ($stats['active'] ?? 0) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Diarsipkan</p>

                <h2 class="fw-bold text-secondary">
                    <?= (int) ($stats['deleted'] ?? 0) ?>
                </h2>
            </div>
        </div>
    </div>

</div>

<?php if ($user['role'] === 'admin'): ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p class="text-secondary mb-1">Jumlah pengguna terdaftar</p>

            <h3 class="fw-bold">
                <?= (int) $data['totalUsers'] ?> pengguna
            </h3>

            <span class="badge text-bg-dark">Administrator</span>
        </div>
    </div>

<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-semibold">Mulai kelola undangan</h5>

        <p class="text-secondary">
            Buat undangan baru atau lihat daftar acara yang sudah tersedia.
        </p>

        <a href="index.php?page=undangan" class="btn btn-primary">
            Lihat Undangan
        </a>

        <a href="index.php?page=undangan-create"
           class="btn btn-outline-primary">
            Buat Undangan
        </a>

    </div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>