
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM lokasi");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Lokasi Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Store Locations</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-location-dot"></i> Daftar Lokasi</h2>
        <p>Informasi lokasi penjualan Scarlett Beauty Store.</p>
    </div>

    <a href="tambah_lokasi.php" class="tombol-tambah">
        <i class="fa-solid fa-plus"></i> Tambah Lokasi
    </a>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>Nama Lokasi</th>
                <th>Kota</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nama_lokasi']; ?></td>
                <td><?php echo $data['kota']; ?></td>
                <td><?php echo $data['alamat']; ?></td>

                <td>
                    <a class="tombol-edit" href="edit_lokasi.php?id=<?php echo $data['id_lokasi']; ?>">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a class="tombol-hapus" href="hapus_lokasi.php?id=<?php echo $data['id_lokasi']; ?>"
                    onclick="return confirm('Apakah kamu yakin ingin menghapus lokasi ini?')">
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
