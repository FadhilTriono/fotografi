<?php
session_start();
include 'koneksi.php';

$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    echo "Order ID tidak ditemukan di URL.";
    exit;
}

// Ambil data order dari tabel orders
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->bind_param("s", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows < 1) {
    echo "Order ID tidak ditemukan di database.";
    exit;
}

$order = $order_result->fetch_assoc();

// Ambil item terkait dari order_items + acara
$item_stmt = $conn->prepare("
    SELECT a.nama, oi.quantity, oi.price 
    FROM order_items oi
    JOIN acara a ON oi.product_id = a.id
    WHERE oi.order_id = ?
");
$item_stmt->bind_param("s", $order_id);
$item_stmt->execute();
$item_result = $item_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Sukses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="text-success mb-3">✅ Terima kasih, pesanan Anda berhasil!</h3>
        <p><strong>ID Pesanan:</strong> <?= htmlspecialchars($order['id']) ?></p>
        <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
        <p><strong>Total:</strong> Rp <?= number_format($order['total_price'], 0, ',', '.') ?></p>
        <hr>
        <h5>Detail Produk:</h5>
        <ul class="list-group mb-3">
            <?php while ($item = $item_result->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <?= htmlspecialchars($item['nama']) ?> x <?= $item['quantity'] ?>
                    <span>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></span>
                </li>
            <?php endwhile; ?>
        </ul>
        <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
