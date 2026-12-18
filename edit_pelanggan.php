
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "UPDATE pelanggan SET
        nama_pelanggan='$nama',
        no_hp='$no_hp',
        email='$email',
        alamat='$alamat'
        WHERE id_pelanggan='$id'");

    header("Location: pelanggan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>SCARLETT BEAUTY STORE</h1>
    <p>Edit Data Pelanggan</p>
</div>

<?php include "menu.php"; ?>

<div class="container">
    <h2>Form Edit Pelanggan</h2>

    <form method="POST">
        Nama Pelanggan:
        <input type="text" name="nama_pelanggan"
        value="<?php echo $data['nama_pelanggan']; ?>" required>

        Nomor HP:
        <input type="text" name="no_hp"
        value="<?php echo $data['no_hp']; ?>" required>

        Email:
        <input type="email" name="email"
        value="<?php echo $data['email']; ?>">

        Alamat:
        <textarea name="alamat" required><?php echo $data['alamat']; ?></textarea>

        <button type="submit" name="update">Update Pelanggan</button>
    </form>
</div>

</body>
</html>
