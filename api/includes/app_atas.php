<?php
// Kerangka tampilan pelanggan setelah login: sidebar di kiri, isi halaman di kanan.
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/fungsi.php';
$judul = $judul ?? 'Menu';
$aktif = $aktif ?? 'menu';
$idp = (int)($_SESSION['user']['id_pelanggan'] ?? 0);
$qs = $pdo->prepare("SELECT COUNT(*) FROM pesanan WHERE id_pelanggan = ? AND status_pesanan IN ('Menunggu','Diproses','Dikirim')");
$qs->execute([$idp]);
$n_aktif = (int)$qs->fetchColumn();
$qp = $pdo->prepare('SELECT poin FROM pelanggan WHERE id_pelanggan = ?');
$qp->execute([$idp]);
$poin = (int)$qp->fetchColumn();
$jml_keranjang = array_sum(array_column($_SESSION['keranjang'] ?? [], 'jumlah'));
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
<body class="app-bg">
<div class="app-shell">
  <div class="side-backdrop"></div>
  <aside class="app-side">
    <a class="merek" href="<?= BASE_URL ?>/index.php">🌶️ <?= e(NAMA_USAHA) ?></a>
    <a class="navi <?= $aktif === 'menu' ? 'aktif' : '' ?>" href="<?= BASE_URL ?>/index.php">🍜 Menu</a>
    <a class="navi <?= $aktif === 'keranjang' ? 'aktif' : '' ?>" href="<?= BASE_URL ?>/keranjang.php">🛒 Keranjang<?php if ($jml_keranjang): ?><span class="lencana"><?= $jml_keranjang ?></span><?php endif; ?></a>
    <a class="navi <?= $aktif === 'pesanan' ? 'aktif' : '' ?>" href="<?= BASE_URL ?>/pesanan_saya.php">🧾 Pesanan Saya<?php if ($n_aktif): ?><span class="lencana"><?= $n_aktif ?></span><?php endif; ?></a>
    <a class="navi <?= $aktif === 'riwayat' ? 'aktif' : '' ?>" href="<?= BASE_URL ?>/pesanan_saya.php?tab=riwayat">🕘 Riwayat</a>
    <div class="kartu-poin">⭐ Poin loyalitas<div class="fw-bold fs-5"><?= $poin ?></div>
      <small class="text-muted">Halo, <?= e($_SESSION['user']['username']) ?></small></div>
    <a class="navi mt-2" href="<?= BASE_URL ?>/logout.php">↩️ Keluar</a>
  </aside>
  <div class="app-main">
    <div class="app-topbar">
      <button type="button" class="btn-side" id="toggleSide" aria-label="Tampilkan atau sembunyikan menu" aria-expanded="false">☰</button>
      <span class="topbar-judul">🌶️ <?= e(NAMA_USAHA) ?></span>
      <div class="topbar-nama"><span class="nm">Halo, <?= e($_SESSION['user']['username']) ?></span>
        <a class="topbar-cart" href="<?= BASE_URL ?>/keranjang.php" aria-label="Keranjang">🛒<?php if ($jml_keranjang): ?><span class="lencana"><?= $jml_keranjang ?></span><?php endif; ?></a></div>
    </div>
<?php if (!empty($_SESSION['flash'])): [$tipe, $pesan] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($tipe) ?>"><?= e($pesan) ?></div>
<?php endif; ?>
