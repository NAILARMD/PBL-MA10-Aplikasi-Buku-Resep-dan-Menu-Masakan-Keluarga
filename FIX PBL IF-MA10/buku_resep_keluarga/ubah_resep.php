<?php
session_start();
include 'koneksi.php';
$id=(int)($_POST['id']??0);
$nama=mysqli_real_escape_string($koneksi,trim($_POST['nama']??''));
$kategori=(int)($_POST['kategori_id']??0);
$porsi=max(1,(int)($_POST['porsi']??1));
$waktu=max(1,(int)($_POST['waktu_menit']??1));
$deskripsi=mysqli_real_escape_string($koneksi,trim($_POST['deskripsi']??''));
$favorit=isset($_POST['favorit'])?1:0;
if(!$id||$nama===''||!$kategori)  {
    $_SESSION['pesan']='Periksa kembali data resep.';
    header('Location: form_resep.php?id='.$id);
    exit;
}
mysqli_begin_transaction($koneksi);
$ok=mysqli_query($koneksi,"UPDATE resep SET nama='$nama',kategori_id=$kategori,porsi=$porsi,waktu_menit=$waktu,deskripsi='$deskripsi',favorit=$favorit WHERE id=$id");
mysqli_query($koneksi,"DELETE FROM bahan WHERE resep_id=$id");
mysqli_query($koneksi,"DELETE FROM langkah WHERE resep_id=$id");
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
if($ok)mysqli_commit($koneksi);
else mysqli_rollback($koneksi);
$_SESSION['pesan']=$ok?'Resep berhasil diubah.':'Gagal mengubah resep.';
header('Location: detail_resep.php?id='.$id);
exit;
?>
