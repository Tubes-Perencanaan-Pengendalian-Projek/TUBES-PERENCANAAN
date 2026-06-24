<?php
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Filter (opsional)
$where = '';
if(isset($_GET['user_id']) && $_GET['user_id'] != ''){
    $user_id = intval($_GET['user_id']);
    $where = "WHERE id_user=$user_id";
}

// Ambil data audit
$audit = mysqli_query($koneksi, "SELECT a.*, u.nama_lengkap FROM audit_trail a
                                 LEFT JOIN users u ON a.id_user = u.id
                                 $where
                                 ORDER BY tanggal DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Audit Trail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Audit Trail</h2>

    <!-- Filter User -->
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <select name="user_id" class="form-select">
                <option value="">-- Filter User --</option>
                <?php
                $users = mysqli_query($koneksi, "SELECT id, nama_lengkap FROM users ORDER BY nama_lengkap");
                while($u = mysqli_fetch_assoc($users)){
                    $selected = (isset($_GET['user_id']) && $_GET['user_id']==$u['id']) ? 'selected' : '';
                    echo "<option value='{$u['id']}' $selected>{$u['nama_lengkap']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <!-- Tabel Audit -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>User</th>
                <th>Aksi</th>
                <th>Tabel</th>
                <th>Record ID</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($audit)){ ?>
            <tr>
                <td><?= $row['tanggal'] ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['aksi'] ?></td>
                <td><?= $row['tabel'] ?></td>
                <td><?= $row['record_id'] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>