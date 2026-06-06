<?php
include 'config.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil Daftar!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Register Ekskul</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 card p-4 shadow">
            <h4 class="text-center">Daftar Akun Baru</h4>
            <form method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <select name="role" class="form-select mb-3">
                    <option value="user">User (View Only)</option>
                    <option value="admin">Admin (Full Access)</option>
                </select>
                <button name="register" class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="mt-3 text-center text-muted">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
</body>
</html>