<?php
session_start();

// Fungsi untuk mengecek apakah admin sudah login
function isAdminLoggedIn() {
    return isset($_SESSION['admin_login']);
}

// Fungsi untuk mengecek apakah user sudah login
function isUserLoggedIn() {
    return isset($_SESSION['user_login']);
}

// Fungsi untuk memastikan hanya admin yang bisa mengakses halaman admin
function ensureAdmin() {
    if (!isAdminLoggedIn()) {
        header("Location: ../adminpanel/login.php");
        exit();
    }
}

// Fungsi untuk memastikan hanya user yang bisa mengakses halaman user
function ensureUser() {
    if (!isUserLoggedIn()) {
        header("Location: ../user/login.php");
        exit();
    }
}
?>