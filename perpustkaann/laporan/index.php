<?php
include '../navbar.php';
include '../koneksi.php';

// Ringkasan
$totalAnggota = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM anggota"))['total'];

$totalKategori = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM kategori_buku"))['total'];

$totalBuku = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM buku"))['total'];

$totalStok = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(stok) AS total FROM buku"))['total'];

$totalTransaksi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM peminjaman"))['total'];

$totalDipinjam = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM detail_pinjam WHERE status='Dipinjam'"))['total'];

$totalDenda = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(denda) AS total FROM detail_pinjam"))['total'];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Laporan Perpustakaan</h3>
    <a href="cetak.php" target="_blank" class="btn btn-success">
        <i class="bi bi-printer"></i> Cetak Laporan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Anggota</h6>
                <h3><?php echo $totalAnggota; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Kategori</h6>
                <h3><?php echo $totalKategori; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Judul Buku</h6>
                <h3><?php echo $totalBuku; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Stok Buku</h6>
                <h3><?php echo $totalStok; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Transaksi</h6>
                <h3><?php echo $totalTransaksi; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Masih Dipinjam</h6>
                <h3><?php echo $totalDipinjam; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h6>Total Denda Terkumpul</h6>
                <h3>Rp <?php echo number_format($totalDenda,0,',','.'); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Data Anggota -->
<div class="card shadow-sm mb-4">
    <div class="card-header"><h5 class="mb-0">Data Anggota</h5></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-primary">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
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
                    <td><?php echo $r['no_hp']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Data Buku -->
<div class="card shadow-sm mb-4">
    <div class="card-header"><h5 class="mb-0">Data Buku</h5></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-primary">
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
                     JOIN kategori_buku ON buku.id_kategori = kategori_buku.id_kategori
                     ORDER BY buku.judul ASC");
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
    </div>
</div>

<!-- Laporan Transaksi -->
<div class="card shadow-sm mb-4">
    <div class="card-header"><h5 class="mb-0">Laporan Transaksi Peminjaman & Pengembalian</h5></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-primary">
                <tr>
                    <th>No Transaksi</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Terlambat</th>
                    <th>Denda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = mysqli_query($conn,
                    "SELECT
                        peminjaman.id_peminjaman,
                        anggota.nama AS anggota,
                        buku.judul,
                        peminjaman.tanggal_pinjam,
                        peminjaman.tanggal_jatuh_tempo,
                        detail_pinjam.tanggal_kembali,
                        detail_pinjam.terlambat,
                        detail_pinjam.denda,
                        detail_pinjam.status
                     FROM detail_pinjam
                     JOIN peminjaman ON detail_pinjam.id_peminjaman = peminjaman.id_peminjaman
                     JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
                     JOIN buku ON detail_pinjam.id_buku = buku.id_buku
                     ORDER BY peminjaman.id_peminjaman DESC");
                while($r = mysqli_fetch_assoc($q)){
                ?>
                <tr>
                    <td>PJM<?php echo str_pad($r['id_peminjaman'],3,'0',STR_PAD_LEFT); ?></td>
                    <td><?php echo $r['anggota']; ?></td>
                    <td><?php echo $r['judul']; ?></td>
                    <td><?php echo $r['tanggal_pinjam']; ?></td>
                    <td><?php echo $r['tanggal_jatuh_tempo']; ?></td>
                    <td><?php echo $r['tanggal_kembali'] ?: '-'; ?></td>
                    <td><?php echo $r['terlambat']; ?> hari</td>
                    <td>Rp <?php echo number_format($r['denda'],0,',','.'); ?></td>
                    <td><?php echo $r['status']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../footer.php'; ?>