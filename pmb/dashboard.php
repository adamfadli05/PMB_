<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>
                Selamat Datang,
                <?= $_SESSION['nama']; ?>
            </h2>

            <hr>

            <a href="daftar.php" class="btn btn-primary">
                Pendaftaran Online
            </a>

            <a href="hasil.php" class="btn btn-success">
                Pengumuman
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</div>

</body>
</html>