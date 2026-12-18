
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kategori Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Beautiful Product Categories</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-layer-group"></i> Daftar Kategori</h2>
        <p>Kelola kategori produk skincare Scarlett di sini.</p>
    </div>

    <a href="tambah_kategori.php" class="tombol-tambah">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </a>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>ID Kategori</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['id_kategori']; ?></td>
                <td><?php echo $data['nama_kategori']; ?></td>
                <td>
                    <a class="tombol-edit" href="edit_kategori.php?id=<?php echo $data['id_kategori']; ?>">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a class="tombol-hapus" href="hapus_kategori.php?id=<?php echo $data['id_kategori']; ?>"
                    onclick="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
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
