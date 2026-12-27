<?php
require __DIR__ . '/../layouts/header.php';

$user = currentUser();
$role = $user['role'] ?? '';

$canManage = in_array($role, ['admin', 'pengundang'], true);
?>

<div class="mb-4">

    <h3>Sampah Undangan</h3>

    <p class="text-muted">
        Undangan yang dihapus sementara dapat dipulihkan kembali.
    </p>

</div>

<div class="card shadow-sm">
    <div class="card-body">

        <a
            href="index.php?page=undangan"
            class="btn btn-light btn-sm mb-3"
        >
            Kembali
        </a>

        <?php if (!$canManage): ?>

            <div class="alert alert-danger">
                Kamu tidak memiliki akses untuk membuka halaman ini.
            </div>

        <?php elseif (empty($invitations)): ?>

            <div class="text-center py-5">

                <h5>Sampah masih kosong</h5>

                <p class="text-muted mb-0">
                    Belum ada undangan yang dihapus sementara.
                </p>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Nama Acara</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($invitations as $item): ?>

                            <tr>

                                <td>
                                    <?= e($item['judul']) ?>
                                </td>

                                <td>
                                    <?= e($item['nama_acara']) ?>
                                </td>

                                <td>
                                    <?= e($item['tanggal']) ?>
                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="index.php?page=undangan-restore"
                                        onsubmit="return confirm('Pulihkan undangan ini?')"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $item['id'] ?>"
                                        >

                                        <button
                                            class="btn btn-sm btn-success"
                                            type="submit"
                                        >
                                            Pulihkan
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>