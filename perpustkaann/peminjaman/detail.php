<?php
include '../navbar.php';
include '../koneksi.php';

$id = $_GET['id'];

// Data transaksi
$query = mysqli_query($conn,
    "SELECT
        peminjaman.*,
        anggota.nama AS nama_anggota,
        users.nama_lengkap AS nama_petugas
     FROM peminjaman
     JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
     JOIN users ON peminjaman.id_user = users.id_user
     WHERE peminjaman.id_peminjaman='$id'");

$trx = mysqli_fetch_assoc($query);

// Detail buku
$detail = mysqli_query($conn,
    "SELECT
        detail_pinjam.*,
        buku.kode_buku,
        buku.judul
     FROM detail_pinjam
     JOIN buku ON detail_pinjam.id_buku = buku.id_buku
     WHERE detail_pinjam.id_peminjaman='$id'");
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Detail Peminjaman</h4>
    </div>

    <div class="card-body">

        <table class="table table-borderless" style="width:60%">

            <tr>
                <th width="200">No Transaksi</th>
                <td>: PJM<?php echo str_pad($trx['id_peminjaman'],3,'0',STR_PAD_LEFT); ?></td>
            </tr>

            <tr>
                <th>Nama Anggota</th>
                <td>: <?php echo $trx['nama_anggota']; ?></td>
            </tr>

            <tr>
                <th>Petugas</th>
                <td>: <?php echo $trx['nama_petugas']; ?></td>
            </tr>

            <tr>
                <th>Tanggal Pinjam</th>
                <td>: <?php echo $trx['tanggal_pinjam']; ?></td>
            </tr>

            <tr>
                <th>Jatuh Tempo</th>
                <td>: <?php echo $trx['tanggal_jatuh_tempo']; ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td>: <?php echo $trx['status']; ?></td>
            </tr>

        </table>

        <hr>

        <h5>Daftar Buku</h5>

        <table class="table table-bordered">

            <thead class="table-primary">

                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                while($d = mysqli_fetch_assoc($detail)){
                ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td><?php echo $d['kode_buku']; ?></td>

                    <td><?php echo $d['judul']; ?></td>

                    <td><?php echo $d['status']; ?></td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

<?php include '../footer.php'; ?>
