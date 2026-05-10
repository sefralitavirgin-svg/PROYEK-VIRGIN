<?php

include "koneksi.php";

$id_mhs = $_POST['id_mhs'];

$nim = $_POST['nim'];
$nama_lengkap = $_POST['nama_lengkap'];
$prodi = $_POST['prodi'];
$tgl_lahir = $_POST['tgl_lahir'];
$bio = $_POST['bio'];

$query = mysqli_query(
    $koneksi,

    "UPDATE tb_mhs SET
    nim='$nim',
    nama_lengkap='$nama_lengkap',
    prodi='$prodi',
    tgl_lahir='$tgl_lahir',
    bio='$bio'

    WHERE nim='$id_mhs'"
);

if ($query) {

    header("location:data.php?edit=berhasil");

} else {

    header("location:data.php?edit=gagal");

}