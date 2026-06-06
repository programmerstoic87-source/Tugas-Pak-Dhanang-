<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard</title>
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Ekskul App</span>
    <span class="text-white">Halo, <b><?= $_SESSION['username']; ?></b> (<?= ucfirst($role); ?>) | <a href="logout.php" class="btn btn-sm btn-danger">Logout</a></span>
</nav>

<div class="container mt-4">
    <h3>Data Pendaftaran Ekstrakurikuler</h3>
    <hr>
    
    <?php if ($role == 'admin'): ?>
        <button class="btn btn-primary mb-3">Insert Data Baru (Admin Only)</button>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Nama Ekskul</th>
                <?php if ($role == 'admin'): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Budi Santoso</td>
                <td>Pramuka</td>
                <?php if ($role == 'admin'): ?>
                    <td>
                        <button class="btn btn-sm btn-warning">Update</button>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </td>
                <?php endif; ?>
            </tr>
        </tbody>
    </table>
    
    <?php if ($role == 'user'): ?>
        <div class="alert alert-info small">Anda sedang login sebagai User: Hanya diperbolehkan melihat data.</div>
    <?php endif; ?>
</div>
</body>
</html>