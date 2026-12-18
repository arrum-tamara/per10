
<?php
include "koneksi.php";

$id = $_GET['id'];

$data_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_assoc($data_produk);

if (!$data) {
    die("Data produk tidak ditemukan!");
}

if (isset($_POST['update'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Gunakan gambar lama jika tidak ada gambar baru
    $gambar = $data['gambar'];

    // Periksa apakah pengguna memilih gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] != 4) {

        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        $ukuran = $_FILES['gambar']['size'];

        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = array('jpg', 'jpeg', 'png');

        if (!in_array($ekstensi, $ekstensi_diizinkan)) {
            die("Format gambar harus JPG, JPEG, atau PNG!");
        }

        if ($ukuran > 2097152) {
            die("Ukuran gambar maksimal 2 MB!");
        }

        if (getimagesize($tmp_file) === false) {
            die("File yang dipilih bukan gambar yang valid!");
        }

        $gambar = "produk_" . uniqid() . "." . $ekstensi;

        if (!move_uploaded_file($tmp_file, "gambar/" . $gambar)) {
            die("Gagal mengunggah gambar!");
        }
    }

    $query = mysqli_query($koneksi, "
        UPDATE produk SET
        id_kategori='$id_kategori',
        nama_produk='$nama_produk',
        deskripsi='$deskripsi',
        harga='$harga',
        stok='$stok',
        gambar='$gambar'
        WHERE id_produk='$id'
    ");

    if ($query) {
        echo "<script>
            alert('Produk berhasil diperbarui!');
            window.location='produk.php';
        </script>";
    } else {
        echo "Gagal memperbarui produk: " . mysqli_error($koneksi);
    }
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Data Produk</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Edit Produk</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Kategori Produk</label><br>
        <select name="id_kategori" required>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?php echo $k['id_kategori']; ?>"
                <?php if ($data['id_kategori'] == $k['id_kategori']) echo "selected"; ?>>
                    <?php echo $k['nama_kategori']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Nama Produk</label><br>
        <input type="text" name="nama_produk"
        value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>

        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga"
        value="<?php echo $data['harga']; ?>" required>

        <br><br>

        <label>Stok</label><br>
        <input type="number" name="stok"
        value="<?php echo $data['stok']; ?>" required>

        <br><br>

        <label>Foto Produk Saat Ini</label><br>
        <img src="gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
        width="100" height="120" style="object-fit:contain; background:white; padding:5px; border-radius:10px;">

        <br><br>

        <label>Ganti Foto Produk (Jika Diperlukan)</label><br>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png">

        <br><br>

        <button type="submit" name="update">Update Produk</button>

    </form>
</div>

</body>
</html>
