
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Produk Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Beautiful Skincare Collection</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-box-open"></i> Daftar Produk</h2>
        <p>Kelola semua produk skincare Scarlett di sini.</p>
    </div>

    <a href="tambah_produk.php" class="tombol-tambah">
        <i class="fa-solid fa-plus"></i> Tambah Produk
    </a>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>

                <td>
                    <img
                        src="gambar/<?php echo $data['gambar']; ?>"
                        alt="<?php echo $data['nama_produk']; ?>"
                        class="foto-produk"
                        style="width:85px; height:100px; object-fit:contain; display:block; margin:auto; background:white; padding:5px; border-radius:10px; border:1px solid #f8dce6;"
                    >
                </td>

                <td><?php echo $data['nama_produk']; ?></td>
                <td><?php echo $data['nama_kategori']; ?></td>
                <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                <td><?php echo $data['stok']; ?></td>

                <td>
                    <a class="tombol-edit" href="edit_produk.php?id=<?php echo $data['id_produk']; ?>">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a class="tombol-hapus" href="hapus_produk.php?id=<?php echo $data['id_produk']; ?>"
                       onclick="return confirm('Apakah kamu yakin ingin menghapus produk ini?')">
                        <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>
        </table>
    </div>

    <br>

    <a href="index.php">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>

</div>

</body>
</html>
