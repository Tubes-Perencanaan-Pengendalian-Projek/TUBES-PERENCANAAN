<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$msg_success = '';
$msg_error = '';

$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$supplier_edit = null;

/* =========================
   AMBIL DATA EDIT
========================= */
if($edit_id > 0){
    $result = mysqli_query(
        $koneksi,
        "SELECT * FROM supplier WHERE id='$edit_id'"
    );

    if($result && mysqli_num_rows($result) > 0){
        $supplier_edit = mysqli_fetch_assoc($result);
    }
}

/* =========================
   SIMPAN / UPDATE
========================= */
if(isset($_POST['save_supplier'])){

    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $rating = intval($_POST['rating']);
    $barang_terlaris = mysqli_real_escape_string($koneksi, $_POST['barang_terlaris']);
    $barang_kurang_laku = mysqli_real_escape_string($koneksi, $_POST['barang_kurang_laku']);

    if($edit_id > 0){

        $query = "
        UPDATE supplier SET
            nama_supplier='$nama_supplier',
            rating='$rating',
            barang_terlaris='$barang_terlaris',
            barang_kurang_laku='$barang_kurang_laku'
        WHERE id='$edit_id'
        ";

    } else {

        $query = "
        INSERT INTO supplier
        (nama_supplier, rating, barang_terlaris, barang_kurang_laku)
        VALUES
        ('$nama_supplier','$rating','$barang_terlaris','$barang_kurang_laku')
        ";
    }

    if(mysqli_query($koneksi,$query)){
        $msg_success = "Data supplier berhasil disimpan";
    } else {
        $msg_error = mysqli_error($koneksi);
    }
}

/* =========================
   HAPUS
========================= */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    mysqli_query(
        $koneksi,
        "DELETE FROM supplier WHERE id='$id'"
    );

    header("Location: supplier.php");
    exit;
}

/* =========================
   DATA SUPPLIER
========================= */
$suppliers = mysqli_query(
    $koneksi,
    "SELECT * FROM supplier ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Supplier</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

<h2 class="mb-4">Manajemen Supplier</h2>

<?php if($msg_success != ''): ?>
<div class="alert alert-success"><?= $msg_success ?></div>
<?php endif; ?>

<?php if($msg_error != ''): ?>
<div class="alert alert-danger"><?= $msg_error ?></div>
<?php endif; ?>

<!-- FORM -->
<div class="card mb-4">
<div class="card-body">

<form method="POST">

<div class="row g-3">

<div class="col-md-4">
<input type="text" name="nama_supplier" class="form-control"
placeholder="Nama Supplier"
value="<?= $supplier_edit['nama_supplier'] ?? '' ?>" required>
</div>

<div class="col-md-2">
<input type="number" name="rating" class="form-control"
placeholder="Rating (1-5)" min="1" max="5"
value="<?= $supplier_edit['rating'] ?? '' ?>" required>
</div>

<div class="col-md-3">
<input type="text" name="barang_terlaris" class="form-control"
placeholder="Barang Terlaris"
value="<?= $supplier_edit['barang_terlaris'] ?? '' ?>">
</div>

<div class="col-md-3">
<input type="text" name="barang_kurang_laku" class="form-control"
placeholder="Barang Kurang Laku"
value="<?= $supplier_edit['barang_kurang_laku'] ?? '' ?>">
</div>

<div class="col-md-12">
<button type="submit" name="save_supplier" class="btn btn-success">
<?= $edit_id > 0 ? 'Update' : 'Simpan' ?>
</button>

<?php if($edit_id > 0): ?>
<a href="supplier.php" class="btn btn-secondary">Batal</a>
<?php endif; ?>
</div>

</div>

</form>

</div>
</div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Nama Supplier</th>
<th>Rating</th>
<th>Barang Terlaris</th>
<th>Barang Kurang Laku</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($suppliers)) : ?>
<tr>

<td><?= htmlspecialchars($row['nama_supplier']) ?></td>
<td><?= htmlspecialchars($row['rating']) ?></td>
<td><?= htmlspecialchars($row['barang_terlaris'] ?? '-') ?></td>
<td><?= htmlspecialchars($row['barang_kurang_laku'] ?? '-') ?></td>

<td>
<a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">Hapus</a>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</div>

</body>
</html>