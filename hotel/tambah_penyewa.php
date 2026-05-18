<?php
include "config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $query = "INSERT INTO penyewa (nama, no_hp, alamat)
              VALUES ('$nama', '$no_hp', '$alamat')";

    $simpan = mysqli_query($koneksi, $query);

    if($simpan){
        echo "
        <script>
            alert('Data penyewa berhasil ditambahkan');
            window.location='penyewa.php';
        </script>
        ";
    }else{
        echo "
        <script>
            alert('Gagal tambah data!');
        </script>
        ";

        echo mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewa</title>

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
    }

    h2{
        text-align:center;
        margin-bottom:30px;
        font-size:30px;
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
    textarea{
        width:100%;
        padding:14px;
        border:1px solid #dbe2ef;
        border-radius:12px;
        background:#f8fbff;
        outline:none;
        font-size:15px;
    }

    input:focus,
    textarea:focus{
        border-color:#4e73df;
        box-shadow:0 0 0 4px rgba(78,115,223,0.15);
    }

    textarea{
        resize:none;
        height:100px;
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
    }

    .btn:hover{
        opacity:0.9;
    }

    .back{
        display:block;
        text-align:center;
        margin-top:20px;
        text-decoration:none;
        color:#4e73df;
    }

    </style>

</head>
<body>

<div class="form-container">

    <h2>Tambah Penyewa</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nama Penyewa</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required></textarea>
        </div>

        <button type="submit" name="simpan" class="btn">
            Simpan Data
        </button>

    </form>

    <a href="penyewa.php" class="back">
        ← Kembali ke Data Penyewa
    </a>

</div>

</body>
</html>