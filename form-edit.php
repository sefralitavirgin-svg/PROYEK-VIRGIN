<?php
include 'koneksi.php';

if (!isset($_GET['nim'])) {
    die("NIM tidak ditemukan");
}

$id_mhs = mysqli_real_escape_string($koneksi, $_GET['nim']);

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM tb_mhs WHERE nim='$id_mhs'"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Data</title>
    <link rel="stylesheet" href="style-detail.css">
</head>
<body>

<div id="content">

    <h2>Halaman Edit Data</h2>

    <?php while ($isi = mysqli_fetch_array($data)) { ?>

    <form action="proses-edit.php" method="post">

        <input type="hidden" name="id_mhs" value="<?php echo $isi['nim']; ?>">

        <table>
            <tbody>

                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="nim" value="<?php echo $isi['nim']; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td>
                        <input type="text" name="nama_lengkap" value="<?php echo $isi['nama_lengkap']; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Prodi</td>
                    <td>:</td>
                    <td>
                        <input type="radio" name="prodi" value="Teknik Informatika"
                        <?php if ($isi['prodi'] == 'Teknik Informatika') echo 'checked'; ?>>
                        Teknik Informatika

                        <input type="radio" name="prodi" value="Sistem Informasi"
                        <?php if ($isi['prodi'] == 'Sistem Informasi') echo 'checked'; ?>>
                        Sistem Informasi
                    </td>
                </tr>

                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        <input type="date" name="tgl_lahir" value="<?php echo $isi['tgl_lahir']; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Bio</td>
                    <td>:</td>
                    <td>
                        <textarea name="bio" cols="30" rows="10"><?php echo $isi['bio']; ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">
                        <input type="submit" value="Update">
                    </td>
                </tr>

            </tbody>
        </table>

    </form>

    <?php } ?>

</div>

</body>
</html>