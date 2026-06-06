<?php
session_start();

// 1. Data Dummy (Anggap saja ini dari database)
$username_db = "admin";
$password_db = "123";

// 2. CEK APAKAH TOMBOL SUBMIT SUDAH DIKLIK
if (isset($_POST['login']) || isset($_POST['submit'])) {
    
    // Menangkap inputan dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 3. LOGIKA PENGECEKAN
    if ($username == $username_db && $password == $password_db) {
        $_SESSION['username'] = $username;
        
        echo "USERNAME : " . $username . "<br>";
        echo "Selamat datang : <b>" . $_SESSION['username'] . "</b><br>";
        echo "Menu Navigasi Anda <br>";
        echo "<a href='hal1.php'>Menu 1</a> | ";
        echo "<a href='hal2.php'>Menu 2</a> | ";
        echo "<a href='hal3.php'>Menu 3</a>";
    } else {
        // Jika salah, hanya tampilkan pesan ini (Warning hilang)
        echo "USERNAME ATAU PASSWORD ANDA SALAH!";
        echo "<br><a href='login.php'>Kembali ke Login</a>";
    }

} else {
    // 4. JIKA USER MENCOBA AKSES LANGSUNG TANPA LEWAT FORM LOGIN
    header("Location: login.php");
    exit;
}
?>