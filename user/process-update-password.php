<?php
session_start();
require '../koneksi.php';

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$user_id = $_SESSION['user_id'];
$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];
$confirm_new_password = $_POST['confirm_new_password'];

// Validasi input
if (!$current_password || !$new_password || !$confirm_new_password) {
    die("All fields are required!");
}

if ($new_password !== $confirm_new_password) {
    die("New passwords do not match!");
}

// Ambil password lama dari database
$query = $conn->prepare("SELECT password FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

// Verifikasi password lama
if (!password_verify($current_password, $user['password'])) {
    die("Current password is incorrect!");
}

// Hash password baru dan update di database
$new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
$update_query = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$update_query->bind_param("si", $new_password_hashed, $user_id);

if ($update_query->execute()) {
    header("Location: profile.php");
} else {
    echo "Failed to reset password!";
}
?>
