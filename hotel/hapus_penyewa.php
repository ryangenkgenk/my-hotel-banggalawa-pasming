<?php
include "config/koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM penyewa WHERE id_penyewa='$id'");

header("Location: penyewa.php");
?>