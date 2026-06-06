<!DOCTYPE html>
<html>
<head>
    <title>Insert Data Siswa</title>
</head>
<body>
    <h2>Form Input Data Siswa</h2>
    <form method="POST" action="">
        <table border="1">
            <tr>
                <td>NIS</td>
                <td>:</td>
                <td><input type="text" name="nis" required></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" name="submit" value="Submit">
                    <input type="reset" name="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>

    <?php
    // Memanggil file koneksi
    include "latihan1.php";

    // Mengecek apakah tombol submit sudah diklik
    if (isset($_POST['submit'])) {
        $nis   = $_POST['nis'];
        $nama  = $_POST['nama'];

        // Perintah untuk memasukkan data ke tabel
        $query = "INSERT INTO tb_siswa (nis, nama) VALUES ('$nis', '$nama')";
        $hasil = mysqli_query($koneksi, $query);

        if ($hasil) {
            echo "<br>Data berhasil disimpan!";
            echo "<br><a href='latihan2.php'>Lihat Data</a>";
        } else {
            echo "<br>Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
    ?>
</body>
</html>