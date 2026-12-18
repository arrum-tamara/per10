<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "penjualan_scarlett"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>