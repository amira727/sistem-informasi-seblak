<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
wajib_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus"])) {
    $id = (int)$_POST["hapus"];
    $pakai = $pdo->prepare("SELECT COUNT(*) FROM detail_pesanan WHERE id_produk = ?");
    $pakai->execute([$id]);
    if ($pakai->fetchColumn() > 0) {
        flash("warning", "Produk tidak bisa dihapus karena sudah ada di pesanan. Ubah statusnya menjadi Habis.");
    } else {
        $pdo->prepare("DELETE FROM produk WHERE id_produk = ?")->execute([$id]);
        flash("success", "Produk berhasil dihapus.");
    }
    pindah("/admin/produk.php");
}

$daftar = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p
                       JOIN kategori k ON p.id_kategori = k.id_kategori
                       ORDER BY p.id_produk")->fetchAll();

$judul = "Kelola Produk";
require __DIR__ . "/../includes/header.php";
admin_menu("produk.php");
?>
<style>.mini{width:56px;height:56px;overflow:hidden;border-radius:8px}.mini .foto-produk{height:56px;font-size:26px}</style>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Kelola Produk</h1>
  <a class="btn btn-cabai" href="<?= BASE_URL ?>/admin/produk_form.php">Tambah produk</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>No</th><th>Foto</th><th>Nama produk</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($daftar as $i => $p): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><div class="mini"><?= gambar_produk_html($p) ?></div></td>
          <td><?= e($p["nama_produk"]) ?></td>
          <td><?= e($p["nama_kategori"]) ?></td>
          <td><?= rupiah($p["harga"]) ?></td>
          <td><span class="badge <?= $p["status_produk"] === "Tersedia" ? "text-bg-success" : "text-bg-secondary" ?>"><?= e($p["status_produk"]) ?></span></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/admin/produk_form.php?id=<?= (int)$p["id_produk"] ?>">Ubah</a>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
              <button class="btn btn-sm btn-outline-danger" name="hapus" value="<?= (int)$p["id_produk"] ?>">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
