<?php
include '../navbar.php';
include '../koneksi.php';

// Membuat kode buku otomatis
$query = mysqli_query($conn,
    "SELECT MAX(kode_buku) AS kode FROM buku");

$data = mysqli_fetch_assoc($query);

$kode = $data['kode'];

if($kode == ''){
    $kodeBaru = 'BK001';
}else{

    $angka = (int) substr($kode,2);

    $angka++;

    $kodeBaru = 'BK'.str_pad($angka,3,'0',STR_PAD_LEFT);

}

// Ambil data kategori
$kategori = mysqli_query($conn,
    "SELECT * FROM kategori_buku ORDER BY nama_kategori ASC");
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Tambah Buku</h4>
    </div>

    <div class="card-body">

        <form action="simpan.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Kode Buku</label>
                <input
                    type="text"
                    name="kode_buku"
                    class="form-control"
                    value="<?php echo $kodeBaru; ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Buku</label>

                <select
                    name="id_kategori"
                    class="form-select"
                    required>

                    <option value="">-- Pilih Kategori --</option>

                    <?php while($k = mysqli_fetch_assoc($kategori)){ ?>

                    <option value="<?php echo $k['id_kategori']; ?>">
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
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Penerbit</label>
                <input
                    type="text"
                    name="penerbit"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Terbit</label>
                <input
                    type="number"
                    name="tahun_terbit"
                    class="form-control"
                    min="1900"
                    max="2100">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Buku</label>
                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    min="0"
                    value="1">
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<?php include '../footer.php'; ?>
