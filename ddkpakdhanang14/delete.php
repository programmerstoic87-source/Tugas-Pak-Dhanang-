<?php
// 1. Panggil koneksi (punyamu namanya latihan1.php)
include "latihan1.php";

// 2. Ambil NIS yang dikirim dari halaman tampil
$nis = $_GET['nis'];

// 3. Perintah SQL untuk menghapus data berdasarkan NIS
$query = "DELETE FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);

// 4. Jika berhasil, balikkan ke halaman tabel (punyamu latihan2.php)
if ($hasil) {
?>
    <script language="javascript">
        alert("Data berhasil dihapus!");
        document.location.href="latihan2.php";
    </script>
<?php
} else {
    echo "Gagal hapus data";
}
?>