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

        if ($user['role'] !== 'admin') {
            $sql = str_replace(
                'FROM undangan',
                'FROM undangan WHERE user_id = :user_id',
                $sql
            );
        }

        $query = $this->db->prepare($sql);

        if ($user['role'] !== 'admin') {
            $query->execute(['user_id' => $user['id']]);
        } else {
            $query->execute();
        }

        $stats = $query->fetch();

        $totalUsers = 0;

        if ($user['role'] === 'admin') {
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