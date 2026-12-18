
<?php
include "koneksi.php";

$id = $_GET['id'];

// Menghapus detail transaksi terlebih dahulu
$hapus_detail = mysqli_query($koneksi, "
    DELETE FROM detail_transaksi
    WHERE id_transaksi='$id'
");

// Jika detail berhasil dihapus
if ($hapus_detail) {

    // Menghapus transaksi utama
    $hapus_transaksi = mysqli_query($koneksi, "
        DELETE FROM transaksi
        WHERE id_transaksi='$id'
    ");

    if ($hapus_transaksi) {
        echo "<script>
            alert('Transaksi berhasil dihapus!');
            window.location='transaksi.php';
        </script>";
    } else {
        echo "Gagal menghapus transaksi: " . mysqli_error($koneksi);
    }

} else {
    echo "Gagal menghapus detail transaksi: " . mysqli_error($koneksi);
}
?>
