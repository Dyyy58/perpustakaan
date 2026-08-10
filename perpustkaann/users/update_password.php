<?php
include '../navbar.php';
include '../koneksi.php';

// Ambil ID user dari URL
$id = $_GET['id'];

// Ambil data user
$query = mysqli_query($conn,
    "SELECT * FROM users WHERE id_user='$id'");

$data = mysqli_fetch_assoc($query);

// Jika tombol update ditekan
if(isset($_POST['update'])){

    $passwordBaru = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Validasi konfirmasi password
    if($passwordBaru != $konfirmasi){

        echo "<script>
            alert('Konfirmasi password tidak sama!');
            window.location='update_password.php?id=$id';
        </script>";

        exit;
    }

    // Hash password
    $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

    // Update password
    mysqli_query($conn,
        "UPDATE users
         SET password='$passwordHash'
         WHERE id_user='$id'");

    echo "<script>
        alert('Password berhasil diubah');
        window.location='index.php';
    </script>";
}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Ganti Password User</h4>
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $data['username']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $data['nama_lengkap']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="konfirmasi"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required>
            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-success">
                Simpan Password
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include '../footer.php'; ?>
