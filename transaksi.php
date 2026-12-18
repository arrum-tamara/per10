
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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Sales Transactions</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-cart-shopping"></i> Daftar Transaksi</h2>
        <p>Informasi seluruh transaksi penjualan Scarlett Beauty Store.</p>
    </div>

    <br>

    <a href="tambah_transaksi.php" class="btn">
        <i class="fa-solid fa-plus"></i> Tambah Transaksi
    </a>

    <br><br>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Pelanggan</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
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

                <td>
                    <a href="edit_transaksi.php?id=<?php echo $data['id_transaksi']; ?>" class="btn">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="hapus_transaksi.php?id=<?php echo $data['id_transaksi']; ?>"
                       class="btn"
                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </td>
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
