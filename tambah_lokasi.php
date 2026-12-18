
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_lokasi = $_POST['nama_lokasi'];
    $kota = $_POST['kota'];
    $alamat = $_POST['alamat'];

    $query = mysqli_query($koneksi, "
        INSERT INTO lokasi (nama_lokasi, kota, alamat)
        VALUES ('$nama_lokasi', '$kota', '$alamat')
    ");

    if ($query) {
        echo "<script>
            alert('Lokasi berhasil ditambahkan!');
            window.location='lokasi.php';
        </script>";
    } else {
        echo "Gagal menambahkan lokasi: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lokasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Tambah Lokasi Penjualan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Tambah Lokasi</h2>

    <form method="POST">

        <label>Nama Lokasi</label>
        <input type="text" name="nama_lokasi" required>

        <br><br>

        <label>Kota</label>
        <input type="text" name="kota" required>

        <br><br>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Lokasi
        </button>

    </form>
</div>

</body>
</html>
