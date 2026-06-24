<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

/* =========================
   DATA SUMMARY
========================= */
$total_sparepart = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM inventaris"))['total'];

$total_supplier = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM supplier"))['total'];

$total_proyek = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM proyek"))['total'];

$total_anggaran = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COALESCE(SUM(anggaran),0) AS total FROM proyek"))['total'];

/* =========================
   DATA GRAFIK SPAREPART
========================= */
$q1 = mysqli_query($koneksi,"
SELECT kategori, SUM(stok) AS total_stok
FROM inventaris
GROUP BY kategori
");

$kat_label = [];
$kat_data = [];

while($r = mysqli_fetch_assoc($q1)){
    $kat_label[] = $r['kategori'];
    $kat_data[] = $r['total_stok'];
}

/* =========================
   DATA GRAFIK PROYEK
========================= */
$q2 = mysqli_query($koneksi,"
SELECT status, COUNT(*) AS jumlah
FROM proyek
GROUP BY status
");

$status_label = [];
$status_data = [];

while($r = mysqli_fetch_assoc($q2)){
    $status_label[] = $r['status'];
    $status_data[] = $r['jumlah'];
}

/* =========================
   DATA TABLE
========================= */
$sparepart = mysqli_query($koneksi,"SELECT * FROM inventaris");
$supplier = mysqli_query($koneksi,"SELECT * FROM supplier");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Sistem Inventaris</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f6f8;
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

/* =========================
   PRINT MODE
========================= */
@media print{

    .no-print{
        display:none !important;
    }

    body{
        background:#fff !important;
    }

    .card-box{
        box-shadow:none !important;
        border:1px solid #ddd;
    }

    table{
        font-size:12px;
    }

    canvas{
        display:none !important;
    }
}

</style>

</head>

<body>

<div class="container mt-4">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-3 no-print">
<h3>Laporan Sistem Inventaris</h3>
<button onclick="window.print()" class="btn btn-success">🖨 Cetak</button>
</div>

<!-- SUMMARY -->
<div class="row">

<div class="col-md-3 no-print">
<div class="card-box text-center">
<h6>Sparepart</h6>
<h3><?= $total_sparepart ?></h3>
</div>
</div>

<div class="col-md-3 no-print">
<div class="card-box text-center">
<h6>Supplier</h6>
<h3><?= $total_supplier ?></h3>
</div>
</div>

<div class="col-md-3 no-print">
<div class="card-box text-center">
<h6>Proyek</h6>
<h3><?= $total_proyek ?></h3>
</div>
</div>

<div class="col-md-3 no-print">
<div class="card-box text-center">
<h6>Anggaran</h6>
<h3>Rp <?= number_format($total_anggaran,0,",",".") ?></h3>
</div>
</div>

</div>

<!-- =========================
     DIAGRAM (INI YANG KAMU MAU)
========================= -->
<div class="row">

<div class="col-md-6">
<div class="card-box">
<canvas id="stokChart"></canvas>
</div>
</div>

<div class="col-md-6">
<div class="card-box">
<canvas id="proyekChart"></canvas>
</div>
</div>

</div>

<!-- =========================
     TABLE SPAREPART
========================= -->
<div class="card-box">

<h5>Data Sparepart</h5>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Nama Sparepart</th>
<th>Kategori</th>
<th>Stok</th>
</tr>
</thead>

<tbody>

<?php while($r = mysqli_fetch_assoc($sparepart)): ?>
<tr>
<td><?= $r['nama_sparepart'] ?></td>
<td><?= $r['kategori'] ?></td>
<td><?= $r['stok'] ?></td>
</tr>
<?php endwhile; ?>

</tbody>

</table>

</div>

<!-- =========================
     TABLE SUPPLIER
========================= -->
<div class="card-box">

<h5>Data Supplier</h5>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Nama Supplier</th>
<th>Rating</th>
<th>Barang Terlaris</th>
<th>Barang Kurang Laku</th>
</tr>
</thead>

<tbody>

<?php while($r = mysqli_fetch_assoc($supplier)): ?>
<tr>
<td><?= $r['nama_supplier'] ?></td>
<td><?= $r['rating'] ?></td>
<td><?= $r['barang_terlaris'] ?></td>
<td><?= $r['barang_kurang_laku'] ?></td>
</tr>
<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

<!-- =========================
     SCRIPT CHART (WAJIB ADA)
========================= -->
<script>

new Chart(document.getElementById('stokChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($kat_label) ?>,
        datasets: [{
            label: 'Stok Sparepart',
            data: <?= json_encode($kat_data) ?>,
            backgroundColor: '#0d6efd'
        }]
    }
});

new Chart(document.getElementById('proyekChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($status_label) ?>,
        datasets: [{
            data: <?= json_encode($status_data) ?>,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545']
        }]
    }
});

</script>

</body>
</html>