<?php
require_once "koneksi.php";

$active = "beranda";
$title  = "Beranda";
$cats   = categories($db);

$favStmt = $db->query(
    "SELECT r.*, k.nama AS kategori 
     FROM resep r 
     JOIN kategori k ON k.id = r.kategori_id 
     WHERE r.favorit = 1 
     ORDER BY r.id DESC"
);
$favorites = $favStmt->fetchAll();

include "header.php";
?>

  <h1 class="page-title">Beranda</h1>

  <!-- ==================== BAGIAN: KATEGORI RESEP ==================== -->
  <div class="section-header">
    <h2 class="section-title">Kategori Resep</h2>
    <button type="button" class="btn btn-primary" id="btnTambahKategori">+ Tambah Kategori</button>
  </div>

  <div class="category-cards-row">
    <?php if (empty($cats)): ?>
      <p style="grid-column:1/-1;color:var(--text-muted);font-style:italic;">Data tidak ditemukan.</p>
    <?php else: foreach ($cats as $c): ?>
      <div class="category-card">
        <div>
          <div class="category-card-name"><?= e($c['nama']) ?></div>
          <div class="category-card-count"><?= (int)$c['jumlah'] ?> resep</div>
        </div>
        <div class="category-card-actions">
          <button
            type="button"
            class="btn btn-sm"
            data-id="<?= (int)$c['id'] ?>"
            data-nama="<?= e($c['nama']) ?>"
            onclick="bukaModalKategori(this.dataset.id, this.dataset.nama)"
          >Edit</button>
          <form method="POST" action="aksi.php" style="display:inline;" onsubmit="return confirm('Hapus kategori \'<?= e($c['nama']) ?>\'? Kategori yang masih dipakai resep akan ditolak.')">
            <?= csrf() ?>
            <input type="hidden" name="action" value="kategori_hapus" />
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>

  <!-- ==================== BAGIAN: RESEP FAVORIT ==================== -->
  <div class="section-header">
    <h2 class="section-title">Resep Favorit</h2>
  </div>

  <div class="favorite-cards-grid">
    <?php if (empty($favorites)): ?>
      <p style="grid-column:1/-1;color:var(--text-muted);font-style:italic;padding:12px 0;">Data tidak ditemukan.</p>
    <?php else: foreach ($favorites as $f): ?>
      <div class="favorite-card">
        <div class="favorite-card-title"><?= e($f['nama']) ?></div>
        <div class="favorite-card-meta">
          <?= e($f['kategori']) ?> · <?= (int)$f['porsi'] ?> porsi · <?= (int)$f['waktu'] ?> menit
        </div>
        <div class="favorite-card-tag">★ Favorit</div>
        <a class="btn btn-sm btn-primary" href="detail.php?id=<?= (int)$f['id'] ?>" style="min-width:100px;">Detail</a>
      </div>
    <?php endforeach; endif; ?>
  </div>



  <!-- ==================== MODAL: TAMBAH / UBAH KATEGORI ==================== -->
  <div class="modal-overlay" id="modalKategori" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalKategoriTitle">
      <h3 class="modal-title" id="modalKategoriTitle">Tambah Kategori</h3>
      <form action="aksi.php" method="POST">
        <?= csrf() ?>
        <input type="hidden" name="action" value="kategori_simpan" />
        <input type="hidden" id="katId" name="id" value="" />
        
        <div style="margin-bottom:14px;">
          <label class="form-label" for="katNama">Nama Kategori</label>
          <input type="text" id="katNama" name="nama" class="input" placeholder="Contoh: Sarapan" required maxlength="100" />
        </div>

        <div class="modal-actions">
          <button type="button" class="btn" onclick="tutupModalKategori()">Batal</button>
          <button type="submit" class="btn btn-primary-solid">Simpan</button>
        </div>
      </form>
    </div>
  </div>

<?php include "footer.php"; ?>
