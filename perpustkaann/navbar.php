<?php
// Aktifkan session jika belum aktif
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek login
if (!isset($_SESSION['login'])) {
    header('Location: /perpustkaann/login.php');
    exit;
}

// Memanggil config.php
include_once __DIR__ . '/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f6fa;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#0d6efd;
            color:white;
            overflow-y:auto;
        }

        .sidebar h4{
            padding:20px;
            text-align:center;
            border-bottom:1px solid rgba(255,255,255,0.2);
            margin-bottom:0;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:15px 20px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        .content{
            margin-left:250px;
            padding:30px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            border-radius:10px;
            margin-bottom:25px;
            box-shadow:0 2px 8px rgba(0,0,0,0.08);
        }

        @media (max-width:768px){
            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .content{
                margin-left:0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">

    <h4>
        <i class="bi bi-book-half"></i><br>
        Perpustakaan
    </h4>

    <a href="<?php echo BASE_URL; ?>dashboard.php">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <?php if($_SESSION['role'] == 'admin'){ ?>

    <a href="<?php echo BASE_URL; ?>users/index.php">
        <i class="bi bi-person-badge-fill"></i>
        Kelola User
    </a>

    <?php } ?>

    <a href="<?php echo BASE_URL; ?>anggota/index.php">
        <i class="bi bi-people-fill"></i>
        Data Anggota
    </a>

    <a href="<?php echo BASE_URL; ?>kategori/index.php">
        <i class="bi bi-tags-fill"></i>
        Kategori Buku
    </a>

    <a href="<?php echo BASE_URL; ?>buku/index.php">
        <i class="bi bi-journal-bookmark-fill"></i>
        Data Buku
    </a>

    <a href="<?php echo BASE_URL; ?>peminjaman/index.php">
        <i class="bi bi-journal-plus"></i>
        Peminjaman
    </a>

    <a href="<?php echo BASE_URL; ?>pengembalian/index.php">
        <i class="bi bi-arrow-return-left"></i>
        Pengembalian
    </a>

    <a href="<?php echo BASE_URL; ?>laporan/index.php">
        <i class="bi bi-printer-fill"></i>
        Laporan
    </a>

    <a href="<?php echo BASE_URL; ?>logout.php">
        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</div>

<!-- Content -->
<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            Sistem Informasi Perpustakaan
        </h4>

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-person-circle fs-4"></i>

            <div>

                <strong><?php echo $_SESSION['nama']; ?></strong><br>

                <small><?php echo ucfirst($_SESSION['role']); ?></small>

            </div>

        </div>

    </div>