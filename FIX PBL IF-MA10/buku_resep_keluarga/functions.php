<?php
// Fungsi bantuan bersama untuk semua halaman.
function e($nilai)   {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}
function query($sql)   {
    global $koneksi;
    return mysqli_query($koneksi, $sql);
}
function ambil_resep($id)   {
    global $koneksi;
    $id=(int)$id;
    return mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.*, k.nama AS kategori FROM resep r JOIN kategori k ON k.id=r.kategori_id WHERE r.id=$id"));
}
function ambil_kategori()   {
    global $koneksi;
    return mysqli_query($koneksi, 'SELECT * FROM kategori ORDER BY nama ASC');
}
?>
