<?php
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'usaha_sim';

$conn = mysqli_init();
if ($host !== 'localhost') {
    mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);
}

$connected = mysqli_real_connect($conn, $host, $user, $pass, $db, (int)$port, NULL, $host !== 'localhost' ? MYSQLI_CLIENT_SSL : 0);

if (!$connected) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>