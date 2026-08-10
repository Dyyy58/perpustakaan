<?php
include '../navbar.php';
include '../koneksi.php';

// Data anggota
$anggota = mysqli_query($conn,
    "SELECT * FROM anggota ORDER BY nama ASC");

// Data buku yang stoknya masih ada
$buku = mysqli_query($conn,
    "SELECT buku.*, kategori_buku.nama_kategori
     FROM buku
     JOIN kategori_buku
       ON buku.id_kategori = kategori_buku.id_kategori
     WHERE stok > 0
     ORDER BY judul ASC");

$tanggal_pinjam = date('Y-m-d');
$tanggal_jatuh_tempo = date('Y-m-d', strtotime($tanggal_pinjam.' +3 days'));
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Tambah Peminjaman Buku</h4>
    </div>

    <div class="card-body">

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Anggota
                </label>

                <select
                    name="id_anggota"
                    class="form-select"
                    required>

                    <option value="">
                        -- Pilih Anggota --
                    </option>

                    <?php while($a = mysqli_fetch_assoc($anggota)){ ?>

                    <option value="<?php echo $a['id_anggota']; ?>">

                        <?php echo $a['kode_anggota'].' - '.$a['nama']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Petugas
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $_SESSION['nama']; ?>"
                    readonly>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tanggal Pinjam
                    </label>

                    <input
                        type="date"
                        name="tanggal_pinjam"
                        class="form-control"
                        value="<?php echo $tanggal_pinjam; ?>"
                        readonly>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Jatuh Tempo (3 Hari)
                    </label>

                    <input
                        type="date"
                        name="tanggal_jatuh_tempo"
                        class="form-control"
                        value="<?php echo $tanggal_jatuh_tempo; ?>"
                        readonly>

                </div>

            </div>

            <hr>

            <h5>Pilih Buku</h5>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-secondary">

                        <tr>
                            <th>Pilih</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while($b = mysqli_fetch_assoc($buku)){ ?>

                        <tr>

                            <td>
                                <input
                                    type="checkbox"
                                    name="buku[]"
                                    value="<?php echo $b['id_buku']; ?>">
                            </td>

                            <td><?php echo $b['kode_buku']; ?></td>

                            <td><?php echo $b['judul']; ?></td>

                            <td><?php echo $b['nama_kategori']; ?></td>

                            <td><?php echo $b['stok']; ?></td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <button class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include '../footer.php'; ?>
