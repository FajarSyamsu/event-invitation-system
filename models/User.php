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
            "SELECT id, name, email, role, created_at, deleted_at
             FROM users WHERE id = :id LIMIT 1"
        );

        $query->execute(['id' => $id]);

        return $query->fetch();
    }

    public function create(
        string $name,
        string $email,
        string $password,
        string $role = 'pengundang'
    ): int {

        if (!in_array($role, ['pengundang', 'member'], true)) {
            throw new InvalidArgumentException('Role pengguna tidak valid.');
        }

        $query = $this->db->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, :role)"
        );

        $query->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function countAll(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM users")
            ->fetchColumn();
    }

    public function getAll(): array
    {
        $query = $this->db->query(
            "SELECT id, name, email, role, created_at, deleted_at
             FROM users
             ORDER BY created_at DESC"
        );

        return $query->fetchAll();
    }

    public function updateRole(int $id, string $role): bool
    {
        $query = $this->db->prepare(
            "UPDATE users
             SET role = :role,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id
             AND role IN ('pengundang', 'member')"
        );

        $query->execute([
            'role' => $role,
            'id' => $id
        ]);

        return $query->rowCount() > 0;
    }

    /**
     * Mengaktifkan atau menonaktifkan akun pengguna.
     *
     * Akun Admin tidak dapat dinonaktifkan melalui fitur ini.
     *
     * @param int $id ID pengguna.
     * @param bool $deactivate true = nonaktif, false = aktif.
     */
    public function updateAccountStatus(
        int $id,
        bool $deactivate
    ): bool {

        if ($deactivate) {
            $query = $this->db->prepare(
                "UPDATE users
                 SET deleted_at = CURRENT_TIMESTAMP,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id
                 AND role IN ('pengundang', 'member')
                 AND deleted_at IS NULL"
            );
        } else {
            $query = $this->db->prepare(
                "UPDATE users
                 SET deleted_at = NULL,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id
                 AND role IN ('pengundang', 'member')
                 AND deleted_at IS NOT NULL"
            );
        }

        $query->execute([
            'id' => $id
        ]);

        return $query->rowCount() > 0;
    }
}