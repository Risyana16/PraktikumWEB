<?php
include 'Koneksi.php';

$pesan = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
    } else {
        $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "Username sudah terdaftar!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password) VALUES ('$username', '$password_hash')";
            if (mysqli_query($koneksi, $query)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $pesan = "Gagal mendaftar: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .box { max-width: 360px; padding: 20px; border: 1px solid #ddd; border-radius: 6px; }
        input { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 8px 16px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Register Akun</h2>
        <?php if ($pesan != ""): ?>
            <div class="error"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="konfirmasi_password" required>

            <button type="submit" name="register">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>
