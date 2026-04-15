CREATE DATABASE kasir;
USE kasir;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('administrator','petugas') NOT NULL
);

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    harga INT,
    stok INT
);

CREATE TABLE penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan VARCHAR(100),
    tanggal DATE,
    total INT
);

CREATE TABLE detail_penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    penjualan_id INT,
    produk_id INT,
    jumlah INT,
    subtotal INT
);

INSERT INTO users (username, password, role) VALUES
('admin', MD5('1234'), 'administrator'),
('petugas1', MD5('1234'), 'petugas');

INSERT INTO produk (nama, harga, stok) VALUES
('Beras 5kg',65000,50),
('Minyak Goreng 1L',20000,100),
('Gula Pasir 1kg',15000,75);