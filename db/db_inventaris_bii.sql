CREATE DATABASE IF NOT EXISTS db_inventaris_bii;
USE db_inventaris_bii;

-- 1. Table: users
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas', 'pimpinan') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Table: kategori_barang
CREATE TABLE IF NOT EXISTS kategori_barang (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Table: barang
CREATE TABLE IF NOT EXISTS barang (
    kode_barang VARCHAR(20) PRIMARY KEY,
    nama_barang VARCHAR(150) NOT NULL,
    id_kategori INT NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    stok INT DEFAULT 0,
    stok_minimum INT DEFAULT 0,
    lokasi VARCHAR(100) NOT NULL,
    keterangan TEXT,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori_barang(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. Table: barang_masuk
CREATE TABLE IF NOT EXISTS barang_masuk (
    nomor_transaksi VARCHAR(30) PRIMARY KEY,
    tanggal DATE NOT NULL,
    kode_barang VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    penerima VARCHAR(100) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kode_barang) REFERENCES barang(kode_barang) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Table: barang_keluar
CREATE TABLE IF NOT EXISTS barang_keluar (
    nomor_transaksi VARCHAR(30) PRIMARY KEY,
    tanggal DATE NOT NULL,
    kode_barang VARCHAR(20) NOT NULL,
    jumlah INT NOT NULL,
    tujuan_penggunaan VARCHAR(150) NOT NULL,
    penanggung_jawab VARCHAR(100) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kode_barang) REFERENCES barang(kode_barang) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
