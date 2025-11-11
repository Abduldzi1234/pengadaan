<?php
// config.php
// Sesuaikan jika Anda memakai username/password MySQL berbeda
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'pengadaan_db';
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Gagal koneksi MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>