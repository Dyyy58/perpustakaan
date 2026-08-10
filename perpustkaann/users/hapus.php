<?php
include '../koneksi.php';

// Ambil ID user
$id = $_GET['id'];

// Ambil data user
$query = mysqli_query($conn,
    "SELECT * FROM users WHERE id_user='$id'");

$data = mysqli_fetch_assoc($query);

// Jangan izinkan admin menonaktifkan dirinya sendiri
session_start();

if($id == $_SESSION['id_user']){

    echo "<script>
        alert('Anda tidak dapat menonaktifkan akun yang sedang digunakan!');
        window.location='index.php';
    </script>";

    exit;
}

// Toggle status
if($data['status'] == 'Aktif'){

    $statusBaru = 'Nonaktif';

}else{

    $statusBaru = 'Aktif';

}

// Update status
mysqli_query($conn,
    "UPDATE users
     SET status='$statusBaru'
     WHERE id_user='$id'");

echo "<script>
    alert('Status user berhasil diubah menjadi $statusBaru');
    window.location='index.php';
</script>";
?>