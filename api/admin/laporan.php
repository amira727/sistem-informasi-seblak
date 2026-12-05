<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

function tgl_valid($t) {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
}
function ambil($pdo, $sql, $par) {
    $q = $pdo->prepare($sql);
    $q->execute($par);
    return $q->fetchAll();
}

// Periode bawaan: dari pesanan pertama sampai pesanan terakhir
$rentang = $pdo->query('SELECT MIN(tanggal) AS a, MAX(tanggal) AS b FROM pesanan')->fetch();
$dari = $rentang['a'] ?: date('Y-m-d');
$sampai = $rentang['b'] ?: date('Y-m-d');

if (isset($_GET['dari'], $_GET['sampai'])) {
    if (!tgl_valid($_GET['dari']) || !tgl_valid($_GET['sampai'])) {
        flash('danger', 'Format tanggal tidak valid.');
    } elseif ($_GET['dari'] > $_GET['sampai']) {
        flash('danger', 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
    } else {
        $dari = $_GET['dari'];
        $sampai = $_GET['sampai'];
    }
}

// Hanya pesanan yang sudah lunas dan tidak dibatalkan yang dihitung sebagai penjualan
$w = "p.tanggal BETWEEN ? AND ? AND p.status_bayar = 'Lunas' AND p.status_pesanan <> 'Dibatalkan'";
$par = [$dari, $sampai];
$dtl = 'FROM detail_pesanan d JOIN pesanan p ON d.id_pesanan = p.id_pesanan';

$r = ambil($pdo, "SELECT COUNT(*) AS jml, COALESCE(SUM(p.total), 0) AS tot FROM pesanan p WHERE $w", $par)[0];
$item = ambil($pdo, "SELECT COALESCE(SUM(d.jumlah), 0) AS n $dtl WHERE $w", $par)[0]['n'];
$rata = $r['jml'] > 0 ? $r['tot'] / $r['jml'] : 0;

$hari = ambil($pdo, "SELECT p.tanggal, COUNT(*) AS jml, SUM(p.total) AS tot FROM pesanan p WHERE $w GROUP BY p.tanggal ORDER BY p.tanggal", $par);
$produk = ambil($pdo, "SELECT pr.nama_produk, k.nama_kategori, SUM(d.jumlah) AS terjual, SUM(d.subtotal) AS pendapatan
    $dtl JOIN produk pr ON d.id_produk = pr.id_produk JOIN kategori k ON pr.id_kategori = k.id_kategori
    WHERE $w GROUP BY pr.id_produk, pr.nama_produk, k.nama_kategori ORDER BY terjual DESC, pr.nama_produk LIMIT 10", $par);
$kategori = ambil($pdo, "SELECT k.nama_kategori, SUM(d.jumlah) AS terjual, SUM(d.subtotal) AS pendapatan
    $dtl JOIN produk pr ON d.id_produk = pr.id_produk JOIN kategori k ON pr.id_kategori = k.id_kategori
    WHERE $w GROUP BY k.id_kategori, k.nama_kategori ORDER BY pendapatan DESC", $par);
$level = ambil($pdo, "SELECT d.level_pedas, SUM(d.jumlah) AS porsi $dtl WHERE $w AND d.level_pedas <> '-'
    GROUP BY d.level_pedas ORDER BY porsi DESC, d.level_pedas", $par);
$pelanggan = ambil($pdo, "SELECT pl.nama, COUNT(*) AS jml, SUM(p.total) AS tot FROM pesanan p
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan WHERE $w
    GROUP BY pl.id_pelanggan, pl.nama ORDER BY tot DESC LIMIT 5", $par);
$maks = $hari ? max(array_column($hari, 'tot')) : 1;

$judul = 'Laporan Penjualan';
require __DIR__ . '/../includes/header.php';
admin_menu('laporan.php');
?>
<style>@media print { .navbar, .nav-pills, .no-print, footer { display: none !important; } body { background: #fff; } }</style>
<h1 class="h4 mb-3">Laporan Penjualan</h1>

<form method="get" class="row g-2 align-items-end mb-3 no-print">
  <div class="col-auto"><label class="form-label mb-0 small">Dari tanggal</label>
    <input type="date" class="form-control" name="dari" value="<?= e($dari) ?>"></div>
  <div class="col-auto"><label class="form-label mb-0 small">Sampai tanggal</label>
    <input type="date" class="form-control" name="sampai" value="<?= e($sampai) ?>"></div>
  <div class="col-auto"><button class="btn btn-cabai">Tampilkan</button>
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak laporan</button></div>
</form>
<p class="text-muted small">Periode <?= e($dari) ?> sampai <?= e($sampai) ?>. Yang dihitung hanya pesanan berstatus Lunas dan tidak dibatalkan.</p>

<?php if ($r['jml'] == 0): ?>
  <div class="card p-4">Belum ada penjualan lunas pada periode ini. Ubah rentang tanggal atau ubah status pembayaran pesanan menjadi Lunas.</div>
<?php else: ?>
<div class="row g-3 mb-4">
  <?php foreach (['Total penjualan' => rupiah($r['tot']), 'Jumlah pesanan' => (int)$r['jml'],
                  'Rata-rata per pesanan' => rupiah($rata), 'Item terjual' => (int)$item] as $lbl => $val): ?>
    <div class="col-6 col-md-3"><div class="card p-3"><div class="text-muted small"><?= e($lbl) ?></div><div class="h4 mb-0"><?= $val ?></div></div></div>
  <?php endforeach; ?>
</div>

<h2 class="h5">Penjualan per hari</h2>
<div class="card mb-4"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Total</th><th style="width:40%"></th></tr></thead>
  <tbody>
  <?php foreach ($hari as $h): ?>
    <tr><td><?= e($h['tanggal']) ?></td><td><?= (int)$h['jml'] ?></td><td><?= rupiah($h['tot']) ?></td>
      <td><div style="background:#b71c1c;height:8px;border-radius:4px;width:<?= round($h['tot'] / $maks * 100) ?>%"></div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>

<div class="row g-4">
  <div class="col-lg-7">
    <h2 class="h5">Produk terlaris</h2>
    <div class="card mb-4"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>No</th><th>Produk</th><th>Kategori</th><th>Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
      <tbody>
      <?php foreach ($produk as $i => $p): ?>
        <tr><td><?= $i + 1 ?></td><td><?= e($p['nama_produk']) ?></td><td><?= e($p['nama_kategori']) ?></td>
          <td><?= (int)$p['terjual'] ?></td><td class="text-end"><?= rupiah($p['pendapatan']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
  <div class="col-lg-5">
    <h2 class="h5">Penjualan per kategori</h2>
    <div class="card mb-4"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Kategori</th><th>Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
      <tbody>
      <?php foreach ($kategori as $k): ?>
        <tr><td><?= e($k['nama_kategori']) ?></td><td><?= (int)$k['terjual'] ?></td><td class="text-end"><?= rupiah($k['pendapatan']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <h2 class="h5">Level pedas favorit</h2>
    <div class="card mb-4"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Level pedas</th><th>Porsi dipesan</th></tr></thead>
      <tbody>
      <?php if (!$level): ?><tr><td colspan="2" class="text-muted">Belum ada pesanan dengan level pedas.</td></tr><?php endif; ?>
      <?php foreach ($level as $l): ?><tr><td><?= e($l['level_pedas']) ?></td><td><?= (int)$l['porsi'] ?></td></tr><?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
  <div class="col-lg-7">
    <h2 class="h5">Pelanggan dengan belanja terbesar</h2>
    <div class="card mb-4"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Pelanggan</th><th>Pesanan</th><th class="text-end">Total belanja</th></tr></thead>
      <tbody>
      <?php foreach ($pelanggan as $p): ?>
        <tr><td><?= e($p['nama']) ?></td><td><?= (int)$p['jml'] ?></td><td class="text-end"><?= rupiah($p['tot']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></div>
  </div>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
