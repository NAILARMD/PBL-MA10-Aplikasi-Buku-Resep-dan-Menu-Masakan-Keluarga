<?php
session_start();
include 'koneksi.php';
include 'functions.php';
$id=(int)($_GET['id']??0);
$data=['nama'=>'','kategori_id'=>'','porsi'=>4,'waktu_menit'=>30,'deskripsi'=>'','favorit'=>0];
$bahan=[];
$langkah=[];
if($id)  {
    $data=ambil_resep($id)?:$data;
    $bahan=query("SELECT * FROM bahan WHERE resep_id=$id ORDER BY urutan,id");
    $langkah=query("SELECT * FROM langkah WHERE resep_id=$id ORDER BY nomor,id");
}
$kategori=ambil_kategori();
$halaman='resep';
$judul_halaman=$id?'Ubah Resep':'Tambah Resep';
include 'header.php';
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">RESEP KELUARGA</div>
        <h1>
            <?=$id?'Ubah resep':'Resep baru'?>
        </h1>
        <p>Catat bahan dan langkahnya, agar mudah dimasak kembali.</p>
    </div>
</div>
<form action="<?=$id?'ubah_resep.php':'tambah_resep.php'?>" method="post" class="form-main">
<input type="hidden" name="id" value="<?=$id?>">
<section class="panel">
    <h2>Informasi resep</h2>
    <label class="field">Nama resep *<input name="nama" required value="<?=e($data['nama'])?>" placeholder="Contoh: Soto Ayam">
</label>
<label class="field">Kategori *<select name="kategori_id" required>
        <option value="">Pilih kategori</option>
        <?php
while($k=mysqli_fetch_assoc($kategori))  {
?>
        <option value="<?=$k['id']?>" <?=$data['kategori_id']==$k['id']?'selected':''?>>
        <?=e($k['nama'])?>
    </option>
    <?php
}
?>
</select>
</label>
<div class="two-fields">
    <label class="field">Porsi<input type="number" min="1" name="porsi" value="<?=$data['porsi']?>" required>
</label>
<label class="field">Waktu (menit)<input type="number" min="1" name="waktu_menit" value="<?=$data['waktu_menit']?>" required>
</label>
</div>
<label class="field">Deskripsi<textarea name="deskripsi" rows="4" placeholder="Deskripsi singkat resep..."><?=e($data['deskripsi'])?></textarea>
</label>
<label class="check">
    <input type="checkbox" name="favorit" <?=$data['favorit']?'checked':''?>> Tandai sebagai favorit</label>
</section>
<div class="panel-stack">
    <section class="panel">
        <div class="panel-title">
            <h2>Bahan-bahan</h2>
            <button type="button" class="btn btn-soft btn-small" onclick="tambahBahan()">＋ Tambah bahan</button>
        </div>
        <div id="daftar-bahan">
            <?php
if($bahan&&mysqli_num_rows($bahan))  {
    while($b=mysqli_fetch_assoc($bahan))  {
?>
            <div class="ingredient-row">
                <input name="bahan[]" value="<?=e($b['nama'])?>" placeholder="Nama bahan">
                <input name="jumlah[]" type="number" step="0.01" value="<?=$b['jumlah']?>" placeholder="Jumlah">
                <input name="satuan[]" value="<?=e($b['satuan'])?>" placeholder="Satuan">
                <button type="button" class="remove" onclick="this.parentElement.remove()">×</button>
            </div>
            <?php
}
}
else  {
?>
            <div class="ingredient-row">
                <input name="bahan[]" placeholder="Nama bahan">
                <input name="jumlah[]" type="number" step="0.01" placeholder="Jumlah">
                <input name="satuan[]" placeholder="Satuan">
                <button type="button" class="remove" onclick="this.parentElement.remove()">×</button>
            </div>
            <?php
}
?>
        </div>
    </section>
    <section class="panel">
        <div class="panel-title">
            <h2>Langkah memasak</h2>
            <button type="button" class="btn btn-soft btn-small" onclick="tambahLangkah()">＋ Tambah langkah</button>
        </div>
        <div id="daftar-langkah">
            <?php
if($langkah&&mysqli_num_rows($langkah))  {
    while($l=mysqli_fetch_assoc($langkah))  {
?>
            <div class="step-row">
                <span class="step-number">
                    <?=$l['nomor']?>
                </span>
                <textarea name="langkah[]" rows="2" placeholder="Instruksi memasak"><?=e($l['instruksi'])?></textarea>
                <button type="button" class="remove" onclick="this.parentElement.remove();urutkanLangkah()">×</button>
            </div>
            <?php
}
}
else  {
?>
            <div class="step-row">
                <span class="step-number">1</span>
                <textarea name="langkah[]" rows="2" placeholder="Instruksi memasak">
                </textarea>
                <button type="button" class="remove" onclick="this.parentElement.remove();urutkanLangkah()">×</button>
            </div>
            <?php
}
?>
        </div>
    </section>
</div>
<div class="form-actions">
    <button class="btn btn-primary">Simpan resep</button>
    <a class="btn btn-soft" href="resep.php">Batal</a>
</div>
</form>
<?php
include 'footer.php';
?>
