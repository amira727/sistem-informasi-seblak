<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'restock') {
        $j = str_replace(',', '.', trim($_POST['jumlah'] ?? ''));
        if (is_numeric($j) && $j > 0) {
            $pdo->prepare('UPDATE bahan_baku SET stok = stok + ? WHERE id_bahan = ?')->execute([$j, $id]);
            flash('success', 'Stok bahan berhasil ditambah.');
        } else {
            flash('danger', 'Jumlah tambahan harus berupa angka lebih dari 0.');
        }
    } elseif ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM bahan_baku WHERE id_bahan = ?')->execute([$id]);
        flash('success', 'Bahan berhasil dihapus.');
    }
    pindah('/admin/bahan.php');
}

$dasar = 'SELECT b.*, ps.nama_pemasok, ps.no_hp FROM bahan_baku b JOIN pemasok ps ON b.id_pemasok = ps.id_pemasok';
$menipis = $pdo->query($dasar . ' WHERE b.stok < b.stok_minimum ORDER BY b.nama_bahan')->fetchAll();
$filter = $_GET['filter'] ?? '';
$daftar = $filter === 'menipis' ? $menipis : $pdo->query($dasar . ' ORDER BY b.nama_bahan')->fetchAll();

$judul = 'Stok Bahan';
require __DIR__ . '/../includes/header.php';
admin_menu('bahan.php');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h4 mb-0">Stok Bahan Baku</h1>
  <a class="btn btn-cabai" href="<?= BASE_URL ?>/admin/bahan_form.php">Tambah bahan</a>
</div>

<?php if ($menipis): ?>
<div class="alert alert-warning">
  <strong><?= count($menipis) ?> bahan perlu dibeli</strong> karena stoknya di bawah batas minimum:
  <ul class="mb-0 mt-1">
    <?php foreach ($menipis as $m): ?>
      <li><?= e($m['nama_bahan']) ?> (sisa <?= angka($m['stok']) ?> <?= e($m['satuan']) ?>, minimum <?= angka($m['stok_minimum']) ?>)
        &mdash; pemasok: <?= e($m['nama_pemasok']) ?>, <?= e($m['no_hp']) ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<div class="mb-3 d-flex gap-2">
  <a class="btn btn-sm <?= $filter === 'menipis' ? 'btn-outline-secondary' : 'btn-cabai' ?>" href="<?= BASE_URL ?>/admin/bahan.php">Semua bahan</a>
  <a class="btn btn-sm <?= $filter === 'menipis' ? 'btn-cabai' : 'btn-outline-secondary' ?>" href="<?= BASE_URL ?>/admin/bahan.php?filter=menipis">Stok menipis</a>
</div>

<div class="card"><div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead><tr><th>Bahan</th><th>Pemasok</th><th>Stok</th><th>Minimum</th><th>Harga beli</th><th>Status</th><th>Tambah stok</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar): ?><tr><td colspan="8" class="text-center text-muted py-4">Tidak ada bahan yang cocok dengan filter ini.</td></tr><?php endif; ?>
    <?php foreach ($daftar as $b): $tipis = (float)$b['stok'] < (float)$b['stok_minimum']; ?>
      <tr>
        <td><?= e($b['nama_bahan']) ?></td>
        <td><?= e($b['nama_pemasok']) ?></td>
        <td><?= angka($b['stok']) ?> <?= e($b['satuan']) ?></td>
        <td><?= angka($b['stok_minimum']) ?></td>
        <td><?= rupiah($b['harga_beli']) ?>/<?= e($b['satuan']) ?></td>
        <td><span class="badge <?= $tipis ? 'text-bg-danger' : 'text-bg-success' ?>"><?= $tipis ? 'Menipis' : 'Aman' ?></span></td>
        <td>
          <form method="post" class="d-flex gap-1">
            <input type="hidden" name="aksi" value="restock">
            <input type="hidden" name="id" value="<?= (int)$b['id_bahan'] ?>">
            <input name="jumlah" class="form-control form-control-sm" style="width:70px" placeholder="+ jumlah" aria-label="Jumlah tambahan">
            <button class="btn btn-sm btn-outline-secondary">Tambah</button>
          </form>
        </td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/admin/bahan_form.php?id=<?= (int)$b['id_bahan'] ?>">Ubah</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus bahan ini?')">
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= (int)$b['id_bahan'] ?>">
            <button class="btn btn-sm btn-outline-danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
