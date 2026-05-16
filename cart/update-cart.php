<?php
session_start();
require '../koneksi.php';

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$cart_id = $_POST['cart_id'];
$action = $_POST['action'];

// Validasi input
if (!$cart_id || !$action) {
    die("Input tidak valid.");
}

// Proses penambahan atau pengurangan jumlah barang
if ($action === "increase") {
    // Tambah jumlah barang
    $query = $conn->prepare("UPDATE keranjang SET quantity = quantity + 1 WHERE id = ?");
} elseif ($action === "decrease") {
    // Kurangi jumlah barang (minimal 1)
    $query = $conn->prepare("UPDATE keranjang SET quantity = GREATEST(quantity - 1, 1) WHERE id = ?");
}

$query->bind_param("i", $cart_id);

if ($query->execute()) {
    header("Location: cart.php");
} else {
    die("Gagal memperbarui jumlah barang.");
}
?>
