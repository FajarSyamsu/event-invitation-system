<?php require __DIR__ . '/layouts/header.php'; ?>

<?php
$user = currentUser();
$role = $user['role'] ?? '';

$roleLabels = [
    'admin' => 'Administrator',
    'pengundang' => 'Pengundang',
    'member' => 'Member'
];

$roleLabel = $roleLabels[$role] ?? 'Tidak diketahui';

// Hanya Admin dan Pengundang yang boleh membuat undangan
$canManage = in_array($role, ['admin', 'pengundang'], true);
?>

<div class="dashboard-heading mb-4">

    <div>
        <p class="text-muted mb-1">Dashboard</p>

        <h3>
            Selamat datang, <?= e($user['name'] ?? 'Pengguna') ?>!
        </h3>

        <p class="text-muted mb-2">
            Kelola dan lihat informasi undangan acara dari satu tempat.
        </p>

        <p class="mb-0">
            Status akun:
            <span class="badge bg-primary">
                <?= e($roleLabel) ?>
            </span>
        </p>
    </div>

</div>

<!-- Statistik Undangan -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">

                <p class="text-muted mb-2">
                    Total Undangan
                </p>

                <h2>
                    <?= (int) ($data['stats']['total'] ?? 0) ?>
                </h2>

                <span class="small text-muted">
                    Seluruh data undangan
                </span>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">

                <p class="text-muted mb-2">
                    Undangan Aktif
                </p>

                <h2 class="text-success">
                    <?= (int) ($data['stats']['active'] ?? 0) ?>
                </h2>

                <span class="small text-muted">
                    Undangan yang masih tersedia
                </span>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">

                <p class="text-muted mb-2">
                    Di Sampah
                </p>

                <h2 class="text-danger">
                    <?= (int) ($data['stats']['deleted'] ?? 0) ?>
                </h2>

                <span class="small text-muted">
                    Undangan yang dihapus sementara
                </span>

            </div>
        </div>
    </div>

</div>

<!-- Informasi berdasarkan role -->
<?php if ($role === 'admin'): ?>

    <div class="alert alert-info">

        <h5 class="alert-heading">
            Administrator
        </h5>

        <p class="mb-0">
            Total pengguna terdaftar:
            <strong>
                <?= (int) ($data['totalUsers'] ?? 0) ?> akun
            </strong>.
        </p>

        <p class="mb-0">
            Kamu dapat melihat dan mengelola seluruh data undangan.
        </p>

    </div>

<?php elseif ($role === 'pengundang'): ?>

    <div class="alert alert-primary">

        <strong>Halo, Pengundang!</strong>

        <p class="mb-0">
            Kamu dapat membuat dan mengelola undangan milikmu sendiri.
        </p>

    </div>

<?php elseif ($role === 'member'): ?>

    <div class="alert alert-success">

        <strong>Halo, Member!</strong>

        <p class="mb-0">
            Kamu dapat melihat seluruh undangan aktif dari komunitas,
            termasuk informasi cuaca acara. Kamu tidak dapat mengubah
            atau menghapus undangan.
        </p>

    </div>

<?php endif; ?>

<?php if ($role === 'admin'): ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="mb-2">
                Manajemen Pengguna
            </h5>

            <p class="text-muted">
                Lihat pengguna terdaftar dan atur role akun.
            </p>

            <a
                href="index.php?page=users"
                class="btn btn-dark"
            >
                Kelola Pengguna
            </a>

        </div>
    </div>

<?php endif; ?>

<!-- Menu Kelola Undangan -->
<div class="card shadow-sm">

    <div class="card-body p-4">

        <h5 class="mb-2">
            Undangan Acara
        </h5>

        <?php if ($canManage): ?>

            <p class="text-muted">
                Buat undangan acara baru atau lihat undangan yang sudah tersimpan.
            </p>

        <?php else: ?>

            <p class="text-muted">
                Lihat daftar undangan acara komunitas yang masih aktif.
            </p>

        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2">

            <?php if ($canManage): ?>

                <a
                    href="index.php?page=undangan-create"
                    class="btn btn-primary"
                >
                    + Buat Undangan
                </a>

            <?php endif; ?>

            <a
                href="index.php?page=undangan"
                class="btn btn-outline-primary"
            >
                Lihat Daftar Undangan
            </a>

        </div>

    </div>

</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>