<?php
session_start();
require_once 'koneksi.php';          // koneksi ke database
require_once 'midtrans-config.php'; // konfigurasi Midtrans

if (!isset($_SESSION['user_id'])) {
    die("Harus login terlebih dahulu.");
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$user_query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();
$user = $user_result->fetch_assoc();

// Ambil isi keranjang user
$cart_query = $conn->prepare("
    SELECT a.id, a.nama, a.harga, k.quantity 
    FROM keranjang k
    JOIN acara a ON k.product_id = a.id
    WHERE k.user_id = ?
");
$cart_query->bind_param("i", $user_id);
$cart_query->execute();
$cart_result = $cart_query->get_result();

$items = [];
$total_price = 0;

while ($row = $cart_result->fetch_assoc()) {
    $items[] = [
        'id' => $row['id'],
        'price' => $row['harga'],
        'quantity' => $row['quantity'],
        'name' => $row['nama']
    ];
    $total_price += $row['harga'] * $row['quantity'];
}

if (empty($items)) {
    die("Keranjang kosong.");
}

// Simpan ke database (orders & order_items)
$order_id = uniqid('ORDER-');
$alamat = $user['alamat'] ?? 'Alamat tidak tersedia';

$insert_order = $conn->prepare("
    INSERT INTO orders (id, user_id, total_price, status, product_id, quantity, address)
    VALUES (?, ?, ?, 'pending', 0, 0, ?)
");
$insert_order->bind_param("sids", $order_id, $user_id, $total_price, $alamat);
$insert_order->execute();

foreach ($items as $item) {
    $insert_item = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");
    $insert_item->bind_param("siid", $order_id, $item['id'], $item['quantity'], $item['price']);
    $insert_item->execute();
}

// Siapkan token Midtrans
$transaction_details = [
    'order_id' => $order_id,
    'gross_amount' => $total_price
];

$customer_details = [
    'first_name' => $user['username'],
    'email' => $user['email'],
    'billing_address' => ['address' => $alamat]
];

$transaction_data = [
    'transaction_details' => $transaction_details,
    'item_details' => $items,
    'customer_details' => $customer_details
];

$snapToken = \Midtrans\Snap::getSnapToken($transaction_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="YOUR_CLIENT_KEY"></script>
</head>
<body>
    <h2>Checkout</h2>
    <p>ID Pesanan: <strong><?= $order_id ?></strong></p>
    <p>Total Harga: <strong>Rp <?= number_format($total_price, 0, ',', '.') ?></strong></p>

    <button id="pay-button">Bayar Sekarang</button>

    <script type="text/javascript">
    document.getElementById('pay-button').addEventListener('click', function () {
        snap.pay('<?= $snapToken ?>', {
            onSuccess: function(result) {
                alert("Pembayaran berhasil!");
                window.location.href = 'order-success.php?order_id=<?= $order_id ?>';
            },
            onPending: function(result) {
                alert("Menunggu pembayaran...");
                window.location.href = 'my-order.php';
            },
            onError: function(result) {
                alert("Pembayaran gagal.");
            }
        });
    });
    </script>

    <div class="mt-4">
        <a href="cart/cart.php" class="btn btn-secondary">← Kembali ke Keranjang</a>
    </div>

</body>
</html>
