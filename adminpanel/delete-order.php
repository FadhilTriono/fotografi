<?php
session_start();
require_once '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    require_once '../koneksi.php';

    $order_id = intval($_POST['order_id']);

    // Pastikan pesanan dengan ID ini ada
    $check_query = $conn->prepare("SELECT id FROM orders WHERE id = ?");
    $check_query->bind_param("i", $order_id);
    $check_query->execute();
    $result = $check_query->get_result();

    if ($result->num_rows > 0) {
        // Mulai transaksi
        $conn->begin_transaction();

        try {
            // Hapus hanya item terkait dengan order_id tertentu
            $delete_items = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
            $delete_items->bind_param("i", $order_id);
            $delete_items->execute();

            // Hapus order yang sesuai
            $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ?");
            $delete_order->bind_param("i", $order_id);
            $delete_order->execute();

            // Commit transaksi jika berhasil
            $conn->commit();
            $_SESSION['success_message'] = "Pesanan dengan ID $order_id berhasil dihapus.";
        } catch (Exception $e) {
            // Rollback jika terjadi error
            $conn->rollback();
            $_SESSION['error_message'] = "Gagal menghapus pesanan: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Pesanan tidak ditemukan.";
    }

    $check_query->close();
    $delete_items->close();
    $delete_order->close();
}

// Redirect kembali ke halaman pesanan
header("Location: orders.php");
exit;
?>
