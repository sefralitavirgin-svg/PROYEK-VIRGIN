<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Data</title>
    <link rel="stylesheet" href="style-data.css">
</head>
<body>

  <div id="sidebar">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="data.php">Data</a></li>
      <li><a href="gambar.php">About</a></li>
    </ul>
  </div>

<div id="content">

    <h2>Halaman Data</h2>

    <table border="1" cellpadding="10">

        <caption>Data Mahasiswa</caption>

        <thead>

            <tr>
                <th colspan="6">
                    <a href="form-tambah.php">Tambah Data</a>
                </th>
            </tr>

            <tr>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Prodi</th>
                <th>Detail</th>
                <th>Edit</th>
                <th>Hapus</th>
            </tr>

        </thead>

        <tbody>

            <?php
            include 'koneksi.php';

            $data = mysqli_query($koneksi, "SELECT * FROM tb_mhs");

            if (!$data) {
                die("Query Error: " . mysqli_error($koneksi));
            }

            while ($isi = mysqli_fetch_array($data)) {
            ?>

            <tr>

                <td><?php echo $isi['nim']; ?></td>

                <td><?php echo $isi['nama_lengkap']; ?></td>

                <td><?php echo $isi['prodi']; ?></td>

                <td>
                    <a href="detail.php?nim=<?php echo $isi['nim']; ?>">
                        Detail
                    </a>
                </td>

                <td>
                    <a href="form-edit.php?nim=<?php echo $isi['nim']; ?>">
                        Edit
                    </a>
                </td>

                <td>
                    <a href="hapus.php?nim=<?php echo $isi['nim']; ?>"
                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        Hapus
                    </a>
                </td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>