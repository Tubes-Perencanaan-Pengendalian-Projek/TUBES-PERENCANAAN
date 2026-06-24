<?php
// supplier.php - Manajemen Supplier
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Tambah supplier
if(isset($_POST['add_supplier'])){
    $nama = $_POST['nama'];
    $rating = $_POST['rating'];
    $kualitas = $_POST['kualitas'];

    $query = "INSERT INTO supplier (nama_supplier, rating, kualitas) VALUES ('$nama','$rating','$kualitas')";
    if(mysqli_query($koneksi, $query)){
        $msg_success = "Supplier berhasil ditambahkan.";
    } else {
        $msg_error = "Gagal menambahkan supplier: ".mysqli_error($koneksi);
    }
}

// Hapus supplier
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM supplier WHERE id=$id");
    header("Location: supplier.php");
    exit;
}

// Ambil semua supplier
$suppliers = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manajemen Supplier</h2>

    <!-- Notifikasi -->
    <?php if(isset($msg_success)){ ?>
        <div class="alert alert-success"><?= $msg_success ?></div>
    <?php } ?>
    <?php if(isset($msg_error)){ ?>
        <div class="alert alert-danger"><?= $msg_error ?></div>
    <?php } ?>

    <!-- Form Tambah Supplier -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Tambah Supplier</button>
    <div id="formAdd" class="collapse mb-3">
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="nama" class="form-control" placeholder="Nama Supplier" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="rating" class="form-control" placeholder="Rating (1-5)" min="1" max="5" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="kualitas" class="form-control" placeholder="Kualitas Barang" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_supplier" class="btn btn-success w-100">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Supplier -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Supplier</th>
                <th>Rating</th>
                <th>Kualitas Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($suppliers)){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_supplier'] ?></td>
                <td><?= $row['rating'] ?></td>
                <td><?= $row['kualitas'] ?></td>
                <td>
                    <a href="supplier_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="supplier.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>