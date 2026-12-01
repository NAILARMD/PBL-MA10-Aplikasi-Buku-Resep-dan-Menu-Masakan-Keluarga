<?php
if (!isset($active)) {
    $active = "";
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($title ?? "Buku Resep Keluarga") ?> — Buku Resep Keluarga</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>

  <!-- ==================== TOPBAR ==================== -->
  <header class="topbar">
    <div class="topbar-left">
      <a href="beranda.php" class="brand-link">
        <div class="logo-box">
          <img src="assets/logo.png" alt="Logo PBL IF-MA10" />
        </div>
        <span class="app-title">Buku Resep Keluarga</span>
      </a>
    </div>

    <div class="topbar-center">
      <form action="resep.php" method="GET" class="search-box">
        <input
          type="text"
          name="q"
          class="search-input"
          placeholder="Cari resep (nama, kategori, bahan)..."
          value="<?= e($_GET['q'] ?? '') ?>"
          autocomplete="off"
        />
      </form>
    </div>

    <div class="topbar-right">
      <button type="button" class="btn" id="btnProfil">Profil ▾</button>
    </div>
  </header>

  <div class="layout">
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar">
      <div class="sidebar-label">MENU</div>
      <nav class="nav-menu">
        <a class="nav-item <?= $active === 'beranda' ? 'active' : '' ?>" href="beranda.php">Beranda</a>
        <a class="nav-item <?= $active === 'resep' ? 'active' : '' ?>" href="resep.php">Resep</a>
        <a class="nav-item <?= $active === 'rekap' ? 'active' : '' ?>" href="rekap.php">Rekap</a>
      </nav>
    </aside>

    <!-- ==================== CONTENT ==================== -->
    <main class="content">

      <?php if ($flash): ?>
        <div class="toast-banner <?= $flash['type'] === 'error' ? 'error' : '' ?>" id="notifikasiAlert">
          <span>Notifikasi: <?= e($flash['msg']) ?></span>
          <button type="button" onclick="document.getElementById('notifikasiAlert').remove()" style="background:none;border:none;cursor:pointer;font-size:16px;">×</button>
        </div>
      <?php endif; ?>
