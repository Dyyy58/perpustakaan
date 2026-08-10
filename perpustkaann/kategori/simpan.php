<?php
include '../koneksi.php';

$nama = $_POST['nama_kategori'];

mysqli_query($conn,
    "INSERT INTO kategori_buku (nama_kategori)
     VALUES ('$nama')");

header('Location: index.php');
exit;
?>
