<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$roleLabels = [
    'admin' => 'Administrator',
    'pengundang' => 'Pengundang',
    'member' => 'Member'
];

$status = $_GET['status'] ?? '';
?>

<div class="mb-4">
    <h3>Manajemen Pengguna</h3>
    <p class="text-muted">
        Lihat akun terdaftar dan atur role pengguna.
    </p>

    <a href="index.php?page=dashboard"
       class="btn btn-outline-secondary btn-sm">
        Kembali ke Dashboard
    </a>
</div>

<?php if ($status === 'success'): ?>
    <div class="alert alert-success">
        Role pengguna berhasil diperbarui.
    </div>
<?php elseif ($status === 'self'): ?>
    <div class="alert alert-warning">
        Kamu tidak dapat mengubah role akun sendiri.
    </div>
<?php elseif ($status === 'forbidden'): ?>
    <div class="alert alert-danger">
        Role Administrator tidak dapat diubah melalui halaman ini.
    </div>
<?php elseif ($status === 'notfound'): ?>
    <div class="alert alert-danger">
        Pengguna tidak ditemukan.
    </div>
<?php elseif ($status === 'invalid'): ?>
    <div class="alert alert-warning">
        Data perubahan role tidak valid.
    </div>
<?php elseif ($status === 'unchanged'): ?>
    <div class="alert alert-info">
        Role pengguna tersebut sudah sesuai.
    </div>
<?php elseif ($status === 'failed'): ?>
    <div class="alert alert-danger">
        Role gagal diperbarui.
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Ubah Role</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($users)): ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($users as $index => $item): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td><?= e($item['name']) ?></td>

                                <td><?= e($item['email']) ?></td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?= e(
                                            $roleLabels[$item['role']]
                                            ?? 'Tidak diketahui'
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($item['role'] === 'admin'): ?>

                                        <span class="text-muted small">
                                            Akun Administrator
                                        </span>

                                    <?php else: ?>

                                        <form
                                            action="index.php?page=users-role"
                                            method="POST"
                                            class="d-flex gap-2"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e(csrfToken()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?= (int) $item['id'] ?>"
                                            >

                                            <select
                                                name="role"
                                                class="form-select form-select-sm"
                                                required
                                            >
                                                <option
                                                    value="pengundang"
                                                    <?= $item['role'] === 'pengundang'
                                                        ? 'selected' : '' ?>
                                                >
                                                    Pengundang
                                                </option>

                                                <option
                                                    value="member"
                                                    <?= $item['role'] === 'member'
                                                        ? 'selected' : '' ?>
                                                >
                                                    Member
                                                </option>
                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-primary btn-sm"
                                                onclick="return confirm('Yakin ingin mengubah role pengguna ini?')"
                                            >
                                                Simpan
                                            </button>

                                        </form>

                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>