<?php
$pageTitle = 'Login';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center align-items-center auth-section">
    <div class="col-md-7 col-lg-5">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">

                <h3 class="fw-bold mb-2">Selamat Datang</h3>

                <p class="text-secondary mb-4">
                    Silakan login untuk melanjutkan ke aplikasi.
                </p>

                <form method="POST" action="index.php?page=login">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="nama@email.com"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                <p class="text-center text-secondary mt-4 mb-0">
                    Belum punya akun?
                    <a href="index.php?page=register">Daftar sekarang</a>
                </p>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>