<?php
// stok.php - Manajemen Stok
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Tambah / Update stok
if(isset($_POST['update_stok'])){
    $id = $_POST['id'];
    $stok_masuk = $_POST['stok_masuk'];
    $stok_keluar = $_POST['stok_keluar'];

    // Ambil stok lama
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM inventaris WHERE id=$id"));
    $stok_baru = $data['stok'] + $stok_masuk - $stok_keluar;

    mysqli_query($koneksi, "UPDATE inventaris SET stok=$stok_baru WHERE id=$id");

    // Simpan riwayat transaksi
    if($stok_masuk>0){
        mysqli_query($koneksi, "INSERT INTO stok_log (inventaris_id, tipe, jumlah, created_at) VALUES ($id,'masuk',$stok_masuk,NOW())");
    }
    if($stok_keluar>0){
        mysqli_query($koneksi, "INSERT INTO stok_log (inventaris_id, tipe, jumlah, created_at) VALUES ($id,'keluar',$stok_keluar,NOW())");
    }

    $msg_success = "Stok berhasil diperbarui.";
}

// Ambil daftar inventaris
$items = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manajemen Stok</h2>

    <?php if(isset($msg_success)){ ?>
        <div class="alert alert-success"><?= $msg_success ?></div>
    <?php } ?>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Update Stok</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($items)){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td>
                    <?= $row['stok'] ?> 
                    <?php if($row['stok'] < 5){ ?>
                        <span class="badge bg-danger">Menipis!</span>
                    <?php } ?>
                </td>
                <td>
                    <form method="POST" class="d-flex gap-2">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="number" name="stok_masuk" class="form-control" placeholder="Masuk" min="0">
                        <input type="number" name="stok_keluar" class="form-control" placeholder="Keluar" min="0">
                        <button type="submit" name="update_stok" class="btn btn-success">Update</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>