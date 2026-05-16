<?php
session_start();
require_once '../koneksi.php';

// Pastikan user adalah admin
if (!isset($_SESSION['username']) || $_SESSION['login'] !== true) {
    die("Anda tidak memiliki akses ke halaman ini.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // Update status pesanan di database
    $query = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $query->bind_param("ss", $status, $order_id);

    if ($query->execute()) {
        // Redirect kembali ke halaman orders.php setelah berhasil update
        header("Location: orders.php");
        exit();
    } else {
        die("Gagal memperbarui status pesanan: " . htmlspecialchars($conn->error));
    }
} else {
    header("Location: orders.php");
}
?>
