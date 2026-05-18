<?php
include "config/koneksi.php";

$id = $_GET['id'];

// ambil id kamar dulu
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM reservasi WHERE id_reservasi='$id'"));
$id_kamar = $data['id_kamar'];

// hapus reservasi
mysqli_query($koneksi, "DELETE FROM reservasi WHERE id_reservasi='$id'");

// kembalikan status kamar
mysqli_query($koneksi, "UPDATE kamar SET status='Tersedia' WHERE id_kamar='$id_kamar'");

header("Location: reservasi.php");
?>