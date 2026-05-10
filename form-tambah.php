<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Data</title>
    <link rel="stylesheet" href="style-detail.css">
</head>

<body>

<div id="content">

    <h2>Halaman Tambah Data</h2>

    <form action="proses-tambah.php" method="POST">

        <table>

            <tbody>

                <tr>
                    <td>NIM</td>
                    <td>
                        <input type="text" name="nim" required>
                    </td>
                </tr>

                <tr>
                    <td>Nama Lengkap</td>
                    <td>
                        <input type="text" name="nama_lengkap" required>
                    </td>
                </tr>

                <tr>
                    <td>Prodi</td>
                    <td>
                        <input type="radio" name="prodi"
                        value="Teknik Informatika" required>
                        Teknik Informatika

                        <input type="radio" name="prodi"
                        value="Sistem Informasi" required>
                        Sistem Informasi
                    </td>
                </tr>

                <tr>
                    <td>Tanggal Lahir</td>
                    <td>
                        <input type="date" name="tgl_lahir" required>
                    </td>
                </tr>

                <tr>
                    <td>Bio Singkat</td>
                    <td>
                        <textarea name="bio" required></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" value="Simpan">

                        <a href="data.php">Batal</a>
                    </td>
                </tr>

            </tbody>

        </table>

    </form>

</div>

</body>
</html>