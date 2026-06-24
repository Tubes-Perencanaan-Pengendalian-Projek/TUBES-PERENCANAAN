<?php

$host = "localhost";
$user = "root";
$pass = "";
$port = 3307;
$dbname = "db_inventaris";

$koneksi = mysqli_connect($host, $user, $pass, $dbname, $port);

if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/* =========================================
   USERS
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','pemilik','mekanik') NOT NULL,
    nama_lengkap VARCHAR(100)
)
");

/* =========================================
   INVENTARIS
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS inventaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sparepart VARCHAR(100),
    kategori VARCHAR(100),
    stok INT DEFAULT 0
)
");

/* =========================================
   TRANSAKSI STOK
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS transaksi_stok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_sparepart INT,
    jenis ENUM('masuk','keluar'),
    jumlah INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    keterangan VARCHAR(255)
)
");

/* =========================================
   PROYEK
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS proyek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    anggaran BIGINT,
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    status ENUM('On Progress','Selesai','Tertunda')
)
");

/* =========================================
   SUPPLIER (FIXED - TANPA CODE)
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100),
    rating INT,
    barang_terlaris VARCHAR(100),
    barang_kurang_laku VARCHAR(100)
)
");

/* =========================================
   PERMINTAAN
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS permintaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    id_sparepart INT,
    jumlah INT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

/* =========================================
   NOTIFIKASI
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesan VARCHAR(255),
    role_tujuan ENUM('admin','pemilik','mekanik'),
    status ENUM('unread','read') DEFAULT 'unread',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

/* =========================================
   AUDIT TRAIL
========================================= */
mysqli_query($koneksi, "
CREATE TABLE IF NOT EXISTS audit_trail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    aksi VARCHAR(255),
    tabel VARCHAR(100),
    record_id INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

/* =========================================
   USER DEFAULT
========================================= */
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='admin'");

if (mysqli_num_rows($cek) == 0) {

    mysqli_query($koneksi, "
    INSERT INTO users (username,password,role,nama_lengkap)
    VALUES ('admin','admin123','admin','Administrator')
    ");

    mysqli_query($koneksi, "
    INSERT INTO users (username,password,role,nama_lengkap)
    VALUES ('pemilik','pemilik123','pemilik','Pemilik Bengkel')
    ");

    mysqli_query($koneksi, "
    INSERT INTO users (username,password,role,nama_lengkap)
    VALUES ('mekanik','mekanik123','mekanik','Mekanik Bengkel')
    ");
}
?>