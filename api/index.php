<?php
require_once 'includes/auth.php';
require_once 'includes/fungsi.php';

$kategori = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$idk = (int)($_GET['kategori'] ?? 0);

$sql = "SELECT p.*, k.nama_kategori FROM produk p
        JOIN kategori k ON p.id_kategori = k.id_kategori
        WHERE p.status_produk = ?";
$par = ['Tersedia'];
if ($idk) { $sql .= ' AND p.id_kategori = ?'; $par[] = $idk; }
$cari = trim($_GET['q'] ?? '');
if ($cari !== '') { $sql .= ' AND p.nama_produk LIKE ?'; $par[] = '%' . $cari . '%'; }
$sql .= ' ORDER BY k.nama_kategori, p.nama_produk';
$q = $pdo->prepare($sql);
$q->execute($par);
$produk = $q->fetchAll();

// Pelanggan yang sudah login melihat tampilan aplikasi (sidebar, menu, ringkasan keranjang)
if (is_login() && !is_admin()) {
    require 'includes/menu_app.php';
    exit;
}

$judul = 'Menu';
$penuh = true;
require 'includes/header.php';
?>
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="lencana">Pedasnya kamu yang atur</span>
        <h1 class="display-5">Seblak, mie jebew, dan jajanan favorit. Pilih level pedasmu sendiri.</h1>
        <p class="lead my-3">Pesan online dari rumah, bayar Tunai, Transfer, atau QRIS, lalu kumpulkan poin di setiap pesanan.</p>
        <a class="btn btn-light btn-lg" href="#menu">Lihat menu</a>
        <?php if (!is_login()): ?><a class="btn btn-outline-light btn-lg ms-2" href="<?= BASE_URL ?>/register.php">Daftar sekarang</a><?php endif; ?>
      </div>
      <div class="col-lg-5 text-center"><div class="emoji" aria-hidden="true">🍜🧋🍢</div></div>
    </div>
  </div>
</section>

<section class="container py-4 keunggulan">
  <div class="row g-3 text-center">
    <div class="col-md-4"><div class="card p-3 h-100"><div class="ikon">🌶️</div><div class="fw-bold">Level pedas 1 sampai 5</div><div class="small text-muted">Seblak dan mie jebew bisa dipesan sesuai tingkat pedasmu.</div></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><div class="ikon">📲</div><div class="fw-bold">Pesan online dengan mudah</div><div class="small text-muted">Pilih menu, masukkan keranjang, dan checkout dalam beberapa langkah.</div></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><div class="ikon">⭐</div><div class="fw-bold">Kumpulkan poin</div><div class="small text-muted">Setiap Rp10.000 belanja mendapat 1 poin loyalitas.</div></div></div>
  </div>
</section>

<section class="container pb-2" id="menu">
  <h2 class="judul-menu">Menu <?= e(NAMA_USAHA) ?></h2>
  <form method="get" class="cari" action="<?= BASE_URL ?>/index.php#menu">
    <?php if ($idk): ?><input type="hidden" name="kategori" value="<?= (int)$idk ?>"><?php endif; ?>
    <input name="q" value="<?= e($cari) ?>" placeholder="Cari menu..." aria-label="Cari menu">
    <button>Cari</button>
  </form>
  <div class="chips">
    <a class="chip <?= $idk ? '' : 'on' ?>" href="<?= BASE_URL ?>/index.php#menu">Semua</a>
    <?php foreach ($kategori as $k): ?>
      <a class="chip <?= $idk === (int)$k['id_kategori'] ? 'on' : '' ?>" href="<?= BASE_URL ?>/index.php?kategori=<?= (int)$k['id_kategori'] ?>#menu"><?= e($k['nama_kategori']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if (!$produk): ?>
    <div class="card p-4">Menu tidak ditemukan. Coba kata kunci atau kategori lain.</div>
  <?php else: ?>
  <div class="grid-produk">
    <?php foreach ($produk as $p): ?>
      <div class="kartu">
        <?= gambar_produk_html($p) ?>
        <div class="baris"><span class="nama"><?= e($p['nama_produk']) ?></span><span class="harga"><?= rupiah($p['harga']) ?></span></div>
        <div class="ket"><?= e($p['nama_kategori']) ?></div>
        <?php if (!is_login()): ?>
          <div class="aksi"><a class="btn-tambah" href="<?= BASE_URL ?>/login.php">Masuk untuk memesan</a></div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<section class="container py-5">
  <h2 class="h4 mb-3 text-center">Cara memesan</h2>
  <div class="row g-3 text-center">
    <?php foreach ([['1', 'Daftar atau masuk', 'Buat akun pelanggan dalam semenit.'], ['2', 'Pilih menu', 'Tentukan jumlah dan level pedas.'], ['3', 'Checkout', 'Pilih Tunai, Transfer, atau QRIS.'], ['4', 'Pantau pesanan', 'Lihat statusnya di halaman Pesanan Saya.']] as $l): ?>
      <div class="col-6 col-md-3"><div class="card p-3 h-100">
        <div class="langkah"><?= $l[0] ?></div>
        <div class="fw-bold"><?= $l[1] ?></div><div class="small text-muted"><?= $l[2] ?></div>
      </div></div>
    <?php endforeach; ?>
  </div>
</section>
<?php require 'includes/footer.php'; ?>
