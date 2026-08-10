<?php
include '../koneksi.php';

$kode = $_POST['kode_buku'];
$judul = $_POST['judul'];
$id_kategori = $_POST['id_kategori'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun_terbit'];
$stok = $_POST['stok'];

mysqli_query($conn,
    "INSERT INTO buku
    (id_kategori, kode_buku, judul, pengarang, penerbit, tahun_terbit, stok)
    VALUES
    ('$id_kategori','$kode','$judul','$pengarang','$penerbit','$tahun','$stok')");

header('Location: index.php');
exit;
?>
