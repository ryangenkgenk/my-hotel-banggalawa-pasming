<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM penyewa WHERE id_penyewa='$id'"));

if (isset($_POST['update'])) {

    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    $query = mysqli_query($koneksi, "UPDATE penyewa SET
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp'
        WHERE id_penyewa='$id'
    ");

    if ($query) {
        echo "<script>
                alert('Data berhasil diupdate');
                window.location='penyewa.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penyewa</title>
    <link rel="stylesheet" href="assets/css/form.css">
</head>
<body>

<div class="form-container">
    <h2>Edit Penyewa</h2>

    <form method="POST">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?php echo $data['alamat']; ?>" required>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" required>
        </div>

        <button type="submit" name="update" class="btn">
            Update
        </button>

    </form>

    <a href="penyewa.php" class="back">← Kembali</a>
</div>

</body>
</html>