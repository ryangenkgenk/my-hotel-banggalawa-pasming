<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id_kamar='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nomor = $_POST['nomor_kamar'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "UPDATE kamar SET
        nomor_kamar='$nomor',
        jenis='$jenis',
        harga='$harga',
        status='$status'
        WHERE id_kamar='$id'
    ");

    header("Location: kamar.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Kamar</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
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
        max-width:520px;
        background:#fff;
        padding:40px;
        border-radius:24px;
        box-shadow:0 12px 35px rgba(0,0,0,0.08);
        position:relative;
        overflow:hidden;
    }

    /* GARIS ATAS */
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
    .form-container h2{
        text-align:center;
        margin-bottom:35px;
        color:#2d3748;
        font-size:34px;
        font-weight:700;
    }

    /* ================= FORM GROUP ================= */
    .form-group{
        margin-bottom:22px;
    }

    /* LABEL */
    .form-group label{
        display:block;
        margin-bottom:10px;
        color:#4a5568;
        font-weight:600;
        font-size:15px;
    }

    /* ================= INPUT ================= */
    .form-group input,
    .form-group select{
        width:100%;
        padding:15px 16px;
        border:1px solid #dbe2ef;
        border-radius:14px;
        background:#f8fbff;
        font-size:15px;
        color:#2d3748;
        outline:none;
        transition:0.3s;
    }

    /* FOCUS */
    .form-group input:focus,
    .form-group select:focus{
        border-color:#4e73df;
        background:white;
        box-shadow:0 0 0 4px rgba(78,115,223,0.15);
    }

    /* ================= BUTTON ================= */
    .btn{
        width:100%;
        padding:16px;
        border:none;
        border-radius:14px;
        background:linear-gradient(135deg,#4e73df,#224abe);
        color:white;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        transition:0.3s;
        margin-top:10px;
    }

    /* HOVER */
    .btn:hover{
        transform:translateY(-2px);
        box-shadow:0 10px 20px rgba(78,115,223,0.25);
    }

    /* ================= BACK ================= */
    .back{
        display:block;
        text-align:center;
        margin-top:25px;
        color:#4e73df;
        text-decoration:none;
        font-size:14px;
        font-weight:500;
    }

    .back:hover{
        color:#224abe;
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:600px){

        .form-container{
            padding:30px 22px;
        }

        .form-container h2{
            font-size:28px;
        }

    }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Edit Kamar</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nomor Kamar</label>

            <input 
                type="text" 
                name="nomor_kamar"
                value="<?= $d['nomor_kamar']; ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Jenis Kamar</label>

            <input 
                type="text" 
                name="jenis"
                value="<?= $d['jenis']; ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Kamar</label>

            <input 
                type="number" 
                name="harga"
                value="<?= $d['harga']; ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Status Kamar</label>

            <select name="status">

                <option value="Tersedia"
                <?= $d['status']=="Tersedia" ? "selected" : ""; ?>>
                Tersedia
                </option>

                <option value="Tidak Tersedia"
                <?= $d['status']=="Tidak Tersedia" ? "selected" : ""; ?>>
                Tidak Tersedia
                </option>

            </select>
        </div>

        <button type="submit" name="update" class="btn">
            Update Data
        </button>

    </form>

    <a href="kamar.php" class="back">
        ← Kembali ke Data Kamar
    </a>

</div>

</body>
</html>