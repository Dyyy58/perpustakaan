<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-size:12px;
        }

        h2,h4{
            text-align:center;
        }

        @media print{
            .no-print{
                display:none;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-success">
            Cetak Sekarang
        </button>
    </div>

    <h2>PERPUSTAKAAN</h2>

    <h4>Laporan Data Perpustakaan</h4>

    <p>
        Tanggal Cetak:
        <?php echo date('d-m-Y'); ?>
    </p>

    <hr>

    <h5>Ringkasan</h5>

    <table class="table table-bordered" style="width:50%">

        <tr>
            <th>Total Anggota</th>
            <td><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM anggota"))['total']; ?></td>
        </tr>

        <tr>
            <th>Total Kategori</th>
            <td><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM kategori_buku"))['total']; ?></td>
        </tr>

        <tr>
            <th>Total Buku</th>
            <td><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM buku"))['total']; ?></td>
        </tr>

        <tr>
            <th>Total Transaksi</th>
            <td><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM peminjaman"))['total']; ?></td>
        </tr>

        <tr>
            <th>Total Denda</th>
            <td>
                Rp
                <?php echo number_format(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) total FROM detail_pinjam"))['total'],0,',','.'); ?>
            </td>
        </tr>

    </table>

    <hr>

    <h5>Data Anggota</h5>

    <table class="table table-bordered table-sm">

        <thead class="table-light">

            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
            </tr>

        </thead>

        <tbody>

            <?php
            $q = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama ASC");

            while($r = mysqli_fetch_assoc($q)){
            ?>

            <tr>

                <td><?php echo $r['kode_anggota']; ?></td>

                <td><?php echo $r['nama']; ?></td>

                <td><?php echo $r['jenis_kelamin']; ?></td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

    <hr>

    <h5>Data Buku</h5>

    <table class="table table-bordered table-sm">

        <thead class="table-light">

            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Stok</th>
            </tr>

        </thead>

        <tbody>

            <?php
            $q = mysqli_query($conn,
                "SELECT buku.*, kategori_buku.nama_kategori
                 FROM buku
                 JOIN kategori_buku ON buku.id_kategori = kategori_buku.id_kategori");

            while($r = mysqli_fetch_assoc($q)){
            ?>

            <tr>

                <td><?php echo $r['kode_buku']; ?></td>

                <td><?php echo $r['judul']; ?></td>

                <td><?php echo $r['nama_kategori']; ?></td>

                <td><?php echo $r['stok']; ?></td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

    <hr>

    <h5>Data Transaksi</h5>

    <table class="table table-bordered table-sm">

        <thead class="table-light">

            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Pinjam</th>
                <th>Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

            <?php
            $q = mysqli_query($conn,
                "SELECT
                    anggota.nama,
                    buku.judul,
                    peminjaman.tanggal_pinjam,
                    detail_pinjam.tanggal_kembali,
                    detail_pinjam.denda,
                    detail_pinjam.status
                 FROM detail_pinjam
                 JOIN peminjaman ON detail_pinjam.id_peminjaman = peminjaman.id_peminjaman
                 JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
                 JOIN buku ON detail_pinjam.id_buku = buku.id_buku");

            $no = 1;

            while($r = mysqli_fetch_assoc($q)){
            ?>

            <tr>

                <td><?php echo $no++; ?></td>

                <td><?php echo $r['nama']; ?></td>

                <td><?php echo $r['judul']; ?></td>

                <td><?php echo $r['tanggal_pinjam']; ?></td>

                <td><?php echo $r['tanggal_kembali'] ?: '-'; ?></td>

                <td>Rp <?php echo number_format($r['denda'],0,',','.'); ?></td>

                <td><?php echo $r['status']; ?></td>

            </tr>

            <?php } ?>

        </tbody>

    </table>

    <br><br>

    <div class="text-end">
        <p>
            <?php echo date('d F Y'); ?>
        </p>

        <br><br><br>

        <strong>
            Administrator
        </strong>
    </div>

</div>

<script>
window.onload = function(){
    window.print();
}
</script>

</body>
</html>