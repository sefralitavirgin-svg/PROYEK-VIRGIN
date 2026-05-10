<?php

include 'koneksi.php';

$id_mhs = $_GET['nim'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM tb_mhs WHERE nim='$id_mhs'"
);

if ($query) {

    header("location:data.php?hapus=berhasil");

} else {

    header("location:data.php?hapus=gagal");

}
?>