
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT detail_transaksi.*,
           produk.nama_produk,
           transaksi.id_transaksi
    FROM detail_transaksi
    JOIN produk
    ON detail_transaksi.id_produk = produk.id_produk
    JOIN transaksi
    ON detail_transaksi.id_transaksi = transaksi.id_transaksi
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Purchase Details</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-receipt"></i> Daftar Detail Transaksi</h2>
        <p>Informasi rincian pembelian produk Scarlett Beauty Store.</p>
    </div>

    <br>

    <a href="tambah_detail_transaksi.php" class="btn">
        <i class="fa-solid fa-plus"></i> Tambah Detail Transaksi
    </a>

    <br><br>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['id_transaksi']; ?></td>
                <td><?php echo $data['nama_produk']; ?></td>
                <td><?php echo $data['jumlah']; ?></td>
                <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($data['subtotal'], 0, ',', '.'); ?></td>

                <td>
                    <a href="edit_detail_transaksi.php?id=<?php echo $data['id_detail']; ?>" class="btn">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="hapus_detail_transaksi.php?id=<?php echo $data['id_detail']; ?>"
                       class="btn"
                       onclick="return confirm('Yakin ingin menghapus detail transaksi ini?')">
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
