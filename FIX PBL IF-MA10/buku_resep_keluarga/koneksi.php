<?php
$host = "localhost";
$user = "root";
// Sesuaikan dengan username MySQL Anda
$pass = "";
// Isi password MySQL jika ada
$db   = "buku_resep_keluarga";
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi)   {
    echo("Gagal konek: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
?>
