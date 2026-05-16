<?php
require_once 'vendor/autoload.php'; // Jika menggunakan Composer

// Konfigurasi Server Key dan Client Key
\Midtrans\Config::$serverKey = 'SB-Mid-server-N06Lf3Wgx0H5nMAW6yk4zVg0';
\Midtrans\Config::$isProduction = false; // Ubah ke true jika live
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;
?>
