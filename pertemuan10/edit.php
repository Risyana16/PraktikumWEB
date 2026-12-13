
<?php

session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

include 'Koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $edisi   = $_POST['edisi'];
    $stok    = $_POST['stok'];

    $query = "UPDATE buku SET judul='$judul', penulis='$penulis', edisi='$edisi', stok='$stok' WHERE id=$id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>
    <h2>Edit Data Buku</h2>
    <form method="POST" action="">
        <label>Judul Buku:</label><br>
        <input type="text" name="judul" value="<?= htmlspecialchars($row['judul']); ?>" required><br><br>
        
        <label>Penulis:</label><br>
        <input type="text" name="penulis" value="<?= htmlspecialchars($row['penulis']); ?>" required><br><br>
        
        <label>Edisi:</label><br>
        <input type="text" name="edisi" value="<?= htmlspecialchars($row['edisi']); ?>"><br><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?= $row['stok']; ?>" required><br><br>
        
        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>