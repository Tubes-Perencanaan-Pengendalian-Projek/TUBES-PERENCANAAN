<?php
// permintaan.php - Request Sparepart Mekanik
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$id_user = $user['id'];
$role = $user['role'];

// Tangani request baru
$msg_success = '';
$msg_error = '';
if(isset($_POST['request_sparepart'])){
    $id_sparepart = $_POST['id_sparepart'];
    $jumlah = $_POST['jumlah'];

    if($jumlah > 0){
        $stmt = $koneksi->prepare("INSERT INTO permintaan (id_user, id_sparepart, jumlah, status, tanggal) VALUES (?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("iii", $id_user, $id_sparepart, $jumlah);
        if($stmt->execute()){
            $msg_success = "Request sparepart berhasil dikirim.";
        } else {
            $msg_error = "Gagal request sparepart: ".$stmt->error;
        }
        $stmt->close();
    } else {
        $msg_error = "Jumlah harus lebih dari 0.";
    }
}

// Ambil daftar sparepart untuk dropdown
$sparepart_list = mysqli_query($koneksi, "SELECT id, nama_sparepart, stok FROM inventaris ORDER BY nama_sparepart");

// Ambil daftar permintaan mekanik ini
$permintaan_list = mysqli_query($koneksi, "SELECT p.id, i.nama_sparepart, p.jumlah, p.status, p.tanggal 
                                           FROM permintaan p
                                           JOIN inventaris i ON p.id_sparepart = i.id
                                           WHERE p.id_user = $id_user
                                           ORDER BY p.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Request Sparepart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Request Sparepart</h2>

    <?php if($msg_success != ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg_success) ?></div>
    <?php endif; ?>
    <?php if($msg_error != ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg_error) ?></div>
    <?php endif; ?>

    <!-- Form Request Sparepart -->
    <div class="card mb-4">
        <div class="card-header">Request Sparepart Baru</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-2">
                    <label>Pilih Sparepart</label>
                    <select name="id_sparepart" class="form-select" required>
                        <option value="">-- Pilih Sparepart --</option>
                        <?php while($s = mysqli_fetch_assoc($sparepart_list)): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama_sparepart']) ?> (Stok: <?= $s['stok'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
                <button type="submit" name="request_sparepart" class="btn btn-primary">Kirim Request</button>
            </form>
        </div>
    </div>

    <!-- Daftar Permintaan -->
    <div class="card">
        <div class="card-header">Riwayat Request</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Sparepart</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($permintaan_list) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($permintaan_list)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nama_sparepart']) ?></td>
                                <td><?= $row['jumlah'] ?></td>
                                <td>
                                    <?php
                                    if($row['status']=='pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                    if($row['status']=='approved') echo '<span class="badge bg-success">Approved</span>';
                                    if($row['status']=='rejected') echo '<span class="badge bg-danger">Rejected</span>';
                                    if($row['status']=='diproses') echo '<span class="badge bg-primary">Diproses</span>';
                                    ?>
                                </td>
                                <td><?= $row['tanggal'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">Belum ada request</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>