<?php
// 1. Menampilkan error supaya tidak halaman putih kosong
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "koneksi.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = "user"; 

    // 2. Gunakan password_hash agar bisa dibaca password_verify saat login
    $password_baru = password_hash($password, PASSWORD_DEFAULT);

    // 3. Pastikan nama tabel adalah db_latihanpakdhanang (sesuai gambar phpMyAdmin kamu)
    $query = "INSERT INTO db_latihanpakdhanang (username, password, level) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    
    if ($stmt) {
        $stmt->bind_param("sss", $username, $password_baru, $level);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registrasi Berhasil! Sekarang coba login.'); window.location='login.php';</script>";
        } else {
            echo "Gagal menyimpan ke database: " . $stmt->error;
        }
    } else {
        echo "Kesalahan Query: " . $conn->error;
    }
} else {
    echo "Tombol register belum diklik!";
}
?>