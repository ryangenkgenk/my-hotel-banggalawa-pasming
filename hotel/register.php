<?php
include "config/koneksi.php";

// REGISTER
if(isset($_POST['register'])){

    $nama     = $_POST['nama'];
    $username = $_POST['username'];

    // TANPA MD5 BIAR SINKRON LOGIN
    $password = $_POST['password'];

    // CEK USERNAME SUDAH ADA / BELUM
    $cek = mysqli_query($koneksi,
    "SELECT * FROM users 
    WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Username sudah digunakan!');
        </script>
        ";

    } else {

        // SIMPAN USER
        $simpan = mysqli_query($koneksi,
        "INSERT INTO users(nama, username, password)
        VALUES('$nama','$username','$password')");

        if($simpan){

            echo "
            <script>
                alert('Register berhasil!');
                window.location='index.php';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Register gagal!');
            </script>
            ";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Register Admin</title>

    <link rel="stylesheet"
    href="assets/css/style.css?v=<?= time(); ?>">

</head>

<body>

<div class="container">

    <!-- LOGO -->
    <div class="logo-login">

        <img src="assets/img/logo.JPG">

    </div>

    <h2>Register Admin</h2>

    <form method="POST">

        <!-- NAMA -->
        <div class="input-group">

            <input type="text"
                   name="nama"
                   placeholder="Nama Lengkap"
                   required>

        </div>

        <!-- USERNAME -->
        <div class="input-group">

            <input type="text"
                   name="username"
                   placeholder="Username"
                   required>

        </div>

        <!-- PASSWORD -->
        <div class="input-group">

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                name="register"
                class="btn btn-register">

            Register

        </button>

    </form>

    <a href="index.php" class="link">

        Sudah punya akun? Login

    </a>

</div>

</body>
</html>