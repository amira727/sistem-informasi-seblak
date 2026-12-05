<?php
require_once 'includes/auth.php';
$_SESSION = [];
session_destroy();
session_start();
flash('success', 'Kamu sudah keluar.');
pindah('/login.php');
