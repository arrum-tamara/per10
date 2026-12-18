
<?php
include "koneksi.php";

// Memeriksa nomor transaksi
if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Nomor transaksi tidak ditemukan.");
}

$id_transaksi = (int) $_GET['id'];

// Mengambil data transaksi, pelanggan, dan lokasi
$query = mysqli_query($koneksi, "
    SELECT transaksi.*,
           pelanggan.nama_pelanggan,
           pelanggan.no_hp,
           pelanggan.email,
           pelanggan.alamat,
           lokasi.nama_lokasi,
           lokasi.kota
    FROM transaksi
    JOIN pelanggan
        ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN lokasi
        ON transaksi.id_lokasi = lokasi.id_lokasi
    WHERE transaksi.id_transaksi = $id_transaksi
");

if (!$query || mysqli_num_rows($query) == 0) {
    die("Data transaksi tidak ditemukan.");
}

$transaksi = mysqli_fetch_assoc($query);

// Mengambil detail produk yang dibeli
$detail = mysqli_query($koneksi, "
    SELECT detail_transaksi.*,
           produk.nama_produk
    FROM detail_transaksi
    JOIN produk
        ON detail_transaksi.id_produk = produk.id_produk
    WHERE detail_transaksi.id_transaksi = $id_transaksi
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - Scarlett Beauty Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            margin: 0;
            padding: 30px;
        }

        .struk {
            background: white;
            width: 650px;
            max-width: 100%;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }

        .judul {
            text-align: center;
            color: #e75480;
        }

        .judul h2 {
            margin-bottom: 5px;
        }

        .judul p {
            color: #777;
        }

        .garis {
            border-top: 2px dashed #f58eae;
            margin: 20px 0;
        }

        .informasi p {
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #e75480;
            color: white;
        }

        th, td {
            padding: 12px 8px;
            border: 1px solid #f3c1d0;
            text-align: left;
        }

        .total {
            text-align: right;
            color: #e75480;
            margin-top: 20px;
        }

        .status {
            color: green;
            font-weight: bold;
        }

        .tombol {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        .tombol button,
        .tombol a {
            background: #e75480;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .tombol a {
            background: #888;
        }

        .penutup {
            text-align: center;
            color: #e75480;
            margin-top: 30px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .struk {
                box-shadow: none;
                width: 100%;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="struk">

    <div class="judul">
        <h2>SCARLETT BEAUTY STORE</h2>
        <p>Beauty Begins With Self Care</p>
        <p>Struk Pembelian Produk</p>
    </div>

    <div class="garis"></div>

    <div class="informasi">
        <p>
            <strong>Nomor Transaksi:</strong>
            <?php echo $transaksi['id_transaksi']; ?>
        </p>

        <p>
            <strong>Tanggal:</strong>
            <?php echo $transaksi['tanggal_transaksi']; ?>
        </p>

        <p>
            <strong>Nama Pelanggan:</strong>
            <?php echo htmlspecialchars($transaksi['nama_pelanggan']); ?>
        </p>

        <p>
            <strong>No. HP:</strong>
            <?php echo htmlspecialchars($transaksi['no_hp']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($transaksi['email']); ?>
        </p>

        <p>
            <strong>Alamat:</strong>
            <?php echo htmlspecialchars($transaksi['alamat']); ?>
        </p>

        <p>
            <strong>Lokasi Toko:</strong>
            <?php echo htmlspecialchars($transaksi['nama_lokasi']); ?>
            - <?php echo htmlspecialchars($transaksi['kota']); ?>
        </p>

        <p>
            <strong>Status:</strong>
            <span class="status">
                <?php echo htmlspecialchars($transaksi['status']); ?>
            </span>
        </p>
    </div>

    <div class="garis"></div>

    <h3>Detail Pembelian</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $no = 1;

        while ($item = mysqli_fetch_assoc($detail)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td>
                <?php echo htmlspecialchars($item['nama_produk']); ?>
            </td>

            <td><?php echo $item['jumlah']; ?></td>

            <td>
                Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
            </td>

            <td>
                Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
            </td>
        </tr>

        <?php } ?>

    </table>

    <div class="total">
        <h3>
            Total Pembayaran:
            Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?>
        </h3>
    </div>

    <div class="penutup">
        <h3>Terima Kasih Sudah Berbelanja!</h3>
        <p>Semoga produk kami bermanfaat untuk Anda.</p>
    </div>

    <div class="tombol">
        <button onclick="window.print()">Cetak Struk</button>
        <a href="toko.php">Kembali ke Toko</a>
    </div>

</div>

</body>
</html>
