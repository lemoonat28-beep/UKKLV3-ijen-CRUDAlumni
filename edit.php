<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id=$id"));
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Edit Data Alumni</h2>
    <form method="POST">
        <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <input type="text" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" required>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
        <input type="text" name="pekerjaan_saat_ini" value="<?= $data['pekerjaan_saat_ini'] ?>" required>
        <input type="date" name="nomor_telepon" value="<?= $data['nomor_telepon'] ?>" required>
        <input type="number" name="email" value="<?= $data['email'] ?>" required>
        <textarea name="alamat" required><?= $data['alamat'] ?></textarea>
        <button type="submit" name="update">Update</button>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $sql = "UPDATE alumni SET
            nama_lengkap='$_POST[nama_lengkap]', tahun_lulus='$_POST[tahun_lulus]', jurusan='$_POST[jurusan]',
            pekerjaan_saat_ini='$_POST[pekerjaan_saat_ini]', nomor_telepon='$_POST[nomor_telepon]',
            email='$_POST[email]', alamat='$_POST[alamat]'
            WHERE id=$id";
        mysqli_query($conn, $sql);
        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>