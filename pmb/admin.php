<?php
session_start();
include 'koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
}

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $status_berkas = $_POST['status_berkas'];
    $nilai = $_POST['nilai'];

    if($nilai >= 75){
        $hasil = "Lulus";
    } else {
        $hasil = "Tidak Lulus";
    }

    mysqli_query($conn,"
    UPDATE mahasiswa SET
    status_berkas='$status_berkas',
    nilai_ujian='$nilai',
    hasil='$hasil'
    WHERE id='$id'
    ");
}

$data = mysqli_query($conn,"
SELECT * FROM mahasiswa
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin PMB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between">

        <h2>ADMIN PMB</h2>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <hr>

    <table class="table table-bordered">

        <tr>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Status Berkas</th>
            <th>Nilai Ujian</th>
            <th>Hasil</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

        <tr>

            <form method="POST">

            <td><?= $d['nama']; ?></td>

            <td><?= $d['jurusan']; ?></td>

            <td>

                <select name="status_berkas" class="form-control">

                    <option>Pending</option>
                    <option>Lolos</option>
                    <option>Ditolak</option>

                </select>

            </td>

            <td>
                <input type="number" name="nilai" class="form-control">
            </td>

            <td>
                <?= $d['hasil']; ?>
            </td>

            <td>

                <input type="hidden" name="id" value="<?= $d['id']; ?>">

                <button type="submit" name="update" class="btn btn-success">
                    Update
                </button>

            </td>

            </form>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>