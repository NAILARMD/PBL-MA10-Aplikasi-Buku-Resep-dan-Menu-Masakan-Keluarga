<?php
session_start();
include 'koneksi.php';
include 'functions.php';
$halaman='resep';
$judul_halaman='Daftar Resep';
$q=trim($_GET['q']??'');
$kategori=(int)($_GET['kategori']??0);
$where='WHERE 1=1';
if($q!=='')  {
    $c=mysqli_real_escape_string($koneksi,$q);
    $where.=" AND (r.nama LIKE '%$c%' OR k.nama LIKE '%$c%' OR EXISTS(SELECT 1 FROM bahan b WHERE b.resep_id=r.id AND b.nama LIKE '%$c%'))";
}
if($kategori)  {
    $where.=' AND r.kategori_id='.$kategori;
}
if(isset($_GET['favorit']))  {
    $where.=' AND r.favorit=1';
}
$daftar=query("SELECT r.*,k.nama kategori FROM resep r JOIN kategori k ON k.id=r.kategori_id $where ORDER BY r.dibuat DESC");
$kategori_list=ambil_kategori();
include 'header.php';
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">KUMPULAN HANGAT</div>
        <h1>Daftar Resep</h1>
        <p>Semua resep andalan, tersusun untuk menemani waktu makan.</p>
    </div>
    <a class="btn btn-primary" href="form_resep.php">＋ Tambah resep</a>
</div>
<form class="toolbar" action="resep.php">
    <label class="search-box">
        <span>⌕</span>
        <input name="q" value="<?=e($q)?>" placeholder="Cari nama, kategori, atau bahan...">
    </label>
    <select name="kategori">
        <option value="0">Semua kategori</option>
        <?php
while($k=mysqli_fetch_assoc($kategori_list))  {
?>
        <option value="<?=$k['id']?>" <?=$kategori==$k['id']?'selected':''?>>
        <?=e($k['nama'])?>
    </option>
    <?php
}
?>
</select>
<button class="btn btn-soft">Cari</button>
</form>
<div class="list-meta">
    <span>
        <?=mysqli_num_rows($daftar)?> resep ditemukan</span>
        <span>Urut terbaru</span>
    </div>
    <div class="recipe-grid">
        <?php
if(mysqli_num_rows($daftar))  {
    while($r=mysqli_fetch_assoc($daftar))  {
?>
        <article class="recipe-card">
            <form class="star" action="favorit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?=$r['id']?>">
                <button class="icon-btn">
                    <?=$r['favorit']?'★':'☆'?>
                </button>
            </form>
            <span class="pill">
                <?=e($r['kategori'])?>
            </span>
            <h3>
                <?=e($r['nama'])?>
            </h3>
            <p>
                <?=$r['porsi']?> porsi · <?=$r['waktu_menit']?> menit</p>
                <div class="card-actions">
                    <a class="btn btn-primary" href="detail_resep.php?id=<?=$r['id']?>">Detail</a>
                    <a class="btn btn-soft" href="form_resep.php?id=<?=$r['id']?>">Edit</a>
                    <form action="hapus_resep.php" method="post" onsubmit="return confirm('Hapus resep ini?')">
                        <input type="hidden" name="id" value="<?=$r['id']?>">
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </article>
            <?php
}
}
else  {
?>
            <div class="empty">Data tidak ditemukan. Coba kata kunci lain.</div>
            <?php
}
?>
        </div>
        <?php
include 'footer.php';
?>
