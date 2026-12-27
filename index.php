<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers/env.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/helpers/response.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';

$auth = new AuthController();
$dashboard = new DashboardController();

$page = $_GET['page'] ?? 'home';

$publicPages = ['home', 'login', 'register'];

if (!isLoggedIn() && !in_array($page, $publicPages, true)) {
    redirect('index.php?page=login');
}

if (isLoggedIn() && in_array($page, ['login', 'register'], true)) {
    redirect('index.php?page=dashboard');
}

switch ($page) {

    case 'home':

        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }

        redirect('index.php?page=login');

        break;

    case 'login':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        }

        require __DIR__ . '/views/auth/login.php';

        break;

    case 'register':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->register();
        }

        require __DIR__ . '/views/auth/register.php';

        break;

    case 'logout':

        $auth->logout();

        break;

    case 'dashboard':

        requireLogin();

        $data = $dashboard->index();

        require __DIR__ . '/views/dashboard.php';

        break;

    default:

        http_response_code(404);

        echo 'Halaman tidak ditemukan.';

        break;
}