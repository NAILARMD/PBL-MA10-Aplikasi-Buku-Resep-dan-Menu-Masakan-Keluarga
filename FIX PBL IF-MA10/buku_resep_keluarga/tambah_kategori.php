<?php
session_start();
include 'koneksi.php';
$nama=mysqli_real_escape_string($koneksi,trim($_POST['nama']??''));
if($nama!=='')  {
    mysqli_query($koneksi,"INSERT IGNORE INTO kategori(nama) VALUES('$nama')");
    $_SESSION['pesan']='Kategori berhasil ditambahkan.';
}
header('Location: dashboard.php?view=kategori');
exit;
?>
