<?php

declare(strict_types=1);

class InvitationController
{
    private Invitation $invitation;

    public function __construct()
    {
        $this->invitation = new Invitation();
    }

    private function requireManager(): void
    {
        requireRole(['admin', 'pengundang']);
    }

    private function canManage(array $invitation): bool
    {
        $user = currentUser();

        if (!$user) {
            return false;
        }

        return $user['role'] === 'admin'
            || (
                $user['role'] === 'pengundang'
                && (int) $invitation['user_id'] === (int) $user['id']
            );
    }

    private function getInput(array $input, string $key): string
    {
        $value = $input[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function validate(array $input): array
    {
        $errors = [];

        $judul = $this->getInput($input, 'judul');
        $namaAcara = $this->getInput($input, 'nama_acara');
        $tanggal = $this->getInput($input, 'tanggal');
        $waktu = $this->getInput($input, 'waktu');
        $lokasi = $this->getInput($input, 'lokasi');
        $deskripsi = $this->getInput($input, 'deskripsi');

        if (strlen($judul) < 3 || strlen($judul) > 150) {
            $errors[] = 'Judul harus terdiri dari 3–150 karakter.';
        }

        if (strlen($namaAcara) < 3 || strlen($namaAcara) > 150) {
            $errors[] = 'Nama acara harus terdiri dari 3–150 karakter.';
        }

        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

        if (!$date || $date->format('Y-m-d') !== $tanggal) {
            $errors[] = 'Tanggal acara tidak valid.';
        } elseif ($tanggal < date('Y-m-d')) {
            $errors[] = 'Tanggal acara tidak boleh sudah lewat.';
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $waktu)) {
            $errors[] = 'Waktu acara tidak valid.';
        }

        if ($lokasi === '' || strlen($lokasi) > 255) {
            $errors[] = 'Lokasi wajib diisi dan maksimal 255 karakter.';
        }

        if (strlen($deskripsi) > 5000) {
            $errors[] = 'Deskripsi maksimal 5000 karakter.';
        }

        return [
            'errors' => $errors,
            'data' => [
                'judul' => $judul,
                'nama_acara' => $namaAcara,
                'tanggal' => $tanggal,
                'waktu' => $waktu,
                'lokasi' => $lokasi,
                'deskripsi' => $deskripsi
            ]
        ];
    }

    // Menampilkan daftar undangan.
    public function index(): void
    {
        requireLogin();

        $user = currentUser();

        // Admin dan Member melihat semua undangan aktif.
        // Pengundang hanya melihat undangannya sendiri.
        $seeAll = in_array(
            $user['role'],
            ['admin', 'member'],
            true
        );

        $invitations = $this->invitation->getAll(
            (int) $user['id'],
            $seeAll
        );

        require __DIR__ . '/../views/undangan/index.php';
    }

    // Menampilkan detail undangan.
    public function show(): void
    {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(404);
            exit('Undangan tidak ditemukan.');
        }

        $invitation = $this->invitation->findById($id);

        if (!$invitation || $invitation['deleted_at'] !== null) {
            http_response_code(404);
            exit('Undangan tidak ditemukan.');
        }

        $user = currentUser();

        // Member dan Admin boleh melihat semua undangan.
        // Pengundang hanya boleh melihat undangannya sendiri.
        if (
            $user['role'] === 'pengundang'
            && (int) $invitation['user_id'] !== (int) $user['id']
        ) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses.');
        }

        require __DIR__ . '/../views/undangan/detail.php';
    }

    // Membuat undangan baru.
    public function create(): void
    {
        $this->requireManager();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();

            $result = $this->validate($_POST);

            if (!empty($result['errors'])) {
                $errors = $result['errors'];
                $old = $_POST;

                require __DIR__ . '/../views/undangan/create.php';
                return;
            }

            $data = $result['data'];
            $data['user_id'] = (int) currentUser()['id'];

            $success = $this->invitation->create($data);

            if (!$success) {
                $errors = ['Undangan gagal dibuat. Silakan coba lagi.'];
                $old = $_POST;

                require __DIR__ . '/../views/undangan/create.php';
                return;
            }

            setFlash('success', 'Undangan berhasil dibuat.');
            redirect('index.php?page=undangan');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $errors = [];
        $old = [];

        require __DIR__ . '/../views/undangan/create.php';
    }

    // Mengedit undangan.
    public function edit(): void
    {
        $this->requireManager();

        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_GET['id'] ?? 0);
        $invitation = $this->invitation->findById($id);

        if (!$invitation || $invitation['deleted_at'] !== null) {
            http_response_code(404);
            exit('Undangan tidak ditemukan.');
        }

        if (!$this->canManage($invitation)) {
            http_response_code(403);
            exit('Kamu tidak memiliki akses.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();

            $result = $this->validate($_POST);

            if (!empty($result['errors'])) {
                $errors = $result['errors'];
                $old = $_POST;

                require __DIR__ . '/../views/undangan/edit.php';
                return;
            }

            $user = currentUser();

            $success = $this->invitation->update(
                $id,
                $result['data'],
                (int) $user['id'],
                $user['role'] === 'admin'
            );

            if (!$success) {
                setFlash('danger', 'Undangan gagal diperbarui.');
                redirect('index.php?page=undangan');
            }

            setFlash('success', 'Undangan berhasil diperbarui.');
            redirect('index.php?page=undangan');
        }

        $errors = [];
        $old = $invitation;

        require __DIR__ . '/../views/undangan/edit.php';
    }

    // Menghapus undangan secara soft delete.
    public function delete(): void
    {
        $this->requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        verifyCsrfToken();

        $id = (int) ($_POST['id'] ?? 0);
        $invitation = $this->invitation->findById($id);

        if (!$invitation || !$this->canManage($invitation)) {
            http_response_code(403);
            exit('Undangan tidak ditemukan atau akses ditolak.');
        }

        $user = currentUser();

        $success = $this->invitation->delete(
            $id,
            (int) $user['id'],
            $user['role'] === 'admin'
        );

        if (!$success) {
            setFlash('danger', 'Undangan gagal dihapus.');
            redirect('index.php?page=undangan');
        }

        setFlash('success', 'Undangan dipindahkan ke daftar sampah.');
        redirect('index.php?page=undangan');
    }

    // Menampilkan daftar undangan yang dihapus.
    public function trash(): void
    {
        $this->requireManager();

        $user = currentUser();

        $invitations = $this->invitation->getAll(
            (int) $user['id'],
            $user['role'] === 'admin',
            true
        );

        require __DIR__ . '/../views/undangan/trash.php';
    }

    // Memulihkan undangan dari sampah.
    public function restore(): void
    {
        $this->requireManager();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        verifyCsrfToken();

        $id = (int) ($_POST['id'] ?? 0);
        $invitation = $this->invitation->findById($id);

        if (
            !$invitation
            || $invitation['deleted_at'] === null
            || !$this->canManage($invitation)
        ) {
            http_response_code(403);
            exit('Undangan tidak ditemukan atau akses ditolak.');
        }

        $user = currentUser();

        $success = $this->invitation->restore(
            $id,
            (int) $user['id'],
            $user['role'] === 'admin'
        );

        if (!$success) {
            setFlash('danger', 'Undangan gagal dipulihkan.');
            redirect('index.php?page=undangan-trash');
        }

        setFlash('success', 'Undangan berhasil dipulihkan.');
        redirect('index.php?page=undangan-trash');
    }
}