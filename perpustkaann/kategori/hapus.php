<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
    "DELETE FROM kategori_buku
     WHERE id_kategori='$id'");

header('Location: index.php');
exit;
?>
