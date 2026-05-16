<?php
session_start();
include '../koneksi.php';

// Proteksi akses admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die('Akses ditolak.');
}

// Hapus order (jika tombol hapus ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $order_id = $_POST['delete_order_id'];

    // Hapus order_items dulu (foreign key)
    $stmt_items = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt_items->bind_param("s", $order_id);
    $stmt_items->execute();

    // Hapus order
    $stmt_order = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt_order->bind_param("s", $order_id);
    $stmt_order->execute();
}

// Ambil semua data order
$query = "
    SELECT o.id AS order_id, o.status, o.total_price, o.address, o.created_at,
           u.username, u.alamat AS alamat_user
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
";

$orders = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
<div class="container mt-5">
    <h2>📦 Manajemen Pesanan Pengguna</h2>

<!-- Tombol kembali ke beranda -->
    <div class="mb-4">
        <a href="index.php" class="btn btn-secondary">← Kembali ke Beranda</a>
    </div>

    <?php while ($order = $orders->fetch_assoc()): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5>ID Pesanan: <?= $order['order_id'] ?></h5>
                <p><strong>User:</strong> <?= htmlspecialchars($order['username']) ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($order['alamat_user']) ?></p>
                <p><strong>Total:</strong> Rp <?= number_format($order['total_price'], 0, ',', '.') ?></p>
                <p><strong>Status:</strong> <span class="badge bg-info"><?= $order['status'] ?></span></p>
                <p><strong>Tanggal:</strong> <?= $order['created_at'] ?></p>

                <!-- Detail item -->
                <h6>Item dalam Pesanan:</h6>
                <ul class="list-group mb-3">
                    <?php
                    $item_stmt = $conn->prepare("
                        SELECT a.nama, oi.quantity, oi.price
                        FROM order_items oi
                        JOIN acara a ON oi.product_id = a.id
                        WHERE oi.order_id = ?
                    ");
                    $item_stmt->bind_param("s", $order['order_id']);
                    $item_stmt->execute();
                    $items = $item_stmt->get_result();
                    while ($item = $items->fetch_assoc()):
                    ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <?= htmlspecialchars($item['nama']) ?> x <?= $item['quantity'] ?>
                            <span>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <!-- Form ubah status -->
                <form method="POST" class="d-flex align-items-center gap-2 mb-2">
                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                    <select name="new_status" class="form-select w-auto">
                        <?php
                        $status_list = ['preparing', 'prepared', 'on ship', 'completed'];
                        foreach ($status_list as $status):
                        ?>
                            <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                <?= ucfirst($status) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
                </form>

                <!-- Form hapus order -->
                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                    <input type="hidden" name="delete_order_id" value="<?= $order['order_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>