<?php
$pageTitle = 'Daftar Akun';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center align-items-center auth-section">
    <div class="col-md-7 col-lg-5">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">

                <h3 class="fw-bold mb-2">Buat Akun</h3>

                <p class="text-secondary mb-4">
                    Daftar dan pilih jenis akun sesuai kebutuhanmu.
                </p>

                <form method="POST" action="index.php?page=register">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <div class="mb-3">
                        <label class="form-label">Nama lengkap</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Masukkan nama"
                            minlength="3"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Konfirmasi password
                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            placeholder="Ulangi password"
                            minlength="8"
                            required
                        >
                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Pilih Jenis Akun
                        </label>

                        <div class="border rounded-3 p-3 mb-2">

                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="role"
                                    id="roleMember"
                                    value="member"
                                    required
                                >

                                <label
                                    class="form-check-label fw-semibold"
                                    for="roleMember"
                                >
                                    Member
                                </label>
                            </div>

                            <p class="small text-secondary mb-0 ms-4">
                                Melihat daftar undangan, jadwal acara,
                                dan detail kegiatan komunitas.
                            </p>

                        </div>

                        <div class="border rounded-3 p-3">

                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="role"
                                    id="rolePengundang"
                                    value="pengundang"
                                    required
                                >

                                <label
                                    class="form-check-label fw-semibold"
                                    for="rolePengundang"
                                >
                                    Pengundang
                                </label>
                            </div>

                            <p class="small text-secondary mb-0 ms-4">
                                Membuat undangan, melihat jadwal komunitas,
                                serta mengelola undangan milik sendiri.
                            </p>

                        </div>

                        <div class="form-text mt-2">
                            Role Administrator hanya dapat diberikan
                            oleh Administrator yang berwenang.
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Daftar Sekarang
                    </button>

                </form>

                <p class="text-center text-secondary mt-4 mb-0">
                    Sudah punya akun?
                    <a href="index.php?page=login">Login di sini</a>
                </p>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>