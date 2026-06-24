<?php
// pengguna.php - Manajemen Pengguna
include 'config.php';
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Tambah pengguna
if(isset($_POST['add_user'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $status = $_POST['status'];

    $query = "INSERT INTO users (nama, username, password, role, status) VALUES ('$nama','$username','$password','$role','$status')";
    $result = mysqli_query($koneksi, $query);
    if($result){
        $msg_success = "Pengguna berhasil ditambahkan.";
    } else {
        $msg_error = "Gagal menambahkan pengguna: ".mysqli_error($koneksi);
    }
}

// Hapus pengguna
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id=$id");
    header("Location: pengguna.php");
    exit;
}

// Ambil semua pengguna
$users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manajemen Pengguna</h2>

    <!-- Notifikasi -->
    <?php if(isset($msg_success)){ ?>
        <div class="alert alert-success"><?= $msg_success ?></div>
    <?php } ?>
    <?php if(isset($msg_error)){ ?>
        <div class="alert alert-danger"><?= $msg_error ?></div>
    <?php } ?>

    <!-- Form Tambah Pengguna -->
    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">Tambah Pengguna</button>
    <div id="formAdd" class="collapse mb-3">
        <form method="POST" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="col-md-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select" required>
                    <option value="">Pilih Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Staff">Staff</option>
                    <option value="Mekanik">Mekanik</option>
                    <option value="Supplier">Supplier</option>
                </select>
            </div>
            <div class="col-md-1">
                <select name="status" class="form-select" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="col-md-12">
                <button type="submit" name="add_user" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Pengguna -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($users)){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['role'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="pengguna_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="pengguna.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>