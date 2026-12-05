<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
wajib_admin();

$jumlah = [
  "Produk"    => $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn(),
  "Pelanggan" => $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn(),
  "Pesanan"   => $pdo->query("SELECT COUNT(*) FROM pesanan")->fetchColumn(),
  "Bahan menipis" => $pdo->query("SELECT COUNT(*) FROM bahan_baku WHERE stok < stok_minimum")->fetchColumn(),
];

$judul = "Dashboard Admin";
require __DIR__ . "/../includes/header.php";
admin_menu("index.php");
?>
<h1 class="h4 mb-3">Dashboard Admin</h1>
<div class="row g-3">
  <?php foreach ($jumlah as $label => $n): ?>
    <div class="col-6 col-md-3">
      <div class="card p-3"><div class="text-muted small"><?= e($label) ?></div><div class="h3 mb-0"><?= (int)$n ?></div></div>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
