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

// Proses update profile jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat_baru = $_POST['alamat'];
    $password_baru = $_POST['password_baru'];

    // Validasi input
    if (empty($username) || empty($email)) {
        $error_message = "Username dan email tidak boleh kosong.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid.";
    } else {
        // Update data di database
        if (!empty($password_baru)) {
            // Enkripsi password baru sebelum disimpan
            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);

            $update_query = $conn->prepare("UPDATE users SET username = ?, email = ?, alamat = ?, password = ? WHERE id = ?");
            $update_query->bind_param("ssssi", $username, $email, $alamat_baru, $hashed_password, $user_id);
        } else {
            // Update tanpa password
            $update_query = $conn->prepare("UPDATE users SET username = ?, email = ?, alamat = ? WHERE id = ?");
            $update_query->bind_param("sssi", $username, $email, $alamat_baru, $user_id);
        }

        if ($update_query->execute()) {
            echo "<script>alert('Profile berhasil diperbarui!'); window.location.href='profile.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui profile!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center text-white bg-primary p-2 rounded">Update Profile</h1>

    <!-- Tampilkan Error Message -->
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <!-- Form Update Profile -->
    <form action="" method="POST" class="card p-4 mt-4">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3"><?php echo htmlspecialchars($user['alamat']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="password_baru" class="form-label">Password Baru (Opsional)</label>
            <input type="password" name="password_baru" id="password_baru" class="form-control">
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        <a href="profile.php" class="btn btn-secondary mt-2 w-100">Kembali ke Profile</a>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
