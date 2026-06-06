<?php
$host     = "localhost";
$user     = "root";
$pass     = "";
$database = "db_llatihan";

$koneksi = mysqli_connect($host, $user, $pass, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Hapus atau comment baris echo jika sudah berhasil agar tidak mengganggu header redirect
// echo "Koneksi Berhasil"; 
?>