
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM detail_transaksi
    WHERE id_detail='$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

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

    // Menyimpan perubahan
    $update = mysqli_query($koneksi, "
        UPDATE detail_transaksi SET
        id_transaksi='$id_transaksi',
        id_produk='$id_produk',
        jumlah='$jumlah',
        harga='$harga',
        subtotal='$subtotal'
        WHERE id_detail='$id'
    ");

    if ($update) {

        // Memperbarui total transaksi lama
        mysqli_query($koneksi, "
            UPDATE transaksi
            SET total_harga = (
                SELECT IFNULL(SUM(subtotal), 0)
                FROM detail_transaksi
                WHERE id_transaksi='" . $data['id_transaksi'] . "'
            )
            WHERE id_transaksi='" . $data['id_transaksi'] . "'
        ");

        // Memperbarui total transaksi baru
        mysqli_query($koneksi, "
            UPDATE transaksi
            SET total_harga = (
                SELECT IFNULL(SUM(subtotal), 0)
                FROM detail_transaksi
                WHERE id_transaksi='$id_transaksi'
            )
            WHERE id_transaksi='$id_transaksi'
        ");

        echo "<script>
            alert('Detail transaksi berhasil diperbarui!');
            window.location='detail_transaksi.php';
        </script>";

    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}

$transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi");
$produk = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Detail Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Detail Pembelian</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <h2>Form Edit Detail Transaksi</h2>

    <form method="POST">

        <label>ID Transaksi</label>
        <select name="id_transaksi" required>
            <?php while ($t = mysqli_fetch_assoc($transaksi)) { ?>
                <option value="<?php echo $t['id_transaksi']; ?>"
                    <?php if ($t['id_transaksi'] == $data['id_transaksi']) echo "selected"; ?>>
                    Transaksi <?php echo $t['id_transaksi']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Nama Produk</label>
        <select name="id_produk" required>
            <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?php echo $p['id_produk']; ?>"
                    <?php if ($p['id_produk'] == $data['id_produk']) echo "selected"; ?>>
                    <?php echo $p['nama_produk']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Jumlah</label>
        <input type="number" name="jumlah"
            value="<?php echo $data['jumlah']; ?>" min="1" required>

        <br><br>

        <button type="submit" name="update">
            Update Detail Transaksi
        </button>

        <a href="detail_transaksi.php">Kembali</a>

    </form>

</div>

</body>
</html>
