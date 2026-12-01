// =========================================================
// Buku Resep Keluarga — app.js
// Interaksi Modal, Form Dinamis Bahan & Langkah, Validasi
// =========================================================

// Modal Profil
(function () {
  var btnProfil = document.getElementById("btnProfil");
  var modalProfil = document.getElementById("modalProfil");
  var btnTutupProfil = document.getElementById("btnTutupProfil");

  if (btnProfil && modalProfil) {
    btnProfil.addEventListener("click", function () {
      modalProfil.hidden = false;
    });
  }
  if (btnTutupProfil && modalProfil) {
    btnTutupProfil.addEventListener("click", function () {
      modalProfil.hidden = true;
    });
  }
  if (modalProfil) {
    modalProfil.addEventListener("click", function (e) {
      if (e.target === modalProfil) {
        modalProfil.hidden = true;
      }
    });
  }
})();

// Modal Tambah / Edit Kategori
function bukaModalKategori(id, nama) {
  var modal = document.getElementById("modalKategori");
  var fId = document.getElementById("katId");
  var fNama = document.getElementById("katNama");
  var title = document.getElementById("modalKategoriTitle");

  if (modal) {
    fId.value = id || "";
    fNama.value = nama || "";
    if (title) {
      title.textContent = id ? "Edit Kategori" : "Tambah Kategori";
    }
    modal.hidden = false;
    fNama.focus();
  }
}

function tutupModalKategori() {
  var modal = document.getElementById("modalKategori");
  if (modal) modal.hidden = true;
}

var btnTambahKategori = document.getElementById("btnTambahKategori");
if (btnTambahKategori) {
  btnTambahKategori.addEventListener("click", function () {
    bukaModalKategori("", "");
  });
}

var modalKategori = document.getElementById("modalKategori");
if (modalKategori) {
  modalKategori.addEventListener("click", function (e) {
    if (e.target === modalKategori) {
      modalKategori.hidden = true;
    }
  });
}

// Tambah & Hapus Bahan pada Form Resep
var btnTambahBahan = document.getElementById("btnTambahBahan");
var ingredientsBody = document.getElementById("ingredientsBody");

if (btnTambahBahan && ingredientsBody) {
  btnTambahBahan.addEventListener("click", function () {
    var tr = document.createElement("tr");
    tr.innerHTML =
      '<td><input type="text" name="bahan_nama[]" placeholder="Nama bahan" /></td>' +
      '<td><input type="text" name="bahan_jumlah[]" placeholder="Jumlah" /></td>' +
      '<td><input type="text" name="bahan_satuan[]" placeholder="Satuan" /></td>' +
      '<td style="text-align:center;"><button type="button" class="btn btn-sm btn-danger" onclick="hapusBarisBahan(this)">Hapus</button></td>';
    ingredientsBody.appendChild(tr);
  });
}

function hapusBarisBahan(btn) {
  var tr = btn.closest("tr");
  if (tr) tr.remove();
}

// Tambah & Hapus Langkah pada Form Resep
var btnTambahLangkah = document.getElementById("btnTambahLangkah");
var stepsBody = document.getElementById("stepsBody");

function updateNomorLangkah() {
  var nums = document.querySelectorAll("#stepsBody .step-num");
  nums.forEach(function (td, i) {
    td.textContent = i + 1;
  });
}

if (btnTambahLangkah && stepsBody) {
  btnTambahLangkah.addEventListener("click", function () {
    var tr = document.createElement("tr");
    tr.innerHTML =
      '<td class="step-num" style="text-align:center;font-weight:600;"></td>' +
      '<td><textarea name="langkah[]" rows="2" placeholder="Tuliskan instruksi..."></textarea></td>' +
      '<td style="text-align:center;"><button type="button" class="btn btn-sm btn-danger" onclick="hapusBarisLangkah(this)">Hapus</button></td>';
    stepsBody.appendChild(tr);
    updateNomorLangkah();
  });
}

function hapusBarisLangkah(btn) {
  var tr = btn.closest("tr");
  if (tr) {
    tr.remove();
    updateNomorLangkah();
  }
}

// Validasi Form Resep (Sesuai catatan wireframe)
var recipeForm = document.getElementById("recipeForm");
if (recipeForm) {
  recipeForm.addEventListener("submit", function (e) {
    var valid = true;

    var nama = document.getElementById("fNama");
    var errNama = document.getElementById("errNama");
    if (!nama.value.trim()) {
      valid = false;
      if (errNama) errNama.style.display = "block";
      nama.style.borderColor = "#dc2626";
    } else {
      if (errNama) errNama.style.display = "none";
      nama.style.borderColor = "";
    }

    var kat = document.getElementById("fKategori");
    var errKat = document.getElementById("errKategori");
    if (!kat.value) {
      valid = false;
      if (errKat) errKat.style.display = "block";
      kat.style.borderColor = "#dc2626";
    } else {
      if (errKat) errKat.style.display = "none";
      kat.style.borderColor = "";
    }

    var porsi = document.getElementById("fPorsi");
    var errPorsi = document.getElementById("errPorsi");
    if (!porsi.value || parseInt(porsi.value, 10) < 1) {
      valid = false;
      if (errPorsi) errPorsi.style.display = "block";
      porsi.style.borderColor = "#dc2626";
    } else {
      if (errPorsi) errPorsi.style.display = "none";
      porsi.style.borderColor = "";
    }

    var waktu = document.getElementById("fWaktu");
    var errWaktu = document.getElementById("errWaktu");
    if (!waktu.value || parseInt(waktu.value, 10) < 1) {
      valid = false;
      if (errWaktu) errWaktu.style.display = "block";
      waktu.style.borderColor = "#dc2626";
    } else {
      if (errWaktu) errWaktu.style.display = "none";
      waktu.style.borderColor = "";
    }

    if (!valid) {
      e.preventDefault();
    }
  });
}

// Auto-dismiss notifikasi toast banner setelah 3 detik
(function () {
  var alert = document.getElementById("notifikasiAlert");
  if (alert) {
    setTimeout(function () {
      if (alert) {
        alert.style.transition = "opacity 0.4s ease";
        alert.style.opacity = "0";
        setTimeout(function () {
          alert.remove();
        }, 400);
      }
    }, 3000);
  }
})();
