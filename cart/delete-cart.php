<?php
session_start();
require_once '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk menghapus keranjang.");
}

$user_id = $_SESSION['user_id'];

// Hapus item dari keranjang
$delete_cart_query = $conn->prepare("DELETE FROM keranjang WHERE user_id = ?");
$delete_cart_query->bind_param("i", $user_id);

if ($delete_cart_query->execute()) {
    echo "Keranjang berhasil dikosongkan.";
} else {
    echo "Gagal menghapus item dari keranjang.";
}
?>
