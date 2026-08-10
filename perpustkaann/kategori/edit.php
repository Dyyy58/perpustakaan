<?php
include '../navbar.php';
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM kategori_buku
     WHERE id_kategori='$id'");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query($conn,
        "UPDATE kategori_buku
         SET nama_kategori='$nama'
         WHERE id_kategori='$id'");

    header('Location: index.php');
    exit;
}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Edit Kategori Buku</h4>
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    value="<?php echo $data['nama_kategori']; ?>"
                    required>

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
