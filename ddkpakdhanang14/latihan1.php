<?php 
session_start();

// 1. PROTEKSI LOGIN
if ( !isset($_SESSION["login"]) ) {
    header("Location: tugasmandiri1.php");
    exit;
}

// 2. KONEKSI DATABASE
$koneksi = mysqli_connect("localhost", "root", "", "db_biodata");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 3. AMBIL DATA (Pastikan nama tabelnya 'tb_siswa')
$query = "SELECT * FROM tb_siswa";
$ambil_data = mysqli_query($koneksi, $query);

// Cek jika query gagal (misal tabel salah nama)
if (!$ambil_data) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Data - Modul 14</title>
</head>
<body>
    <h1>Data Biodata Modul 14</h1>
    <p>Halo, Selamat Datang! | <a href="tugasmandiri3.php" style="color:red;">Logout</a></p>
    <hr>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php $i = 1; ?>
        <?php while( $row = mysqli_fetch_assoc($ambil_data) ) : ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= $row["nis"]; ?></td>
            <td><?= $row["nama"]; ?></td>
            <td>
                <a href="detail.php?nis=<?= $row["nis"]; ?>">Detail</a> | 
                <a href="form_update.php?nis=<?= $row["nis"]; ?>">Edit</a> | 
                <a href="delete.php?nis=<?= $row["nis"]; ?>" onclick="return confirm('Yakin hapus?');">Hapus</a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endwhile; ?>
    </table>

</body>
</html>