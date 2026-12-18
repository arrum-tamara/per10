
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    $query = mysqli_query($koneksi, "
        INSERT INTO pelanggan
        (nama_pelanggan, no_hp, email, alamat)
        VALUES
        ('$nama', '$no_hp', '$email', '$alamat')
    ");

    if ($query) {
        echo "<script>
            alert('Pelanggan berhasil ditambahkan!');
            window.location='pelanggan.php';
        </script>";
    } else {
        echo "Gagal menambahkan pelanggan: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Tambah Data Pelanggan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Tambah Pelanggan</h2>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" required>

        <br><br>

        <label>Nomor HP</label>
        <input type="text" name="no_hp" required>

        <br><br>

        <label>Email</label>
        <input type="email" name="email">

        <br><br>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Pelanggan
        </button>

    </form>
</div>

</body>
</html>
