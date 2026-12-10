<?php
session_start();
include 'koneksi.php';
include 'functions.php';

$id = (int) ($_GET['id'] ?? 0);
$resep = ambil_resep($id);
$halaman = 'detail';
$judul_halaman = 'Detail Resep';

include 'header.php';

if (!$resep) {
    echo '<div class="empty">Resep tidak ditemukan.</div>';
    include 'footer.php';
    exit;
}

$bahan = query("SELECT * FROM bahan WHERE resep_id = $id ORDER BY urutan, id");
$langkah = query("SELECT * FROM langkah WHERE resep_id = $id ORDER BY nomor, id");
?>
<div class="detail-heading-row">
    <h1>Detail Resep</h1>
    <div class="detail-heading-actions">
        <a class="btn btn-primary" href="form_resep.php?id=<?=$id?>">Edit</a>
        <button class="btn btn-danger" type="button" onclick="tampilkanKonfirmasiHapus()">Hapus</button>
        <a class="btn btn-soft" href="resep.php">Kembali</a>
    </div>
</div>
<div class="detail-favorite-row">
    <form action="favorit_aksi.php" method="post">
        <input type="hidden" name="id" value="<?=$id?>">
        <button class="btn btn-soft" type="submit">
            <?=$resep['favorit'] ? '★ Hapus dari Favorit' : '☆ Tandai Favorit'?>
        </button>
    </form>
</div>
<section class="recipe-summary">
    <h2><?=e($resep['nama'])?></h2>
    <p>Kategori: <?=e($resep['kategori'])?> | Porsi: <?=$resep['porsi']?> | Waktu: <?=$resep['waktu_menit']?> menit</p>
</section>
<div class="recipe-description">
    <?=nl2br(e($resep['deskripsi'] ?: 'Deskripsi resep tampil di sini.'))?>
</div>
<div class="detail-columns detail-tables">
    <section>
        <h2>Bahan</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama bahan</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($bahan) > 0) { ?>
                        <?php while ($item = mysqli_fetch_assoc($bahan)) { ?>
                            <tr>
                                <td><?=e($item['nama'])?></td>
                                <td><?=e($item['jumlah'])?></td>
                                <td><?=e($item['satuan'])?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="3">Belum ada bahan ditambahkan.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
    <section>
        <h2>Langkah memasak</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="step-col">No</th>
                        <th>Instruksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($langkah) > 0) { ?>
                        <?php while ($item = mysqli_fetch_assoc($langkah)) { ?>
                            <tr>
                                <td><?=$item['nomor']?></td>
                                <td><?=e($item['instruksi'])?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="2">Belum ada langkah ditambahkan.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<div class="detail-bottom-row">
    <div class="detail-notice">
        <?php if (!empty($_SESSION['pesan'])) { ?>
            <?=e($_SESSION['pesan'])?>
            <?php unset($_SESSION['pesan']); ?>
        <?php } ?>
    </div>
    <div class="delete-confirm" id="konfirmasi-hapus" hidden>
        <strong>Hapus resep ini?</strong>
        <p>Data bahan dan langkahnya ikut terhapus.</p>
        <div class="confirm-actions">
            <form action="hapus_resep.php" method="post">
                <input type="hidden" name="id" value="<?=$id?>">
                <button class="btn btn-danger" type="submit">Ya, Hapus</button>
            </form>
            <button class="btn btn-soft" type="button" onclick="sembunyikanKonfirmasiHapus()">Batal</button>
        </div>
    </div>
</div>
<script>
function tampilkanKonfirmasiHapus() {
    document.getElementById('konfirmasi-hapus').hidden = false;
}
function sembunyikanKonfirmasiHapus() {
    document.getElementById('konfirmasi-hapus').hidden = true;
}
</script>
<?php include 'footer.php'; ?>
