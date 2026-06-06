<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Ekstrakurikuler</title>
</head>
<body>
    <h2 style="color: blue; text-align: center;">Pendaftaran Ekstrakurikuler</h2>
    <form action="proses_pendaftaran.php" method="post">
        <table align="center" border="0">
            <tr><td>NIS</td><td>: <input type="text" name="nis" required> *</td></tr>
            <tr><td>Nama</td><td>: <input type="text" name="nama"></td></tr>
            <tr><td>Kelas</td><td>: 
                <select name="kelas">
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </td></tr>
            <tr><td>Tgl Lahir</td><td>: <input type="date" name="ttl"></td></tr>
            <tr><td>Alamat</td><td>: <textarea name="alamat"></textarea></td></tr>
            <tr><td>Kota</td><td>: <input type="text" name="kota"></td></tr>
            <tr><td>Jenis Kelamin</td><td>: 
                <input type="radio" name="jk" value="L"> Laki-Laki
                <input type="radio" name="jk" value="P"> Perempuan
            </td></tr>
            <tr><td>Hobby</td><td>: 
                <input type="checkbox" name="hobi[]" value="Membaca"> Membaca<br>
                <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga<br>
                <input type="checkbox" name="hobi[]" value="Menyanyi"> Menyanyi
            </td></tr>
            <tr><td>Pilihan Ekskul</td><td>: 
                <select name="ekskul" size="5">
                    <option value="Pramuka">Pramuka</option>
                    <option value="Basket">Basket</option>
                    <option value="Voli">Voli</option>
                    <option value="Band">Band</option>
                    <option value="Bulu Tangkis">Bulu Tangkis</option>
                </select>
            </td></tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Kirim">
                    <input type="reset" value="Cancel">
                </td>
            </tr>
        </table>
        <p style="color: red; text-align: center;">* Harus Di isi</p>
    </form>
</body>
</html>