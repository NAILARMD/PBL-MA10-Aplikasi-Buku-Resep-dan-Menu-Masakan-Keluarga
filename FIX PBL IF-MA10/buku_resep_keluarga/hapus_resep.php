<?php
session_start();
include 'koneksi.php';
$id=(int)($_POST['id']??$_GET['id']??0);
$hasil=mysqli_query($koneksi,"DELETE FROM resep WHERE id=$id");
$_SESSION['pesan']=$hasil?'Resep berhasil dihapus.':'Gagal menghapus resep.';
header('Location: resep.php');
exit;
?>
