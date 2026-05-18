<?php
session_start();
include "config/koneksi.php";

// LOGIN
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // CEK USER
    $cek = mysqli_query($koneksi,
    "SELECT * FROM users 
    WHERE username='$username' 
    AND password='$password'");

    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        $_SESSION['login'] = true;
        $_SESSION['nama'] = $data['nama'];

        header("Location: dashboard.php");
        exit;

    } else {

        echo "
        <script>
            alert('Username atau Password salah!');
        </script>
        ";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login Admin</title>

    <link rel="stylesheet" 
    href="assets/css/style.css?v=<?= time(); ?>">

</head>

<body>

<div class="container">

    <!-- LOGO -->
    <div class="logo-login">
        <img src="assets/img/logo.JPG">
    </div>

    <h2>Login Admin</h2>

    <form method="POST">

        <div class="input-group">
            <input type="text" 
                   name="username" 
                   placeholder="Username"
                   required>
        </div>

        <div class="input-group">
            <input type="password" 
                   name="password" 
                   placeholder="Password"
                   required>
        </div>

        <button type="submit" 
                name="login" 
                class="btn btn-login">

            Login

        </button>

    </form>

    <a href="register.php" class="link">
        Belum punya akun? Register
    </a>

</div>

</body>
</html>