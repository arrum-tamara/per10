
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_lokasi = $_POST['id_lokasi'];
    $tanggal_transaksi = $_POST['tanggal_transaksi'];
    $total_harga = $_POST['total_harga'];
    $status = $_POST['status'];

    $query = mysqli_query($koneksi, "
        INSERT INTO transaksi
        (id_pelanggan, id_lokasi, tanggal_transaksi, total_harga, status)
        VALUES
        ('$id_pelanggan', '$id_lokasi', '$tanggal_transaksi', '$total_harga', '$status')
    ");

    if ($query) {
        echo "<script>
            alert('Transaksi berhasil ditambahkan!');
            window.location='transaksi.php';
        </script>";
    } else {
        echo "Gagal menambahkan transaksi: " . mysqli_error($koneksi);
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$lokasi = mysqli_query($koneksi, "SELECT * FROM lokasi");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Tambah Transaksi Penjualan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Tambah Transaksi</h2>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?php echo $p['id_pelanggan']; ?>">
                    <?php echo $p['nama_pelanggan']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Lokasi</label>
        <select name="id_lokasi" required>
            <option value="">-- Pilih Lokasi --</option>
            <?php while ($l = mysqli_fetch_assoc($lokasi)) { ?>
                <option value="<?php echo $l['id_lokasi']; ?>">
                    <?php echo $l['nama_lokasi']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Tanggal Transaksi</label>
        <input type="datetime-local" name="tanggal_transaksi" required>

        <br><br>

        <label>Total Harga</label>
        <input type="number" name="total_harga" min="0" required>

        <br><br>

        <label>Status</label>
        <select name="status" required>
            <option value="Pending">Pending</option>
            <option value="Diproses">Diproses</option>
            <option value="Selesai">Selesai</option>
        </select>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Transaksi
        </button>

    </form>
</div>

</body>
</html>
