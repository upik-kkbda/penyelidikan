-- ============================================================
-- Sistem Pengurusan Kertas Kajian & Penyelidikan
-- Kolej Komuniti Bandar Darulaman (KKBDA)
-- ============================================================

CREATE DATABASE IF NOT EXISTS kkbda_research CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kkbda_research;

-- ------------------------------------------------------------
-- Jadual: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    no_staf VARCHAR(30) NOT NULL UNIQUE,
    emel VARCHAR(150) NOT NULL UNIQUE,
    kata_laluan VARCHAR(255) NOT NULL,
    peranan ENUM('pensyarah', 'kupik', 'pengarah') NOT NULL,
    jabatan VARCHAR(150),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Jadual: permohonan
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tajuk_kajian VARCHAR(255) NOT NULL,
    objektif TEXT NOT NULL,
    kaedah_kajian TEXT NOT NULL,
    bil_responden INT NOT NULL,
    maklumat_responden TEXT NOT NULL,
    tarikh_mula DATE NOT NULL,
    tarikh_tamat DATE NOT NULL,
    status ENUM(
        'menunggu_semakan',
        'ditolak_kupik',
        'disokong',
        'ditolak_pengarah',
        'diluluskan'
    ) NOT NULL DEFAULT 'menunggu_semakan',
    komen_kupik TEXT,
    komen_pengarah TEXT,
    tarikh_hantar DATETIME DEFAULT CURRENT_TIMESTAMP,
    tarikh_kemaskini DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Jadual: surat_iringan
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS surat_iringan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    permohonan_id INT NOT NULL,
    jenis ENUM('surat_iringan', 'borang_permohonan') NOT NULL,
    nama_fail VARCHAR(255) NOT NULL,
    tarikh_jana DATETIME DEFAULT CURRENT_TIMESTAMP,
    jana_oleh INT NOT NULL,
    FOREIGN KEY (permohonan_id) REFERENCES permohonan(id) ON DELETE CASCADE,
    FOREIGN KEY (jana_oleh) REFERENCES users(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Jadual: kajian_selesai
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS kajian_selesai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    permohonan_id INT NOT NULL,
    nama_fail VARCHAR(255) NOT NULL,
    tarikh_serah DATETIME DEFAULT CURRENT_TIMESTAMP,
    disahkan_oleh INT,
    tarikh_sahkan DATETIME,
    FOREIGN KEY (permohonan_id) REFERENCES permohonan(id) ON DELETE CASCADE,
    FOREIGN KEY (disahkan_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Jadual: pertandingan
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pertandingan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_pertandingan VARCHAR(255) NOT NULL,
    tarikh DATE NOT NULL,
    peringkat ENUM('institusi', 'kebangsaan', 'antarabangsa') NOT NULL,
    keputusan VARCHAR(150) NOT NULL,
    nama_fail_sijil VARCHAR(255),
    tarikh_daftar DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Data Contoh (Seed Data)
-- Kata laluan semua: Password123
-- password_hash('Password123', PASSWORD_BCRYPT)
-- ============================================================

INSERT INTO users (nama, no_staf, emel, kata_laluan, peranan, jabatan) VALUES
(
    'Dr. Ahmad Fadzillah bin Hassan',
    'KKBDA001',
    'ahmad.fadzillah@kkbda.edu.my',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'pensyarah',
    'Jabatan Teknologi Maklumat'
),
(
    'Pn. Siti Norzaimah binti Zakaria',
    'KKBDA002',
    'siti.norzaimah@kkbda.edu.my',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'pensyarah',
    'Jabatan Perakaunan'
),
(
    'En. Mohd Hafizi bin Rashid',
    'KKBDA010',
    'hafizi.rashid@kkbda.edu.my',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'kupik',
    'Unit Penyelidikan, Inovasi & Komersial'
),
(
    'Tuan Haji Zulkifli bin Mohamad',
    'KKBDA100',
    'pengarah@kkbda.edu.my',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'pengarah',
    'Pejabat Pengarah'
),
(
    'Pn. Rafizah binti Shaharuddin',
    'KKBDA011',
    'rafizah@kkbda.edu.my',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'kupik',
    'Unit Penyelidikan, Inovasi & Komersial'
);
