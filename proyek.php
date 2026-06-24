<?php
// proyek.php - Manajemen Proyek Pengadaan
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Tambah proyek baru
$msg_success = '';
$msg_error = '';
if(isset($_POST['tambah_proyek'])){
    $nama = $_POST['nama_proyek'];
    $jadwal = $_POST['jadwal'];
    $milestone = $_POST['milestone'];
    $anggaran = $_POST['anggaran'];
    $status = $_POST['status'];

    $stmt = $koneksi->prepare("INSERT INTO proyek (nama_proyek, jadwal, milestone, anggaran, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $nama, $jadwal, $milestone, $anggaran, $status);

    if($stmt->execute()){
        $msg_success = "Proyek berhasil ditambahkan.";
    } else {
        $msg_error = "Gagal menambahkan proyek: " . $stmt->error;
    }
    $stmt->close();
}

// Ambil daftar proyek
$proyek = mysqli_query($koneksi, "SELECT * FROM proyek ORDER BY jadwal DESC");
if(!$proyek){
    die("Query proyek gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Proyek</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Manajemen Proyek Pengadaan</h2>

    <?php if($msg_success != ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg_success) ?></div>
    <?php endif; ?>
    <?php if($msg_error != ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg_error) ?></div>
    <?php endif; ?>

    <!-- Form Tambah Proyek -->
    <div class="card mb-4">
        <div class="card-header">Tambah Proyek Baru</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-2">
                    <label>Nama Proyek</label>
                    <input type="text" name="nama_proyek" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Jadwal Mulai</label>
                    <input type="date" name="jadwal" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Milestone</label>
                    <input type="text" name="milestone" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Anggaran (Rp)</label>
                    <input type="number" name="anggaran" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <button type="submit" name="tambah_proyek" class="btn btn-primary">Tambah Proyek</button>
            </form>
        </div>
    </div>

    <!-- Daftar Proyek -->
    <div class="card">
        <div class="card-header">Daftar Proyek</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Proyek</th>
                        <th>Jadwal Mulai</th>
                        <th>Milestone</th>
                        <th>Anggaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($proyek)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nama_proyek']) ?></td>
                        <td><?= $row['jadwal'] ?></td>
                        <td><?= htmlspecialchars($row['milestone']) ?></td>
                        <td>Rp <?= number_format($row['anggaran'],0,',','.') ?></td>
                        <td>
                            <?php
                                if($row['status']=='pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                if($row['status']=='proses') echo '<span class="badge bg-info text-dark">Proses</span>';
                                if($row['status']=='selesai') echo '<span class="badge bg-success">Selesai</span>';
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if(mysqli_num_rows($proyek) == 0) echo "<tr><td colspan='6' class='text-center'>Belum ada proyek</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>