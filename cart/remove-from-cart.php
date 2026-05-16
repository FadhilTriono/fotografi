<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak.");
}

if (!isset($_GET['id'])) {
    die("ID keranjang tidak valid.");
}

$cart_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Cek apakah item milik user
$cek = $conn->prepare("SELECT id FROM keranjang WHERE id = ? AND user_id = ?");
$cek->bind_param("ii", $cart_id, $user_id);
$cek->execute();
$cek_result = $cek->get_result();

if ($cek_result->num_rows === 0) {
    die("Data tidak ditemukan.");
}

// Hapus hanya 1 baris
$delete = $conn->prepare("DELETE FROM keranjang WHERE id = ?");
$delete->bind_param("i", $cart_id);
$delete->execute();

header("Location: cart.php?msg=deleted");
exit;
