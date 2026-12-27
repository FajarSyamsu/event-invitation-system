<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        verifyCsrfToken();

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            $name === '' ||
            mb_strlen($name) < 3 ||
            mb_strlen($name) > 100
        ) {
            setFlash('danger', 'Nama harus terdiri dari 3–100 karakter.');
            redirect('index.php?page=register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('danger', 'Format email tidak valid.');
            redirect('index.php?page=register');
        }

        if (strlen($password) < 8) {
            setFlash('danger', 'Password minimal 8 karakter.');
            redirect('index.php?page=register');
        }

        if ($password !== $confirmPassword) {
            setFlash('danger', 'Konfirmasi password tidak sama.');
            redirect('index.php?page=register');
        }

        if ($this->user->findByEmail($email)) {
            setFlash('danger', 'Email sudah digunakan.');
            redirect('index.php?page=register');
        }

        try {
            $this->user->create($name, $email, $password);

            setFlash(
                'success',
                'Pendaftaran berhasil. Silakan login.'
            );

            redirect('index.php?page=login');

        } catch (PDOException $error) {
            error_log($error->getMessage());

            setFlash(
                'danger',
                'Pendaftaran belum berhasil. Silakan coba kembali.'
            );

            redirect('index.php?page=register');
        }
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        verifyCsrfToken();

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            $password === ''
        ) {
            setFlash('danger', 'Email atau password tidak valid.');
            redirect('index.php?page=login');
        }

        $user = $this->user->findByEmail($email);

        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {
            setFlash('danger', 'Email atau password salah.');
            redirect('index.php?page=login');
        }

        loginUser($user);

        setFlash('success', 'Selamat datang, ' . $user['name'] . '!');

        redirect('index.php?page=dashboard');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        verifyCsrfToken();

        logoutUser();

        session_start();

        setFlash('success', 'Kamu berhasil logout.');

        redirect('index.php?page=login');
    }
}