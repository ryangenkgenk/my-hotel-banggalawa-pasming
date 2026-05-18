<?php
include "config/koneksi.php";

$data = mysqli_query($koneksi,"
SELECT 
    reservasi.*,
    penyewa.nama,
    kamar.nomor_kamar,
    kamar.jenis

FROM reservasi

JOIN penyewa
ON reservasi.id_penyewa = penyewa.id_penyewa

JOIN kamar
ON reservasi.id_kamar = kamar.id_kamar

ORDER BY reservasi.id_reservasi DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Reservasi</title>

<link rel="stylesheet"
      href="assets/css/dashboard.css?v=<?= time(); ?>">

<style>

.table-container{
    overflow-x:auto;
}

table{
    min-width:1200px;
}

th{
    font-size:13px;
    padding:12px;
}

td{
    font-size:13px;
    padding:10px;
}

.status{

    padding:6px 12px;

    border-radius:20px;

    color:white;

    font-size:11px;

    font-weight:bold;

    display:inline-block;
}

.lunas{
    background:#1cc88a;
}

.belum{
    background:#e74a3b;
}

.aksi{
    display:flex;
    gap:5px;
    justify-content:center;
}

.btn-mini{

    padding:7px 10px;

    border-radius:7px;

    color:white;

    text-decoration:none;

    font-size:12px;

    font-weight:600;
}

.btn-edit{
    background:#f6c23e;
}

.btn-cetak{
    background:#36b9cc;
}

.btn-hapus{
    background:#e74a3b;
}

.judul-page{
    margin-bottom:20px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-top">

        <img src="/hotel/assets/img/logo.jpg"
             class="logo-kecil">

        <div class="logo-text">

            <h2>Hotel Admin</h2>

            <p>Sistem Management</p>

        </div>

    </div>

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

    <!-- TOPBAR -->
    <div class="topbar">

        <h2 class="judul-page">

            Data Reservasi Hotel

        </h2>

    </div>

    <!-- HEADER -->
    <div class="table-header">

        <h3>Reservasi</h3>

        <a href="tambah_reservasi.php"
           class="btn btn-tambah">

            + Tambah Reservasi

        </a>

    </div>

    <!-- TABLE -->
    <div class="table-container">

    <table>

        <tr>

            <th>No</th>

            <th>Nama</th>

            <th>Kamar</th>

            <th>Jenis</th>

            <th>Masuk</th>

            <th>Keluar</th>

            <th>Lama</th>

            <th>Total</th>

            <th>Pembayaran</th>

            <th>Status</th>

            <th>Aksi</th>

        </tr>

        <?php
        $no = 1;

        while($r = mysqli_fetch_assoc($data)){

            $lama = (strtotime($r['tgl_keluar']) - strtotime($r['tgl_masuk'])) / (60*60*24);

            if($lama <= 0){
                $lama = 1;
            }
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= $r['nama']; ?></td>

            <td><?= $r['nomor_kamar']; ?></td>

            <td><?= $r['jenis']; ?></td>

            <td><?= $r['tgl_masuk']; ?></td>

            <td><?= $r['tgl_keluar']; ?></td>

            <td><?= $lama; ?> Hari</td>

            <td>

                Rp <?= number_format($r['total_harga'],0,',','.'); ?>

            </td>

            <td>

                <?= $r['metode_pembayaran']; ?>

            </td>

            <td>

                <?php if($r['status_pembayaran']=="Lunas"){ ?>

                    <span class="status lunas">

                        Lunas

                    </span>

                <?php } else { ?>

                    <span class="status belum">

                        Belum

                    </span>

                <?php } ?>

            </td>

            <td>

                <div class="aksi">

                    <a href="edit_reservasi.php?id=<?= $r['id_reservasi']; ?>"
                       class="btn-mini btn-edit">

                        Edit

                    </a>

                    <a href="cetak_struk.php?id=<?= $r['id_reservasi']; ?>"
                       class="btn-mini btn-cetak"
                       target="_blank">

                        Cetak

                    </a>

                    <a href="hapus_reservasi.php?id=<?= $r['id_reservasi']; ?>"
                       class="btn-mini btn-hapus"
                       onclick="return confirm('Yakin hapus data?')">

                        Hapus

                    </a>

                </div>

            </td>

        </tr>

        <?php } ?>

    </table>

    </div>

</div>

</body>
</html>