<?php
include "config/koneksi.php";

/* ================= AMBIL ID ================= */
$id = $_GET['id'];

/* ================= DATA RESERVASI ================= */
$reservasi = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM reservasi
WHERE id_reservasi='$id'
"));

/* ================= DATA PENYEWA ================= */
$penyewa = mysqli_query($koneksi,"
SELECT * FROM penyewa
");

/* ================= DATA KAMAR ================= */
/* HANYA TAMPILKAN KAMAR TERSEDIA */
/* + kamar yang sedang dipakai reservasi ini */
$kamar = mysqli_query($koneksi,"
SELECT * FROM kamar

WHERE status='Tersedia'

OR id_kamar='$reservasi[id_kamar]'
");

/* ================= UPDATE DATA ================= */
if(isset($_POST['update'])){

    $id_penyewa = $_POST['id_penyewa'];
    $id_kamar   = $_POST['id_kamar'];

    $tgl_masuk  = $_POST['tgl_masuk'];
    $tgl_keluar = $_POST['tgl_keluar'];

    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status_pembayaran = $_POST['status_pembayaran'];

    /* ================= AMBIL DATA KAMAR ================= */
    $data_kamar = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT * FROM kamar
    WHERE id_kamar='$id_kamar'
    "));

    $harga = $data_kamar['harga'];

    /* ================= HITUNG LAMA ================= */
    $lama = (strtotime($tgl_keluar) - strtotime($tgl_masuk)) / (60*60*24);

    if($lama <= 0){
        $lama = 1;
    }

    /* ================= TOTAL ================= */
    $total = $lama * $harga;

    /* ================= AMBIL KAMAR LAMA ================= */
    $kamar_lama = $reservasi['id_kamar'];

    /* ================= UPDATE RESERVASI ================= */
    $update = mysqli_query($koneksi,"
    UPDATE reservasi SET

    id_penyewa='$id_penyewa',
    id_kamar='$id_kamar',

    tgl_masuk='$tgl_masuk',
    tgl_keluar='$tgl_keluar',

    total_harga='$total',

    metode_pembayaran='$metode_pembayaran',
    status_pembayaran='$status_pembayaran'

    WHERE id_reservasi='$id'
    ");

    /* ================= UPDATE STATUS KAMAR ================= */

    /* kamar lama jadi tersedia */
    mysqli_query($koneksi,"
    UPDATE kamar
    SET status='Tersedia'
    WHERE id_kamar='$kamar_lama'
    ");

    /* kamar baru jadi tidak tersedia */
    mysqli_query($koneksi,"
    UPDATE kamar
    SET status='Tidak Tersedia'
    WHERE id_kamar='$id_kamar'
    ");

    if($update){

        echo "
        <script>

            alert('Data reservasi berhasil diupdate!');

            window.location='reservasi.php';

        </script>
        ";

    }else{

        echo "
        <script>

            alert('Gagal update data!');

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

    <title>Edit Reservasi</title>

    <link rel="stylesheet"
          href="assets/css/dashboard.css?v=<?= time(); ?>">

    <style>

    body{
        background:#f5f6fa;
        font-family:'Segoe UI',sans-serif;
    }

    .form-container{

        width:100%;
        max-width:600px;

        background:white;

        margin:40px auto;

        padding:35px;

        border-radius:20px;

        box-shadow:0 5px 20px rgba(0,0,0,0.08);
    }

    .form-container h2{

        margin-bottom:25px;

        color:#333;

        text-align:center;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-group label{

        display:block;

        margin-bottom:8px;

        font-weight:600;

        color:#444;
    }

    .form-group input,
    .form-group select{

        width:100%;

        padding:13px;

        border:1px solid #dcdfe6;

        border-radius:10px;

        outline:none;

        background:#f9fbff;

        transition:0.3s;
    }

    .form-group input:focus,
    .form-group select:focus{

        border-color:#4e73df;

        box-shadow:0 0 5px rgba(78,115,223,0.3);
    }

    .btn-update{

        width:100%;

        padding:14px;

        border:none;

        border-radius:10px;

        background:#4e73df;

        color:white;

        font-size:16px;

        font-weight:bold;

        cursor:pointer;

        transition:0.3s;
    }

    .btn-update:hover{
        background:#224abe;
    }

    .back{

        display:block;

        margin-top:18px;

        text-align:center;

        color:#4e73df;

        text-decoration:none;
    }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Edit Reservasi</h2>

    <form method="POST">

        <!-- PENYEWA -->
        <div class="form-group">

            <label>Pilih Penyewa</label>

            <select name="id_penyewa" required>

                <?php while($p = mysqli_fetch_assoc($penyewa)){ ?>

                <option value="<?= $p['id_penyewa']; ?>"

                    <?= ($reservasi['id_penyewa']==$p['id_penyewa']) ? 'selected' : ''; ?>>

                    <?= $p['nama']; ?>

                </option>

                <?php } ?>

            </select>

        </div>

        <!-- KAMAR -->
        <div class="form-group">

            <label>Pilih Kamar</label>

            <select name="id_kamar" required>

                <?php while($k = mysqli_fetch_assoc($kamar)){ ?>

                <option value="<?= $k['id_kamar']; ?>"

                    <?= ($reservasi['id_kamar']==$k['id_kamar']) ? 'selected' : ''; ?>>

                    Kamar <?= $k['nomor_kamar']; ?>
                    - <?= $k['jenis']; ?>

                </option>

                <?php } ?>

            </select>

        </div>

        <!-- TANGGAL MASUK -->
        <div class="form-group">

            <label>Tanggal Masuk</label>

            <input type="date"
                   name="tgl_masuk"
                   value="<?= $reservasi['tgl_masuk']; ?>"
                   required>

        </div>

        <!-- TANGGAL KELUAR -->
        <div class="form-group">

            <label>Tanggal Keluar</label>

            <input type="date"
                   name="tgl_keluar"
                   value="<?= $reservasi['tgl_keluar']; ?>"
                   required>

        </div>

        <!-- METODE PEMBAYARAN -->
        <div class="form-group">

            <label>Metode Pembayaran</label>

            <select name="metode_pembayaran" required>

                <option value="Cash"
                <?= ($reservasi['metode_pembayaran']=="Cash") ? 'selected' : ''; ?>>

                    Cash

                </option>

                <option value="Transfer Bank"
                <?= ($reservasi['metode_pembayaran']=="Transfer Bank") ? 'selected' : ''; ?>>

                    Transfer Bank

                </option>

                <option value="E-Wallet"
                <?= ($reservasi['metode_pembayaran']=="E-Wallet") ? 'selected' : ''; ?>>

                    E-Wallet

                </option>

            </select>

        </div>

        <!-- STATUS -->
        <div class="form-group">

            <label>Status Pembayaran</label>

            <select name="status_pembayaran" required>

                <option value="Lunas"
                <?= ($reservasi['status_pembayaran']=="Lunas") ? 'selected' : ''; ?>>

                    Lunas

                </option>

                <option value="Belum Lunas"
                <?= ($reservasi['status_pembayaran']=="Belum Lunas") ? 'selected' : ''; ?>>

                    Belum Lunas

                </option>

            </select>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                name="update"
                class="btn-update">

            Update Reservasi

        </button>

    </form>

    <a href="reservasi.php"
       class="back">

       ← Kembali ke Reservasi

    </a>

</div>

</body>
</html>