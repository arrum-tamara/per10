
<?php
include "cek_login.php";
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan Scarlett</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Our Lovely Customers</p>
</div>

<?php include "menu.php"; ?>

<div class="container">

    <div class="judul-halaman">
        <h2><i class="fa-solid fa-users"></i> Daftar Pelanggan</h2>
        <p>Kelola data pelanggan Scarlett Beauty Store di sini.</p>
    </div>

    <a href="tambah_pelanggan.php" class="tombol-tambah">
        <i class="fa-solid fa-plus"></i> Tambah Pelanggan
    </a>

    <div class="table-responsive">
        <table>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['nama_pelanggan']; ?></td>
                <td><?php echo $data['no_hp']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td><?php echo $data['alamat']; ?></td>

                <td>
                    <a class="tombol-edit" href="edit_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a class="tombol-hapus" href="hapus_pelanggan.php?id=<?php echo $data['id_pelanggan']; ?>"
                    onclick="return confirm('Apakah kamu yakin ingin menghapus pelanggan ini?')">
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
