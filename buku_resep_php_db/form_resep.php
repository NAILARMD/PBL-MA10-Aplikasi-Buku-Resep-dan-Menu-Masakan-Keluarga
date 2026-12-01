<?php
require_once "koneksi.php";

$active = "resep";
$title  = "Form Resep";
$id     = (int)($_GET["id"] ?? 0);
$cats   = categories($db);

$r = [
    "nama"        => "",
    "kategori_id" => "",
    "porsi"       => "",
    "waktu"       => "",
    "deskripsi"   => "",
    "favorit"     => 0,
];

$ingredients = [];
$steps       = [];

if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM resep WHERE id = ?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if (!$r) {
        flash("Resep tidak ditemukan.", "error");
        go("resep.php");
    }

    $bStmt = $db->prepare("SELECT * FROM bahan WHERE resep_id = ? ORDER BY id ASC");
    $bStmt->execute([$id]);
    $ingredients = $bStmt->fetchAll();

    $lStmt = $db->prepare("SELECT instruksi FROM langkah WHERE resep_id = ? ORDER BY urutan ASC, id ASC");
    $lStmt->execute([$id]);
    $steps = $lStmt->fetchAll();
}

// Kembalikan input jika ada error validasi sebelumnya
if (isset($_SESSION["form_data"])) {
    $d = $_SESSION["form_data"];
    unset($_SESSION["form_data"]);
    $r = array_merge($r, $d);
    $r["favorit"] = isset($d["favorit"]);

    $ingredients = [];
    foreach ($d["bahan_nama"] ?? [] as $i => $n) {
        $ingredients[] = [
            "nama"   => $n,
            "jumlah" => $d["bahan_jumlah"][$i] ?? "",
            "satuan" => $d["bahan_satuan"][$i] ?? "",
        ];
    }

    $steps = array_map(fn($v) => ["instruksi" => $v], $d["langkah"] ?? []);
}

// Default bahan dan langkah jika kosong
if (empty($ingredients)) {
    $ingredients = [
        ["nama" => "", "jumlah" => "", "satuan" => ""],
    ];
}
if (empty($steps)) {
    $steps = [
        ["instruksi" => ""],
    ];
}

include "header.php";
?>

  <h1 class="page-title">Form Resep (Tambah / Ubah)</h1>

  <form id="recipeForm" action="aksi.php" method="POST" novalidate>
    <?= csrf() ?>
    <input type="hidden" name="action" value="resep_simpan" />
    <input type="hidden" name="id" value="<?= $id ?>" />

    <div class="form-grid">
      <!-- Kolom Kiri: Form Informasi Dasar -->
      <div>
        <div class="form-group">
          <label class="form-label" for="fNama">Nama resep <span class="req">*</span></label>
          <input
            type="text"
            id="fNama"
            name="nama"
            class="input"
            placeholder="Contoh: Soto Ayam"
            value="<?= e($r['nama']) ?>"
            required
            maxlength="150"
          />
          <div class="form-error" id="errNama" style="display:none;">Nama resep wajib diisi</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="fKategori">Kategori <span class="req">*</span></label>
          <select id="fKategori" name="kategori_id" class="input" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= (int)$r['kategori_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                <?= e($c['nama']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="form-error" id="errKategori" style="display:none;">Kategori wajib dipilih</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="fPorsi">Porsi <span class="req">*</span></label>
          <input
            type="number"
            id="fPorsi"
            name="porsi"
            class="input"
            placeholder="4"
            min="1"
            value="<?= e($r['porsi']) ?>"
            required
          />
          <div class="form-error" id="errPorsi" style="display:none;">Porsi wajib diisi angka minimal 1</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="fWaktu">Waktu memasak (menit) <span class="req">*</span></label>
          <input
            type="number"
            id="fWaktu"
            name="waktu"
            class="input"
            placeholder="30"
            min="1"
            value="<?= e($r['waktu']) ?>"
            required
          />
          <div class="form-error" id="errWaktu" style="display:none;">Waktu memasak wajib diisi</div>
        </div>

        <div class="form-group">
          <label class="form-label" for="fDeskripsi">Deskripsi</label>
          <textarea
            id="fDeskripsi"
            name="deskripsi"
            class="input"
            rows="4"
            placeholder="Deskripsi singkat resep..."
          ><?= e($r['deskripsi']) ?></textarea>
        </div>

        <label class="checkbox-label">
          <input type="checkbox" name="favorit" value="1" <?= !empty($r['favorit']) ? 'checked' : '' ?> />
          Tandai sebagai favorit
        </label>
      </div>

      <!-- Kolom Kanan: Tabel Bahan & Langkah Memasak -->
      <div>
        <!-- Tabel Bahan -->
        <div style="margin-bottom:24px;">
          <label class="form-label" style="font-size:14px;margin-bottom:8px;">Bahan</label>
          <div class="table-wrap">
            <table class="table table-form" id="tableBahan">
              <thead>
                <tr>
                  <th>Nama bahan</th>
                  <th style="width:90px;">Jumlah</th>
                  <th style="width:90px;">Satuan</th>
                  <th style="width:60px;text-align:center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="ingredientsBody">
                <?php foreach ($ingredients as $b): ?>
                  <tr>
                    <td><input type="text" name="bahan_nama[]" placeholder="Ayam" value="<?= e($b['nama']) ?>" /></td>
                    <td><input type="text" name="bahan_jumlah[]" placeholder="500" value="<?= e($b['jumlah']) ?>" /></td>
                    <td><input type="text" name="bahan_satuan[]" placeholder="gram" value="<?= e($b['satuan']) ?>" /></td>
                    <td style="text-align:center;">
                      <button type="button" class="btn btn-sm btn-danger" onclick="hapusBarisBahan(this)">Hapus</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <button type="button" class="btn btn-primary" id="btnTambahBahan" style="margin-top:10px;">+ Tambah Bahan</button>
        </div>

        <!-- Tabel Langkah Memasak -->
        <div>
          <label class="form-label" style="font-size:14px;margin-bottom:8px;">Langkah memasak</label>
          <div class="table-wrap">
            <table class="table table-form" id="tableLangkah">
              <thead>
                <tr>
                  <th style="width:40px;text-align:center;">No</th>
                  <th>Instruksi</th>
                  <th style="width:60px;text-align:center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="stepsBody">
                <?php foreach ($steps as $idx => $s): ?>
                  <tr>
                    <td class="step-num" style="text-align:center;font-weight:600;"><?= $idx + 1 ?></td>
                    <td><textarea name="langkah[]" rows="2" placeholder="Rebus ayam hingga matang"><?= e($s['instruksi']) ?></textarea></td>
                    <td style="text-align:center;">
                      <button type="button" class="btn btn-sm btn-danger" onclick="hapusBarisLangkah(this)">Hapus</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <button type="button" class="btn btn-primary" id="btnTambahLangkah" style="margin-top:10px;">+ Tambah Langkah</button>
        </div>
      </div>
    </div>

    <!-- Tombol Simpan & Batal -->
    <div class="form-actions-bar">
      <button type="submit" class="btn btn-primary-solid" style="min-width:110px;">Simpan</button>
      <a class="btn" href="resep.php">Batal</a>
    </div>
  </form>

<?php include "footer.php"; ?>
