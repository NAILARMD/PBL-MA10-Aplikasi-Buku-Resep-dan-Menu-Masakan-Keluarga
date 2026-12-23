<?php
session_start();
include 'koneksi.php';
include 'functions.php';
$halaman='rekap';
$judul_halaman='Rekap Resep';
$pilih=(int)($_GET['kategori']??0);
$kategori=ambil_kategori();
$jumlah=mysqli_fetch_assoc(query('SELECT COUNT(*) total FROM resep'))['total'];
$favorit=mysqli_fetch_assoc(query('SELECT COUNT(*) total FROM resep WHERE favorit=1'))['total'];
include 'header.php';
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">GAMBARAN KOLEKSI</div>
        <h1>Rekap Resep</h1>
        <p>Ringkasan resep keluarga berdasarkan kategori dan favorit.</p>
    </div>
</div>
<form class="toolbar" method="get">
    <label>Kategori</label>
    <select name="kategori">
        <option value="0">Semua kategori</option>
        <?php
while($k=mysqli_fetch_assoc($kategori))  {
?>
        <option value="<?=$k['id']?>" <?=$pilih==$k['id']?'selected':''?>>
        <?=e($k['nama'])?>
    </option>
    <?php
}
?>
</select>
<button class="btn btn-primary">Terapkan</button>
</form>
<div class="stats-grid">
    <div class="stat-card">
        <span>Total resep</span>
        <strong>
            <?=$jumlah?>
        </strong>
        <small>tersimpan di buku resep</small>
    </div>
    <div class="stat-card">
        <span>Kategori</span>
        <strong>
            <?=mysqli_fetch_assoc(query('SELECT COUNT(*) total FROM kategori'))['total']?>
        </strong>
        <small>kelompok hidangan</small>
    </div>
    <div class="stat-card">
        <span>Resep favorit</span>
        <strong>
            <?=$favorit?>
        </strong>
        <small>pilihan keluarga</small>
    </div>
</div>
<section class="panel report-panel">
    <h2>Jumlah resep per kategori</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jumlah resep</th>
                </tr>
            </thead>
            <tbody>
                <?php
$sql="SELECT k.nama,COUNT(r.id) jumlah FROM kategori k LEFT JOIN resep r ON r.kategori_id=k.id".($pilih?" WHERE k.id=$pilih":'')." GROUP BY k.id ORDER BY k.nama";
$rows=query($sql);
$total=0;
while($row=mysqli_fetch_assoc($rows))  {
    $total+=$row['jumlah'];
?>
                <tr>
                    <td>
                        <?=e($row['nama'])?>
                    </td>
                    <td>
                        <?=$row['jumlah']?>
                    </td>
                </tr>
                <?php
}
?>
                <tr class="total-row">
                    <td>Total</td>
                    <td>
                        <?=$total?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
<section class="panel report-panel">
    <h2>Daftar resep favorit</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama resep</th>
                    <th>Kategori</th>
                    <th>Porsi</th>
                    <th>Waktu (menit)</th>
                </tr>
            </thead>
            <tbody>
                <?php
$rows=query('SELECT r.*,k.nama kategori FROM resep r JOIN kategori k ON k.id=r.kategori_id WHERE favorit=1 ORDER BY r.nama');
if(mysqli_num_rows($rows))  {
    while($r=mysqli_fetch_assoc($rows))  {
?>
                <tr>
                    <td>
                        <a class="table-link" href="detail_resep.php?id=<?=$r['id']?>">
                        <?=e($r['nama'])?>
                    </a>
                </td>
                <td>
                    <?=e($r['kategori'])?>
                </td>
                <td>
                    <?=$r['porsi']?>
                </td>
                <td>
                    <?=$r['waktu_menit']?>
                </td>
            </tr>
            <?php
}
}
else  {
?>
            <tr>
                <td colspan="4">Data tidak ditemukan.</td>
            </tr>
            <?php
}
?>
        </tbody>
    </table>
</div>
</section>
<?php
include 'footer.php';
?>
