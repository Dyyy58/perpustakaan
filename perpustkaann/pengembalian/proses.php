<?php
include '../koneksi.php';

$id_detail = $_GET['id'];

// Ambil data detail pinjam
$query = mysqli_query($conn,
    "SELECT
        detail_pinjam.*,
        peminjaman.id_peminjaman,
        peminjaman.tanggal_jatuh_tempo,
        peminjaman.id_denda
     FROM detail_pinjam
     JOIN peminjaman
       ON detail_pinjam.id_peminjaman = peminjaman.id_peminjaman
     WHERE detail_pinjam.id_detail='$id_detail'");

$data = mysqli_fetch_assoc($query);

$id_peminjaman = $data['id_peminjaman'];
$id_buku = $data['id_buku'];

$tanggal_jatuh_tempo = $data['tanggal_jatuh_tempo'];
$tanggal_kembali = date('Y-m-d');

// Ambil aturan denda
$qDenda = mysqli_query($conn,
    "SELECT * FROM denda
     WHERE id_denda='{$data['id_denda']}'");

$dendaData = mysqli_fetch_assoc($qDenda);

$denda_per_hari = $dendaData['denda_per_hari'];

// Hitung keterlambatan
$jatuh = strtotime($tanggal_jatuh_tempo);
$kembali = strtotime($tanggal_kembali);

if($kembali > $jatuh){

    $terlambat = floor(($kembali - $jatuh) / (60*60*24));

}else{

    $terlambat = 0;

}

// Hitung total denda
$total_denda = $terlambat * $denda_per_hari;

// Update detail pinjam
mysqli_query($conn,
    "UPDATE detail_pinjam SET
        tanggal_kembali='$tanggal_kembali',
        terlambat='$terlambat',
        denda='$total_denda',
        status='Dikembalikan'
     WHERE id_detail='$id_detail'");

// Tambah stok buku
mysqli_query($conn,
    "UPDATE buku
     SET stok = stok + 1
     WHERE id_buku='$id_buku'");

// Cek apakah masih ada buku yang belum kembali
$cek = mysqli_query($conn,
    "SELECT COUNT(*) AS sisa
     FROM detail_pinjam
     WHERE id_peminjaman='$id_peminjaman'
       AND status='Dipinjam'");

$sisa = mysqli_fetch_assoc($cek);

if($sisa['sisa']==0){

    mysqli_query($conn,
        "UPDATE peminjaman
         SET status='Selesai'
         WHERE id_peminjaman='$id_peminjaman'");

}

echo "<script>
    alert('Pengembalian berhasil diproses!\\\\nTerlambat: $terlambat hari\\\\nDenda: Rp ".number_format($total_denda,0,',','.')."');
    window.location='index.php';
</script>";
?>