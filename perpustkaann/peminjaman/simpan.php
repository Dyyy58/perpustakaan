<?php
session_start();
include '../koneksi.php';

// Ambil data dari form
$id_user = $_SESSION['id_user'];
$id_anggota = $_POST['id_anggota'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_jatuh_tempo = $_POST['tanggal_jatuh_tempo'];

// Menggunakan aturan denda id = 1
$id_denda = 1;

// Validasi minimal satu buku dipilih
if (!isset($_POST['buku'])) {
    echo "<script>
        alert('Pilih minimal satu buku!');
        window.location='tambah.php';
    </script>";
    exit;
}

$buku = $_POST['buku'];

// -----------------------------
// Simpan ke tabel peminjaman
// -----------------------------
mysqli_query($conn,
    "INSERT INTO peminjaman
    (id_user,id_anggota,id_denda,tanggal_pinjam,tanggal_jatuh_tempo,status)
    VALUES
    ('$id_user','$id_anggota','$id_denda','$tanggal_pinjam','$tanggal_jatuh_tempo','Dipinjam')");

// Ambil id transaksi yang baru dibuat
$id_peminjaman = mysqli_insert_id($conn);

// -----------------------------
// Simpan setiap buku
// -----------------------------
foreach($buku as $id_buku){

    // Simpan ke detail_pinjam
    mysqli_query($conn,
        "INSERT INTO detail_pinjam
        (id_peminjaman,id_buku,jumlah,status)
        VALUES
        ('$id_peminjaman','$id_buku',1,'Dipinjam')");

    // Kurangi stok buku
    mysqli_query($conn,
        "UPDATE buku
         SET stok = stok - 1
         WHERE id_buku='$id_buku'");
}

// Kembali ke daftar transaksi
header('Location: index.php');
exit;
?>
