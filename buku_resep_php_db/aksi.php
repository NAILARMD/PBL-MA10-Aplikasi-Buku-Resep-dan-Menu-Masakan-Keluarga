<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")) {
    http_response_code(403);
    exit("Permintaan tidak valid.");
}

$action = $_POST["action"] ?? "";
$id     = (int)($_POST["id"] ?? 0);

try {
    // ------------------ SIMPAN KATEGORI ------------------
    if ($action === "kategori_simpan") {
        $nama = trim($_POST["nama"] ?? "");
        if ($nama === "") {
            throw new Exception("Nama kategori wajib diisi.");
        }

        if ($id > 0) {
            $s = $db->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
            $s->execute([$nama, $id]);
        } else {
            $s = $db->prepare("INSERT INTO kategori (nama) VALUES (?)");
            $s->execute([$nama]);
        }

        flash("Data berhasil disimpan.");
        go("beranda.php");
    }

    // ------------------ HAPUS KATEGORI ------------------
    if ($action === "kategori_hapus") {
        $s = $db->prepare("SELECT COUNT(*) FROM resep WHERE kategori_id = ?");
        $s->execute([$id]);
        if ((int)$s->fetchColumn() > 0) {
            throw new Exception("Kategori masih digunakan oleh resep dan tidak dapat dihapus.");
        }

        $s = $db->prepare("DELETE FROM kategori WHERE id = ?");
        $s->execute([$id]);

        flash("Data berhasil dihapus.");
        go("beranda.php");
    }

    // ------------------ TOGGLE FAVORIT ------------------
    if ($action === "favorit") {
        $s = $db->prepare("UPDATE resep SET favorit = 1 - favorit WHERE id = ?");
        $s->execute([$id]);

        flash("Status favorit berhasil diperbarui.");
        $back = $_POST["back"] ?? "resep";
        if ($back === "detail") {
            go("detail.php?id=" . $id);
        } elseif ($back === "beranda") {
            go("beranda.php");
        } else {
            go("resep.php");
        }
    }

    // ------------------ HAPUS RESEP ------------------
    if ($action === "resep_hapus") {
        $s = $db->prepare("DELETE FROM resep WHERE id = ?");
        $s->execute([$id]);

        flash("Data berhasil dihapus.");
        go("resep.php");
    }

    // ------------------ SIMPAN RESEP (TAMBAH / UBAH) ------------------
    if ($action === "resep_simpan") {
        $nama      = trim($_POST["nama"] ?? "");
        $kategori  = (int)($_POST["kategori_id"] ?? 0);
        $porsi     = filter_var($_POST["porsi"] ?? "", FILTER_VALIDATE_INT);
        $waktu     = filter_var($_POST["waktu"] ?? "", FILTER_VALIDATE_INT);
        $deskripsi = trim($_POST["deskripsi"] ?? "");

        if (!$nama || !$kategori || !$porsi || $porsi < 1 || !$waktu || $waktu < 1) {
            throw new Exception("Nama resep, kategori, porsi, dan waktu wajib diisi.");
        }

        $s = $db->prepare("SELECT COUNT(*) FROM kategori WHERE id = ?");
        $s->execute([$kategori]);
        if (!$s->fetchColumn()) {
            throw new Exception("Kategori yang dipilih tidak valid.");
        }

        // Ambil data bahan dinamis
        $names   = $_POST["bahan_nama"] ?? [];
        $amounts = $_POST["bahan_jumlah"] ?? [];
        $units   = $_POST["bahan_satuan"] ?? [];
        $ingredients = [];
        foreach ($names as $i => $name) {
            $name   = trim($name);
            $amount = trim($amounts[$i] ?? "");
            $unit   = trim($units[$i] ?? "");
            if ($name !== "" || $amount !== "" || $unit !== "") {
                $ingredients[] = [$name, $amount, $unit];
            }
        }

        // Ambil data langkah dinamis
        $steps = [];
        foreach ($_POST["langkah"] ?? [] as $step) {
            $step = trim($step);
            if ($step !== "") {
                $steps[] = $step;
            }
        }

        $db->beginTransaction();

        $favorit = isset($_POST["favorit"]) ? 1 : 0;

        if ($id > 0) {
            $s = $db->prepare(
                "UPDATE resep SET nama = ?, kategori_id = ?, porsi = ?, waktu = ?, deskripsi = ?, favorit = ? WHERE id = ?"
            );
            $s->execute([$nama, $kategori, $porsi, $waktu, $deskripsi, $favorit, $id]);

            // Hapus relasi lama
            $db->prepare("DELETE FROM bahan WHERE resep_id = ?")->execute([$id]);
            $db->prepare("DELETE FROM langkah WHERE resep_id = ?")->execute([$id]);
        } else {
            $s = $db->prepare(
                "INSERT INTO resep (nama, kategori_id, porsi, waktu, deskripsi, favorit) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $s->execute([$nama, $kategori, $porsi, $waktu, $deskripsi, $favorit]);
            $id = (int)$db->lastInsertId();
        }

        // Simpan bahan
        $bStmt = $db->prepare("INSERT INTO bahan (resep_id, nama, jumlah, satuan) VALUES (?, ?, ?, ?)");
        foreach ($ingredients as $row) {
            $bStmt->execute(array_merge([$id], $row));
        }

        // Simpan langkah
        $lStmt = $db->prepare("INSERT INTO langkah (resep_id, urutan, instruksi) VALUES (?, ?, ?)");
        foreach ($steps as $idx => $instruksi) {
            $lStmt->execute([$id, $idx + 1, $instruksi]);
        }

        $db->commit();
        flash("Data berhasil disimpan.");
        go("detail.php?id=" . $id);
    }

    throw new Exception("Aksi tidak valid.");
} catch (Throwable $ex) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    $msg = $ex->getMessage();
    flash($msg, "error");

    if ($action === "resep_simpan") {
        $_SESSION["form_data"] = $_POST;
        go("form_resep.php" . ($id > 0 ? "?id=" . $id : ""));
    }

    go(in_array($action, ["kategori_simpan", "kategori_hapus"], true) ? "beranda.php" : "resep.php");
}
