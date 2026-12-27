<?php
require __DIR__ . '/../layouts/header.php';

$role = currentUser()['role'] ?? '';
$canEdit = $role === 'admin'
    || (
        $role === 'pengundang'
        && (int) $invitation['user_id'] === (int) currentUser()['id']
    );
?>

<div class="mb-4">

    <a
        href="index.php?page=undangan"
        class="btn btn-outline-secondary btn-sm mb-3"
    >
        &larr; Kembali ke Daftar Undangan
    </a>

    <h3>Detail Undangan</h3>

    <p class="text-muted mb-0">
        Informasi lengkap mengenai acara yang diundang.
    </p>

</div>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <div class="mb-4">

            <h4 class="mb-2">
                <?= e($invitation['judul']) ?>
            </h4>

            <span class="badge bg-primary">
                <?= e($invitation['nama_acara']) ?>
            </span>

        </div>

        <hr>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="mb-3">
                    <small class="text-muted">Tanggal Acara</small>

                    <div class="fw-semibold">
                        <?= e(date('d-m-Y', strtotime($invitation['tanggal']))) ?>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Waktu Acara</small>

                    <div class="fw-semibold">
                        <?= e(substr($invitation['waktu'], 0, 5)) ?> WIB
                    </div>
                </div>

            </div>

            <div class="col-md-6">

                <div class="mb-3">
                    <small class="text-muted">Lokasi</small>

                    <div class="fw-semibold">
                        <?= e($invitation['lokasi']) ?>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Pengundang</small>

                    <div class="fw-semibold">
                        <?= e($invitation['nama_pengundang'] ?? 'Tidak diketahui') ?>
                    </div>
                </div>

            </div>

        </div>

        <hr>

        <div class="mb-4">

            <h5>Deskripsi Acara</h5>

            <p class="text-muted mb-0" style="white-space: pre-line;">
                <?= e($invitation['deskripsi'] ?: 'Tidak ada deskripsi acara.') ?>
            </p>

        </div>

        <div class="d-flex flex-wrap gap-2">

            <a
                href="index.php?page=undangan-weather&id=<?= (int) $invitation['id'] ?>"
                class="btn btn-outline-success"
            >
                Lihat Cuaca
            </a>

            <?php if ($canEdit): ?>

                <a
                    href="index.php?page=undangan-edit&id=<?= (int) $invitation['id'] ?>"
                    class="btn btn-primary"
                >
                    Edit Undangan
                </a>

            <?php endif; ?>

            <a
                href="index.php?page=undangan"
                class="btn btn-light border"
            >
                Kembali
            </a>

        </div>

    </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>