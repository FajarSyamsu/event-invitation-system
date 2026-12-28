<?php

declare(strict_types=1);

class UserController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // Menampilkan daftar pengguna.
    public function index(): void
    {
        requireRole(['admin']);

        $users = $this->user->getAll();

        require __DIR__ . '/../views/users/index.php';
    }

    // Memproses perubahan role.
    public function updateRole(): void
    {
        requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        verifyCsrfToken();

        $currentUser = currentUser();

        $userId = filter_var(
            $_POST['user_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $role = $_POST['role'] ?? '';

        if (!$userId || $userId <= 0) {
            header('Location: index.php?page=users&status=invalid');
            exit;
        }

        // Role yang dapat diberikan melalui halaman ini.
        $allowedRoles = ['pengundang', 'member'];

        if (!in_array($role, $allowedRoles, true)) {
            header('Location: index.php?page=users&status=invalid');
            exit;
        }

        // Admin tidak boleh mengubah role akunnya sendiri.
        if ((int) $currentUser['id'] === $userId) {
            header('Location: index.php?page=users&status=self');
            exit;
        }

        $targetUser = $this->user->findById($userId);

        if (!$targetUser) {
            header('Location: index.php?page=users&status=notfound');
            exit;
        }

        // Akun Admin tidak dapat diubah melalui halaman ini.
        if ($targetUser['role'] === 'admin') {
            header('Location: index.php?page=users&status=forbidden');
            exit;
        }

        if ($targetUser['role'] === $role) {
            header('Location: index.php?page=users&status=unchanged');
            exit;
        }

        $updated = $this->user->updateRole($userId, $role);

        header(
            'Location: index.php?page=users&status=' .
            ($updated ? 'success' : 'failed')
        );
        exit;
    }
}