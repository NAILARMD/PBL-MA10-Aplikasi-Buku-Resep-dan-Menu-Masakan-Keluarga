<?php
require_once "koneksi.php";

$active = "rekap";
$title  = "Rekap Resep";
$cats   = categories($db);

$cat = (int)($_GET["kategori"] ?? 0);

// Filter kategori untuk rekap
$filtered = array_values(
    array_filter($cats, fn($c) => !$cat || (int)$c["id"] === $cat)
);

// Resep favorit (difilter jika kategori dipilih)
$fSql = "SELECT r.*, k.nama AS kategori 
         FROM resep r 
         JOIN kategori k ON k.id = r.kategori_id 
         WHERE r.favorit = 1";
$fParams = [];

if ($cat > 0) {
    $fSql .= " AND k.id = ?";
    $fParams[] = $cat;
}

$fSql .= " ORDER BY r.nama ASC";
$stmt = $db->prepare($fSql);
$stmt->execute($fParams);
$favs = $stmt->fetchAll();

include "header.php";
?>

  <h1 class="page-title">Rekap Resep</h1>

  <!-- Filter Bar -->
  <form class="rekap-filter-bar" method="GET" action="rekap.php">
    <span style="font-weight:600;font-size:13.5px;">Kategori:</span>
    <select name="kategori" class="input" style="max-width:220px;">
      <option value="">Semua kategori</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>>
          <?= e($c['nama']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Terapkan</button>
    <?php if ($cat > 0): ?>
      <a class="btn" href="rekap.php">Reset</a>
    <?php endif; ?>
  </form>

  <!-- ==================== TABEL: REKAP JUMLAH RESEP PER KATEGORI ==================== -->
  <h2 class="section-title" style="margin-bottom:12px;">Rekap Jumlah Resep per Kategori</h2>

  <div class="table-wrap" style="margin-bottom:28px;">
    <table class="table">
      <thead>
        <tr>
          <th>Kategori</th>
          <th style="width:200px;">Jumlah Resep</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $total = 0;
        if (empty($filtered)): 
        ?>
          <tr><td colspan="2" class="empty-cell">Data tidak ditemukan.</td></tr>
        <?php 
        else: 
          foreach ($filtered as $c): 
            $total += (int)$c['jumlah'];
        ?>
          <tr>
            <td><?= e($c['nama']) ?></td>
            <td><?= (int)$c['jumlah'] ?></td>
          </tr>
        <?php endforeach; endif; ?>
        <tr class="table-total-row">
          <td>Total</td>
          <td><?= $total ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- ==================== TABEL: DAFTAR RESEP FAVORIT ==================== -->
  <h2 class="section-title" style="margin-bottom:12px;">Daftar Resep Favorit</h2>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Nama resep</th>
          <th>Kategori</th>
          <th style="width:120px;">Porsi</th>
          <th style="width:160px;">Waktu (menit)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($favs)): ?>
          <tr><td colspan="4" class="empty-cell">Data tidak ditemukan.</td></tr>
        <?php else: foreach ($favs as $f): ?>
          <tr>
            <td>
              <a href="detail.php?id=<?= (int)$f['id'] ?>" style="color:#1d4ed8;font-weight:600;">
                <?= e($f['nama']) ?>
              </a>
            </td>
            <td><?= e($f['kategori']) ?></td>
            <td><?= (int)$f['porsi'] ?></td>
            <td><?= (int)$f['waktu'] ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

<?php include "footer.php"; ?>
