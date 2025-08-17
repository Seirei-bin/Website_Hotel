<?php
$host = "localhost";  // Nama host database
$user = "root";       // Username MySQL
$pass = "";           // Password MySQL (kosong kalau default XAMPP)
$db   = "stella_hotel";   // Nama database

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
