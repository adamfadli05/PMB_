<?php
session_start();
include 'koneksi.php';

$user_id = $_SESSION['id'];

$data = mysqli_query($conn,"
SELECT * FROM mahasiswa
WHERE user_id='$user_id'
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Pengumuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Pengumuman Hasil</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Hasil</th>
                    <th>Pembayaran</th>
                    <th>OSPEK</th>
                </tr>

                <?php while($d = mysqli_fetch_assoc($data)){ ?>

                <tr>

                    <td><?= $d['nama']; ?></td>

                    <td><?= $d['jurusan']; ?></td>

                    <td><?= $d['hasil']; ?></td>

                    <td>

                        <?= $d['pembayaran']; ?>

                        <br><br>

                        <a href="daftar_ulang.php?id=<?= $d['id']; ?>"
                        class="btn btn-primary btn-sm">

                        Bayar

                        </a>

                    </td>

                    <td>

                        <?= $d['ospek']; ?>

                        <br><br>

                        <a href="ospek.php?id=<?= $d['id']; ?>"
                        class="btn btn-success btn-sm">

                        Ikut OSPEK

                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>