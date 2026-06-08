CREATE DATABASE slebew;
USE slebew;

-- Tabel User
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','mahasiswa') DEFAULT 'mahasiswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin Default
INSERT INTO users
(nama,nim,email,username,password,role)
VALUES
(
'Administrator',
'000000',
'admin@gmail.com',
'admin',
MD5('admin123'),
'admin'
);

-- Tabel Komputer
CREATE TABLE komputer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_komputer VARCHAR(50),
    lokasi_lab VARCHAR(50),
    status ENUM(
        'Tersedia',
        'Digunakan',
        'Rusak',
        'Siap Digunakan'
    ) DEFAULT 'Tersedia'
);

-- Tabel Peminjaman
CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    laboratorium VARCHAR(100),
    tanggal DATE,
    jam_mulai TIME,
    jam_selesai TIME,
    keperluan TEXT,
    status ENUM(
        'Pending',
        'Disetujui',
        'Ditolak'
    ) DEFAULT 'Pending'
);