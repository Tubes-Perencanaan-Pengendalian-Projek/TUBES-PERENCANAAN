<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   UPDATE STOK
========================= */
if (isset($_POST['update_stok'])) {

    $code = $_POST['code'];
    $stok_masuk = (int)($_POST['stok_masuk'] ?? 0);
    $stok_keluar = (int)($_POST['stok_keluar'] ?? 0);

    // Ambil stok lama
    $query = mysqli_query(
        $koneksi,
        "SELECT stok
         FROM inventaris
         WHERE code = '$code'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $stok_baru = $data['stok'] + $stok_masuk - $stok_keluar;

        if ($stok_baru < 0) {
            $stok_baru = 0;
        }

        mysqli_query(
            $koneksi,
            "UPDATE inventaris
             SET stok = $stok_baru
             WHERE code = '$code'"
        );

        $msg_success = "Stok berhasil diperbarui.";
    }
}

/* =========================
   AMBIL DATA INVENTARIS
========================= */
$items = mysqli_query(
    $koneksi,
    "SELECT *
     FROM inventaris
     ORDER BY code ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Stok</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-4">Manajemen Stok</h2>

    <?php if (isset($msg_success)) : ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($msg_success) ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>Kode</th>
                <th>Nama Sparepart</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th width="350">Update Stok</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($row = mysqli_fetch_assoc($items)) : ?>

            <tr>

                <td>
                    <?= htmlspecialchars($row['code']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['nama_sparepart']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['kategori']) ?>
                </td>

                <td>
                    <?= $row['stok'] ?>

                    <?php if ($row['stok'] == 0) : ?>
                        <span class="badge bg-danger">
                            Habis
                        </span>

                    <?php elseif ($row['stok'] <= 5) : ?>
                        <span class="badge bg-warning text-dark">
                            Menipis
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <form method="POST" class="d-flex gap-2">

                        <input type="hidden"
                               name="code"
                               value="<?= htmlspecialchars($row['code']) ?>">

                        <input type="number"
                               name="stok_masuk"
                               class="form-control"
                               placeholder="Stok Masuk"
                               min="0">

                        <input type="number"
                               name="stok_keluar"
                               class="form-control"
                               placeholder="Stok Keluar"
                               min="0">

                        <button type="submit"
                                name="update_stok"
                                class="btn btn-success">
                            Update
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>