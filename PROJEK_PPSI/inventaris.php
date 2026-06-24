<?php
// inventaris.php - Manajemen Inventaris
include 'config.php';
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Tambah inventaris
if(isset($_POST['add_item'])){
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $foto = '';

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
        $foto = 'uploads/'.time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }

    $query = "INSERT INTO inventaris (nama, kategori, stok, foto) VALUES ('$nama','$kategori','$stok','$foto')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        $msg_success = "Inventaris berhasil ditambahkan.";
    } else {
        $msg_error = "Gagal menambahkan inventaris: ".mysqli_error($koneksi);
    }
}

// Hapus inventaris
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM inventaris WHERE id=$id");
    header("Location: inventaris.php");
    exit;
}

// Ambil data inventaris
$items = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manajemen Inventaris</h2>

    <!-- Notifikasi -->
    <?php if(isset($msg_success)){ ?>
        <div class="alert alert-success"><?= $msg_success ?></div>
    <?php } ?>
    <?php if(isset($msg_error)){ ?>
        <div class="alert alert-danger"><?= $msg_error ?></div>
    <?php } ?>

    <!-- Form Tambah Inventaris -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Tambah Inventaris</button>
    <div id="formAdd" class="collapse mb-3">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama Sparepart" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="kategori" class="form-control" placeholder="Kategori" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="stok" class="form-control" placeholder="Stok Awal" required>
            </div>
            <div class="col-md-3">
                <input type="file" name="foto" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_item" class="btn btn-success w-100">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Inventaris -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($items)){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['kategori'] ?></td>
                <td><?= $row['stok'] ?></td>
                <td>
                    <?php if($row['foto']){ ?>
                        <img src="<?= $row['foto'] ?>" alt="Foto" style="width:50px;">
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
                <td>
                    <a href="inventaris_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="inventaris.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>