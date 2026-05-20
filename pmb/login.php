<?php
session_start();
require 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = MD5($_POST['password']);

    $query = mysqli_query($conn,"
    SELECT * FROM users
    WHERE email='$email'
    AND password='$password'
    ");

    $data = mysqli_fetch_assoc($query);

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;
        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }

    } else {

        echo "
        <script>
            alert('Email atau Password salah');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h3>LOGIN PMB</h3>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>