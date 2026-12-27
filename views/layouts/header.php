<?php
$pageTitle = $pageTitle ?? 'Event Invitation System';
$user = currentUser();
$flash = getFlash();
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

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">
            Event Invitation
        </a>

        <?php if ($user): ?>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <a class="nav-link" href="index.php?page=dashboard">
                        Dashboard
                    </a>

                    <a class="nav-link" href="index.php?page=undangan">
                        Daftar Undangan
                    </a>

                    <span class="navbar-text text-white-50">
                        <?= e($user['name']) ?>
                    </span>

                    <form method="POST" action="index.php?page=logout">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrfToken()) ?>"
                        >

                        <button class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container py-4">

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
            ></button>
        </div>
    <?php endif; ?>