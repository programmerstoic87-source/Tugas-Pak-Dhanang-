<?php
// Memanggil file koneksi
include "latihan1.php";

// Mengambil data dari form menggunakan method POST
$nis    = $_POST['nis'];
$nama   = $_POST['nama'];
$kelas  = $_POST['kelas'];
$ttl    = $_POST['ttl'];
$alamat = $_POST['alamat'];
$kota   = $_POST['kota'];
$jk     = $_POST['jk'];
$ekskul = $_POST['ekskul'];

// Khusus hobi (checkbox), kita gabungkan menjadi teks string
$hobi_list = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";

// Query SQL untuk memasukkan data ke tabel tb_siswa
$query = "INSERT INTO tb_siswa (nis, nama, kelas, ttl, alamat, kota, jk, hobi, ekskul) 
          VALUES ('$nis', '$nama', '$kelas', '$ttl', '$alamat', '$kota', '$jk', '$hobi_list', '$ekskul')";

$hasil = mysqli_query($koneksi, $query);

// Cek kondisi berhasil atau tidak
if ($hasil) {
    echo "<script>
            alert('Data Berhasil Disimpan!');
            document.location.href='latihan2.php';
          </script>";
} else {
    echo "Gagal simpan data: " . mysqli_error($koneksi);
}
?>