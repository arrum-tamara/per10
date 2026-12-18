
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_kategori = $_POST['nama_kategori'];

    $query = mysqli_query($koneksi, "
        INSERT INTO kategori (nama_kategori)
        VALUES ('$nama_kategori')
    ");

    if ($query) {
        echo "<script>
            alert('Kategori berhasil ditambahkan!');
            window.location='kategori.php';
        </script>";
    } else {
        echo "Gagal menambahkan kategori: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Tambah Kategori Produk</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Tambah Kategori</h2>

    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori"
               placeholder="Masukkan nama kategori" required>

        <br><br>

        <button type="submit" name="simpan">
            Simpan Kategori
        </button>
    </form>
</div>

</body>
</html>
