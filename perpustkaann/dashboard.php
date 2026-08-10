<?php
include 'navbar.php';
include 'koneksi.php';

$totalUser = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE status='Aktif'")
)['total'];

$totalAnggota = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM anggota")
)['total'];

$totalKategori = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM kategori_buku")
)['total'];

$totalBuku = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM buku")
)['total'];

$totalStok = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT SUM(stok) AS total
         FROM buku")
)['total'];

$totalTransaksi = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM peminjaman")
)['total'];

$totalDipinjam = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total
         FROM detail_pinjam
         WHERE status='Dipinjam'")
)['total'];

$totalDenda = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT SUM(denda) AS total
         FROM detail_pinjam")
)['total'];

$tanggalHariIni = date('d F Y');
?>

<div class="container-fluid">

    <!-- Header Dashboard -->
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="mb-1">
                        Dashboard Perpustakaan
                    </h3>

                    <p class="text-muted mb-0">
                        Selamat datang,
                        <strong><?php echo $_SESSION['nama']; ?></strong>
                        (<?php echo ucfirst($_SESSION['role']); ?>)
                    </p>

                </div>

                <div class="text-end">

                    <h5 class="mb-0">
                        <?php echo $tanggalHariIni; ?>
                    </h5>

                    <small class="text-muted">
                        Sistem Informasi Perpustakaan
                    </small>

                </div>

            </div>

        </div>

    </div>

    <!-- Statistik Utama -->
    <div class="row g-3 mb-4">

        <?php if($_SESSION['role']=='admin'){ ?>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-primary border-4">

                <div class="card-body text-center">

                    <i class="bi bi-person-badge-fill fs-1 text-primary"></i>

                    <h6 class="mt-2">
                        User Aktif
                    </h6>

                    <h3>
                        <?php echo $totalUser; ?>
                    </h3>

                </div>

            </div>

        </div>

        <?php } ?>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-success border-4">

                <div class="card-body text-center">

                    <i class="bi bi-people-fill fs-1 text-success"></i>

                    <h6 class="mt-2">
                        Anggota
                    </h6>

                    <h3>
                        <?php echo $totalAnggota; ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-warning border-4">

                <div class="card-body text-center">

                    <i class="bi bi-tags-fill fs-1 text-warning"></i>

                    <h6 class="mt-2">
                        Kategori
                    </h6>

                    <h3>
                        <?php echo $totalKategori; ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-danger border-4">

                <div class="card-body text-center">

                    <i class="bi bi-journal-bookmark-fill fs-1 text-danger"></i>

                    <h6 class="mt-2">
                        Judul Buku
                    </h6>

                    <h3>
                        <?php echo $totalBuku; ?>
                    </h3>

                </div>

            </div>

        </div>

    </div>

    <!-- Statistik Kedua -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-info border-4">

                <div class="card-body text-center">

                    <i class="bi bi-box-seam fs-1 text-info"></i>

                    <h6 class="mt-2">
                        Total Stok Buku
                    </h6>

                    <h3>
                        <?php echo $totalStok ?: 0; ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-primary border-4">

                <div class="card-body text-center">

                    <i class="bi bi-journal-plus fs-1 text-primary"></i>

                    <h6 class="mt-2">
                        Transaksi
                    </h6>

                    <h3>
                        <?php echo $totalTransaksi; ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-warning border-4">

                <div class="card-body text-center">

                    <i class="bi bi-arrow-return-left fs-1 text-warning"></i>

                    <h6 class="mt-2">
                        Masih Dipinjam
                    </h6>

                    <h3>
                        <?php echo $totalDipinjam; ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow-sm border-start border-success border-4">

                <div class="card-body text-center">

                    <i class="bi bi-cash-coin fs-1 text-success"></i>

                    <h6 class="mt-2">
                        Total Denda
                    </h6>

                    <h5>
                        Rp <?php echo number_format($totalDenda ?: 0,0,',','.'); ?>
                    </h5>

                </div>

            </div>

        </div>

    </div>

    <!-- Menu Cepat -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                Menu Cepat
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <?php if($_SESSION['role']=='admin'){ ?>

                <div class="col-md-3">

                    <a href="users/index.php" class="btn btn-outline-primary w-100 py-3">

                        <i class="bi bi-person-badge-fill fs-3"></i><br>

                        Kelola User

                    </a>

                </div>

                <?php } ?>

                <div class="col-md-3">

                    <a href="anggota/index.php" class="btn btn-outline-success w-100 py-3">

                        <i class="bi bi-people-fill fs-3"></i><br>

                        Data Anggota

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="buku/index.php" class="btn btn-outline-danger w-100 py-3">

                        <i class="bi bi-journal-bookmark-fill fs-3"></i><br>

                        Data Buku

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="peminjaman/index.php" class="btn btn-outline-primary w-100 py-3">

                        <i class="bi bi-journal-plus fs-3"></i><br>

                        Peminjaman

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="pengembalian/index.php" class="btn btn-outline-warning w-100 py-3">

                        <i class="bi bi-arrow-return-left fs-3"></i><br>

                        Pengembalian

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="laporan/index.php" class="btn btn-outline-success w-100 py-3">

                        <i class="bi bi-printer-fill fs-3"></i><br>

                        Laporan

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Informasi Sistem -->
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">
                Informasi Sistem
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <table class="table table-borderless">

                        <tr>
                            <th width="180">Nama User</th>
                            <td>: <?php echo $_SESSION['nama']; ?></td>
                        </tr>

                        <tr>
                            <th>Role</th>
                            <td>: <?php echo ucfirst($_SESSION['role']); ?></td>
                        </tr>

                        <tr>
                            <th>Tanggal</th>
                            <td>: <?php echo $tanggalHariIni; ?></td>
                        </tr>

                    </table>

                </div>

                <div class="col-md-6">

                    <div class="alert alert-info mb-0">

                        <strong>Sistem Informasi Perpustakaan</strong><br>

                        Dashboard ini menampilkan ringkasan data perpustakaan secara real-time.

                        Semua data terhubung dengan modul Anggota, Buku, Peminjaman,

                        Pengembalian, Laporan, dan Kelola User.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>