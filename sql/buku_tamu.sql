-- Database: buku_tamu_kpu
-- Created for Buku Tamu Digital KPU

CREATE DATABASE IF NOT EXISTS buku_tamu_kpu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buku_tamu_kpu;

-- Table: users (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: visitors (Data Pengunjung)
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    telepon VARCHAR(20),
    email VARCHAR(100),
    asal_instansi VARCHAR(255),
    tujuan_kunjungan TEXT,
    bertemu_dengan VARCHAR(255),
    is_rombongan TINYINT(1) DEFAULT 0,
    jumlah_rombongan INT DEFAULT 0,
    nama_perwakilan VARCHAR(255),
    telepon_perwakilan VARCHAR(20),
    tanggal_kunjungan DATE,
    waktu_kunjungan TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: form_fields (Dynamic Form Fields)
CREATE TABLE IF NOT EXISTS form_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL UNIQUE,
    type VARCHAR(20) NOT NULL DEFAULT 'text',
    is_required TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: visitor_custom_fields (Custom Field Values)
CREATE TABLE IF NOT EXISTS visitor_custom_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    field_id INT NOT NULL,
    value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
    FOREIGN KEY (field_id) REFERENCES form_fields(id) ON DELETE CASCADE,
    UNIQUE KEY unique_visitor_field (visitor_id, field_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123)
-- Password hash for 'admin123' using password_hash()
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$cXwcA3TtEAQbyQiEDVgIkOI8/8Nd7DmwuSvIEq/s9.5mSnh0el3Vq', 'admin');

-- Insert default form fields (matching the existing form structure)
INSERT INTO form_fields (label, name, type, is_required, is_active) VALUES
('Nama Lengkap', 'nama', 'text', 1, 1),
('Nomor Telepon', 'telepon', 'text', 1, 1),
('Email', 'email', 'text', 0, 1),
('Asal Institusi/Organisasi', 'asal_instansi', 'text', 0, 1),
('Tujuan Kunjungan', 'tujuan_kunjungan', 'textarea', 1, 1),
('Bertemu Dengan', 'bertemu_dengan', 'text', 0, 1),
('Jumlah Anggota Rombongan', 'jumlah_rombongan', 'number', 0, 1),
('Nama Pemimpin Rombongan', 'nama_perwakilan', 'text', 0, 1),
('Telepon Pemimpin Rombongan', 'telepon_perwakilan', 'text', 0, 1),
('Tanggal Kunjungan', 'tanggal_kunjungan', 'date', 1, 1),
('Waktu Kunjungan', 'waktu_kunjungan', 'time', 1, 1);

