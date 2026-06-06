<?php
session_start();
include "koneksi.php"; // Pastikan file ini ada di folder yang sama

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Gunakan $koneksi (sesuai dengan yang ada di file koneksi.php)
    $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?"); 
    
    if ($stmt === false) {
        die("Error pada prepare: " . $koneksi->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        // Jika password di database tidak di-hash (masih teks biasa), gunakan:
        // if ($password == $data['password']) {
        
        // Jika password di database menggunakan password_hash(), gunakan:
        if (password_verify($password, $data['password'])) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['level']    = $data['level'];

            if ($data['level'] == "admin") {
                header("Location: admin.php");
            } else {
                header("Location: user.php");
            }
            exit();
        } else {
            echo "<script>alert('Password Salah!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
    }
}
?>