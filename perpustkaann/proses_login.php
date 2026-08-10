<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);

    // Cek status
    if($data['status'] != 'Aktif'){

        echo "<script>
            alert('User tidak aktif');
            window.location='login.php';
        </script>";

        exit;
    }

    // Password hash
    if(password_verify($password, $data['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];

        header('Location: dashboard.php');
        exit;

    }else{

        echo "<script>
            alert('Password salah');
            window.location='login.php';
        </script>";

    }

}else{

    echo "<script>
        alert('Username tidak ditemukan');
        window.location='login.php';
    </script>";

}
?>