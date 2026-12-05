<?php
require_once 'includes/auth.php';
require_once 'includes/fungsi.php';
wajib_login();
if (is_admin()) pindah('/index.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('/keranjang.php');

[$item, $total] = isi_keranjang($pdo);
if (!$item) { flash('warning', 'Keranjang masih kosong.'); pindah('/keranjang.php'); }

$metode = $_POST['metode_bayar'] ?? '';
if (!in_array($metode, METODE_BAYAR, true)) {
    flash('danger', 'Pilih metode pembayaran.');
    pindah('/keranjang.php');
}

$idp = (int)$_SESSION['user']['id_pelanggan'];
$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO pesanan (id_pelanggan, tanggal, status_pesanan, metode_bayar, status_bayar, total) VALUES (?, CURDATE(), ?, ?, ?, ?)')
        ->execute([$idp, 'Menunggu', $metode, 'Belum Lunas', $total]);
    $idpesanan = $pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, level_pedas, subtotal) VALUES (?, ?, ?, ?, ?)');
    foreach ($item as $it) {
        $ins->execute([$idpesanan, $it['id_produk'], $it['jumlah'], $it['level'], $it['subtotal']]);
    }
    // Poin loyalitas: 1 poin untuk setiap Rp10.000
    $pdo->prepare('UPDATE pelanggan SET poin = poin + ? WHERE id_pelanggan = ?')
        ->execute([intdiv((int)$total, 10000), $idp]);
    $pdo->commit();
} catch (Exception $ex) {
    $pdo->rollBack();
    die('Pesanan gagal disimpan: ' . $ex->getMessage());
}
unset($_SESSION['keranjang']);
flash('success', 'Pesanan berhasil dibuat dengan nomor #' . $idpesanan . '.');
pindah('/pesanan_saya.php');
