<?php
include 'koneksi.php';

$id_mhs = null;
$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$prodi = $_POST['prodi'];
$tgl_lahir = $_POST['tgl_lahir'];
$bio = $_POST['bio'];

mysqli_query($koneksi, "INSERT INTO tb_mhs VALUES (NULL, '$nim', '$nama_lengkap', '$prodi', '$tgl_lahir', '$bio')");

header("location:data.php?tambah=berhasil");
?>