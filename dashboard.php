<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

$total_sparepart = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT COUNT(*) FROM inventaris")
)[0] ?? 0;

$total_stok = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT SUM(stok) FROM inventaris")
)[0] ?? 0;

$total_proyek = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT COUNT(*) FROM proyek")
)[0] ?? 0;

function renderMenu($role)
{
?>
<ul>
    <li><a href="dashboard.php">Dashboard</a></li>

    <?php if ($role == 'admin') { ?>
        <li><a href="inventaris.php">Inventaris</a></li>
        <li><a href="stok.php">Stok</a></li>
        <li><a href="proyek.php">Proyek</a></li>
        <li><a href="supplier.php">Supplier</a></li>
        <li><a href="pengguna.php">User</a></li>
        <li><a href="laporan.php">Laporan</a></li>
    <?php } ?>

    <?php if ($role == 'staff') { ?>
        <li><a href="inventaris.php">Inventaris</a></li>
        <li><a href="stok.php">Stok</a></li>
        <li><a href="laporan.php">Laporan</a></li>
    <?php } ?>

    <?php if ($role == 'mekanik') { ?>
        <li><a href="inventaris.php">Sparepart</a></li>
        <li><a href="permintaan.php">Permintaan</a></li>
    <?php } ?>

    <?php if ($role == 'manager') { ?>
        <li><a href="laporan.php">Laporan</a></li>
    <?php } ?>

    <li><a href="logout.php">Logout</a></li>
</ul>
<?php
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Bengkel</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f1f5f9;
}

/* HEADER */
header{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    text-align:center;
    padding:40px 20px;
}

header h1{
    font-size:38px;
}

header h2{
    font-size:18px;
    margin-top:10px;
    opacity:.9;
}

/* NAV */
nav{
    background:#111827;
    padding:10px 0;
}

nav ul{
    list-style:none;
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-weight:500;
    padding:8px 12px;
    border-radius:8px;
    transition:.3s;
}

nav ul li a:hover{
    background:#f59e0b;
    color:#111;
}

/* CONTAINER */
.container{
    width:90%;
    margin:30px auto;
}

/* TITLE */
.title{
    margin-bottom:20px;
    color:#0f172a;
    font-size:22px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    padding:25px;
    border-radius:15px;
    color:white;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    font-size:16px;
    opacity:.9;
}

.card p{
    margin-top:10px;
    font-size:32px;
    font-weight:bold;
}

.blue{background:linear-gradient(135deg,#2563eb,#1d4ed8);}
.green{background:linear-gradient(135deg,#16a34a,#15803d);}
.orange{background:linear-gradient(135deg,#f59e0b,#d97706);}
.red{background:linear-gradient(135deg,#dc2626,#b91c1c);}

/* INFO BOX */
.info{
    margin-top:30px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
}

.info h2{
    margin-bottom:10px;
    color:#0f172a;
}

.info p{
    line-height:1.7;
    color:#475569;
}

/* FOOTER */
footer{
    text-align:center;
    padding:20px;
    margin-top:30px;
    color:#64748b;
}

</style>

</head>

<body>

<header>
    <h1>🔧 Dashboard Bengkel</h1>
    <h2>
        Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>
        (<?= ucfirst($role) ?>)
    </h2>
</header>

<nav>
    <?php renderMenu($role); ?>
</nav>

<div class="container">

    <h2 class="title">📊 Ringkasan Sistem</h2>

    <div class="cards">

        <div class="card blue">
            <h3>Total Sparepart</h3>
            <p><?= $total_sparepart ?></p>
        </div>

        <div class="card green">
            <h3>Total Stok</h3>
            <p><?= $total_stok ?></p>
        </div>

        <div class="card orange">
            <h3>Total Proyek</h3>
            <p><?= $total_proyek ?></p>
        </div>

        <div class="card red">
            <h3>Role Aktif</h3>
            <p><?= ucfirst($role) ?></p>
        </div>

    </div>

    <div class="info">

        <h2>🏍 Sistem Inventaris Bengkel</h2>

        <p>
            Sistem ini digunakan untuk mengelola data sparepart, stok barang, proyek, supplier, serta aktivitas pengguna secara terpusat dan efisien.
        </p>

    </div>

</div>

<footer>
    © <?= date('Y') ?> Sistem Inventaris Bengkel
</footer>

</body>
</html>