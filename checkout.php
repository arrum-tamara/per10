
<?php
session_start();
include "koneksi.php";

// Memastikan keranjang tersedia
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    echo "<script>
        alert('Keranjang belanja masih kosong!');
        window.location='toko.php';
    </script>";
    exit;
}

// Mengambil data lokasi
$lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi ORDER BY nama_lokasi ASC");

if (!$lokasi || mysqli_num_rows($lokasi) == 0) {
    die("Data lokasi belum tersedia. Silakan hubungi admin.");
}

// Menghitung total belanja
$total_harga = 0;

foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
    $id_produk = (int) $id_produk;
    $jumlah = (int) $jumlah;

    $query_produk = mysqli_query($koneksi, "
        SELECT * FROM produk
        WHERE id_produk = $id_produk
    ");

    if ($query_produk && mysqli_num_rows($query_produk) > 0) {
        $produk = mysqli_fetch_assoc($query_produk);
        $total_harga += $produk['harga'] * $jumlah;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Checkout - Scarlett Beauty Store</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #fff5f8;
            font-family: Arial, sans-serif;
        }

        .checkout-box {
            width: 90%;
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .checkout-box h2 {
            color: #e75480;
            text-align: center;
        }

        .checkout-box label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .checkout-box input,
        .checkout-box textarea,
        .checkout-box select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #f2b6ca;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .checkout-box button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #e75480;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .checkout-box button:hover {
            background: #d94370;
        }

        .total {
            margin-top: 20px;
            padding: 15px;
            background: #fff0f5;
            color: #e75480;
            font-weight: bold;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="checkout-box">

    <h2>Checkout Pesanan</h2>
    <p>Silakan isi data diri untuk menyelesaikan pesanan.</p>

    <form action="proses_checkout.php" method="POST">

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3" required></textarea>

        <label>Pilih Lokasi Toko</label>
        <select name="id_lokasi" required>
            <option value="">-- Pilih Lokasi --</option>

            <?php while ($data_lokasi = mysqli_fetch_assoc($lokasi)) { ?>
                <option value="<?php echo $data_lokasi['id_lokasi']; ?>">
                    <?php echo htmlspecialchars($data_lokasi['nama_lokasi']); ?>
                    - <?php echo htmlspecialchars($data_lokasi['kota']); ?>
                </option>
            <?php } ?>

        </select>

        <div class="total">
            Total Belanja:
            Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>
        </div>

        <button type="submit" name="checkout">
            Selesaikan Pesanan
        </button>

    </form>

    <br>

    <a href="toko.php#keranjang">Kembali ke Keranjang</a>

</div>

</body>
</html>
