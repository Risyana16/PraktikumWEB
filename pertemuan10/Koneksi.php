<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Perpustakaan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>