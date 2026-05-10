<?php
include 'koneksi.php';

if (!isset($_GET['nim'])) {
    die("NIM tidak ditemukan");
}

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM tb_mhs WHERE nim='$nim'"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    <link rel="stylesheet" href="style-data.css">
</head>
<body>

<div id="content">

    <h1>Ini adalah Halaman Data</h1>

    <?php while ($isi = mysqli_fetch_array($data)) { ?>

    <table border="1" cellpadding="10">

        <caption><b>Detail Mahasiswa</b></caption>

        <tbody>

            <tr>
                <td>NAMA LENGKAP</td>
                <td><?php echo $isi['nama_lengkap']; ?></td>
            </tr>

            <tr>
                <td>NIM</td>
                <td><?php echo $isi['nim']; ?></td>
            </tr>

            <tr>
                <td>PRODI</td>
                <td><?php echo $isi['prodi']; ?></td>
            </tr>

            <tr>
                <td>TANGGAL LAHIR</td>
                <td><?php echo $isi['tgl_lahir']; ?></td>
            </tr>

        </tbody>

    </table>

    <?php } ?>

    <br>

    <a href="data.php">← Kembali ke Halaman Data</a>

</div>

</body>
</html>