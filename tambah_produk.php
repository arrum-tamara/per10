
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {

    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    // Mengambil foto yang diupload
    $nama_asli = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $ukuran = $_FILES['gambar']['size'];

    $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

    $ekstensi_diizinkan = array('jpg', 'jpeg', 'png');

    if ($nama_asli == "") {
        echo "<script>alert('Silakan pilih foto produk!');</script>";
    } elseif (!in_array($ekstensi, $ekstensi_diizinkan)) {
        echo "<script>alert('Foto harus berformat JPG, JPEG, atau PNG!');</script>";
    } elseif ($ukuran > 2000000) {
        echo "<script>alert('Ukuran foto maksimal 2 MB!');</script>";
    } else {

        $info_gambar = getimagesize($tmp);

        if ($info_gambar === false) {
            echo "<script>alert('File yang dipilih bukan gambar!');</script>";
        } else {

            $gambar = "produk_" . uniqid() . "." . $ekstensi;
            $tujuan = "gambar/" . $gambar;

            if (move_uploaded_file($tmp, $tujuan)) {

                $query = mysqli_query($koneksi, "
                    INSERT INTO produk
                    (id_kategori, nama_produk, deskripsi, harga, stok, gambar)
                    VALUES
                    ('$id_kategori', '$nama_produk', '$deskripsi', '$harga', '$stok', '$gambar')
                ");

                if ($query) {
                    echo "<script>
                        alert('Produk berhasil ditambahkan!');
                        window.location='produk.php';
                    </script>";
                } else {
                    unlink($tujuan);
                    echo "Gagal menyimpan produk: " . mysqli_error($koneksi);
                }

            } else {
                echo "<script>alert('Foto gagal diupload! Periksa folder gambar.');</script>";
            }
        }
    }
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Add New Skincare Product</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-circle-plus"></i> Tambah Produk</h2>
        <p>Masukkan informasi produk skincare Scarlett yang baru.</p>
    </div>

    <form method="POST" enctype="multipart/form-data">

        <label>Kategori Produk</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>

            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?php echo $k['id_kategori']; ?>">
                    <?php echo $k['nama_kategori']; ?>
                </option>
            <?php } ?>

        </select>

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" placeholder="Masukkan nama produk" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" placeholder="Masukkan deskripsi produk" required></textarea>

        <label>Harga</label>
        <input type="number" name="harga" placeholder="Masukkan harga produk" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok" placeholder="Masukkan jumlah stok" min="0" required>

        <label>Foto Produk</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png" required>

        <br><br>

        <button type="submit" name="simpan">
            <i class="fa-solid fa-save"></i> Simpan Produk
        </button>

        <a href="produk.php" class="tombol-edit">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
