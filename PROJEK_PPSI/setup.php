<?php
$host = "localhost";
$user = "root";
$pass = "";
$port = 3307; // port MySQL XAMPP
$dbname = "db_inventaris";

// Koneksi MySQL tanpa memilih database dulu
$conn = new mysqli($host, $user, $pass, "", $port);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// ----------------------------------------------------
// 1. Buat database
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// ----------------------------------------------------
// 2. Tabel users
$conn->query("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    role ENUM('admin','staff','mekanik','supplier','manager') NOT NULL,
    nama_lengkap VARCHAR(100) DEFAULT NULL
)
");

// Data awal users
$conn->query("
INSERT INTO users (username, password, role, nama_lengkap) VALUES
('admin','admin123','admin','Administrator'),
('staff1','staff123','staff','Staff Gudang'),
('mekanik1','mekanik123','mekanik','Mekanik Bengkel'),
('supplier1','supplier123','supplier','Supplier A'),
('manager1','manager123','manager','Pemilik Bengkel')
ON DUPLICATE KEY UPDATE username=username
");

// ----------------------------------------------------
// 3. Tabel inventaris
$conn->query("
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

// 4. Tabel transaksi_stok
$conn->query("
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

// 5. Tabel proyek
$conn->query("
CREATE TABLE IF NOT EXISTS proyek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_proyek VARCHAR(100),
    jadwal DATE,
    milestone VARCHAR(255),
    anggaran DECIMAL(12,2),
    status ENUM('pending','proses','selesai')
)
");

// 6. Tabel supplier
$conn->query("
CREATE TABLE IF NOT EXISTS supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100),
    rating INT,
    kualitas VARCHAR(50)
)
");

// 7. Tabel permintaan sparepart (mekanik & supplier)
$conn->query("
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

// 8. Tabel notifikasi (Admin)
$conn->query("
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesan VARCHAR(255),
    role_tujuan ENUM('admin','staff','mekanik','supplier','manager'),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread','read') DEFAULT 'unread'
)
");

// 9. Tabel audit trail (Admin)
$conn->query("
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

echo "<h2>Setup database & tabel berhasil!</h2>";
$conn->close();
?>