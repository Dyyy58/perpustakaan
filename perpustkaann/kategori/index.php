<?php
include '../navbar.php';
include '../koneksi.php';

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($cari != '') {
    $query = mysqli_query($conn,
        "SELECT * FROM kategori_buku
         WHERE nama_kategori LIKE '%$cari%'
         ORDER BY id_kategori ASC");
} else {
    $query = mysqli_query($conn,
        "SELECT * FROM kategori_buku
         ORDER BY id_kategori ASC");
}
?>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Kategori Buku</h4>

        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Kategori
        </a>

    </div>

    <div class="card-body">

        <form method="GET" class="row mb-3">

            <div class="col-md-4">

                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari kategori..."
                    value="<?php echo $cari; ?>">

            </div>

            <div class="col-md-2">
                <button class="btn btn-success">Cari</button>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th width="80">No</th>
                        <th>Nama Kategori</th>
                        <th width="180">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td><?php echo $row['nama_kategori']; ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?php echo $row['id_kategori']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="hapus.php?id=<?php echo $row['id_kategori']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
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
