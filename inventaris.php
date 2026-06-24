<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   DELETE DATA
========================= */
if (isset($_GET['delete'])) {

    $code = $_GET['delete'];

    $stmt = $koneksi->prepare("
        DELETE FROM permintaan WHERE id_sparepart = ?
    ");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->close();

    $stmt = $koneksi->prepare("
        DELETE FROM inventaris WHERE code = ?
    ");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->close();

    header("Location: inventaris.php");
    exit;
}

/* =========================
   EDIT DATA
========================= */
$edit_item = null;

if (isset($_GET['edit'])) {

    $code = $_GET['edit'];

    $stmt = $koneksi->prepare("
        SELECT * FROM inventaris WHERE code = ?
    ");
    $stmt->bind_param("s", $code);
    $stmt->execute();

    $edit_item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

/* =========================
   TAMBAH DATA (NO ALERT, LANGSUNG SIMPAN)
========================= */
if (isset($_POST['add_item'])) {

    $code = strtoupper(trim($_POST['code']));
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $stok = (int) $_POST['stok'];

    // ❌ TIDAK ADA CEK DUPLIKAT LAGI

    $stmt = $koneksi->prepare("
        INSERT INTO inventaris
        (code, nama_sparepart, kategori, stok)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("sssi", $code, $nama, $kategori, $stok);
    $stmt->execute();
    $stmt->close();

    header("Location: inventaris.php");
    exit;
}

/* =========================
   UPDATE DATA
========================= */
if (isset($_POST['update_item'])) {

    $code = $_POST['code'];
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $stok = (int) $_POST['stok'];

    $stmt = $koneksi->prepare("
        UPDATE inventaris
        SET nama_sparepart=?, kategori=?, stok=?
        WHERE code=?
    ");

    $stmt->bind_param("ssis", $nama, $kategori, $stok, $code);
    $stmt->execute();
    $stmt->close();

    header("Location: inventaris.php");
    exit;
}

/* =========================
   AMBIL DATA
========================= */
$result = $koneksi->query("
    SELECT * FROM inventaris ORDER BY code DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2>Manajemen Inventaris</h2>

<form method="POST" class="row g-3">

<div class="col-md-3">
<input type="text" name="code" class="form-control"
placeholder="A001 / SP001 / OL001"
value="<?= $edit_item['code'] ?? '' ?>" required>
</div>

<div class="col-md-3">
<input type="text" name="nama" class="form-control"
placeholder="Nama Sparepart"
value="<?= $edit_item['nama_sparepart'] ?? '' ?>" required>
</div>

<div class="col-md-3">
<input type="text" name="kategori" class="form-control"
placeholder="Kategori"
value="<?= $edit_item['kategori'] ?? '' ?>" required>
</div>

<div class="col-md-2">
<input type="number" name="stok" class="form-control"
placeholder="Stok"
value="<?= $edit_item['stok'] ?? '' ?>" required>
</div>

<div class="col-md-1">
<button type="submit"
name="<?= $edit_item ? 'update_item' : 'add_item' ?>"
class="btn btn-success w-100">
✔
</button>
</div>

</form>

<hr>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Code</th>
<th>Nama</th>
<th>Kategori</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>
<tr>

<td><?= htmlspecialchars($row['code']) ?></td>
<td><?= htmlspecialchars($row['nama_sparepart']) ?></td>
<td><?= htmlspecialchars($row['kategori']) ?></td>
<td><?= $row['stok'] ?></td>

<td>
<a href="?edit=<?= $row['code'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?= $row['code'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">Hapus</a>
</td>

</tr>
<?php endwhile; ?>

</tbody>

</table>

</div>

</body>
</html>