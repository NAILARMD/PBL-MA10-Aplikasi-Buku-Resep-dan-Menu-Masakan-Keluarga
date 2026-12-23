<?php
session_start();
include 'koneksi.php';
$nama=mysqli_real_escape_string($koneksi,trim($_POST['nama']??''));
$kategori=(int)($_POST['kategori_id']??0);
$porsi=max(1,(int)($_POST['porsi']??1));
$waktu=max(1,(int)($_POST['waktu_menit']??1));
$deskripsi=mysqli_real_escape_string($koneksi,trim($_POST['deskripsi']??''));
$favorit=isset($_POST['favorit'])?1:0;
if($nama===''||!$kategori)  {
    $_SESSION['pesan']='Nama resep dan kategori wajib diisi.';
    header('Location: form_resep.php');
    exit;
}
$ok=mysqli_query($koneksi,"INSERT INTO resep(nama,kategori_id,porsi,waktu_menit,deskripsi,favorit) VALUES('$nama',$kategori,$porsi,$waktu,'$deskripsi',$favorit)");
if(!$ok)  {
    $_SESSION['pesan']='Gagal menyimpan resep.';
    header('Location: form_resep.php');
    exit;
}
$id=mysqli_insert_id($koneksi);
mysqli_begin_transaction($koneksi);
foreach(($_POST['bahan']??[]) as $i=>$nama_bahan)  {
    $nama_bahan=mysqli_real_escape_string($koneksi,trim($nama_bahan));
    if($nama_bahan==='')continue;
    $jumlah=(float)($_POST['jumlah'][$i]??0);
    $satuan=mysqli_real_escape_string($koneksi,trim($_POST['satuan'][$i]??''));
    mysqli_query($koneksi,"INSERT INTO bahan(resep_id,nama,jumlah,satuan,urutan) VALUES($id,'$nama_bahan',$jumlah,'$satuan',".($i+1).")");
}
foreach(($_POST['langkah']??[]) as $i=>$teks)  {
    $teks=mysqli_real_escape_string($koneksi,trim($teks));
    if($teks!=='')mysqli_query($koneksi,"INSERT INTO langkah(resep_id,instruksi,nomor) VALUES($id,'$teks',".($i+1).")");
}
mysqli_commit($koneksi);
$_SESSION['pesan']='Resep berhasil disimpan.';
header('Location: detail_resep.php?id='.$id);
exit;
?>
