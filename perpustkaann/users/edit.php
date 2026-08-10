<?php
include '../navbar.php';
include '../koneksi.php';

// Ambil ID user dari URL
$id = $_GET['id'];

// Ambil data user berdasarkan ID
$query = mysqli_query($conn,
    "SELECT * FROM users WHERE id_user='$id'");

$data = mysqli_fetch_assoc($query);

// Jika tombol update ditekan
if(isset($_POST['update'])){

    $username = $_POST['username'];
    $nama = $_POST['nama_lengkap'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    // Cek apakah username sudah digunakan user lain
    $cek = mysqli_query($conn,
        "SELECT * FROM users
         WHERE username='$username'
           AND id_user != '$id'");

    if(mysqli_num_rows($cek) > 0){

        echo "<script>
            alert('Username sudah digunakan user lain!');
            window.location='edit.php?id=$id';
        </script>";

        exit;
    }

    // Update data user
    mysqli_query($conn,
        "UPDATE users SET
            username='$username',
            nama_lengkap='$nama',
            role='$role',
            status='$status'
         WHERE id_user='$id'");

    echo "<script>
        alert('Data user berhasil diupdate');
        window.location='index.php';
    </script>";
}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Edit User</h4>
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="<?php echo $data['username']; ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama_lengkap"
                    class="form-control"
                    value="<?php echo $data['nama_lengkap']; ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>

                <select
                    name="role"
                    class="form-select"
                    required>

                    <option
                        value="admin"
                        <?php if($data['role']=='admin') echo 'selected'; ?>>
                        Admin
                    </option>

                    <option
                        value="petugas"
                        <?php if($data['role']=='petugas') echo 'selected'; ?>>
                        Petugas
                    </option>

                </select>

            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select
                    name="status"
                    class="form-select"
                    required>

                    <option
                        value="Aktif"
                        <?php if($data['status']=='Aktif') echo 'selected'; ?>>
                        Aktif
                    </option>

                    <option
                        value="Nonaktif"
                        <?php if($data['status']=='Nonaktif') echo 'selected'; ?>>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-success">
                Update
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include '../footer.php'; ?>
