
<?php
session_start();

include "koneksi.php";

// Membuat keranjang jika belum tersedia
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array();
}

// Pesan pemberitahuan
$pesan = "";

// PROSES TAMBAH KE KERANJANG
if (isset($_POST['tambah_keranjang'])) {

    $id_produk = (int) $_POST['id_produk'];

    $cek_produk = mysqli_query($koneksi, "
        SELECT * FROM produk
        WHERE id_produk = '$id_produk'
    ");

    $data_produk = mysqli_fetch_assoc($cek_produk);

    if ($data_produk) {

        $stok = (int) $data_produk['stok'];

        $jumlah_sekarang = isset($_SESSION['keranjang'][$id_produk])
            ? $_SESSION['keranjang'][$id_produk] : 0;

        if ($stok <= 0) {
            $_SESSION['pesan'] = "Maaf, stok produk habis.";
        } elseif ($jumlah_sekarang >= $stok) {
            $_SESSION['pesan'] = "Jumlah produk sudah mencapai batas stok.";
        } else {
            $_SESSION['keranjang'][$id_produk] = $jumlah_sekarang + 1;
            $_SESSION['pesan'] = "Produk berhasil ditambahkan ke keranjang!";
        }
    }

    header("Location: toko.php#produk");
    exit;
}

// PROSES HAPUS DARI KERANJANG
if (isset($_POST['hapus_keranjang'])) {

    $id_produk = (int) $_POST['id_produk'];

    if (isset($_SESSION['keranjang'][$id_produk])) {
        unset($_SESSION['keranjang'][$id_produk]);
    }

    header("Location: toko.php#keranjang");
    exit;
}

// Mengambil pesan pemberitahuan
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}

// Mengambil data kategori
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

// Mengambil data produk
$produk = mysqli_query($koneksi, "
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    LEFT JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
    ORDER BY produk.id_produk DESC
");

// Menghitung jumlah barang
$total_barang = 0;

foreach ($_SESSION['keranjang'] as $jumlah) {
    $total_barang += $jumlah;
}

// Mengambil data isi keranjang
$isi_keranjang = array();
$total_harga = 0;

foreach ($_SESSION['keranjang'] as $id => $jumlah) {

    $id = (int) $id;

    $query_keranjang = mysqli_query($koneksi, "
        SELECT * FROM produk
        WHERE id_produk = '$id'
    ");

    $barang = mysqli_fetch_assoc($query_keranjang);

    if ($barang) {
        $barang['jumlah_beli'] = $jumlah;
        $barang['subtotal'] = $barang['harga'] * $jumlah;

        $total_harga += $barang['subtotal'];

        $isi_keranjang[] = $barang;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scarlett Beauty Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff5f8;
            color: #59434c;
        }

        /* HEADER */

        header {
            background: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 3px 12px rgba(180, 100, 130, 0.12);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header h1 {
            color: #e75480;
            font-size: 25px;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        nav a {
            text-decoration: none;
            color: #59434c;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #e75480;
        }

        /* BANNER */

        .hero {
            margin: 35px auto;
            width: 86%;
            padding: 85px 50px;
            border-radius: 22px;
            background: linear-gradient(120deg, #e75480, #f7b6c9);
            color: white;
            box-shadow: 0 8px 25px rgba(231, 84, 128, 0.18);
        }

        .hero h2 {
            font-size: 38px;
            margin-bottom: 18px;
            color: white;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 25px;
            color: white;
            line-height: 1.7;
        }

        .tombol-belanja {
            display: inline-block;
            background: white;
            color: #e75480;
            padding: 14px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
        }

        /* SECTION */

        section {
            width: 86%;
            margin: 45px auto;
        }

        section h2 {
            color: #d94d79;
            font-size: 25px;
            margin-bottom: 25px;
        }

        /* KATEGORI */

        .daftar-kategori {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .kategori-item {
            background: white;
            padding: 15px 28px;
            border-radius: 30px;
            box-shadow: 0 4px 12px rgba(180, 100, 130, 0.12);
        }

        /* PRODUK */

        .daftar-produk {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 25px;
        }

        .kartu-produk {
            background: white;
            padding: 20px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(180, 100, 130, 0.12);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .kartu-produk:hover {
            transform: translateY(-5px);
        }

        .kartu-produk img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .kartu-produk h3 {
            color: #59434c;
            font-size: 17px;
            min-height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .nama-kategori {
            color: #927985;
            font-size: 14px;
        }

        .harga {
            color: #e75480;
            font-size: 19px;
            font-weight: bold;
            margin: 12px 0;
        }

        .stok {
            font-size: 14px;
            margin-bottom: 15px;
        }

        .tombol-keranjang {
            background: #e75480;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }

        .tombol-keranjang:hover {
            background: #ce3d6b;
        }

        .tombol-keranjang:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        /* PESAN */

        .pesan {
            width: 86%;
            margin: 20px auto;
            background: #ffe2ec;
            color: #b83263;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        /* KERANJANG */

        .kotak-keranjang {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(180, 100, 130, 0.12);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #e75480;
            color: white;
            padding: 13px;
        }

        td {
            padding: 13px;
            text-align: center;
            border-bottom: 1px solid #f3dce5;
        }

        .tombol-hapus {
            background: #fce1e9;
            color: #c83264;
            border: none;
            padding: 8px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .total {
            text-align: right;
            color: #e75480;
            font-size: 22px;
            font-weight: bold;
            margin-top: 20px;
        }

        /* TOMBOL CHECKOUT */

        .tombol-checkout {
            display: block;
            width: 220px;
            margin: 25px 0 0 auto;
            padding: 13px;
            background: #e75480;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: 0.3s;
        }

        .tombol-checkout:hover {
            background: #ce3d6b;
        }

        .keranjang-kosong {
            text-align: center;
            padding: 25px;
            color: #927985;
        }

        /* FOOTER */

        footer {
            background: linear-gradient(120deg, #e75480, #f58eae);
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 60px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 12px;
            }

            nav a {
                margin: 5px;
            }

            .hero {
                padding: 45px 25px;
            }

            .hero h2 {
                font-size: 27px;
            }

            section {
                width: 92%;
            }

            .daftar-produk {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .kartu-produk {
                padding: 12px;
            }

            .kartu-produk img {
                height: 150px;
            }

            .tombol-checkout {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->

<header>
    <h1>SCARLETT BEAUTY STORE</h1>

    <nav>
        <a href="toko.php#beranda">Beranda</a>
        <a href="toko.php#kategori">Kategori</a>
        <a href="toko.php#produk">Produk</a>
        <a href="toko.php#keranjang">
            Keranjang (<?php echo $total_barang; ?>)
        </a>

        <!-- MENU RIWAYAT PEMBELIAN -->
        <a href="riwayat_pembelian.php">
            Riwayat Pembelian
        </a>

        <a href="login.php">Login Admin</a>
    </nav>
</header>

<!-- BANNER -->

<section class="hero" id="beranda">

    <h2>Welcome to Scarlett Beauty Store</h2>

    <p>
        Beauty Begins With Self Care.
        Temukan produk perawatan kecantikan favoritmu.
    </p>

    <a href="#produk" class="tombol-belanja">
        Lihat Produk
    </a>

</section>

<!-- PESAN -->

<?php if (!empty($pesan)) { ?>
    <div class="pesan">
        <?php echo htmlspecialchars($pesan); ?>
    </div>
<?php } ?>

<!-- KATEGORI -->

<section id="kategori">

    <h2>Our Beautiful Product Categories</h2>

    <div class="daftar-kategori">

        <?php while ($kat = mysqli_fetch_assoc($kategori)) { ?>

            <div class="kategori-item">
                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
            </div>

        <?php } ?>

    </div>

</section>

<!-- PRODUK -->

<section id="produk">

    <h2>Our Beautiful Skincare Collection</h2>

    <div class="daftar-produk">

        <?php while ($data = mysqli_fetch_assoc($produk)) { ?>

            <div class="kartu-produk">

                <?php if (!empty($data['gambar'])) { ?>

                    <img
                        src="gambar/<?php echo htmlspecialchars($data['gambar']); ?>"
                        alt="Foto produk"
                    >

                <?php } else { ?>

                    <p>Foto belum tersedia</p>

                <?php } ?>

                <h3>
                    <?php echo htmlspecialchars($data['nama_produk']); ?>
                </h3>

                <p class="nama-kategori">
                    <?php echo htmlspecialchars($data['nama_kategori']); ?>
                </p>

                <p class="harga">
                    Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?>
                </p>

                <p class="stok">
                    Stok: <?php echo $data['stok']; ?>
                </p>

                <form method="POST" action="toko.php#produk">

                    <input
                        type="hidden"
                        name="id_produk"
                        value="<?php echo $data['id_produk']; ?>"
                    >

                    <button
                        type="submit"
                        name="tambah_keranjang"
                        class="tombol-keranjang"
                        <?php if ($data['stok'] <= 0) { echo "disabled"; } ?>
                    >
                        <?php
                        if ($data['stok'] <= 0) {
                            echo "Stok Habis";
                        } else {
                            echo "Tambah ke Keranjang";
                        }
                        ?>
                    </button>

                </form>

            </div>

        <?php } ?>

    </div>

</section>

<!-- KERANJANG BELANJA -->

<section id="keranjang">

    <h2>Keranjang Belanja Saya</h2>

    <div class="kotak-keranjang">

        <?php if (count($isi_keranjang) > 0) { ?>

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;

                foreach ($isi_keranjang as $barang) {
                ?>

                    <tr>
                        <td><?php echo $no++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($barang['nama_produk']); ?>
                        </td>

                        <td>
                            Rp <?php echo number_format($barang['harga'], 0, ',', '.'); ?>
                        </td>

                        <td>
                            <?php echo $barang['jumlah_beli']; ?>
                        </td>

                        <td>
                            Rp <?php echo number_format($barang['subtotal'], 0, ',', '.'); ?>
                        </td>

                        <td>

                            <form method="POST" action="toko.php#keranjang">

                                <input
                                    type="hidden"
                                    name="id_produk"
                                    value="<?php echo $barang['id_produk']; ?>"
                                >

                                <button
                                    type="submit"
                                    name="hapus_keranjang"
                                    class="tombol-hapus"
                                >
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                <?php } ?>

            </table>

            <div class="total">
                Total: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>
            </div>

            <!-- TOMBOL CHECKOUT -->

            <a href="checkout.php" class="tombol-checkout">
                Checkout Sekarang
            </a>

        <?php } else { ?>

            <div class="keranjang-kosong">
                Keranjang belanja kamu masih kosong.
                <br><br>
                Silakan pilih produk favoritmu!
            </div>

        <?php } ?>

    </div>

</section>

<!-- FOOTER -->

<footer>
    <p>© 2026 Scarlett Beauty Store</p>
    <p>Beauty Begins With Self Care</p>
</footer>

</body>
</html>
