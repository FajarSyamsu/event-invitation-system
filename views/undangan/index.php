<?php
require __DIR__ . '/../layouts/header.php';

$role = currentUser()['role'] ?? '';
$canManage = in_array($role, ['admin', 'pengundang'], true);
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h3>Daftar Undangan</h3>

        <p class="text-muted mb-0">
            <?php if ($role === 'member'): ?>
                Lihat semua undangan acara yang tersedia di komunitas.
            <?php elseif ($role === 'admin'): ?>
                Lihat dan kelola seluruh undangan acara.
            <?php else: ?>
                Kelola undangan acara yang kamu buat.
            <?php endif; ?>
        </p>
    </div>

    <?php if ($canManage): ?>
        <a href="index.php?page=undangan-create" class="btn btn-primary">
            + Buat Undangan
        </a>
    <?php endif; ?>

</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="mb-0">Semua Undangan</h5>

            <?php if ($canManage): ?>
                <a
                    href="index.php?page=undangan-trash"
                    class="btn btn-outline-secondary btn-sm"
                >
                    Sampah
                </a>
            <?php endif; ?>

        </div>

        <?php if (empty($invitations)): ?>

            <div class="text-center py-5">
                <h5>Belum ada undangan</h5>

                <p class="text-muted">
                    Belum ada undangan yang tersedia.
                </p>

                <?php if ($canManage): ?>
                    <a
                        href="index.php?page=undangan-create"
                        class="btn btn-primary"
                    >
                        Buat Undangan
                    </a>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Nama Acara</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>

                            <?php if ($role === 'admin'): ?>
                                <th>Pengundang</th>
                            <?php endif; ?>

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
                                    <?= e($item['tanggal']) ?>,
                                    <?= e(substr($item['waktu'], 0, 5)) ?>
                                </td>

                                <td>
                                    <?= e($item['lokasi']) ?>
                                </td>

                                <?php if ($role === 'admin'): ?>
                                    <td>
                                        <?= e($item['nama_pengundang']) ?>
                                    </td>
                                <?php endif; ?>

                                <td class="text-nowrap">

                                    <a
                                        href="index.php?page=undangan-detail&id=<?= (int) $item['id'] ?>"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        Detail
                                    </a>

                                    <?php if ($canManage): ?>

                                        <a
                                            href="index.php?page=undangan-edit&id=<?= (int) $item['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Edit
                                        </a>

                                    <?php endif; ?>

                                    <a
                                        href="index.php?page=undangan-weather&id=<?= (int) $item['id'] ?>"
                                        class="btn btn-sm btn-outline-success"
                                    >
                                        Cuaca
                                    </a>

                                    <?php if ($canManage): ?>

                                        <form
                                            action="index.php?page=undangan-delete"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Pindahkan undangan ini ke sampah?')"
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
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    <?php endif; ?>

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