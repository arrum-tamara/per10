
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM transaksi
    WHERE id_transaksi='$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_lokasi = $_POST['id_lokasi'];
    $tanggal_transaksi = $_POST['tanggal_transaksi'];
    $total_harga = $_POST['total_harga'];
    $status = $_POST['status'];

    $update = mysqli_query($koneksi, "
        UPDATE transaksi SET
        id_pelanggan='$id_pelanggan',
        id_lokasi='$id_lokasi',
        tanggal_transaksi='$tanggal_transaksi',
        total_harga='$total_harga',
        status='$status'
        WHERE id_transaksi='$id'
    ");

    if ($update) {
        echo "<script>
            alert('Transaksi berhasil diperbarui!');
            window.location='transaksi.php';
        </script>";
    } else {
        echo "Gagal memperbarui transaksi: " . mysqli_error($koneksi);
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Transaksi Penjualan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Edit Transaksi</h2>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <select name="id_pelanggan" required>
            <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?php echo $p['id_pelanggan']; ?>"
                    <?php if ($p['id_pelanggan'] == $data['id_pelanggan']) echo "selected"; ?>>
                    <?php echo $p['nama_pelanggan']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Lokasi</label>
        <select name="id_lokasi" required>
            <?php while ($l = mysqli_fetch_assoc($lokasi)) { ?>
                <option value="<?php echo $l['id_lokasi']; ?>"
                    <?php if ($l['id_lokasi'] == $data['id_lokasi']) echo "selected"; ?>>
                    <?php echo $l['nama_lokasi']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Tanggal Transaksi</label>
        <input type="datetime-local" name="tanggal_transaksi"
            value="<?php echo date('Y-m-d\TH:i', strtotime($data['tanggal_transaksi'])); ?>" required>

        <br><br>

        <label>Total Harga</label>
        <input type="number" name="total_harga"
            value="<?php echo $data['total_harga']; ?>" min="0" required>

        <br><br>

        <label>Status</label>
        <select name="status" required>
            <option value="Pending" <?php if ($data['status']=="Pending") echo "selected"; ?>>Pending</option>
            <option value="Diproses" <?php if ($data['status']=="Diproses") echo "selected"; ?>>Diproses</option>
            <option value="Selesai" <?php if ($data['status']=="Selesai") echo "selected"; ?>>Selesai</option>
        </select>

        <br><br>

        <button type="submit" name="update">Update Transaksi</button>

        <a href="transaksi.php">Kembali</a>

    </form>
</div>

</body>
</html>
