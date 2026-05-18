<?php
include "config/koneksi.php";

if(isset($_POST['simpan'])){

    $nomor = $_POST['nomor_kamar'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    mysqli_query($koneksi,"INSERT INTO kamar VALUES(
        '',
        '$nomor',
        '$jenis',
        '$harga',
        '$status'
    )");

    header("Location: kamar.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kamar</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        font-family:'Poppins',sans-serif;
        background:linear-gradient(135deg,#eef2ff,#f5f7ff);
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:20px;
    }

    .form-container{
        width:100%;
        max-width:520px;
        background:#fff;
        padding:40px;
        border-radius:24px;
        box-shadow:0 12px 35px rgba(0,0,0,0.08);
        position:relative;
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

    h2{
        text-align:center;
        margin-bottom:30px;
        font-size:32px;
        color:#2d3748;
    }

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
        border-radius:12px;
        background:#f8fbff;
        outline:none;
        font-size:15px;
        transition:0.3s;
    }

    input:focus,
    select:focus{
        border-color:#4e73df;
        background:white;
        box-shadow:0 0 0 4px rgba(78,115,223,0.15);
    }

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

    <h2>Tambah Kamar</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nomor Kamar</label>

            <input 
                type="text"
                name="nomor_kamar"
                required
            >
        </div>

        <div class="form-group">
            <label>Jenis Kamar</label>

            <input 
                type="text"
                name="jenis"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Kamar</label>

            <input 
                type="number"
                name="harga"
                required
            >
        </div>

        <div class="form-group">
            <label>Status Kamar</label>

            <select name="status">

                <option value="Tersedia">
                    Tersedia
                </option>

                <option value="Tidak Tersedia">
                    Tidak Tersedia
                </option>

            </select>
        </div>

        <button type="submit" name="simpan" class="btn">
            Simpan Data
        </button>

    </form>

    <a href="kamar.php" class="back">
        ← Kembali ke Data Kamar
    </a>

</div>

</body>
</html>