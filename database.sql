-- Database: buku_tamu
-- Buku Tamu Digital KPU

CREATE DATABASE IF NOT EXISTS buku_tamu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buku_tamu;

-- Table: admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: visitors (Data Tamu)
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    instansi VARCHAR(255) NOT NULL,
    tujuan_tamu TEXT NOT NULL,
    jumlah_pengikut INT DEFAULT 0,
    nama_pengikut VARCHAR(255) DEFAULT NULL,
    total_orang INT NOT NULL DEFAULT 1,
    tanggal_tamu DATE NOT NULL,
    waktu_tamu TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tanggal (tanggal_tamu),
    INDEX idx_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$cXwcA3TtEAQbyQiEDVgIkOI8/8Nd7DmwuSvIEq/s9.5mSnh0el3Vq');


