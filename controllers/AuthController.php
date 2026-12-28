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

    private function getPostString(string $key): ?string
    {
        if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
            return null;
        }

        return $_POST[$key];
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        verifyCsrfToken();

        $name = trim($this->getPostString('name') ?? '');
        $email = strtolower(trim($this->getPostString('email') ?? ''));
        $password = $this->getPostString('password') ?? '';
        $confirmPassword = $this->getPostString('confirm_password') ?? '';
        $role = $this->getPostString('role') ?? '';

        if (
            $name === '' ||
            mb_strlen($name) < 3 ||
            mb_strlen($name) > 100
        ) {
            setFlash('danger', 'Nama harus terdiri dari 3–100 karakter.');
            redirect('index.php?page=register');
        }

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150
        ) {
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

        // Memastikan role hanya Member atau Pengundang.
        if (!in_array($role, ['member', 'pengundang'], true)) {
            setFlash('danger', 'Silakan pilih jenis akun yang valid.');
            redirect('index.php?page=register');
        }

        if ($this->user->findByEmail($email)) {
            setFlash('danger', 'Email sudah digunakan.');
            redirect('index.php?page=register');
        }

        try {
            $this->user->create(
                $name,
                $email,
                $password,
                $role
            );

            setFlash(
                'success',
                'Pendaftaran berhasil sebagai ' .
                ($role === 'member' ? 'Member' : 'Pengundang') .
                '. Silakan login.'
            );

            redirect('index.php?page=login');

        } catch (PDOException $error) {
            error_log($error->getMessage());

            setFlash(
                'danger',
                'Pendaftaran belum berhasil. Silakan coba kembali.'
            );

            redirect('index.php?page=register');

        } catch (InvalidArgumentException $error) {
            setFlash('danger', 'Pilihan role tidak valid.');
            redirect('index.php?page=register');
        }
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        verifyCsrfToken();

        $email = strtolower(trim($this->getPostString('email') ?? ''));
        $password = $this->getPostString('password') ?? '';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150 ||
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

        // Menolak login apabila akun sudah dinonaktifkan Admin.
        if (!empty($user['deleted_at'])) {
            setFlash(
                'danger',
                'Akun kamu sedang dinonaktifkan. Silakan hubungi Admin.'
            );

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

        redirect('index.php?page=login');
    }
}