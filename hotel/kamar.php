<?php
include "config/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM kamar");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kamar</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-top">

        <img src="assets/img/logo.JPG" class="logo-kecil">

        <div class="logo-text">
            <h2>Hotel Admin</h2>
            <p>Sistem Management</p>
        </div>

    </div>

    <!-- MENU -->
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="kamar.php">Data Kamar</a></li>
        <li><a href="penyewa.php">Penyewa</a></li>
        <li><a href="reservasi.php">Reservasi</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>

</div>

<!-- MAIN -->
<div class="main">

    <div class="topbar">
        Selamat Datang Admin
    </div>

    <!-- HEADER -->
    <div class="table-header">

        <h3>Data Kamar</h3>

        <a href="tambah_kamar.php" class="btn btn-tambah">
            + Tambah
        </a>

    </div>

    <!-- TABLE -->
    <table>

        <tr>
            <th>No</th>
            <th>Nomor</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($k = mysqli_fetch_assoc($data)) { ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $k['nomor_kamar'] ?></td>

            <td><?= $k['jenis'] ?></td>

            <td>
                Rp <?= number_format($k['harga'],0,',','.') ?>
            </td>

            <td><?= $k['status'] ?></td>

            <td>

                <a href="edit_kamar.php?id=<?= $k['id_kamar'] ?>" 
                   class="btn btn-edit">

                   Edit

                </a>

                <a href="hapus_kamar.php?id=<?= $k['id_kamar'] ?>" 
                   class="btn btn-hapus">

                   Hapus

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>