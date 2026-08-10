<?php
session_start();

if (isset($_SESSION['login'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f0f2f5;
        }

        .login-box{
            width:400px;
            margin:100px auto;
        }

        .card{
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="card">
        <div class="card-body">

            <h3 class="text-center mb-4">
                Login Perpustakaan
            </h3>

            <form action="proses_login.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>

