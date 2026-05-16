<?php
session_start();
require_once '../koneksi.php'; // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email']; // Ambil email dari form
    $password = $_POST['password']; // Ambil password dari form

    // Query untuk mencari user berdasarkan email
    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Simpan data user ke dalam sesi
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            // Redirect ke halaman utama
            header("Location: ../index.php");
            exit();
        } else {
            // Jika password salah
            echo "<script>alert('Password salah!'); window.location.href='login.php';</script>";
        }
    } else {
        // Jika email tidak ditemukan
        echo "<script>alert('Email tidak ditemukan!'); window.location.href='login.php';</script>";
    }
} else {
    // Jika file ini diakses langsung tanpa POST
    header("Location: login.php");
    exit();
}
?>
