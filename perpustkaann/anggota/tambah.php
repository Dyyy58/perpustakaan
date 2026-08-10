<?php
include '../navbar.php';
include '../koneksi.php';

// Membuat kode anggota otomatis
$query = mysqli_query($conn,
    "SELECT MAX(kode_anggota) AS kode FROM anggota");

$data = mysqli_fetch_assoc($query);

$kode = $data['kode'];

if($kode == ''){
    $kodeBaru = 'AG001';
}else{

    $angka = (int) substr($kode,2);

    $angka++;

    $kodeBaru = 'AG'.str_pad($angka,3,'0',STR_PAD_LEFT);

}
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Tambah Anggota</h4>
    </div>

    <div class="card-body">

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Kode Anggota
                </label>

                <input
                    type="text"
                    name="kode_anggota"
                    class="form-control"
                    value="<?php echo $kodeBaru; ?>"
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
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jenis Kelamin
                </label>

                <select
                    name="jenis_kelamin"
                    class="form-select"
                    required>

                    <option value="">
                        -- Pilih --
                    </option>

                    <option value="Laki-laki">
                        Laki-laki
                    </option>

                    <option value="Perempuan">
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
                    rows="3"></textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    No HP
                </label>

                <input
                    type="text"
                    name="no_hp"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Tanggal Daftar
                </label>

                <input
                    type="date"
                    name="tanggal_daftar"
                    class="form-control"
                    value="<?php echo date('Y-m-d'); ?>">

            </div>

            <button class="btn btn-primary">
                Simpan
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
