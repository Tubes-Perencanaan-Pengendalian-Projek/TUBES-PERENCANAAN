<?php
session_start();
include 'config.php';

// Jika user sudah login, redirect ke dashboard
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit;
}

// Proses login
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek user di database
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($query) == 1){
        $user = mysqli_fetch_assoc($query);
        $_SESSION['user'] = $user;

        // Redirect ke dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Sistem Inventaris</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    /* Ganti background warna dengan gambar */
    background-image: url('bengkel.jpg'); /* Ganti dengan path file gambar bengkel */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.container {
    background-color: rgba(185, 177, 177, 0.95); /* transparansi agar background terlihat */
    padding: 30px 40px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    border-radius: 12px;
    width: 360px;
    text-align: center;
}
h2 {
    color: #2c3e50;
    margin-bottom: 20px;
}
input[type=text], input[type=password] {
    width: 100%;
    padding: 12px;
    margin: 10px 0 15px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}
button {
    width: 100%;
    padding: 12px;
    background-color: #2c3e50;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}
button:hover {
    background-color: #1abc9c;
}
.error {
    color: red;
    margin-top: 10px;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="container">
    <h2>Login Sistem Inventaris</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if($error != '') echo "<p class='error'>$error</p>"; ?>
    </form>
</div>

</body>
</html>