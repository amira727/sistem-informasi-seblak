<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pesanan'] ?? 0);
    $st = $_POST['status_pesanan'] ?? '';
    $sb = $_POST['status_bayar'] ?? '';
    if (in_array($st, STATUS_PESANAN, true) && in_array($sb, ['Belum Lunas', 'Lunas'], true)) {
        $pdo->prepare('UPDATE pesanan SET status_pesanan = ?, status_bayar = ? WHERE id_pesanan = ?')->execute([$st, $sb, $id]);
        flash('success', "Pesanan #$id berhasil diperbarui.");
    } else {
        flash('danger', 'Status tidak valid.');
    }
    pindah('/admin/pesanan.php');
}

$daftar = $pdo->query("SELECT p.*, pl.nama,
    GROUP_CONCAT(CONCAT(pr.nama_produk, ' x', d.jumlah, IF(d.level_pedas = '-', '', CONCAT(' (', d.level_pedas, ')'))) SEPARATOR ', ') AS isi
    FROM pesanan p
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    LEFT JOIN detail_pesanan d ON d.id_pesanan = p.id_pesanan
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    GROUP BY p.id_pesanan ORDER BY p.id_pesanan DESC")->fetchAll();

$judul = 'Kelola Pesanan';
require __DIR__ . '/../includes/header.php';
admin_menu('pesanan.php');
?>
<h1 class="h4 mb-3">Kelola Pesanan</h1>
<div class="card"><div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead><tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Isi pesanan</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $p): ?>
      <tr>
          <td>#<?= (int)$p['id_pesanan'] ?><form method="post" id="f<?= (int)$p['id_pesanan'] ?>"><input type="hidden" name="id_pesanan" value="<?= (int)$p['id_pesanan'] ?>"></form></td>
          <td><?= e($p['tanggal']) ?></td>
          <td><?= e($p['nama']) ?></td>
          <td class="small"><?= e($p['isi']) ?></td>
          <td><?= rupiah($p['total']) ?><div class="small text-muted"><?= e($p['metode_bayar']) ?></div></td>
          <td><select class="form-select form-select-sm" name="status_pesanan" form="f<?= (int)$p['id_pesanan'] ?>">
            <?php foreach (STATUS_PESANAN as $s): ?><option <?= $p['status_pesanan'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
          </select></td>
          <td><select class="form-select form-select-sm" name="status_bayar" form="f<?= (int)$p['id_pesanan'] ?>">
            <?php foreach (['Belum Lunas', 'Lunas'] as $s): ?><option <?= $p['status_bayar'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
          </select></td>
          <td><button class="btn btn-sm btn-cabai" form="f<?= (int)$p['id_pesanan'] ?>">Simpan</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
