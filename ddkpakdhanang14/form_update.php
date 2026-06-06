<?php
include "latihan1.php";
$nis = $_GET['nis'];
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);
?>

<html>
<head><title>Edit Data Siswa</title></head>
<body>
    <h2>Form Edit Data Siswa</h2>
    <form method="post" action="proses_update.php">
        <table border="1">
            <tr>
                <td>NIS</td>
                <td>:</td>
                <td><input type="text" name="nis" value="<?php echo $data['nis']; ?>" readonly="readonly"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
            </tr>
            <tr>
                <td colspan="3">
                    <input type="submit" name="submit" value="KIRIM">
                    <input type="reset" name="reset" value="RESET">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>