<?php
require_once 'vendor/autoload.php';
require_once 'koneksi.php'; // Pastikan ini menghubungkan ke DB Anda
require_once 'midtrans-config.php';

$notif = new \Midtrans\Notification();

$order_id = $notif->order_id;
$transaction_status = $notif->transaction_status;
$fraud_status = $notif->fraud_status;

// Tentukan status baru untuk sistem Anda
$status = 'pending';

if ($transaction_status == 'capture') {
    if ($fraud_status == 'accept') {
        $status = 'success';
    } else if ($fraud_status == 'challenge') {
        $status = 'pending';
    } else {
        $status = 'failed';
    }
} else if ($transaction_status == 'settlement') {
    $status = 'success';
} else if ($transaction_status == 'cancel' || $transaction_status == 'deny' || $transaction_status == 'expire') {
    $status = 'failed';
} else if ($transaction_status == 'pending') {
    $status = 'pending';
}

// Update status di database
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("ss", $status, $order_id);
$stmt->execute();
