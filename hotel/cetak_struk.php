<?php
// 1. ATUR TIMEZONE AGAR WAKTU WIB AKURAT
date_default_timezone_set('Asia/Jakarta');

include "config/koneksi.php";

$id = $_GET['id'];

// Ambil data reservasi
$query = mysqli_query($koneksi, "
    SELECT 
        reservasi.*,
        penyewa.nama,
        kamar.nomor_kamar,
        kamar.jenis
    FROM reservasi
    JOIN penyewa ON reservasi.id_penyewa = penyewa.id_penyewa
    JOIN kamar ON reservasi.id_kamar = kamar.id_kamar
    WHERE reservasi.id_reservasi = '$id'
");

$data = mysqli_fetch_assoc($query);

/* ================= LAMA INAP ================= */
// Menggunakan fungsi DateTime agar perhitungan selisih hari akurat
$tgl_masuk  = new DateTime($data['tgl_masuk']);
$tgl_keluar = new DateTime($data['tgl_keluar']);
$selisih    = $tgl_masuk->diff($tgl_keluar);
$lama       = $selisih->days;

if ($lama <= 0) {
    $lama = 1;
}

/* ================= FORMAT INVOICE ================= */
$invoice = "INV/HTL/" . date('Y') . "/" . str_pad($data['id_reservasi'], 5, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Hotel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            background: #e5e5e5;
            padding: 30px;
        }
        .struk {
            width: 370px;
            background: white;
            margin: auto;
            padding: 25px;
            border: 1px solid #000;
        }
        /* HEADER */
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header h2 {
            font-size: 21px;
            margin-bottom: 6px;
        }
        .header p {
            font-size: 12px;
            line-height: 1.7;
        }
        /* INFO */
        .info {
            font-size: 13px;
            margin-bottom: 15px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 4px 0;
            vertical-align: top;
        }
        /* GARIS */
        .garis {
            border-top: 1px dashed #000;
            margin: 15px 0;
        }
        /* TABLE */
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .table th {
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            text-align: left;
        }
        .table td {
            padding: 10px 0;
            vertical-align: top;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        
        /* TOTAL */
        .total {
            margin-top: 15px;
            border-top: 1px dashed #000;
            padding-top: 12px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            font-weight: bold;
        }
        /* STATUS */
        .status {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
        }
        /* FOOTER */
        .footer {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }
        /* BUTTON */
        .btn-print {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            border: none;
            background: black;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-print:hover { opacity: 0.9; }
        
        /* PRINT */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .struk { border: none; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="struk">
    <!-- HEADER -->
    <div class="header">
        <h2>HOTEL BANGGALAWA PASMING</h2>
        <p>Jl. Pasar Minggu Raya<br>Jakarta Selatan</p>
    </div>

    <!-- INFO -->
    <div class="info">
        <table>
            <tr>
                <td>No Invoice</td>
                <td>: <?= $invoice; ?></td>
            </tr>
            <tr>
                <td>Tanggal Struk</td>
                <td>: <?= date('d-m-Y'); ?></td>
            </tr>
            <tr>
                <td>Jam Cetak</td>
                <td>: <?= date('H:i'); ?> WIB</td>
            </tr>
            <tr>
                <td>Nama Tamu</td>
                <td>: <?= htmlspecialchars($data['nama']); ?></td>
            </tr>
            <tr>
                <td>Kamar</td>
                <td>: <?= htmlspecialchars($data['nomor_kamar']); ?></td>
            </tr>
            <tr>
                <td>Jenis Kamar</td>
                <td>: <?= htmlspecialchars($data['jenis']); ?></td>
            </tr>
            <tr>
                <td>Check In</td>
                <td>: <?= date('d-m-Y', strtotime($data['tgl_masuk'])); ?></td>
            </tr>
            <tr>
                <td>Check Out</td>
                <td>: <?= date('d-m-Y', strtotime($data['tgl_keluar'])); ?></td>
            </tr>
            <tr>
                <td>Lama Inap</td>
                <td>: <?= $lama; ?> Hari</td>
            </tr>
            <tr>
                <td>Pembayaran</td>
                <td>: <?= htmlspecialchars($data['metode_pembayaran']); ?></td>
            </tr>
        </table>
    </div>

    <div class="garis"></div>

    <!-- DETAIL -->
    <table class="table">
        <tr>
            <th>Deskripsi</th>
            <th class="center">Hari</th>
            <th class="right">Total</th>
        </tr>
        <tr>
            <td>
                Menginap Kamar <?= htmlspecialchars($data['nomor_kamar']); ?><br>
                Tipe <?= htmlspecialchars($data['jenis']); ?>
            </td>
            <td class="center"><?= $lama; ?></td>
            <td class="right">Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <!-- TOTAL -->
    <div class="total">
        <div class="total-row">
            <span>TOTAL</span>
            <span>Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></span>
        </div>
    </div>

    <!-- STATUS -->
    <div class="status">
        STATUS : <?= strtoupper(htmlspecialchars($data['status_pembayaran'])); ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Terima kasih telah menginap<br>di Hotel Banggalawa Pasming
    </div>

    <!-- BUTTON -->
    <button onclick="window.print()" class="btn-print">CETAK STRUK</button>
</div>

</body>
</html>