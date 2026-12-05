<?php
session_start();

// Ubah sesuai tempat web dijalankan. Lokal: '/seblak'. Hosting (di folder utama): ''
define('BASE_URL', '/seblak');
define('NAMA_USAHA', 'UMKM Jajanan'); // ganti dengan nama usaha

$host = 'localhost';
$db   = 'usaha_sim';
$user = 'root';   // Laragon: root
$pass = '';       // Laragon: kosong

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
