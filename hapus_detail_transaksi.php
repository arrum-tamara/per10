
<?php
include "koneksi.php";

$id = $_GET['id'];

// Mengambil data detail transaksi
$query = mysqli_query($koneksi, "
    SELECT * FROM detail_transaksi
    WHERE id_detail='$id'
");

$data = mysqli_fetch_assoc($query);

if ($data) {

    $id_transaksi = $data['id_transaksi'];

    // Menghapus detail transaksi
    $hapus = mysqli_query($koneksi, "
        DELETE FROM detail_transaksi
        WHERE id_detail='$id'
    ");

    if ($hapus) {

        // Memperbarui total harga transaksi
        mysqli_query($koneksi, "
            UPDATE transaksi
            SET total_harga = (
                SELECT IFNULL(SUM(subtotal), 0)
                FROM detail_transaksi
                WHERE id_transaksi='$id_transaksi'
            )
            WHERE id_transaksi='$id_transaksi'
        ");

        echo "<script>
            alert('Detail transaksi berhasil dihapus!');
            window.location='detail_transaksi.php';
        </script>";

    } else {
        echo "Gagal menghapus detail transaksi: " . mysqli_error($koneksi);
    }

} else {
    echo "Data detail transaksi tidak ditemukan.";
}
?>
