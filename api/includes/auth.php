<?php
require_once __DIR__ . '/../config/koneksi.php';

function is_login() { return isset($_SESSION['user']); }
function is_admin() { return is_login() && $_SESSION['user']['role'] === 'admin'; }

function pindah($url) {
    header('Location: ' . BASE_URL . $url);
    exit;
}
function wajib_login() { if (!is_login()) pindah('/login.php'); }
function wajib_admin() {
    wajib_login();
    if (!is_admin()) pindah('/index.php');
}
function flash($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }
