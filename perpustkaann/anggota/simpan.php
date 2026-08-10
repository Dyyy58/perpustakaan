<?php
include '../koneksi.php';

$kode = $_POST['kode_anggota'];
$nama = $_POST['nama'];
$jk   = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$hp = $_POST['no_hp'];
$tanggal = $_POST['tanggal_daftar'];

mysqli_query($conn,
    "INSERT INTO anggota
    (kode_anggota,nama,jenis_kelamin,alamat,no_hp,tanggal_daftar)
    VALUES
    ('$kode','$nama','$jk','$alamat','$hp','$tanggal')");

header('Location: index.php');
exit;
?>
