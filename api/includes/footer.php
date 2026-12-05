<?php require_once __DIR__ . '/fungsi.php';
if (!empty($pakai_sidebar)) { require __DIR__ . '/admin_bawah.php'; return; }
?>
</main>
<footer class="footer-site mt-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <div class="h5">🌶️ <?= e(NAMA_USAHA) ?></div>
        <p class="mb-0">Seblak, mie jebew, pentol, dan jajanan favorit dengan level pedas pilihanmu. Pesan online dengan mudah.</p>
      </div>
      <div class="col-6 col-md-3">
        <div class="fw-bold mb-2">Jelajahi</div>
        <div><a href="<?= BASE_URL ?>/index.php#menu">Menu</a></div>
        <?php if (is_login() && !is_admin()): ?>
          <div><a href="<?= BASE_URL ?>/pesanan_saya.php">Pesanan Saya</a></div>
        <?php elseif (!is_login()): ?>
          <div><a href="<?= BASE_URL ?>/login.php">Masuk</a></div>
          <div><a href="<?= BASE_URL ?>/register.php">Daftar</a></div>
        <?php endif; ?>
      </div>
      <div class="col-6 col-md-4">
        <div class="fw-bold mb-2">Hubungi kami</div>
        <div><?= e(KONTAK_ALAMAT) ?></div>
        <div><?= e(JAM_BUKA) ?></div>
        <div><a href="https://wa.me/<?= e(KONTAK_WA) ?>" target="_blank" rel="noopener">Chat WhatsApp</a></div>
      </div>
    </div>
    <hr style="border-color:#5a4a44">
    <div class="small text-center">&copy; <?= date('Y') ?> <?= e(NAMA_USAHA) ?>. Seluruh hak cipta dilindungi.</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
