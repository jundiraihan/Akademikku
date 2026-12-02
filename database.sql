CREATE DATABASE IF NOT EXISTS db_akademik
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_akademik;

CREATE TABLE IF NOT EXISTS mata_kuliah (
    IdMataKuliah INT AUTO_INCREMENT PRIMARY KEY,
    KodeMataKuliah VARCHAR(20) NOT NULL UNIQUE,
    NamaMataKuliah VARCHAR(100) NOT NULL UNIQUE,
    ProgramStudi VARCHAR(50) NOT NULL,
    Semester INT NOT NULL,
    SKS INT NOT NULL,
    Status ENUM('Aktif', 'Tidak Aktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO mata_kuliah
(KodeMataKuliah, NamaMataKuliah, ProgramStudi, Semester, SKS, Status) VALUES
('SI-0301', 'Pemrograman Web Dasar', 'S1 Sistem Informasi', 3, 3, 'Aktif'),
('SI-0302', 'Basis Data Relasional', 'S1 Sistem Informasi', 3, 3, 'Aktif'),
('SI-0303', 'Analisis dan Perancangan Sistem', 'S1 Sistem Informasi', 3, 3, 'Aktif'),
('KA-0301', 'Akuntansi Keuangan Menengah', 'D3 Komputerisasi Akuntansi', 3, 3, 'Aktif'),
('RPL-0101', 'Pengantar Rekayasa Perangkat Lunak', 'S1 Rekayasa Perangkat Lunak', 1, 2, 'Tidak Aktif');
