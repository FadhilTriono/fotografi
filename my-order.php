<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Silakan login terlebih dahulu.");
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT o.id AS order_id, o.status, o.total_price, o.created_at, 
           a.nama AS nama_produk, oi.quantity, oi.price
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN acara a ON oi.product_id = a.id
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>🧾 Daftar Pesanan Saya</h2>
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info mt-3">Belum ada pesanan.</div>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['nama_produk']) ?></h5>
                    <p class="mb-1"><strong>Jumlah:</strong> <?= $row['quantity'] ?></p>
                    <p class="mb-1"><strong>Total:</strong> Rp <?= number_format($row['price'] * $row['quantity'], 0, ',', '.') ?></p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge bg-info"><?= ucfirst($row['status']) ?></span></p>
                    <small class="text-muted">Dipesan pada: <?= $row['created_at'] ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>
</body>
</html>
