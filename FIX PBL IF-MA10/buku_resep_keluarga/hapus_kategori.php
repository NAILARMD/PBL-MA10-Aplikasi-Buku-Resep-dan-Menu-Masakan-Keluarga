<?php
session_start();
include 'koneksi.php';
$id=(int)($_POST['id']??0);
$cek=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) jumlah FROM resep WHERE kategori_id=$id"));
if($cek['jumlah']>0)  {
    $_SESSION['pesan']='Kategori masih digunakan oleh resep, jadi tidak dapat dihapus.';
}
else  {
    mysqli_query($koneksi,"DELETE FROM kategori WHERE id=$id");
    $_SESSION['pesan']='Kategori berhasil dihapus.';
}
header('Location: dashboard.php?view=kategori');
exit;
?>
