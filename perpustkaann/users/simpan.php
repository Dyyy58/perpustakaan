<?php
include '../koneksi.php';

// Ambil data dari form
$username = $_POST['username'];
$nama = $_POST['nama_lengkap'];
$password = $_POST['password'];
$role = $_POST['role'];

// Cek apakah username sudah ada
$cek = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
        alert('Username sudah digunakan!');
        window.location='tambah.php';
    </script>";

    exit;
}

// Enkripsi password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Simpan user
mysqli_query($conn,
    "INSERT INTO users
    (username,password,nama_lengkap,role,status)
    VALUES
    ('$username','$passwordHash','$nama','$role','Aktif')");

echo "<script>
    alert('User berhasil ditambahkan');
    window.location='index.php';
</script>";
?>