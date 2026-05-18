<?php
include "config/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM penyewa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Penyewa</title>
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

        <h3>Data Penyewa</h3>

        <a href="tambah_penyewa.php" class="btn btn-tambah">
            + Tambah
        </a>

    </div>

    <!-- TABLE -->
    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($p = mysqli_fetch_assoc($data)) { ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $p['nama'] ?></td>

            <td><?= $p['no_hp'] ?></td>

            <td><?= $p['alamat'] ?></td>

            <td>

                <a href="edit_penyewa.php?id=<?= $p['id_penyewa'] ?>" 
                   class="btn btn-edit">

                   Edit

                </a>

                <a href="hapus_penyewa.php?id=<?= $p['id_penyewa'] ?>" 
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