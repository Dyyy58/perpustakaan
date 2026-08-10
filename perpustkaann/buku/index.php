<?php
include '../navbar.php';
include '../koneksi.php';

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($cari != '') {
    $query = mysqli_query($conn,
        "SELECT buku.*, kategori_buku.nama_kategori
         FROM buku
         JOIN kategori_buku
           ON buku.id_kategori = kategori_buku.id_kategori
         WHERE buku.judul LIKE '%$cari%'
            OR buku.kode_buku LIKE '%$cari%'
            OR kategori_buku.nama_kategori LIKE '%$cari%'
         ORDER BY buku.id_buku ASC");
} else {
    $query = mysqli_query($conn,
        "SELECT buku.*, kategori_buku.nama_kategori
         FROM buku
         JOIN kategori_buku
           ON buku.id_kategori = kategori_buku.id_kategori
         ORDER BY buku.id_buku ASC");
}
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Buku</h4>
        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Buku
        </a>
    </div>

    <div class="card-body">

        <form method="GET" class="row mb-3">
            <div class="col-md-4">
                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari kode, judul, atau kategori"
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
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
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
                        <td><?php echo $row['kode_buku']; ?></td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo $row['nama_kategori']; ?></td>
                        <td><?php echo $row['pengarang']; ?></td>
                        <td><?php echo $row['penerbit']; ?></td>
                        <td><?php echo $row['tahun_terbit']; ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>

                            <a
                                href="edit.php?id=<?php echo $row['id_buku']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="hapus.php?id=<?php echo $row['id_buku']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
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
