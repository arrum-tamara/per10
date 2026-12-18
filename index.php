
<?php
include "cek_login.php";
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Scarlett Beauty Store</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Beauty Begins With Self Care</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <!-- BANNER -->
    <div class="banner-beranda">
        <h2>Welcome to Scarlett Beauty Store</h2>
        <p>
            Temukan berbagai produk skincare pilihan
            untuk merawat dan menjaga kecantikan kulitmu.
        </p>

        <a href="produk.php" class="tombol-banner">
            Lihat Koleksi Produk
        </a>
    </div>

    <!-- MENU UTAMA -->
    <h2 class="judul-menu">Menu Utama</h2>

    <div class="kartu-menu">

        <a href="produk.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Data Produk</h3>
            <p>Kelola produk skincare Scarlett.</p>
        </a>

        <a href="kategori.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-layer-group"></i></div>
            <h3>Kategori</h3>
            <p>Kelola kategori produk.</p>
        </a>

        <a href="pelanggan.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-users"></i></div>
            <h3>Pelanggan</h3>
            <p>Kelola data pelanggan toko.</p>
        </a>

        <a href="lokasi.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-location-dot"></i></div>
            <h3>Lokasi</h3>
            <p>Informasi lokasi toko.</p>
        </a>

        <a href="transaksi.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-cart-shopping"></i></div>
            <h3>Transaksi</h3>
            <p>Kelola transaksi penjualan.</p>
        </a>

        <a href="laporan.php" class="kartu">
            <div class="ikon"><i class="fa-solid fa-chart-column"></i></div>
            <h3>Laporan</h3>
            <p>Lihat laporan penjualan.</p>
        </a>

    </div>

    <!-- PESAN PENUTUP -->
    <div class="pesan-beranda">
        <h3>Love Your Skin, Love Yourself!</h3>
        <p>Terima kasih telah mengunjungi Scarlett Beauty Store.</p>
    </div>

</div>

</body>
</html>
