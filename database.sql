-- Database untuk Sistem Informasi Laundry
-- Import file ini lewat phpMyAdmin (XAMPP/Laragon) sebelum menjalankan web

CREATE DATABASE IF NOT EXISTS db_laundry;
USE db_laundry;

-- Tabel admin / pengguna untuk login
CREATE TABLE admin (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (username)
);

-- Akun default
-- username: admin
-- password: admin123
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2b$10$rAMVtWsZA8ucJ3l0mxIIROcYKAIFmmH55eDhedax46s3Sd0lma7Ya', 'Administrator');

-- Tabel jenis layanan laundry
CREATE TABLE jenis_layanan (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama_layanan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    estimasi VARCHAR(50) NOT NULL,
    keterangan TEXT,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Beberapa data contoh
INSERT INTO jenis_layanan (nama_layanan, kategori, harga, satuan, estimasi, keterangan) VALUES
('Cuci Reguler', 'Cuci Kering', 7000, 'per kg', '2 hari', 'Cuci dan kering tanpa setrika'),
('Cuci Setrika', 'Cuci Setrika', 9000, 'per kg', '2 hari', 'Cuci, kering, dan setrika rapi'),
('Cuci Express', 'Cuci Kilat', 15000, 'per kg', '6 jam', 'Selesai di hari yang sama'),
('Setrika Saja', 'Setrika', 5000, 'per kg', '1 hari', 'Khusus setrika tanpa cuci'),
('Dry Clean Jas', 'Dry Clean', 35000, 'per pcs', '3 hari', 'Khusus jas, blazer, dan bahan tebal'),
('Cuci Selimut/Bed Cover', 'Cuci Satuan', 25000, 'per pcs', '2 hari', 'Untuk selimut, bed cover, dan sprei besar');
