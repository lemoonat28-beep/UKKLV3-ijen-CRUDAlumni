   <?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Tambah Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="year" name="tahun_lulus" placeholder="Tahun lulus" required>
        <input type="text" name="jurusan" placeholder="Jurusan" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" required>
        <input type="text" name="nomor_telepon" placeholder="Nomor Telepon" required>     
        <input type="text" name="email" placeholder="Email" required>
        <textarea name="alamat" placeholder="Alamat" required></textarea>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $sql = "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
            VALUES ('$_POST[nama_lengkap]', '$_POST[tahun_lulus]', '$_POST[jurusan]', '$_POST[pekerjaan_saat_ini]', '$_POST[nomor_telepon]', '$_POST[email]', '$_POST[alamat]')";
        mysqli_query($conn, $sql);
        echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>