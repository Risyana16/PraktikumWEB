<?php

require_once 'Auth.php';
Auth::cekLogin();

if ($_SESSION['level'] !== 0) {
    header("Location: user.php");
    exit;
}

if (isset($_POST['logout'])) {
    Auth::logout();
}

include 'Koneksi.php';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        a { text-decoration: none; padding: 5px 10px; color: white; border-radius: 3px; }
        .btn-add { background-color: #28a745; display: inline-block; margin-bottom: 10px; }
        .btn-logout { background-color: #6c757d; display: inline-block; margin-bottom: 10px; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-hapus { background-color: #dc3545; }
    </style>
</head>
<body>

    <body>

    <h2>Daftar Buku Perpustakaan</h2>
    <p>Halo, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></strong></p>
    <a href="tambah.php" class="btn-add">+ Tambah Buku Baru</a>
    <a href="logout.php" class="btn-logout">Logout</a>

    <p>Selamat Datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></p>
<form method="POST" action="" style="margin-bottom: 12px;">
    <input type="submit" name="logout" value="LOGOUT">
</form>


    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Edisi</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM buku");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= htmlspecialchars($row['penulis']); ?></td>
            <td><?= htmlspecialchars($row['edisi']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>