<?php
include '../navbar.php';
include '../koneksi.php';

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($cari != '') {
    $query = mysqli_query($conn,
        "SELECT * FROM anggota
         WHERE nama LIKE '%$cari%'
            OR kode_anggota LIKE '%$cari%'
         ORDER BY id_anggota ASC");
} else {
    $query = mysqli_query($conn,
        "SELECT * FROM anggota
         ORDER BY id_anggota ASC");
}
?>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Data Anggota
        </h4>

        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Anggota
        </a>

    </div>

    <div class="card-body">

        <form method="GET" class="row mb-3">

            <div class="col-md-4">
                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari kode atau nama anggota"
                    value="<?php echo $cari; ?>">
            </div>

            <div class="col-md-2">
                <button class="btn btn-success">
                    Cari
                </button>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Tanggal Daftar</th>
                        <th width="170">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td><?php echo $row['kode_anggota']; ?></td>

                        <td><?php echo $row['nama']; ?></td>

                        <td><?php echo $row['jenis_kelamin']; ?></td>

                        <td><?php echo $row['alamat']; ?></td>

                        <td><?php echo $row['no_hp']; ?></td>

                        <td><?php echo $row['tanggal_daftar']; ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?php echo $row['id_anggota']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="hapus.php?id=<?php echo $row['id_anggota']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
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
