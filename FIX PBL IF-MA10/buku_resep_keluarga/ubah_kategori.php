<?php
session_start();
include 'koneksi.php';

$id = (int) ($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');

if ($id < 1 || $nama === '') {
    $_SESSION['pesan'] = 'Nama kategori wajib diisi.';
    header('Location: dashboard.php?view=kategori');
    exit;
}

$nama = mysqli_real_escape_string($koneksi, $nama);
$hasil = mysqli_query($koneksi, "UPDATE kategori SET nama = '$nama' WHERE id = $id");
$_SESSION['pesan'] = $hasil ? 'Kategori berhasil diubah.' : 'Gagal mengubah kategori. Pastikan nama kategori belum digunakan.';
header('Location: dashboard.php?view=kategori');
exit;
?>
