<?php
include 'config.php';
session_start();

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Ambil data untuk laporan
$total_sparepart = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM inventaris"))['total'];
$total_proyek = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM proyek"))['total'];
$total_anggaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(anggaran) AS total FROM proyek"))['total'];

// Data stok per kategori
$kategori_data = mysqli_query($koneksi, "SELECT kategori, SUM(stok) AS total_stok FROM inventaris GROUP BY kategori");

// Data proyek per status
$status_data = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jumlah FROM proyek GROUP BY status");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan & Analisis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container mt-4">
    <h2>Laporan & Analisis</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center bg-primary text-white p-3">
                <h4>Total Sparepart</h4>
                <p><?= $total_sparepart ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-success text-white p-3">
                <h4>Total Proyek</h4>
                <p><?= $total_proyek ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-warning text-dark p-3">
                <h4>Total Anggaran</h4>
                <p>Rp <?= number_format($total_anggaran,0,",",".") ?></p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <canvas id="stokChart"></canvas>
        </div>
        <div class="col-md-6">
            <canvas id="proyekChart"></canvas>
        </div>
    </div>

    <h4>Daftar Sparepart</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Sparepart</th>
                <th>Kategori</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sparepart = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY kategori");
            while($row = mysqli_fetch_assoc($sparepart)){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['kategori']}</td>
                        <td>{$row['stok']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
const kategoriLabels = [<?php while($k = mysqli_fetch_assoc($kategori_data)){ echo "'".$k['kategori']."',"; } ?>];
const kategoriStok = [<?php
$kategori_data = mysqli_query($koneksi, "SELECT kategori, SUM(stok) AS total_stok FROM inventaris GROUP BY kategori");
while($k = mysqli_fetch_assoc($kategori_data)){ echo $k['total_stok'].","; }
?>];

const statusLabels = [<?php while($s = mysqli_fetch_assoc($status_data)){ echo "'".$s['status']."',"; } ?>];
const statusCount = [<?php
$status_data = mysqli_query($koneksi, "SELECT status, COUNT(*) AS jumlah FROM proyek GROUP BY status");
while($s = mysqli_fetch_assoc($status_data)){ echo $s['jumlah'].","; }
?>];

const ctx1 = document.getElementById('stokChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: kategoriLabels,
        datasets: [{
            label: 'Jumlah Stok',
            data: kategoriStok,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    }
});

const ctx2 = document.getElementById('proyekChart').getContext('2d');
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: statusLabels,
        datasets: [{
            label: 'Proyek',
            data: statusCount,
            backgroundColor: ['rgba(255, 206, 86,0.6)','rgba(75, 192, 192,0.6)','rgba(255, 99, 132,0.6)']
        }]
    }
});
</script>

</body>
</html>