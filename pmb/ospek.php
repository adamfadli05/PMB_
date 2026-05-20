<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE mahasiswa
SET ospek='Sudah Mengikuti'
WHERE id='$id'
");

echo "
<script>
alert('OSPEK berhasil');
window.location='hasil.php';
</script>
";
?>