
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $id_transaksi = $_POST['id_transaksi'];
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];

    // Mengambil harga produk
    $produk = mysqli_query($koneksi, "
        SELECT harga FROM produk
        WHERE id_produk='$id_produk'
    ");

    $data_produk = mysqli_fetch_assoc($produk);
    $harga = $data_produk['harga'];

    // Menghitung subtotal
    $subtotal = $harga * $jumlah;

    // Menyimpan detail transaksi
    $query = mysqli_query($koneksi, "
        INSERT INTO detail_transaksi
        (id_transaksi, id_produk, jumlah, harga, subtotal)
        VALUES
        ('$id_transaksi', '$id_produk', '$jumlah', '$harga', '$subtotal')
    ");

    if ($query) {

        // Memperbarui total harga transaksi
        mysqli_query($koneksi, "
            UPDATE transaksi
            SET total_harga = (
                SELECT SUM(subtotal)
                FROM detail_transaksi
                WHERE id_transaksi='$id_transaksi'
            )
            WHERE id_transaksi='$id_transaksi'
        ");

        echo "<script>
            alert('Detail transaksi berhasil ditambahkan!');
            window.location='detail_transaksi.php';
        </script>";

    } else {
        echo "Gagal menambahkan detail transaksi: " . mysqli_error($koneksi);
    }
}

$transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi");
$produk = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Detail Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Tambah Detail Pembelian</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <h2>Form Tambah Detail Transaksi</h2>

    <form method="POST">

        <label>ID Transaksi</label>
        <select name="id_transaksi" required>
            <option value="">-- Pilih Transaksi --</option>

            <?php while ($t = mysqli_fetch_assoc($transaksi)) { ?>
                <option value="<?php echo $t['id_transaksi']; ?>">
                    Transaksi <?php echo $t['id_transaksi']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Nama Produk</label>
        <select name="id_produk" required>
            <option value="">-- Pilih Produk --</option>

            <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?php echo $p['id_produk']; ?>">
                    <?php echo $p['nama_produk']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" required>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Detail Transaksi
        </button>

        <a href="detail_transaksi.php">Kembali</a>

    </form>

</div>

</body>
</html>
