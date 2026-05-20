<?php
session_start();
include 'koneksi.php';

if(isset($_POST['submit'])){

    $user_id = $_SESSION['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn,"
    INSERT INTO mahasiswa(
    user_id,
    nama,
    email,
    jurusan
    )
    VALUES(
    '$user_id',
    '$nama',
    '$email',
    '$jurusan'
    )
    ");

    echo "
    <script>
        alert('Pendaftaran berhasil');
        window.location='dashboard.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Pendaftaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Pendaftaran Mahasiswa</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jurusan</label>

                    <select name="jurusan" class="form-control">

                        <option>Teknik Informatika</option>
                        <option>Sistem Informasi</option>
                        <option>Manajemen</option>
                        <option>Akuntansi</option>

                    </select>

                </div>

                <button type="submit" name="submit" class="btn btn-primary">
                    Daftar
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>