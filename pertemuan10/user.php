<?php
require_once 'Auth.php';
Auth::cekLogin();

if ($_SESSION['level'] !== 1) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['logout'])) {
    Auth::logout();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman User</title>
</head>
<body>
    <h2>Halaman User Perpustakaan</h2>
    <p>Selamat Datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> (Level: User)</p>
    <form method="POST" action="">
        <input type="submit" name="logout" value="LOGOUT">
    </form>
</body>
</html>
