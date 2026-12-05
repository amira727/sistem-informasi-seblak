<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = (int)$_POST['hapus'];
    $pakai = $pdo->prepare('SELECT COUNT(*) FROM bahan_baku WHERE id_pemasok = ?');
    $pakai->execute([$id]);
    if ($pakai->fetchColumn() > 0) {
        flash('warning', 'Pemasok tidak bisa dihapus karena masih memasok bahan baku.');
    } else {
        $pdo->prepare('DELETE FROM pemasok WHERE id_pemasok = ?')->execute([$id]);
        flash('success', 'Pemasok berhasil dihapus.');
    }
    pindah('/admin/pemasok.php');
}

$daftar = $pdo->query('SELECT ps.*, COUNT(b.id_bahan) AS jumlah_bahan
                       FROM pemasok ps LEFT JOIN bahan_baku b ON b.id_pemasok = ps.id_pemasok
                       GROUP BY ps.id_pemasok, ps.nama_pemasok, ps.no_hp, ps.alamat
                       ORDER BY ps.nama_pemasok')->fetchAll();

$judul = 'Kelola Pemasok';
require __DIR__ . '/../includes/header.php';
admin_menu('pemasok.php');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Kelola Pemasok</h1>
  <a class="btn btn-cabai" href="<?= BASE_URL ?>/admin/pemasok_form.php">Tambah pemasok</a>
</div>
<div class="card"><div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead><tr><th>No</th><th>Nama pemasok</th><th>No. HP</th><th>Alamat</th><th>Bahan dipasok</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $i => $p): ?>
      <tr>
        <td><?= $i + 1 ?></td><td><?= e($p['nama_pemasok']) ?></td><td><?= e($p['no_hp']) ?></td>
        <td><?= e($p['alamat']) ?></td><td><?= (int)$p['jumlah_bahan'] ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/admin/pemasok_form.php?id=<?= (int)$p['id_pemasok'] ?>">Ubah</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus pemasok ini?')">
            <button class="btn btn-sm btn-outline-danger" name="hapus" value="<?= (int)$p['id_pemasok'] ?>">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
