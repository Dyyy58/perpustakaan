<?php
include '../navbar.php';
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM buku
     WHERE id_buku='$id'");

$data = mysqli_fetch_assoc($query);

$kategori = mysqli_query($conn,
    "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");

if(isset($_POST['update'])){

    $judul = $_POST['judul'];
    $id_kategori = $_POST['id_kategori'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    mysqli_query($conn,
        "UPDATE buku SET
            id_kategori='$id_kategori',
            judul='$judul',
            pengarang='$pengarang',
            penerbit='$penerbit',
            tahun_terbit='$tahun',
            stok='$stok'
         WHERE id_buku='$id'");

    header('Location: index.php');
    exit;
}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Edit Buku</h4>
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Kode Buku</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $data['kode_buku']; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    value="<?php echo $data['judul']; ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Buku</label>

                <select
                    name="id_kategori"
                    class="form-select"
                    required>

                    <?php while($k = mysqli_fetch_assoc($kategori)){ ?>

                    <option
                        value="<?php echo $k['id_kategori']; ?>"
                        <?php if($k['id_kategori']==$data['id_kategori']) echo 'selected'; ?>>

                        <?php echo $k['nama_kategori']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">
                <label class="form-label">Pengarang</label>
                <input
                    type="text"
                    name="pengarang"
                    class="form-control"
                    value="<?php echo $data['pengarang']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Penerbit</label>
                <input
                    type="text"
                    name="penerbit"
                    class="form-control"
                    value="<?php echo $data['penerbit']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input
                    type="number"
                    name="tahun_terbit"
                    class="form-control"
                    value="<?php echo $data['tahun_terbit']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Buku</label>
                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    value="<?php echo $data['stok']; ?>">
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
