
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT transaksi.*,
           pelanggan.nama_pelanggan,
           lokasi.nama_lokasi
    FROM transaksi
    JOIN pelanggan
    ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN lokasi
    ON transaksi.id_lokasi = lokasi.id_lokasi
");

$total = mysqli_query($koneksi, "
    SELECT SUM(total_harga) AS total_penjualan
    FROM transaksi
");

$data_total = mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Sales Report</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-chart-column"></i> Laporan Penjualan</h2>
        <p>Ringkasan seluruh penjualan Scarlett Beauty Store.</p>
    </div>

    <div class="kartu-total">
        <div class="ikon-total">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>

        <div>
            <p>Total Penjualan</p>
            <h2>
                Rp <?php echo number_format($data_total['total_penjualan'], 0, ',', '.'); ?>
            </h2>
        </div>
    </div>

    <h3 class="subjudul-laporan">
        <i class="fa-solid fa-list"></i> Riwayat Transaksi
    </h3>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['id_transaksi']; ?></td>
                <td><?php echo $data['nama_pelanggan']; ?></td>
                <td><?php echo $data['nama_lokasi']; ?></td>
                <td><?php echo $data['tanggal_transaksi']; ?></td>
                <td>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></td>
                <td><?php echo $data['status']; ?></td>
            </tr>

            <?php } ?>
        </table>
    </div>

    <br>
    <a href="index.php">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>

</div>

</body>
</html>
