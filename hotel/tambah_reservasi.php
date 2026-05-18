<?php
include "config/koneksi.php";

/* ================= AMBIL DATA ================= */

// KAMAR TERSEDIA
$kamar = mysqli_query($koneksi,"
SELECT * FROM kamar
WHERE status='Tersedia'
");

// DATA PENYEWA
$penyewa = mysqli_query($koneksi,"
SELECT * FROM penyewa
");

/* ================= SIMPAN RESERVASI ================= */

if(isset($_POST['simpan'])){

    $id_penyewa = $_POST['id_penyewa'];
    $id_kamar   = $_POST['id_kamar'];

    $tgl_masuk  = $_POST['tgl_masuk'];
    $tgl_keluar = $_POST['tgl_keluar'];

    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status_pembayaran = $_POST['status_pembayaran'];

    // AMBIL DATA KAMAR
    $data_kamar = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT * FROM kamar
    WHERE id_kamar='$id_kamar'
    "));

    $harga = $data_kamar['harga'];

    // HITUNG LAMA INAP
    $lama = (strtotime($tgl_keluar) - strtotime($tgl_masuk)) / (60*60*24);

    // MINIMAL 1 HARI
    if($lama <= 0){
        $lama = 1;
    }

    // TOTAL HARGA
    $total = $lama * $harga;

    // SIMPAN RESERVASI
    $simpan = mysqli_query($koneksi,"
    INSERT INTO reservasi VALUES(
        '',
        '$id_penyewa',
        '$id_kamar',
        '$tgl_masuk',
        '$tgl_keluar',
        '$lama',
        '$total',
        '$metode_pembayaran',
        '$status_pembayaran'
    )
    ");

    // JIKA BERHASIL
    if($simpan){

        // UPDATE STATUS KAMAR
        mysqli_query($koneksi,"
        UPDATE kamar
        SET status='Tidak Tersedia'
        WHERE id_kamar='$id_kamar'
        ");

        echo "
        <script>
            alert('Reservasi berhasil ditambahkan!');
            window.location='reservasi.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Gagal menambahkan reservasi!');
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Reservasi</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

    /* ================= RESET ================= */
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    /* ================= BODY ================= */
    body{
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#eef2ff,#f5f7ff);
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:20px;
    }

    /* ================= CONTAINER ================= */
    .form-container{
        width:100%;
        max-width:560px;
        background:#fff;
        padding:40px;
        border-radius:24px;
        box-shadow:0 12px 35px rgba(0,0,0,0.08);
        position:relative;
        overflow:hidden;
    }

    .form-container::before{
        content:'';
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:7px;
        background:linear-gradient(90deg,#4e73df,#224abe);
    }

    /* ================= TITLE ================= */
    h2{
        text-align:center;
        margin-bottom:30px;
        font-size:32px;
        color:#2d3748;
        font-weight:700;
    }

    /* ================= FORM ================= */
    .form-group{
        margin-bottom:20px;
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        color:#4a5568;
    }

    input,
    select{
        width:100%;
        padding:14px;
        border:1px solid #dbe2ef;
        border-radius:14px;
        background:#f8fbff;
        outline:none;
        font-size:15px;
        transition:0.3s;
    }

    input:focus,
    select:focus{
        border-color:#4e73df;
        background:#fff;
        box-shadow:0 0 0 4px rgba(78,115,223,0.15);
    }

    /* ================= BUTTON ================= */
    .btn{
        width:100%;
        padding:15px;
        border:none;
        border-radius:14px;
        background:linear-gradient(135deg,#4e73df,#224abe);
        color:white;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        transition:0.3s;
    }

    .btn:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 20px rgba(78,115,223,0.25);
    }

    /* ================= BACK ================= */
    .back{
        display:block;
        text-align:center;
        margin-top:20px;
        text-decoration:none;
        color:#4e73df;
        font-weight:500;
    }

    .back:hover{
        color:#224abe;
    }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Tambah Reservasi</h2>

    <form method="POST">

        <!-- PENYEWA -->
        <div class="form-group">

            <label>Pilih Penyewa</label>

            <select name="id_penyewa" required>

                <option value="">
                    -- Pilih Penyewa --
                </option>

                <?php while($p = mysqli_fetch_assoc($penyewa)){ ?>

                <option value="<?= $p['id_penyewa']; ?>">
                    <?= $p['nama']; ?>
                </option>

                <?php } ?>

            </select>

        </div>

        <!-- KAMAR -->
        <div class="form-group">

            <label>Pilih Kamar</label>

            <select name="id_kamar" required>

                <option value="">
                    -- Pilih Kamar --
                </option>

                <?php while($k = mysqli_fetch_assoc($kamar)){ ?>

                <option value="<?= $k['id_kamar']; ?>">

                    Kamar <?= $k['nomor_kamar']; ?>
                    - <?= $k['jenis']; ?>
                    - Rp <?= number_format($k['harga'],0,',','.'); ?>

                </option>

                <?php } ?>

            </select>

        </div>

        <!-- TANGGAL MASUK -->
        <div class="form-group">

            <label>Tanggal Masuk</label>

            <input type="date"
                   name="tgl_masuk"
                   required>

        </div>

        <!-- TANGGAL KELUAR -->
        <div class="form-group">

            <label>Tanggal Keluar</label>

            <input type="date"
                   name="tgl_keluar"
                   required>

        </div>

        <!-- METODE PEMBAYARAN -->
        <div class="form-group">

            <label>Metode Pembayaran</label>

            <select name="metode_pembayaran" required>

                <option value="">
                    -- Pilih Metode --
                </option>

                <option value="Cash">
                    Cash
                </option>

                <option value="Transfer Bank">
                    Transfer Bank
                </option>

                <option value="E-Wallet">
                    E-Wallet
                </option>

            </select>

        </div>

        <!-- STATUS PEMBAYARAN -->
        <div class="form-group">

            <label>Status Pembayaran</label>

            <select name="status_pembayaran" required>

                <option value="Lunas">
                    Lunas
                </option>

                <option value="Belum Lunas">
                    Belum Lunas
                </option>

            </select>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                name="simpan"
                class="btn">

            Simpan Reservasi

        </button>

    </form>

    <a href="reservasi.php" class="back">

        ← Kembali ke Data Reservasi

    </a>

</div>

</body>
</html>