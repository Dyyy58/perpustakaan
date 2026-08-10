<?php
include '../navbar.php';
include '../koneksi.php';

$query = mysqli_query($conn,
    "SELECT
        peminjaman.*,
        anggota.nama AS nama_anggota,
        users.nama_lengkap AS nama_petugas
     FROM peminjaman
     JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota
     JOIN users ON peminjaman.id_user = users.id_user
     ORDER BY peminjaman.id_peminjaman DESC");
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Transaksi Peminjaman</h4>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Peminjaman
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Anggota</th>
                        <th>Petugas</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>PJM<?php echo str_pad($row['id_peminjaman'],3,'0',STR_PAD_LEFT); ?></td>
                        <td><?php echo $row['nama_anggota']; ?></td>
                        <td><?php echo $row['nama_petugas']; ?></td>
                        <td><?php echo $row['tanggal_pinjam']; ?></td>
                        <td><?php echo $row['tanggal_jatuh_tempo']; ?></td>
                        <td>
                            <?php if($row['status']=='Dipinjam'){ ?>
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php } ?>
                        </td>
                        <td>
                            <a href="detail.php?id=<?php echo $row['id_peminjaman']; ?>"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../footer.php'; ?>

