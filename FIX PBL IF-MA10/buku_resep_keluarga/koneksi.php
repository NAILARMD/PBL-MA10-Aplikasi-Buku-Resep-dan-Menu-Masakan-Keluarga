<?php
$host = "localhost";
$user = "root";
$pass = "";

$db   = "buku_resep_keluarga";
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi)   {
    echo "Gagal konek: " . mysqli_connect_error();
}
mysqli_set_charset($koneksi, "utf8mb4");
?>
