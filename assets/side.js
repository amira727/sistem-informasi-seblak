// Sidebar yang bisa ditampilkan atau disembunyikan.
// Di HP: menu muncul sebagai laci dari kiri. Di laptop: sidebar bisa disembunyikan dan pilihannya diingat.
(function () {
  var shell = document.querySelector('.app-shell');
  var btn = document.getElementById('toggleSide');
  if (!shell || !btn) return;
  var mobile = function () { return window.matchMedia('(max-width:800px)').matches; };
  var simpan = function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} };
  var baca = function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } };

  if (!mobile() && baca('sideHidden') === '1') shell.classList.add('side-hidden');

  function perbarui() {
    var terbuka = mobile() ? shell.classList.contains('side-open') : !shell.classList.contains('side-hidden');
    btn.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
  }
  btn.addEventListener('click', function () {
    if (mobile()) {
      shell.classList.toggle('side-open');
    } else {
      shell.classList.toggle('side-hidden');
      simpan('sideHidden', shell.classList.contains('side-hidden') ? '1' : '0');
    }
    perbarui();
  });
  var latar = document.querySelector('.side-backdrop');
  if (latar) latar.addEventListener('click', function () { shell.classList.remove('side-open'); perbarui(); });
  document.querySelectorAll('.app-side a').forEach(function (a) {
    a.addEventListener('click', function () { shell.classList.remove('side-open'); });
  });
  window.addEventListener('resize', perbarui);
  perbarui();
})();
