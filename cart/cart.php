<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Silakan login terlebih dahulu.");
}

$user_id = $_SESSION['user_id'];

// Ambil item keranjang user
$query = $conn->prepare("
    SELECT k.id AS keranjang_id, a.nama, a.harga, k.quantity, k.booking_date
    FROM keranjang k
    JOIN acara a ON k.product_id = a.id
    WHERE k.user_id = ?
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>🛒 Keranjang Belanja Anda</h2>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info mt-3">Keranjang Anda kosong.</div>
    <?php else: ?>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Tanggal Booking</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php while ($item = $result->fetch_assoc()): ?>
                    <?php $subtotal = $item['harga'] * $item['quantity']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($item['booking_date']) ?></td>
                        <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        <td>
                            <a href="remove-from-cart.php?id=<?= $item['keranjang_id'] ?>" class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            <a href="../produk.php" class="btn btn-primary">Kembali</a>
            <a href="../checkout.php" class="btn btn-success">Checkout Sekarang</a>
            
        </div>
        <?php endif; ?>
</div>
</body>
</html>
