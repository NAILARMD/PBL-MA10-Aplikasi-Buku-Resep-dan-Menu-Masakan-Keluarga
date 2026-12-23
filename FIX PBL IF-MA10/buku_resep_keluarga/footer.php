<footer class="footer">
    Dibuat untuk menyimpan resep terbaik keluarga <span>♥</span>
</footer>
</main>
</div>
<script>
function tambahBahan() {
    const baris = document.createElement('div');
    baris.className = 'ingredient-row';
    baris.innerHTML = `
        <input name="bahan[]" placeholder="Nama bahan">
        <input name="jumlah[]" type="number" step="0.01" min="0" placeholder="Jumlah">
        <input name="satuan[]" placeholder="Satuan">
        <button type="button" class="remove" aria-label="Hapus bahan">×</button>
    `;
    baris.querySelector('.remove').addEventListener('click', function () {
        baris.remove();
    });
    document.getElementById('daftar-bahan').appendChild(baris);
}

function tambahLangkah() {
    const baris = document.createElement('div');
    baris.className = 'step-row';
    baris.innerHTML = `
        <span class="step-number"></span>
        <textarea name="langkah[]" rows="2" placeholder="Instruksi memasak"></textarea>
        <button type="button" class="remove" aria-label="Hapus langkah">×</button>
    `;
    baris.querySelector('.remove').addEventListener('click', function () {
        baris.remove();
        urutkanLangkah();
    });
    document.getElementById('daftar-langkah').appendChild(baris);
    urutkanLangkah();
}

function urutkanLangkah() {
    document.querySelectorAll('#daftar-langkah .step-number').forEach(function (nomor, index) {
        nomor.textContent = index + 1;
    });
}

function ubahKategori(id, tombol) {
    const namaBaru = window.prompt('Nama kategori:', tombol.dataset.nama);
    if (namaBaru === null || namaBaru.trim() === '') return;

    const form = document.createElement('form');
    form.method = 'post';
    form.action = 'ubah_kategori.php';
    form.innerHTML = '<input name="id"><input name="nama">';
    form.elements.namedItem('id').value = id;
    form.elements.namedItem('nama').value = namaBaru.trim();
    document.body.appendChild(form);
    form.submit();
}
</script>
</body>
</html>
