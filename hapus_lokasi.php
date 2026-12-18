
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    DELETE FROM lokasi
    WHERE id_lokasi='$id'
");

if ($query) {
    echo "<script>
        alert('Lokasi berhasil dihapus!');
        window.location='lokasi.php';
    </script>";
} else {
    echo "<script>
        alert('Lokasi gagal dihapus! Lokasi mungkin masih digunakan dalam transaksi.');
        window.location='lokasi.php';
    </script>";
}
?>
