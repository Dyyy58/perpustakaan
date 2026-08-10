<?php
include '../navbar.php';
include '../koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
    "SELECT * FROM anggota
     WHERE id_anggota='$id'");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];
    $tanggal = $_POST['tanggal_daftar'];

    mysqli_query($conn,
        "UPDATE anggota SET
            nama='$nama',
            jenis_kelamin='$jk',
            alamat='$alamat',
            no_hp='$hp',
            tanggal_daftar='$tanggal'
         WHERE id_anggota='$id'");

    header('Location: index.php');
    exit;
}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Edit Anggota</h4>
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Kode Anggota
                </label>

                <input
                    type="text"
                    class="form-control"
                    value="<?php echo $data['kode_anggota']; ?>"
                    readonly>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?php echo $data['nama']; ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jenis Kelamin
                </label>

                <select
                    name="jenis_kelamin"
                    class="form-select">

                    <option value="Laki-laki" <?php if($data['jenis_kelamin']=='Laki-laki') echo 'selected'; ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan" <?php if($data['jenis_kelamin']=='Perempuan') echo 'selected'; ?>>
                        Perempuan
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"><?php echo $data['alamat']; ?></textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    No HP
                </label>

                <input
                    type="text"
                    name="no_hp"
                    class="form-control"
                    value="<?php echo $data['no_hp']; ?>">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Tanggal Daftar
                </label>

                <input
                    type="date"
                    name="tanggal_daftar"
                    class="form-control"
                    value="<?php echo $data['tanggal_daftar']; ?>">

            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-success">
                Update
            </button>

            <a
                href="index.php"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include '../footer.php'; ?>
