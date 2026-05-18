<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// ================= TOTAL KAMAR =================
$query_kamar = mysqli_query($koneksi,"
SELECT COUNT(id_kamar) as total
FROM kamar
");

$data_kamar_total = mysqli_fetch_assoc($query_kamar);
$total_kamar = $data_kamar_total['total'];

// ================= KAMAR TERSEDIA =================
$query_tersedia = mysqli_query($koneksi,"
SELECT COUNT(id_kamar) as total
FROM kamar
WHERE status='Tersedia'
");

$data_tersedia = mysqli_fetch_assoc($query_tersedia);
$kamar_tersedia = $data_tersedia['total'];

// ================= TOTAL PENYEWA =================
$query_penyewa = mysqli_query($koneksi,"
SELECT COUNT(id_penyewa) as total
FROM penyewa
");

$data_penyewa = mysqli_fetch_assoc($query_penyewa);
$total_penyewa = $data_penyewa['total'];

// ================= TOTAL RESERVASI =================
$query_reservasi = mysqli_query($koneksi,"
SELECT COUNT(id_reservasi) as total
FROM reservasi
");

$data_reservasi = mysqli_fetch_assoc($query_reservasi);
$total_reservasi = $data_reservasi['total'];

// ================= TOTAL PENDAPATAN =================
$query_pendapatan = mysqli_query($koneksi,"
SELECT SUM(total_harga) as total
FROM reservasi
");

$data_pendapatan = mysqli_fetch_assoc($query_pendapatan);

$pendapatan = $data_pendapatan['total'] ?? 0;

// ================= DATA KAMAR =================
$data_kamar = mysqli_query($koneksi,"
SELECT * FROM kamar
ORDER BY id_kamar DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Hotel</title>

    <!-- CSS -->
    <link rel="stylesheet"
          href="assets/css/dashboard.css?v=<?= time(); ?>">

</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">

    <!-- ================= LOGO ================= -->
    <div class="sidebar-top">

        <img src="assets/img/logo.JPG"
             class="logo-kecil"
             alt="Logo Hotel">

        <div class="logo-text">

            <h2>Hotel Admin</h2>

            <p>Sistem Management</p>

        </div>

    </div>

    <!-- ================= MENU ================= -->
    <ul>

        <li>
            <a href="dashboard.php">
                Dashboard
            </a>
        </li>

        <li>
            <a href="kamar.php">
                Data Kamar
            </a>
        </li>

        <li>
            <a href="penyewa.php">
                Penyewa
            </a>
        </li>

        <li>
            <a href="reservasi.php">
                Reservasi
            </a>
        </li>

        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- ================= MAIN ================= -->
<div class="main">

    <!-- ================= TOPBAR ================= -->
    <div class="topbar">

        Selamat datang,
        <b><?= $_SESSION['nama']; ?></b>

    </div>

    <!-- ================= CARD ================= -->
    <div class="card-container">

        <!-- TOTAL KAMAR -->
        <div class="card blue">

            <span>Total Kamar</span>

            <h2>
                <?= number_format($total_kamar) ?>
            </h2>

        </div>

        <!-- KAMAR TERSEDIA -->
        <div class="card green">

            <span>Kamar Tersedia</span>

            <h2>
                <?= number_format($kamar_tersedia) ?>
            </h2>

        </div>

        <!-- PENYEWA -->
        <div class="card orange">

            <span>Total Penyewa</span>

            <h2>
                <?= number_format($total_penyewa) ?>
            </h2>

        </div>

        <!-- RESERVASI -->
        <div class="card red">

            <span>Total Reservasi</span>

            <h2>
                <?= number_format($total_reservasi) ?>
            </h2>

        </div>

        <!-- PENDAPATAN -->
        <div class="card purple">

            <span>Total Pendapatan</span>

            <h2 class="pendapatan-text">
                Rp <?= number_format($pendapatan,0,',','.') ?>
            </h2>

        </div>

    </div>

    <!-- ================= HEADER TABLE ================= -->
    <div class="table-header">

        <h3>Data Kamar</h3>

        <a href="tambah_kamar.php"
           class="btn btn-tambah">

            + Tambah Kamar

        </a>

    </div>

    <!-- ================= TABLE ================= -->
    <table>

        <tr>

            <th>No</th>

            <th>Nomor</th>

            <th>Jenis</th>

            <th>Harga</th>

            <th>Status</th>

            <th>Aksi</th>

        </tr>

        <?php
        $no = 1;

        while($k = mysqli_fetch_assoc($data_kamar)){
        ?>

        <tr>

            <td>
                <?= $no++; ?>
            </td>

            <td>
                <?= $k['nomor_kamar']; ?>
            </td>

            <td>
                <?= $k['jenis']; ?>
            </td>

            <td>
                Rp <?= number_format($k['harga'],0,',','.'); ?>
            </td>

            <td>

                <?php if($k['status'] == 'Tersedia'){ ?>

                    <span style="
                        background:#1cc88a;
                        color:white;
                        padding:6px 12px;
                        border-radius:20px;
                        font-size:13px;
                    ">
                        Tersedia
                    </span>

                <?php } else { ?>

                    <span style="
                        background:#e74a3b;
                        color:white;
                        padding:6px 12px;
                        border-radius:20px;
                        font-size:13px;
                    ">
                        Tidak Tersedia
                    </span>

                <?php } ?>

            </td>

            <td>

                <a href="edit_kamar.php?id=<?= $k['id_kamar']; ?>"
                   class="btn btn-edit">

                    Edit

                </a>

                <a href="hapus_kamar.php?id=<?= $k['id_kamar']; ?>"
                   class="btn btn-hapus"
                   onclick="return confirm('Yakin ingin menghapus data?')">

                    Hapus

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>