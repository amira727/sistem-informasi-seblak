<?php
require_once __DIR__ . '/auth.php';
$judul = $judul ?? 'Beranda';
$penuh = $penuh ?? false;   // true = isi halaman memakai lebar penuh (beranda)
$jml_keranjang = array_sum(array_column($_SESSION['keranjang'] ?? [], 'jumlah'));
// Halaman di folder /admin/ untuk admin memakai kerangka sidebar
$pakai_sidebar = is_admin() && strpos(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/admin/') !== false;
if ($pakai_sidebar) { require __DIR__ . '/admin_atas.php'; return; }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | <?= e(NAMA_USAHA) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/tema.css?v=<?= @filemtime(__DIR__ . '/../assets/tema.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-md">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">🌶️ <?= e(NAMA_USAHA) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-md-center">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php#menu">Menu</a></li>
        <?php if (is_admin()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/index.php">Dashboard Admin</a></li>
        <?php elseif (is_login()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/keranjang.php">🛒 Keranjang<?= $jml_keranjang ? " ($jml_keranjang)" : '' ?></a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pesanan_saya.php">Pesanan Saya</a></li>
        <?php endif; ?>
        <?php if (is_login()): ?>
          <li class="nav-item"><span class="nav-link">Halo, <?= e($_SESSION['user']['username']) ?></span></li>
          <li class="nav-item"><a class="btn btn-sm btn-outline-secondary ms-md-2" href="<?= BASE_URL ?>/logout.php">Keluar</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Masuk</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-cabai ms-md-2" href="<?= BASE_URL ?>/register.php">Daftar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main<?= $penuh ? '' : ' class="container py-4"' ?>>
<?php if (!empty($_SESSION['flash'])): [$tipe, $pesan] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <?= $penuh ? '<div class="container pt-3">' : '' ?><div class="alert alert-<?= e($tipe) ?>"><?= e($pesan) ?></div><?= $penuh ? '</div>' : '' ?>
<?php endif; ?>
