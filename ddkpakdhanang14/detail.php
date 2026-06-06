<?php
// Memanggil koneksi
include "latihan1.php";

// Mengambil NIS dari URL (alamat browser)
$nis = $_GET['nis'];

// Mencari data siswa yang NIS-nya sesuai
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Siswa</title>
</head>
<body>
    <h2>Detail Data Siswa</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td>NIS</td>
            <td>:</td>
            <td><?php echo $data['nis']; ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td><?php echo $data['nama']; ?></td>
        </tr>
    </table>
    
    <br>
    <a href="latihan2.php">Kembali ke Daftar</a>
</body>
</html>