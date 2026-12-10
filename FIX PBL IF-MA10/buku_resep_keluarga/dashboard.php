<?php
session_start();
include 'koneksi.php';
include 'functions.php';

$view = $_GET['view'] ?? 'beranda';
$halaman = $view === 'kategori' ? 'kategori' : 'beranda';
$judul_halaman = $view === 'kategori' ? 'Kategori Resep' : 'Beranda';

if ($view === 'kategori') {
    $kategori = query("SELECT k.*, COUNT(r.id) AS jumlah FROM kategori k LEFT JOIN resep r ON r.kategori_id = k.id GROUP BY k.id ORDER BY k.nama");
} else {
    $favorit = query("SELECT r.*, k.nama AS kategori FROM resep r JOIN kategori k ON k.id = r.kategori_id WHERE r.favorit = 1 ORDER BY r.dibuat DESC");
    $resep = query("SELECT r.*, k.nama AS kategori FROM resep r JOIN kategori k ON k.id = r.kategori_id ORDER BY r.dibuat DESC");
}

include 'header.php';

if ($view === 'kategori') {
?>
    <div class="page-heading category-page-heading">
        <div>
            <span class="eyebrow">ATUR KOLEKSI DAPUR</span>
            <h1>Kategori Resep</h1>
            <p>Kelompokkan resep keluarga agar mudah ditemukan.</p>
        </div>
        <form class="inline-form" action="tambah_kategori.php" method="post">
            <input type="text" name="nama" required placeholder="Nama kategori baru">
            <button class="btn btn-primary" type="submit">＋ Tambah Kategori</button>
        </form>
    </div>
    <div class="category-grid category-page-grid">
        <?php if (mysqli_num_rows($kategori) > 0) { ?>
            <?php while ($item = mysqli_fetch_assoc($kategori)) { ?>
                <article class="category-card">
                    <div class="category-illustration" aria-hidden="true">✿</div>
                    <a href="resep.php?kategori=<?=$item['id']?>" class="category-link">
                        <h3><?=e($item['nama'])?></h3>
                        <p><?=$item['jumlah']?> resep tersimpan</p>
                    </a>
                    <div class="category-actions">
                        <button class="btn btn-soft btn-small" type="button" onclick="ubahKategori(<?=$item['id']?>, this)" data-nama="<?=e($item['nama'])?>">Edit</button>
                        <form action="hapus_kategori.php" method="post" onsubmit="return confirm('Hapus kategori ini? Kategori yang dipakai resep tidak dapat dihapus.')">
                            <input type="hidden" name="id" value="<?=$item['id']?>">
                            <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                        </form>
                    </div>
                </article>
            <?php } ?>
        <?php } else { ?>
            <div class="empty">Belum ada kategori. Tambahkan kategori pertama untuk mulai mengelompokkan resep.</div>
        <?php } ?>
    </div>
<?php
} else {
?>
    <div class="page-heading home-heading">
        <div>
            <span class="eyebrow">CATATAN DARI DAPUR KELUARGA</span>
            <h1>Beranda</h1>
            <p>Resep kesayangan, tersimpan untuk dinikmati bersama.</p>
        </div>
        <a class="btn btn-primary" href="form_resep.php">＋ Tambah Resep</a>
    </div>

    <section class="home-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">YANG PALING DISUKAI</span>
                <h2>Resep Favorit</h2>
            </div>
        </div>
        <div class="recipe-grid home-favorites">
            <?php if (mysqli_num_rows($favorit) > 0) { ?>
                <?php while ($item = mysqli_fetch_assoc($favorit)) { ?>
                    <article class="recipe-card favorite-card">
                        <div class="favorite-card-copy">
                            <span class="pill"><?=e($item['kategori'])?></span>
                            <h3><?=e($item['nama'])?></h3>
                            <p><?=$item['porsi']?> porsi <span>·</span> <?=$item['waktu_menit']?> menit</p>
                            <p class="favorite-label">★ Favorit keluarga</p>
                        </div>
                        <a class="btn btn-primary" href="detail_resep.php?id=<?=$item['id']?>">Lihat resep</a>
                    </article>
                <?php } ?>
            <?php } else { ?>
                <div class="empty">Belum ada resep favorit. Tekan ☆ pada resep untuk menyimpannya di sini.</div>
            <?php } ?>
        </div>
    </section>

    <section class="home-section all-recipes-section">
        <div class="section-head">
            <div>
                <span class="section-kicker">KOLEKSI LENGKAP</span>
                <h2>Daftar Resep</h2>
            </div>
            <a class="text-link" href="resep.php">Pencarian & filter resep →</a>
        </div>
        <div class="recipe-grid home-recipe-grid">
            <?php if (mysqli_num_rows($resep) > 0) { ?>
                <?php while ($item = mysqli_fetch_assoc($resep)) { ?>
                    <article class="recipe-card">
                        <form class="star" action="favorit_aksi.php" method="post">
                            <input type="hidden" name="id" value="<?=$item['id']?>">
                            <button class="icon-btn" type="submit" title="Tandai atau lepas favorit"><?=$item['favorit'] ? '★' : '☆'?></button>
                        </form>
                        <div class="recipe-info">
                            <span class="pill"><?=e($item['kategori'])?></span>
                            <h3><?=e($item['nama'])?></h3>
                            <p><?=$item['porsi']?> porsi <span>·</span> <?=$item['waktu_menit']?> menit</p>
                        </div>
                        <div class="card-actions">
                            <a class="btn btn-primary" href="detail_resep.php?id=<?=$item['id']?>">Detail</a>
                            <a class="btn btn-soft" href="form_resep.php?id=<?=$item['id']?>">Edit</a>
                            <form action="hapus_resep.php" method="post" onsubmit="return confirm('Hapus resep ini?')">
                                <input type="hidden" name="id" value="<?=$item['id']?>">
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </article>
                <?php } ?>
            <?php } else { ?>
                <div class="empty">Belum ada resep. Tambahkan resep pertama keluarga.</div>
            <?php } ?>
        </div>
    </section>
<?php
}

include 'footer.php';
?>
