
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");

if ($query) {
    header("Location: pelanggan.php");
    exit;
} else {
    echo "<script>
        alert('Pelanggan tidak dapat dihapus karena masih digunakan dalam transaksi!');
        window.location='pelanggan.php';
    </script>";
}
?>
