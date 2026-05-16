<?php
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $plain_password = $_POST['password'];
    $alamat = $_POST['alamat']; // Ambil alamat dari form

    // Enkripsi password sebelum disimpan ke database
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Query untuk menyimpan data user ke tabel users
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, alamat) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $hashed_password, $alamat);

    if ($stmt->execute()) {
        // Redirect ke halaman login setelah registrasi berhasil
        header("Location: login.php");
        exit();
    } else {
        echo "Registrasi gagal!";
    }
} else {
    header("Location: register.php");
}
?>
