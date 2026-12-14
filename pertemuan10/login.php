<?php
session_start();
include 'Koneksi.php';
require_once 'Auth.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    if ($_SESSION['level'] === 0) {
        header("Location: index.php");
    } else {
        header("Location: user.php");
    }
    exit;
}

$error = "";
$auth = new Auth($koneksi);

if (isset($_POST['login'])) {
    if ($auth->login($_POST['username'], $_POST['password'])) {
        if ($_SESSION['level'] === 0) {
            header("Location: index.php");
        } else {
            header("Location: user.php");
        }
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
    <title>Login - Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .box { max-width: 360px; padding: 20px; border: 1px solid #ddd; border-radius: 6px; }
        input { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 8px 16px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login Perpustakaan</h2>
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
