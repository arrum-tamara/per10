
<?php
session_start();
include "koneksi.php";

// Memeriksa data keranjang
if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
    echo "<script>
        alert('Keranjang belanja kosong!');
        window.location='toko.php';
    </script>";
    exit;
}

// Memeriksa data formulir
if (
    !isset($_POST['nama_pelanggan']) ||
    !isset($_POST['no_hp']) ||
    !isset($_POST['email']) ||
    !isset($_POST['alamat']) ||
    !isset($_POST['id_lokasi'])
) {
    echo "<script>
        alert('Silakan lengkapi data checkout!');
        window.location='checkout.php';
    </script>";
    exit;
}

// Mengambil data pelanggan
$nama = mysqli_real_escape_string($koneksi, trim($_POST['nama_pelanggan']));
$no_hp = mysqli_real_escape_string($koneksi, trim($_POST['no_hp']));
$email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
$alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
$id_lokasi = (int) $_POST['id_lokasi'];

// Memeriksa data kosong
if ($nama == "" || $no_hp == "" || $email == "" || $alamat == "" || $id_lokasi <= 0) {
    echo "<script>
        alert('Data checkout tidak boleh kosong!');
        window.location='checkout.php';
    </script>";
    exit;
}

// Memulai transaksi database
mysqli_query($koneksi, "START TRANSACTION");

// Memeriksa lokasi toko
$cek_lokasi = mysqli_query($koneksi, "
    SELECT id_lokasi FROM lokasi
    WHERE id_lokasi = $id_lokasi
");

if (!$cek_lokasi || mysqli_num_rows($cek_lokasi) == 0) {
    mysqli_query($koneksi, "ROLLBACK");
    die("Lokasi toko tidak ditemukan.");
}

// Memeriksa stok dan menghitung total harga
$total_harga = 0;
$daftar_produk = array();

foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {

    $id_produk = (int) $id_produk;
    $jumlah = (int) $jumlah;

    if ($id_produk <= 0 || $jumlah <= 0) {
        mysqli_query($koneksi, "ROLLBACK");
        die("Data keranjang tidak valid.");
    }

    $query_produk = mysqli_query($koneksi, "
        SELECT * FROM produk
        WHERE id_produk = $id_produk
        FOR UPDATE
    ");

    if (!$query_produk || mysqli_num_rows($query_produk) == 0) {
        mysqli_query($koneksi, "ROLLBACK");
        die("Produk tidak ditemukan.");
    }

    $produk = mysqli_fetch_assoc($query_produk);

    if ($produk['stok'] < $jumlah) {
        mysqli_query($koneksi, "ROLLBACK");

        echo "<script>
            alert('Stok produk tidak mencukupi!');
            window.location='toko.php#keranjang';
        </script>";
        exit;
    }

    $harga = (int) $produk['harga'];
    $subtotal = $harga * $jumlah;
    $total_harga += $subtotal;

    $daftar_produk[] = array(
        'id_produk' => $id_produk,
        'jumlah' => $jumlah,
        'harga' => $harga,
        'subtotal' => $subtotal
    );
}

// Menyimpan data pelanggan
$simpan_pelanggan = mysqli_query($koneksi, "
    INSERT INTO pelanggan
    (nama_pelanggan, no_hp, email, alamat)
    VALUES
    ('$nama', '$no_hp', '$email', '$alamat')
");

if (!$simpan_pelanggan) {
    mysqli_query($koneksi, "ROLLBACK");
    die("Gagal menyimpan pelanggan: " . mysqli_error($koneksi));
}

$id_pelanggan = mysqli_insert_id($koneksi);

// Menyimpan transaksi dengan status SELESAI
$tanggal = date('Y-m-d H:i:s');

$simpan_transaksi = mysqli_query($koneksi, "
    INSERT INTO transaksi
    (id_pelanggan, id_lokasi, tanggal_transaksi, total_harga, status)
    VALUES
    ($id_pelanggan, $id_lokasi, '$tanggal', $total_harga, 'Selesai')
");

if (!$simpan_transaksi) {
    mysqli_query($koneksi, "ROLLBACK");
    die("Gagal menyimpan transaksi: " . mysqli_error($koneksi));
}

$id_transaksi = mysqli_insert_id($koneksi);

// Menyimpan detail transaksi dan mengurangi stok
foreach ($daftar_produk as $item) {

    $id_produk = $item['id_produk'];
    $jumlah = $item['jumlah'];
    $harga = $item['harga'];
    $subtotal = $item['subtotal'];

    // Menyimpan detail transaksi
    $simpan_detail = mysqli_query($koneksi, "
        INSERT INTO detail_transaksi
        (id_transaksi, id_produk, jumlah, harga, subtotal)
        VALUES
        ($id_transaksi, $id_produk, $jumlah, $harga, $subtotal)
    ");

    if (!$simpan_detail) {
        mysqli_query($koneksi, "ROLLBACK");
        die("Gagal menyimpan detail transaksi: " . mysqli_error($koneksi));
    }

    // Mengurangi stok produk
    $kurangi_stok = mysqli_query($koneksi, "
        UPDATE produk
        SET stok = stok - $jumlah
        WHERE id_produk = $id_produk
        AND stok >= $jumlah
    ");

    if (!$kurangi_stok || mysqli_affected_rows($koneksi) != 1) {
        mysqli_query($koneksi, "ROLLBACK");
        die("Gagal memperbarui stok produk.");
    }
}

// Menyelesaikan transaksi database
$commit = mysqli_query($koneksi, "COMMIT");

if (!$commit) {
    mysqli_query($koneksi, "ROLLBACK");
    die("Transaksi database gagal diselesaikan.");
}

// Mengosongkan keranjang
$_SESSION['keranjang'] = array();

// Mengarahkan pelanggan ke halaman struk
echo "<script>
    alert('Pesanan berhasil dibuat! Silakan lihat struk belanja Anda.');
    window.location='struk.php?id=$id_transaksi';
</script>";
exit;
?>
