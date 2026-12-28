<?php
$pageTitle = $pageTitle ?? 'Event Invitation System';
$user = currentUser();
$flash = getFlash();

// Nama role untuk ditampilkan di halaman
$roleLabels = [
    'admin' => 'Administrator',
    'pengundang' => 'Pengundang',
    'member' => 'Member'
];

$currentRole = $user['role'] ?? '';
$roleLabel = $roleLabels[$currentRole] ?? 'Tidak diketahui';

// Admin dan Pengundang boleh mengelola undangan
$canManage = in_array($currentRole, ['admin', 'pengundang'], true);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Event Invitation System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="public/css/style.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-semibold" href="index.php">
            Event Invitation
        </a>

        <?php if (isLoggedIn()): ?>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=undangan">
                            Daftar Undangan
                        </a>
                    </li>

                    <?php if ($canManage): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=undangan-trash">
                                Sampah
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($currentRole === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?page=users">
                                Manajemen Pengguna
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3">

                    <div class="text-lg-end">
                        <div class="small text-white fw-semibold">
                            <?= e($user['name'] ?? 'Pengguna') ?>
                        </div>

                        <span class="badge bg-primary">
                            <?= e($roleLabel) ?>
                        </span>
                    </div>

                    <form
                        action="index.php?page=logout"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin keluar?')"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrfToken()) ?>"
                        >

                        <button
                            type="submit"
                            class="btn btn-outline-danger btn-sm"
                        >
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        <?php else: ?>

            <div class="d-flex gap-2">

                <a
                    href="index.php?page=login"
                    class="btn btn-outline-primary btn-sm"
                >
                    Login
                </a>

                <a
                    href="index.php?page=register"
                    class="btn btn-primary btn-sm"
                >
                    Daftar
                </a>

            </div>

        <?php endif; ?>

    </div>
</nav>

<main class="container py-4 flex-grow-1">

    <?php if ($flash): ?>

        <div
            class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show"
            role="alert"
        >

            <?= e($flash['message']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>

        </div>

    <?php endif; ?>