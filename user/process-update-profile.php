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
$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

// Validasi input
if (!$username || !$email) {
    die("Invalid input!");
}

// Update data di database
$query = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
$query->bind_param("ssi", $username, $email, $user_id);

if ($query->execute()) {
    header("Location: profile.php");
} else {
    echo "Failed to update profile!";
}
?>
