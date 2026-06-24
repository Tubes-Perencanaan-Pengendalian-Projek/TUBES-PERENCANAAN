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

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($query) == 1){
        $user = mysqli_fetch_assoc($query);
        $_SESSION['user'] = $user;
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
<title>Login Sistem Inventaris Bengkel</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f8;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background-color: #fff;
    padding: 30px 40px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    border-radius: 10px;
    width: 350px;
}
h2 {
    text-align: center;
    color: #2c3e50;
}
input[type=text], input[type=password] {
    width: 100%;
    padding: 10px;
    margin: 10px 0 15px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    width: 100%;
    padding: 12px;
    background-color: #2c3e50;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
button:hover {
    background-color: #1abc9c;
}
.error {
    color: red;
    text-align: center;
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