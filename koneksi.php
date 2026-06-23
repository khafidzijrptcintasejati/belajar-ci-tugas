<?php
// Koneksi ke database MySQL
$host = "localhost";
$user = "root";
$pass = "";
$nama_db = "db_laundry";

$koneksi = mysqli_connect($host, $user, $pass, $nama_db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
