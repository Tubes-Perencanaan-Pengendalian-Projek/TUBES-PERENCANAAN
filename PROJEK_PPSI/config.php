<?php
// config.php - Koneksi database dan setup awal

$host = "localhost";
$user = "root";
$pass = "";
$port = 3307; // port XAMPP MySQL
$dbname = "db_inventaris";

// Koneksi ke MySQL
$koneksi = mysqli_connect($host, $user, $pass, $dbname, $port);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ----------------------------------------------------
// Tabel USERS (semua aktor)
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','mekanik','supplier','manager') NOT NULL,
    nama_lengkap VARCHAR(100) DEFAULT NULL
)
");

// Data awal users
mysqli_query($koneksi, "
INSERT INTO users (username, password, role, nama_lengkap) VALUES
('admin','admin123','admin','Administrator'),
('staff1','staff123','staff','Staff Gudang'),
('mekanik1','mekanik123','mekanik','Mekanik Bengkel'),
('supplier1','supplier123','supplier','Supplier A'),
('manager1','manager123','manager','Pemilik Bengkel')
ON DUPLICATE KEY UPDATE username=username
");

// ----------------------------------------------------
// Tabel INVENTARIS
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS inventaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sparepart VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    foto VARCHAR(255),
    barcode VARCHAR(50),
    stok INT DEFAULT 0,
    level_min INT DEFAULT 0
)
");

// Tabel TRANSAKSI STOK
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS transaksi_stok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_sparepart INT,
    jenis ENUM('masuk','keluar'),
    jumlah INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keterangan VARCHAR(255),
    FOREIGN KEY (id_sparepart) REFERENCES inventaris(id)
)
");

// ----------------------------------------------------
// Tabel PROYEK (Admin & Manager) - diperbaiki agar sesuai proyek.php
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS proyek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    anggaran BIGINT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    status ENUM('On Progress','Selesai','Tertunda') NOT NULL
)
");

// Tabel SUPPLIER
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100),
    rating INT,
    kualitas VARCHAR(50)
)
");

// Tabel PERMINTAAN SPAREPART
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS permintaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_sparepart INT,
    jumlah INT,
    status ENUM('pending','approved','rejected','diproses'),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id),
    FOREIGN KEY (id_sparepart) REFERENCES inventaris(id)
)
");

// ----------------------------------------------------
// Tabel NOTIFIKASI & ALERT - diperbaiki agar sesuai notifikasi.php
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesan VARCHAR(255),
    role_tujuan ENUM('admin','staff','mekanik','supplier','manager'),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread','read') DEFAULT 'unread'
)
");

// Tabel AUDIT TRAIL
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS audit_trail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    aksi VARCHAR(255),
    tabel VARCHAR(50),
    record_id INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id)
)
");
?>