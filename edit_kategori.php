
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM kategori
    WHERE id_kategori='$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_kategori = $_POST['nama_kategori'];

    $update = mysqli_query($koneksi, "
        UPDATE kategori
        SET nama_kategori='$nama_kategori'
        WHERE id_kategori='$id'
    ");

    if ($update) {
        echo "<script>
            alert('Kategori berhasil diperbarui!');
            window.location='kategori.php';
        </script>";
    } else {
        echo "Gagal memperbarui kategori: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Kategori Produk</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Edit Kategori</h2>

    <form method="POST">
        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               value="<?php echo htmlspecialchars($data['nama_kategori']); ?>"
               required>

        <br><br>

        <button type="submit" name="update">
            Update Kategori
        </button>
    </form>
</div>

</body>
</html>
