<?php

declare(strict_types=1);

class DashboardController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDatabaseConnection();
    }

    public function index(): array
    {
        $user = currentUser();
        $role = $user['role'];

        $sql = "
            SELECT
                COUNT(*) AS total,
                SUM(CASE
                    WHEN deleted_at IS NULL THEN 1
                    ELSE 0
                END) AS active,
                SUM(CASE
                    WHEN deleted_at IS NOT NULL THEN 1
                    ELSE 0
                END) AS deleted
            FROM undangan
        ";

        // Pengundang hanya menghitung undangan miliknya.
        // Admin dan Member menghitung seluruh undangan.
        if ($role === 'pengundang') {
            $sql .= " WHERE user_id = :user_id";
        }

        $query = $this->db->prepare($sql);

        if ($role === 'pengundang') {
            $query->execute([
                'user_id' => $user['id']
            ]);
        } else {
            $query->execute();
        }

        $stats = $query->fetch();

        $totalUsers = 0;

        if ($role === 'admin') {
            $totalUsers = (int) $this->db
                ->query("SELECT COUNT(*) FROM users")
                ->fetchColumn();
        }

        return [
            'stats' => $stats,
            'totalUsers' => $totalUsers
        ];
    }
}