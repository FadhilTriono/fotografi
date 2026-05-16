<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Anda harus login untuk menambahkan ke keranjang.");
}

if (!isset($_POST['product_id']) || !isset($_POST['booking_date'])) {
    die("Input tidak valid.");
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$booking_date = $_POST['booking_date'];

// Validasi tanggal format (opsional)
if (!DateTime::createFromFormat('Y-m-d', $booking_date)) {
    die("Format tanggal tidak valid.");
}

// Cek apakah produk sudah ada di keranjang user dengan tanggal sama
$check_stmt = $conn->prepare("SELECT id FROM keranjang WHERE user_id = ? AND product_id = ? AND booking_date = ?");
$check_stmt->bind_param("iis", $user_id, $product_id, $booking_date);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    // Jika sudah ada, tidak tambahkan lagi
    header("Location: ../cart.php?msg=exist");
    exit;
}

// Tambahkan ke keranjang
$insert_stmt = $conn->prepare("INSERT INTO keranjang (user_id, product_id, quantity, booking_date) VALUES (?, ?, ?, ?)");
$quantity = 1; // default 1
$insert_stmt->bind_param("iiis", $user_id, $product_id, $quantity, $booking_date);
$insert_stmt->execute();

header("Location: cart.php?msg=exist");
exit;
