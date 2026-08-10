<?php
include '../navbar.php';
?>

<div class="card shadow-sm">

    <div class="card-header">
        <h4>Tambah Kategori Buku</h4>
    </div>

    <div class="card-body">

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    placeholder="Masukkan nama kategori"
                    required>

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
