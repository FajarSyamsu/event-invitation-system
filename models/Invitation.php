<?php

declare(strict_types=1);

class Invitation
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDatabaseConnection();
    }

    // Mengambil daftar undangan.
    // Admin dan Member dapat melihat semua undangan aktif.
    // Pengundang hanya melihat undangannya sendiri.
    public function getAll(
        int $userId,
        bool $seeAll = false,
        bool $deleted = false
    ): array {
        $sql = "SELECT undangan.*, users.name AS nama_pengundang
                FROM undangan
                JOIN users ON users.id = undangan.user_id
                WHERE ";

        $sql .= $deleted
            ? "undangan.deleted_at IS NOT NULL"
            : "undangan.deleted_at IS NULL";

        if (!$seeAll) {
            $sql .= " AND undangan.user_id = :user_id";
        }

        $sql .= " ORDER BY undangan.tanggal DESC, undangan.waktu DESC";

        $query = $this->db->prepare($sql);

        if ($seeAll) {
            $query->execute();
        } else {
            $query->execute([
                'user_id' => $userId
            ]);
        }

        return $query->fetchAll();
    }

    // Mengambil detail undangan berdasarkan ID.
    // Sekaligus mengambil nama pengundang dari tabel users.
    public function findById(int $id): array|false
    {
        $query = $this->db->prepare(
            "SELECT
                undangan.*,
                users.name AS nama_pengundang
            FROM undangan
            JOIN users ON users.id = undangan.user_id
            WHERE undangan.id = :id
            LIMIT 1"
        );

        $query->execute([
            'id' => $id
        ]);

        return $query->fetch();
    }

    // Membuat undangan baru.
    public function create(array $data): bool
    {
        $query = $this->db->prepare(
            "INSERT INTO undangan
            (
                user_id,
                judul,
                nama_acara,
                tanggal,
                waktu,
                lokasi,
                deskripsi
            )
            VALUES
            (
                :user_id,
                :judul,
                :nama_acara,
                :tanggal,
                :waktu,
                :lokasi,
                :deskripsi
            )"
        );

        return $query->execute([
            'user_id' => $data['user_id'],
            'judul' => $data['judul'],
            'nama_acara' => $data['nama_acara'],
            'tanggal' => $data['tanggal'],
            'waktu' => $data['waktu'],
            'lokasi' => $data['lokasi'],
            'deskripsi' => $data['deskripsi']
        ]);
    }

    // Memperbarui undangan.
    // Admin dapat mengubah semua undangan.
    // Pengundang hanya dapat mengubah undangannya sendiri.
    public function update(
        int $id,
        array $data,
        int $userId,
        bool $isAdmin = false
    ): bool {
        $sql = "UPDATE undangan SET
                judul = :judul,
                nama_acara = :nama_acara,
                tanggal = :tanggal,
                waktu = :waktu,
                lokasi = :lokasi,
                deskripsi = :deskripsi
                WHERE id = :id
                AND deleted_at IS NULL";

        if (!$isAdmin) {
            $sql .= " AND user_id = :user_id";
        }

        $query = $this->db->prepare($sql);

        $params = [
            'judul' => $data['judul'],
            'nama_acara' => $data['nama_acara'],
            'tanggal' => $data['tanggal'],
            'waktu' => $data['waktu'],
            'lokasi' => $data['lokasi'],
            'deskripsi' => $data['deskripsi'],
            'id' => $id
        ];

        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }

        return $query->execute($params);
    }

    // Menghapus undangan secara soft delete.
    public function delete(
        int $id,
        int $userId,
        bool $isAdmin = false
    ): bool {
        $sql = "UPDATE undangan
                SET deleted_at = NOW()
                WHERE id = :id
                AND deleted_at IS NULL";

        if (!$isAdmin) {
            $sql .= " AND user_id = :user_id";
        }

        $query = $this->db->prepare($sql);

        $params = [
            'id' => $id
        ];

        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }

        return $query->execute($params);
    }

    // Memulihkan undangan dari sampah.
    public function restore(
        int $id,
        int $userId,
        bool $isAdmin = false
    ): bool {
        $sql = "UPDATE undangan
                SET deleted_at = NULL
                WHERE id = :id
                AND deleted_at IS NOT NULL";

        if (!$isAdmin) {
            $sql .= " AND user_id = :user_id";
        }

        $query = $this->db->prepare($sql);

        $params = [
            'id' => $id
        ];

        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }

        return $query->execute($params);
    }
}