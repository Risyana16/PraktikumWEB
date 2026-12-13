<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'Koneksi.php';

if (isset($_POST['submit'])) {
    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $edisi   = $_POST['edisi'];
    $stok    = $_POST['stok'];

    $query = "INSERT INTO buku (judul, penulis, edisi, stok) VALUES ('$judul', '$penulis', '$edisi', '$stok')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>
    <h2>Tambah Buku Baru</h2>
    <form method="POST" action="">
        <label>Judul Buku:</label><br>
        <input type="text" name="judul" required><br><br>
        
        <label>Penulis:</label><br>
        <input type="text" name="penulis" required><br><br>
        
        <label>Edisi:</label><br>
        <input type="text" name="edisi"><br><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" required><br><br>
        
        <button type="submit" name="submit">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>