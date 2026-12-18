
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM lokasi
    WHERE id_lokasi='$id'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data lokasi tidak ditemukan!");
}

if (isset($_POST['update'])) {
    $nama_lokasi = $_POST['nama_lokasi'];
    $kota = $_POST['kota'];
    $alamat = $_POST['alamat'];

    $update = mysqli_query($koneksi, "
        UPDATE lokasi SET
        nama_lokasi='$nama_lokasi',
        kota='$kota',
        alamat='$alamat'
        WHERE id_lokasi='$id'
    ");

    if ($update) {
        echo "<script>
            alert('Lokasi berhasil diperbarui!');
            window.location='lokasi.php';
        </script>";
    } else {
        echo "Gagal memperbarui lokasi: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Lokasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Lokasi Penjualan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Edit Lokasi</h2>

    <form method="POST">

        <label>Nama Lokasi</label>
        <input type="text" name="nama_lokasi"
        value="<?php echo htmlspecialchars($data['nama_lokasi']); ?>" required>

        <br><br>

        <label>Kota</label>
        <input type="text" name="kota"
        value="<?php echo htmlspecialchars($data['kota']); ?>" required>

        <br><br>

        <label>Alamat</label>
        <textarea name="alamat" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>

        <br><br>

        <button type="submit" name="update">
            Update Lokasi
        </button>

    </form>
</div>

</body>
</html>
