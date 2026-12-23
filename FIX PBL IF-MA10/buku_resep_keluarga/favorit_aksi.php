<?php
session_start();
include 'koneksi.php';
$id=(int)($_POST['id']??0);
mysqli_query($koneksi,"UPDATE resep SET favorit=1-favorit WHERE id=$id");
$kembali=$_SERVER['HTTP_REFERER']??'resep.php';
header('Location: '.$kembali);
exit;
?>
