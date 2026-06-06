<?php
session_start();

// 1. Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Cek apakah levelnya sesuai (untuk admin/user)
if (isset($level_akses)) {
    if ($_SESSION['level'] != $level_akses) {
        echo "<script>alert('Akses Ditolak! Anda bukan $level_akses'); window.location='login.php';</script>";
        exit();
    }
}
?>