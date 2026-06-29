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

CREATE TABLE komputer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_komputer VARCHAR(30),
    lokasi_lab VARCHAR(50),
    status ENUM(
        'Tersedia',
        'Digunakan',
        'Rusak',
        'Siap Digunakan'
    ) DEFAULT 'Tersedia'
);

INSERT INTO komputer (nama_komputer,lokasi_lab,status) VALUES

('PC-01','Lab Komputer 1','Tersedia'),
('PC-02','Lab Komputer 1','Tersedia'),
('PC-03','Lab Komputer 1','Tersedia'),
('PC-04','Lab Komputer 1','Tersedia'),
('PC-05','Lab Komputer 1','Tersedia'),
('PC-06','Lab Komputer 1','Tersedia'),
('PC-07','Lab Komputer 1','Tersedia'),
('PC-08','Lab Komputer 1','Tersedia'),
('PC-09','Lab Komputer 1','Tersedia'),
('PC-10','Lab Komputer 1','Tersedia'),

('PC-11','Lab Komputer 2','Tersedia'),
('PC-12','Lab Komputer 2','Tersedia'),
('PC-13','Lab Komputer 2','Tersedia'),
('PC-14','Lab Komputer 2','Tersedia'),
('PC-15','Lab Komputer 2','Tersedia'),
('PC-16','Lab Komputer 2','Tersedia'),
('PC-17','Lab Komputer 2','Tersedia'),
('PC-18','Lab Komputer 2','Tersedia'),
('PC-19','Lab Komputer 2','Tersedia'),
('PC-20','Lab Komputer 2','Tersedia'),

('PC-21','Lab Multimedia','Tersedia'),
('PC-22','Lab Multimedia','Tersedia'),
('PC-23','Lab Multimedia','Tersedia'),
('PC-24','Lab Multimedia','Tersedia'),
('PC-25','Lab Multimedia','Tersedia'),
('PC-26','Lab Multimedia','Tersedia'),
('PC-27','Lab Multimedia','Tersedia'),
('PC-28','Lab Multimedia','Tersedia'),
('PC-29','Lab Multimedia','Tersedia'),
('PC-30','Lab Multimedia','Tersedia');

CREATE TABLE peminjaman (

    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    laboratorium VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    keperluan TEXT NOT NULL,
    status ENUM(
        'Pending',
        'Disetujui',
        'Ditolak'
    ) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE

);