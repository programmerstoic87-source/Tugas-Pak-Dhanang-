<?php
session_start();
include 'config.php'; 

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Ambil data dari tabel db_ekstra
    $result = mysqli_query($conn, "SELECT * FROM db_ekstra WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    // Cek password menggunakan hash
    $_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role']; // Sekarang namanya sama-sama 'role'
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login Ekskul</title>
</head>
<body class="bg-primary">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 card p-4 shadow">
            <h4 class="text-center mb-4">Login Pendaftaran Ekskul</h4>
            
            <?php if(isset($error)) : ?>
                <div class='alert alert-danger'><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button name="login" class="btn btn-success w-100">Login</button>
            </form>
            <p class="mt-3 text-center">Belum punya akun? <a href="register.php">Daftar</a></p>
        </div>
    </div>
</div>
</body>
</html>