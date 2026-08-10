<?php
include '../navbar.php';
include '../koneksi.php';

$query = mysqli_query($conn,
    "SELECT
        detail_pinjam.*,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_jatuh_tempo,
        anggota.nama AS nama_anggota,
        buku.kode_buku,
        buku.judul
     FROM detail_pinjam
     JOIN peminjaman
       ON detail_pinjam.id_peminjaman = peminjaman.id_peminjaman
     JOIN anggota
       ON peminjaman.id_anggota = anggota.id_anggota
     JOIN buku
       ON detail_pinjam.id_buku = buku.id_buku
     WHERE detail_pinjam.status='Dipinjam'
     ORDER BY peminjaman.tanggal_pinjam ASC");
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Pengembalian Buku</h4>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th width="120">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td><?php echo $row['nama_anggota']; ?></td>

                        <td><?php echo $row['kode_buku']; ?></td>

                        <td><?php echo $row['judul']; ?></td>

                        <td><?php echo $row['tanggal_pinjam']; ?></td>

                        <td><?php echo $row['tanggal_jatuh_tempo']; ?></td>

                        <td>

                            <a
                                href="proses.php?id=<?php echo $row['id_detail']; ?>"
                                class="btn btn-success btn-sm"
                                onclick="return confirm('Proses pengembalian buku ini?')">
                                Kembalikan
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
