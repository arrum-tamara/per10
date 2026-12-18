
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    DELETE FROM kategori
    WHERE id_kategori='$id'
");

if ($query) {
    echo "<script>
        alert('Kategori berhasil dihapus!');
        window.location='kategori.php';
    </script>";
} else {
    echo "<script>
        alert('Kategori gagal dihapus! Kategori mungkin masih digunakan oleh produk.');
        window.location='kategori.php';
    </script>";
}
?>
