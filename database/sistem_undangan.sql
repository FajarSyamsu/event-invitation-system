USE event_invitation_system;

-- =====================================
-- TABEL USERS
-- =====================================

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM(
        'pengundang',
        'member',
        'admin'
    ) NOT NULL DEFAULT 'pengundang',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================================
-- TABEL UNDANGAN
-- =====================================

CREATE TABLE IF NOT EXISTS undangan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id BIGINT UNSIGNED NOT NULL,

    judul VARCHAR(150) NOT NULL,

    nama_acara VARCHAR(150) NOT NULL,

    tanggal DATE NOT NULL,

    waktu TIME NOT NULL,

    lokasi VARCHAR(255) NOT NULL,

    deskripsi TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    deleted_at TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT fk_undangan_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_undangan_user (user_id),

    INDEX idx_undangan_deleted (deleted_at),

    INDEX idx_undangan_tanggal (tanggal)

) ENGINE=InnoDB;