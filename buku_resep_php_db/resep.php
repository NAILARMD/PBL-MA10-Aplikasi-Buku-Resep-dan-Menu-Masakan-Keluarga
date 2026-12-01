<?php
require_once "koneksi.php";

$active = "resep";
$title  = "Daftar Resep";
$cats   = categories($db);

$q   = trim($_GET["q"] ?? "");
$cat = (int)($_GET["kategori"] ?? 0);

$sql = "SELECT r.*, k.nama AS kategori 
        FROM resep r 
        JOIN kategori k ON k.id = r.kategori_id 
        WHERE 1=1";
$params = [];

if ($q !== "") {
    $sql .= " AND (r.nama LIKE ? OR k.nama LIKE ? OR EXISTS (
                SELECT 1 FROM bahan b WHERE b.resep_id = r.id AND b.nama LIKE ?
             ))";
    $like = "%" . $q . "%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($cat > 0) {
    $sql .= " AND r.kategori_id = ?";
    $params[] = $cat;
}

$sql .= " ORDER BY r.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

include "header.php";
?>

  <h1 class="page-title">Daftar Resep</h1>

  <!-- Kontrol Baris: Tambah Resep, Cari, Filter Kategori -->
  <form method="GET" action="resep.php" class="recipe-controls">
    <a class="btn btn-primary" href="form_resep.php">+ Tambah Resep</a>

    <input
      type="text"
      name="q"
      class="input"
      style="max-width:340px;flex:1;"
      placeholder="Cari nama, kategori, atau bahan..."
      value="<?= e($q) ?>"
    />

    <select name="kategori" class="input" style="max-width:200px;" onchange="this.form.submit()">
      <option value="">Filter kategori</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>>
          <?= e($c['nama']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <?php if ($q !== '' || $cat > 0): ?>
      <a class="btn" href="resep.php">Reset</a>
    <?php endif; ?>
  </form>

  <!-- Grid Resep -->
  <div class="recipe-grid">
    <?php if (empty($rows)): ?>
      <p style="grid-column:1/-1;color:var(--text-muted);font-style:italic;padding:12px 0;">Data tidak ditemukan.</p>
    <?php else: foreach ($rows as $r): ?>
      <?php include "kartu_resep.php"; ?>
    <?php endforeach; endif; ?>
  </div>



<?php include "footer.php"; ?>
