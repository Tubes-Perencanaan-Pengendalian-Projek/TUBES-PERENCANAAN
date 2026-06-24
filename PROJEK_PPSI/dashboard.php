<?php
session_start();
include 'config.php';

// Jika belum login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

// Fungsi untuk menampilkan menu sesuai role
function renderMenu($role){
    echo "<ul>";
    switch($role){
        case 'admin':
            echo "<li><a href='dashboard.php'>Dashboard</a></li>";
            echo "<li><a href='inventaris.php'>Inventaris</a></li>";
            echo "<li><a href='stok.php'>Stok</a></li>";
            echo "<li><a href='proyek.php'>Proyek</a></li>";
            echo "<li><a href='supplier.php'>Supplier</a></li>";
            echo "<li><a href='pengguna.php'>Pengguna</a></li>";
            echo "<li><a href='laporan.php'>Laporan</a></li>";
            echo "<li><a href='notifikasi.php'>Notifikasi</a></li>";
            echo "<li><a href='audit.php'>Audit Trail</a></li>";
            break;
        case 'staff':
            echo "<li><a href='dashboard.php'>Dashboard</a></li>";
            echo "<li><a href='inventaris.php'>Inventaris</a></li>";
            echo "<li><a href='stok.php'>Stok</a></li>";
            echo "<li><a href='laporan.php'>Laporan Sederhana</a></li>";
            break;
        case 'mekanik':
            echo "<li><a href='dashboard.php'>Dashboard</a></li>";
            echo "<li><a href='inventaris.php'>Cek Sparepart</a></li>";
            echo "<li><a href='permintaan.php'>Request Sparepart</a></li>";
            break;
        case 'supplier':
            echo "<li><a href='dashboard.php'>Dashboard</a></li>";
            echo "<li><a href='permintaan.php'>Update Order</a></li>";
            echo "<li><a href='supplier.php'>Katalog & Harga</a></li>";
            break;
        case 'manager':
            echo "<li><a href='dashboard.php'>Dashboard</a></li>";
            echo "<li><a href='laporan.php'>Laporan Keseluruhan</a></li>";
            break;
    }
    echo "<li><a href='logout.php'>Logout</a></li>";
    echo "</ul>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard <?php echo ucfirst($role); ?></title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f8;
    margin:0;
}
header {
    background-color: #2c3e50;
    color: #fff;
    padding: 20px;
    text-align: center;
}
nav {
    background-color: #34495e;
    padding: 15px;
}
nav ul {
    list-style-type: none;
    margin:0;
    padding:0;
}
nav ul li {
    display:inline-block;
    margin-right: 15px;
}
nav ul li a {
    color:#fff;
    text-decoration: none;
    font-weight: bold;
}
nav ul li a:hover {
    color:#1abc9c;
}
main {
    padding: 20px;
}
.card {
    background-color:#fff;
    padding:20px;
    margin-bottom:15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
h2 {
    color: #2c3e50;
}
</style>
</head>
<body>

<header>
    <h1>Selamat Datang, <?php echo $user['nama_lengkap']; ?> (<?php echo ucfirst($role); ?>)</h1>
</header>

<nav>
    <?php renderMenu($role); ?>
</nav>

<main>
    <div class="card">
        <h2>Dashboard Ringkas</h2>
        <?php
        // Contoh ringkasan untuk masing-masing role
        switch($role){
            case 'admin':
                $total_sparepart = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) FROM inventaris"))[0];
                $total_proyek = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) FROM proyek"))[0];
                echo "<p>Total Sparepart: $total_sparepart</p>";
                echo "<p>Total Proyek: $total_proyek</p>";
                break;
            case 'staff':
                $stok_tersisa = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(stok) FROM inventaris"))[0];
                echo "<p>Jumlah stok tersisa: $stok_tersisa item</p>";
                break;
            case 'mekanik':
                echo "<p>Permintaan terbaru bisa dilihat di menu Request Sparepart.</p>";
                break;
            case 'supplier':
                echo "<p>Update status order di menu Update Order.</p>";
                break;
            case 'manager':
                $total_biaya = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(anggaran) FROM proyek"))[0];
                echo "<p>Total anggaran proyek: Rp ".number_format($total_biaya,0,",",".")."</p>";
                break;
        }
        ?>
    </div>
</main>

</body>
</html>