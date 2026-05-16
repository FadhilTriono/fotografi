<?php
if (!defined('SECURE_ACCESS')) {
    die('Akses langsung tidak diperbolehkan.');
}
?>

<?php
// Konfigurasi koneksi database
$host = "localhost"; // Nama host database
$username = "u474218147_masagi"; // Username database
$password = "Dimaskaton1"; // Password database
$database = "u474218147_masagi_test"; // Nama database

// Membuat koneksi ke database menggunakan MySQLi
$conn = new mysqli($host, $username, $password, $database);

// Periksa apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
