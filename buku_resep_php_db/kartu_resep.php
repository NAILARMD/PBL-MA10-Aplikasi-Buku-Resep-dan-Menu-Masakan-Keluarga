<div class="recipe-card">
  <div>
    <div class="recipe-card-header">
      <h3 class="recipe-card-title"><?= e($r['nama']) ?></h3>
      <form action="aksi.php" method="POST" style="margin:0;">
        <?= csrf() ?>
        <input type="hidden" name="action" value="favorit" />
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
        <input type="hidden" name="back" value="resep" />
        <button
          type="submit"
          class="btn-star <?= !empty($r['favorit']) ? 'active' : '' ?>"
          title="<?= !empty($r['favorit']) ? 'Hapus dari favorit' : 'Tandai favorit' ?>"
          aria-label="Tandai favorit"
        >
          <?= !empty($r['favorit']) ? '★' : '☆' ?>
        </button>
      </form>
    </div>
    <div class="recipe-card-category"><?= e($r['kategori']) ?></div>
    <div class="recipe-card-info"><?= (int)$r['porsi'] ?> porsi · <?= (int)$r['waktu'] ?> menit</div>
  </div>

  <div class="recipe-card-actions">
    <a class="btn btn-sm btn-primary" href="detail.php?id=<?= (int)$r['id'] ?>">Detail</a>
    <a class="btn btn-sm" href="form_resep.php?id=<?= (int)$r['id'] ?>">Edit</a>
    <form
      method="POST"
      action="aksi.php"
      style="display:inline;flex:1;"
      onsubmit="return confirm('Hapus resep ini? Data bahan dan langkahnya ikut terhapus.')"
    >
      <?= csrf() ?>
      <input type="hidden" name="action" value="resep_hapus" />
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
      <button type="submit" class="btn btn-sm btn-danger" style="width:100%;">Hapus</button>
    </form>
  </div>
</div>
