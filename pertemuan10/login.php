<?php
session_start();
include 'Koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .box { max-width: 360px; padding: 20px; border: 1px solid #ddd; border-radius: 6px; }
        input { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; margin-bottom: 12px; }
        .success { color: #28a745; margin-bottom: 12px; }
    </style>
</head>
<body>
    <?php 
        //  $password = 'ican16';
        //  echo password_hash($password, PASSWORD_DEFAULT);

        
    ?> 
    

    <div class="box">
        <h2>Login Perpustakaan</h2>
        <?php if (isset($_GET['registered'])): ?>
            <div class="success">Registrasi berhasil! Silakan login.</div>
        <?php endif; ?>
        <?php if ($error != ""): ?>
            <div class="error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">Masuk</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Register di sini</a></p>
    </div>
</body>
</html>
