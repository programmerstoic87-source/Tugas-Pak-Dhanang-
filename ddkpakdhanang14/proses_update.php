<?php
include "latihan1.php";

$nis = $_POST['nis'];
$nama = $_POST['nama'];

$query = "UPDATE tb_siswa SET nama='$nama' WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);

if ($hasil) {
    // Kalau berhasil, otomatis pindah ke halaman tabel (latihan2.php)
    header('location:latihan2.php');
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>