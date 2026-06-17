<?php
$host     = 'localhost';
$user     = 'root';
$pass     = '';           // kosong kalau pakai XAMPP default
$dbname   = 'cafelink'; // ← ganti ini

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>