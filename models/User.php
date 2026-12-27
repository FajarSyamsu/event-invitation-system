<?php

declare(strict_types=1);

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDatabaseConnection();
    }

    public function findByEmail(string $email): array|false
    {
        $query = $this->db->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );

        $query->execute(['email' => $email]);

        return $query->fetch();
    }

    public function findById(int $id): array|false
    {
        $query = $this->db->prepare(
            "SELECT id, name, email, role, created_at
             FROM users WHERE id = :id LIMIT 1"
        );

        $query->execute(['id' => $id]);

        return $query->fetch();
    }

    public function create(
        string $name,
        string $email,
        string $password
    ): int {
        $query = $this->db->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, 'pengundang')"
        );

        $query->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM users")
            ->fetchColumn();
    }
}