<?php

declare(strict_types=1);

// ==========================================
// 1. MEMUAT KONFIGURASI DAN FILE APLIKASI
// ==========================================

require_once __DIR__ . '/helpers/env.php';
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/helpers/response.php';

require_once __DIR__ . '/models/Invitation.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/InvitationController.php';

require_once __DIR__ . '/services/WeatherService.php';
require_once __DIR__ . '/controllers/WeatherController.php';

require_once __DIR__ . '/controllers/UserController.php';

// ==========================================
// 2. MEMBUAT OBJECT CONTROLLER
// ==========================================

$auth = new AuthController();
$dashboard = new DashboardController();
$invitation = new InvitationController();
$weatherController = new WeatherController();
$userController = new UserController();

// ==========================================
// 3. MENENTUKAN HALAMAN DAN HTTP METHOD
// ==========================================

$page = $_GET['page'] ?? 'home';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// Pastikan parameter page berupa string.
if (!is_string($page)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}


// ==========================================
// 4. DAFTAR HALAMAN DAN HTTP METHOD
// ==========================================

$routes = [

    'home' => ['GET'],

    'login' => ['GET', 'POST'],
    'register' => ['GET', 'POST'],
    'logout' => ['POST'],

    'dashboard' => ['GET'],

    'undangan' => ['GET'],
    'undangan-detail' => ['GET'],
    'undangan-create' => ['GET', 'POST'],
    'undangan-edit' => ['GET', 'POST'],
    'undangan-delete' => ['POST'],
    'undangan-trash' => ['GET'],
    'undangan-restore' => ['POST'],

    'undangan-weather' => ['GET'],

    'users' => ['GET'],
    'users-role' => ['POST'],

    // FITUR BARU: Mengaktifkan / menonaktifkan akun.
    'users-status' => ['POST'],
];


// ==========================================
// 5. MEMERIKSA APAKAH HALAMAN TERDAFTAR
// ==========================================

if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}


// ==========================================
// 6. MEMERIKSA HTTP METHOD
// ==========================================

if (!in_array($method, $routes[$page], true)) {

    http_response_code(405);

    header('Allow: ' . implode(', ', $routes[$page]));

    exit('Metode HTTP tidak diizinkan untuk halaman ini.');

}


// ==========================================
// 7. MEMERIKSA STATUS LOGIN
// ==========================================

$publicPages = ['home', 'login', 'register'];

if (!isLoggedIn() && !in_array($page, $publicPages, true)) {
    redirect('index.php?page=login');
}

if (isLoggedIn() && in_array($page, ['login', 'register'], true)) {
    redirect('index.php?page=dashboard');
}


// ==========================================
// 8. MENJALANKAN ROUTE
// ==========================================

switch ($page) {

    case 'home':

        if (isLoggedIn()) {
            redirect('index.php?page=dashboard');
        }

        redirect('index.php?page=login');

        break;


    case 'login':

        if ($method === 'POST') {
            $auth->login();
        }

        require __DIR__ . '/views/auth/login.php';

        break;


    case 'register':

        if ($method === 'POST') {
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


    case 'undangan':

        $invitation->index();

        break;


    case 'undangan-detail':

        $invitation->show();

        break;


    case 'undangan-create':

        $invitation->create();

        break;


    case 'undangan-edit':

        $invitation->edit();

        break;


    case 'undangan-delete':

        $invitation->delete();

        break;


    case 'undangan-trash':

        $invitation->trash();

        break;


    case 'undangan-restore':

        $invitation->restore();

        break;


    case 'undangan-weather':

        $weatherController->show();

        break;

    case 'users':
    
        $userController->index();
    
        break;

    case 'users-role':
   
        $userController->updateRole();
   
        break;

    // FITUR BARU: Memproses perubahan status akun.
    case 'users-status':

        $userController->updateStatus();

        break;


    default:

        http_response_code(404);

        exit('Halaman tidak ditemukan.');

}