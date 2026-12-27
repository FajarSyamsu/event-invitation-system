<?php
require __DIR__ . '/../layouts/header.php';

$user = currentUser();
$role = $user['role'] ?? '';

$canManage = in_array($role, ['admin', 'pengundang'], true);
?>

<div class="mb-4">

    <h3>Edit Undangan</h3>

    <p class="text-muted">
        Perbarui informasi acara.
    </p>

</div>

<?php if (!$canManage): ?>

    <div class="alert alert-danger">
        Kamu tidak memiliki akses untuk mengedit undangan.
    </div>

    <a href="index.php?page=undangan" class="btn btn-light">
        Kembali ke Daftar Undangan
    </a>

<?php else: ?>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <strong>Periksa kembali data berikut:</strong>

            <ul class="mb-0 mt-2">

                <?php foreach ($errors as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <form
                method="POST"
                action="index.php?page=undangan-edit&id=<?= (int) $invitation['id'] ?>"
                id="invitationForm"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Judul Undangan
                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        minlength="3"
                        maxlength="150"
                        required
                        value="<?= e($old['judul'] ?? $invitation['judul'] ?? '') ?>"
                        placeholder="Masukkan judul undangan"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nama Acara
                    </label>

                    <input
                        type="text"
                        name="nama_acara"
                        class="form-control"
                        minlength="3"
                        maxlength="150"
                        required
                        value="<?= e($old['nama_acara'] ?? $invitation['nama_acara'] ?? '') ?>"
                        placeholder="Masukkan nama acara"
                    >

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            required
                            value="<?= e($old['tanggal'] ?? $invitation['tanggal'] ?? '') ?>"
                        >

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Waktu
                        </label>

                        <input
                            type="time"
                            name="waktu"
                            class="form-control"
                            required
                            value="<?= e(substr($old['waktu'] ?? $invitation['waktu'] ?? '', 0, 5)) ?>"
                        >

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Lokasi
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control"
                        maxlength="255"
                        required
                        value="<?= e($old['lokasi'] ?? $invitation['lokasi'] ?? '') ?>"
                        placeholder="Masukkan lokasi acara"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Deskripsi Acara
                    </label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4"
                        maxlength="5000"
                        placeholder="Masukkan deskripsi acara"
                    ><?= e($old['deskripsi'] ?? $invitation['deskripsi'] ?? '') ?></textarea>

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Simpan Perubahan
                    </button>

                    <a
                        href="index.php?page=undangan"
                        class="btn btn-light"
                    >
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </div>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>