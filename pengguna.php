<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$msg_success = '';
$msg_error = '';

/* =========================
   UPDATE USER
========================= */
if (isset($_POST['update_user'])) {

    $id = intval($_POST['id']);
    $nama_lengkap = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $role = trim($_POST['role']);

    if (!empty($_POST['password'])) {

        $password = password_hash(
            $_POST['password'],
            PASSWORD_DEFAULT
        );

        $query = "
            UPDATE users
            SET
                nama_lengkap='$nama_lengkap',
                username='$username',
                password='$password',
                role='$role'
            WHERE id=$id
        ";

    } else {

        $query = "
            UPDATE users
            SET
                nama_lengkap='$nama_lengkap',
                username='$username',
                role='$role'
            WHERE id=$id
        ";
    }

    if (mysqli_query($koneksi, $query)) {
        $msg_success = "Pengguna berhasil diperbarui.";
    } else {
        $msg_error = mysqli_error($koneksi);
    }
}

/* =========================
   TAMBAH USER
========================= */
if (isset($_POST['add_user'])) {

    $nama_lengkap = trim($_POST['nama']);
    $username = trim($_POST['username']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = trim($_POST['role']);

    $cek = mysqli_query(
        $koneksi,
        "SELECT *
         FROM users
         WHERE username='$username'"
    );

    if (mysqli_num_rows($cek) > 0) {

        $msg_error = "Username sudah digunakan.";

    } else {

        $query = "
            INSERT INTO users
            (
                nama_lengkap,
                username,
                password,
                role
            )
            VALUES
            (
                '$nama_lengkap',
                '$username',
                '$password',
                '$role'
            )
        ";

        if (mysqli_query($koneksi, $query)) {

            $msg_success = "Pengguna berhasil ditambahkan.";

        } else {

            $msg_error = mysqli_error($koneksi);
        }
    }
}

/* =========================
   HAPUS USER
========================= */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $koneksi,
        "DELETE FROM users
         WHERE id=$id"
    );

    header("Location: pengguna.php");
    exit;
}

/* =========================
   DATA EDIT
========================= */
$edit_user = null;

if (isset($_GET['edit'])) {

    $id = intval($_GET['edit']);

    $result = mysqli_query(
        $koneksi,
        "SELECT *
         FROM users
         WHERE id=$id"
    );

    if ($result && mysqli_num_rows($result) > 0) {

        $edit_user = mysqli_fetch_assoc($result);
    }
}

/* =========================
   AMBIL USER
========================= */
$users = mysqli_query(
    $koneksi,
    "SELECT *
     FROM users
     WHERE role IN
     (
        'admin',
        'pemilik',
        'mekanik'
     )
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2 class="mb-4">Manajemen Pengguna</h2>

<?php if ($msg_success != '') : ?>
<div class="alert alert-success">
    <?= $msg_success ?>
</div>
<?php endif; ?>

<?php if ($msg_error != '') : ?>
<div class="alert alert-danger">
    <?= $msg_error ?>
</div>
<?php endif; ?>

<div class="card mb-4">

<div class="card-header">
<?= $edit_user ? 'Edit Pengguna' : 'Tambah Pengguna' ?>
</div>

<div class="card-body">

<form method="POST" class="row g-3">

<?php if ($edit_user) : ?>
<input type="hidden"
       name="id"
       value="<?= $edit_user['id'] ?>">
<?php endif; ?>

<div class="col-md-4">
<input type="text"
       name="nama"
       class="form-control"
       placeholder="Nama Lengkap"
       required
       value="<?= $edit_user['nama_lengkap'] ?? '' ?>">
</div>

<div class="col-md-3">
<input type="text"
       name="username"
       class="form-control"
       placeholder="Username"
       required
       value="<?= $edit_user['username'] ?? '' ?>">
</div>

<div class="col-md-3">
<input type="password"
       name="password"
       class="form-control"
       placeholder="<?= $edit_user ? 'Kosongkan jika tidak ganti password' : 'Password' ?>"
       <?= $edit_user ? '' : 'required' ?>>
</div>

<div class="col-md-2">

<select name="role"
        class="form-select"
        required>

<option value="">Pilih Role</option>

<option value="admin"
<?= (($edit_user['role'] ?? '') == 'admin') ? 'selected' : '' ?>>
Admin
</option>

<option value="pemilik"
<?= (($edit_user['role'] ?? '') == 'pemilik') ? 'selected' : '' ?>>
Pemilik
</option>

<option value="mekanik"
<?= (($edit_user['role'] ?? '') == 'mekanik') ? 'selected' : '' ?>>
Mekanik
</option>

</select>

</div>

<div class="col-md-12">

<button type="submit"
        name="<?= $edit_user ? 'update_user' : 'add_user' ?>"
        class="btn btn-success">

<?= $edit_user ? 'Update' : 'Simpan' ?>

</button>

<?php if ($edit_user) : ?>
<a href="pengguna.php"
   class="btn btn-secondary">
   Batal
</a>
<?php endif; ?>

</div>

</form>

</div>
</div>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Nama Lengkap</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if ($users && mysqli_num_rows($users) > 0) : ?>

<?php while ($row = mysqli_fetch_assoc($users)) : ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['nama_lengkap']) ?></td>

<td><?= htmlspecialchars($row['username']) ?></td>

<td><?= ucfirst($row['role']) ?></td>

<td>

<a href="pengguna.php?edit=<?= $row['id'] ?>"
   class="btn btn-warning btn-sm">
   Edit
</a>

<a href="pengguna.php?delete=<?= $row['id'] ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin hapus pengguna?')">
   Hapus
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else : ?>

<tr>
<td colspan="5" class="text-center">
Belum ada data pengguna
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>