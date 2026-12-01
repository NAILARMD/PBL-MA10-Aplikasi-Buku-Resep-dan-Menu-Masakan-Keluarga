<?php
require_once "koneksi.php";

$active = "resep";
$title  = "Detail Resep";
$id     = (int)($_GET["id"] ?? 0);

$stmt = $db->prepare(
    "SELECT r.*, k.nama AS kategori 
     FROM resep r 
     JOIN kategori k ON k.id = r.kategori_id 
     WHERE r.id = ?"
);
$stmt->execute([$id]);
$r = $stmt->fetch();

if (!$r) {
    flash("Resep tidak ditemukan.", "error");
    go("resep.php");
}

$bStmt = $db->prepare("SELECT * FROM bahan WHERE resep_id = ? ORDER BY id ASC");
$bStmt->execute([$id]);
$ingredients = $bStmt->fetchAll();

$lStmt = $db->prepare("SELECT * FROM langkah WHERE resep_id = ? ORDER BY urutan ASC, id ASC");
$lStmt->execute([$id]);
$steps = $lStmt->fetchAll();

include "header.php";
?>

  <!-- Baris Atas: Judul Detail Resep & Tombol Aksi -->
  <div class="detail-top-row">
    <h1 class="page-title" style="margin-bottom:0;">Detail Resep</h1>
    <div style="display:flex;gap:8px;">
      <a class="btn btn-primary" href="form_resep.php?id=<?= (int)$r['id'] ?>">Edit</a>
      <button type="button" class="btn btn-danger" onclick="bukaDialogHapus()">Hapus</button>
      <a class="btn" href="resep.php">Kembali</a>
    </div>
  </div>

  <!-- Baris Nama Resep & Tombol Favorit -->
  <div class="detail-recipe-header">
    <h2 class="detail-recipe-title"><?= e($r['nama']) ?></h2>
    <form action="aksi.php" method="POST" style="margin:0;">
      <?= csrf() ?>
      <input type="hidden" name="action" value="favorit" />
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
      <input type="hidden" name="back" value="detail" />
      <button type="submit" class="btn <?= !empty($r['favorit']) ? 'btn-primary' : '' ?>">
        <?= !empty($r['favorit']) ? '★ Favorit' : '☆ Tandai Favorit' ?>
      </button>
    </form>
  </div>

  <p class="detail-meta-text">
    Kategori: <?= e($r['kategori']) ?> | Porsi: <?= (int)$r['porsi'] ?> | Waktu: <?= (int)$r['waktu'] ?> menit
  </p>

  <!-- Kotak Deskripsi Resep -->
  <div class="description-box">
    <?= nl2br(e($r['deskripsi'] ?: 'Deskripsi resep tampil di sini.')) ?>
  </div>

  <!-- Dua Kolom: Bahan & Langkah Memasak -->
  <div class="detail-grid">
    <!-- Kolom Kiri: Bahan -->
    <div>
      <h3 class="column-title">Bahan</h3>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Nama bahan</th>
              <th>Jumlah</th>
              <th>Satuan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($ingredients)): ?>
              <tr><td colspan="3" class="empty-cell">Data tidak ditemukan.</td></tr>
            <?php else: foreach ($ingredients as $b): ?>
              <tr>
                <td><?= e($b['nama']) ?></td>
                <td><?= e($b['jumlah']) ?></td>
                <td><?= e($b['satuan']) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Kolom Kanan: Langkah Memasak -->
    <div>
      <h3 class="column-title">Langkah memasak</h3>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th style="width:50px;text-align:center;">No</th>
              <th>Instruksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($steps)): ?>
              <tr><td colspan="2" class="empty-cell">Data tidak ditemukan.</td></tr>
            <?php else: foreach ($steps as $i => $s): ?>
              <tr>
                <td style="text-align:center;font-weight:600;"><?= $i + 1 ?></td>
                <td><?= nl2br(e($s['instruksi'])) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Dialog Konfirmasi Hapus (muncul saat tombol Hapus ditekan) -->
      <div class="confirm-box" id="confirmDeleteBox" hidden>
        <p>Hapus resep ini?<br><span style="font-weight:normal;color:var(--text-muted);font-size:12px;">Data bahan dan langkahnya ikut terhapus.</span></p>
        <div class="confirm-box-actions">
          <form action="aksi.php" method="POST" style="margin:0;">
            <?= csrf() ?>
            <input type="hidden" name="action" value="resep_hapus" />
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
          </form>
          <button type="button" class="btn" onclick="tutupDialogHapus()">Batal</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function bukaDialogHapus() {
      var box = document.getElementById('confirmDeleteBox');
      if (box) box.hidden = false;
    }
    function tutupDialogHapus() {
      var box = document.getElementById('confirmDeleteBox');
      if (box) box.hidden = true;
    }
  </script>

<?php include "footer.php"; ?>
