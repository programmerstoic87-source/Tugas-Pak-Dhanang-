<?php
// 1. Koneksi ke database (Pastikan nama file ini sesuai dengan file koneksimu)
include "latihan1.php"; 

// 2. Mengambil data dari tabel tb_siswa
$query = "SELECT * FROM tb_siswa";
$hasil = mysqli_query($koneksi, $query);

// 3. Menghitung jumlah data
$jum = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tampil Data</title>
</head>
<body>
    <h2>Tampilkan data dari database</h2>
    
    <p>Banyak Data : <?php echo $jum; ?></p>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th colspan="3">action</th>
        </tr>

        <?php
        $no = 1;
        // 4. Looping untuk menampilkan data
        while ($data = mysqli_fetch_array($hasil)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nis']; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><a href="detail.php?nis=<?php echo $data['nis']; ?>">Detail</a></td>
                <td><a href="form_update.php?nis=<?php echo $data['nis']; ?>">Edit</a></td>
                <td><a href="delete.php?nis=<?php echo $data['nis']; ?>" onclick="return confirm('apakah anda yakin?')">Delete</a></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <br>
    <a href="insert.php">Daftar</a>
</body>
</html>