<?php
session_start();
require_once '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk mengakses halaman ini.");
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari database
$query = $conn->prepare("SELECT username, email, alamat FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-white bg-primary p-2 rounded">Profile Saya</h1>

    <!-- Tampilkan Informasi User -->
    <div class="card p-4 mt-4">
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Alamat:</strong> <?php echo htmlspecialchars($user['alamat']); ?></p>
    </div>

    <!-- Tombol Update Profile dan Balik ke Home -->
    <div class="mt-4 text-center">
        <a href="update-profile.php" class="btn btn-primary">Update Profile</a>
        <a href="../index.php" class="btn btn-secondary">Balik ke Home</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
