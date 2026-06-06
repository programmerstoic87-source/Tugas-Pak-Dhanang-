<?php
session_start();

// Proteksi halaman: Cek apakah session sudah ada
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Siswa RPL</title>
</head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h1>
    <hr>
    <h3>Biodata Siswa RPL</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td>Nama</td>
            <td>[Isi Nama Kamu]</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>XI RPL</td>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td>Rekayasa Perangkat Lunak</td>
        </tr>
    </table>

    <p>
        <a href="logout.php">Logout</a>
    </p>
</body>
</html>