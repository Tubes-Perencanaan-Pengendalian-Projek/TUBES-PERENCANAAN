<?php
// notifikasi.php - Notifikasi & Alert
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

// Tandai notifikasi dibaca
if(isset($_GET['read'])){
    $id = intval($_GET['read']);
    $stmt = $koneksi->prepare("UPDATE notifikasi SET status='read' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: notifikasi.php");
    exit;
}

// Ambil notifikasi untuk role
$stmt = $koneksi->prepare("SELECT * FROM notifikasi WHERE role_tujuan=? ORDER BY tanggal DESC");
$stmt->bind_param("s", $role);
$stmt->execute();
$notifikasi_result = $stmt->get_result();
$notifikasi = $notifikasi_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Alert stok menipis
$alert_stok = [];
if($role == 'admin' || $role == 'staff'){
    $stok_menipis_stmt = $koneksi->prepare("SELECT nama_sparepart, stok, level_min FROM inventaris WHERE stok <= level_min");
    $stok_menipis_stmt->execute();
    $stok_menipis_result = $stok_menipis_stmt->get_result();
    while($row = $stok_menipis_result->fetch_assoc()){
        $alert_stok[] = "Stok sparepart '{$row['nama_sparepart']}' menipis ({$row['stok']} tersisa)";
    }
    $stok_menipis_stmt->close();
}

// Alert proyek terlambat
$alert_proyek = [];
if($role == 'admin' || $role == 'manager'){
    $proyek_terlambat_stmt = $koneksi->prepare("SELECT nama, tanggal_selesai FROM proyek WHERE status='On Progress' AND tanggal_selesai < CURDATE()");
    $proyek_terlambat_stmt->execute();
    $proyek_terlambat_result = $proyek_terlambat_stmt->get_result();
    while($row = $proyek_terlambat_result->fetch_assoc()){
        $alert_proyek[] = "Proyek '{$row['nama']}' terlambat!";
    }
    $proyek_terlambat_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Notifikasi & Alert</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Notifikasi & Alert</h2>

    <!-- Alert otomatis -->
    <?php foreach($alert_stok as $alert){ ?>
        <div class="alert alert-danger"><?= $alert ?></div>
    <?php } ?>
    <?php foreach($alert_proyek as $alert){ ?>
        <div class="alert alert-warning"><?= $alert ?></div>
    <?php } ?>

    <!-- Daftar Notifikasi -->
    <div class="card mt-3">
        <div class="card-header">Daftar Notifikasi</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($notifikasi as $row){ ?>
                    <tr>
                        <td><?= $row['tanggal'] ?></td>
                        <td><?= $row['pesan'] ?></td>
                        <td>
                            <?php if($row['status']=='unread'){ ?>
                                <span class="badge bg-danger">Unread</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Read</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if($row['status']=='unread'){ ?>
                                <a href="notifikasi.php?read=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Tandai dibaca</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(empty($notifikasi)) echo "<tr><td colspan='4' class='text-center'>Tidak ada notifikasi</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>