<?php
include '../navbar.php';
include '../koneksi.php';

$query = mysqli_query($conn,
    "SELECT * FROM users ORDER BY id_user ASC");
?>

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Kelola User
        </h4>

        <a href="tambah.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah User
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td><?php echo $row['username']; ?></td>

                        <td><?php echo $row['nama_lengkap']; ?></td>

                        <td><?php echo $row['role']; ?></td>

                        <td>

                            <?php if($row['status']=='Aktif'){ ?>

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            <?php } else { ?>

                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>

                            <?php } ?>

                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?php echo $row['id_user']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="update_password.php?id=<?php echo $row['id_user']; ?>"
                                class="btn btn-info btn-sm">
                                Password
                            </a>

                            <a
                                href="hapus.php?id=<?php echo $row['id_user']; ?>"
                                class="btn btn-danger btn-sm">
                                Nonaktifkan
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
