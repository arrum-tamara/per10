
<?php
include "koneksi.php";

$riwayat = null;
$no_hp = "";

if (isset($_POST['cari'])) {

    $no_hp = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['no_hp'])
    );

    if ($no_hp != "") {

        $riwayat = mysqli_query($koneksi, "
            SELECT transaksi.*,
                   pelanggan.nama_pelanggan,
                   pelanggan.no_hp
            FROM transaksi
            JOIN pelanggan
                ON transaksi.id_pelanggan = pelanggan.id_pelanggan
            WHERE pelanggan.no_hp = '$no_hp'
            ORDER BY transaksi.id_transaksi DESC
        ");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pembelian - Scarlett Beauty Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #e75480;
        }

        .deskripsi {
            text-align: center;
            color: #777;
        }

        .form-cari {
            display: flex;
            gap: 10px;
            margin: 25px 0;
        }

        input {
            flex: 1;
            padding: 12px;
            border: 1px solid #f58eae;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            background: #e75480;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #e75480;
            color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #f3c1d0;
            text-align: center;
        }

        .status {
            color: green;
            font-weight: bold;
        }

        .tombol-struk {
            display: inline-block;
            background: #e75480;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .pesan {
            text-align: center;
            color: #777;
            margin-top: 20px;
        }

        .kembali {
            display: inline-block;
            margin-top: 25px;
            background: #888;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        @media(max-width: 650px) {
            .form-cari {
                flex-direction: column;
            }

            .container {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>SCARLETT BEAUTY STORE</h2>

    <p class="deskripsi">
        Riwayat Pembelian Pelanggan
    </p>

    <form method="POST" class="form-cari">

        <input
            type="text"
            name="no_hp"
            placeholder="Masukkan nomor HP saat checkout"
            value="<?php echo htmlspecialchars($no_hp); ?>"
            required
        >

        <button type="submit" name="cari">
            Cari Riwayat
        </button>

    </form>

    <?php if ($riwayat !== null) { ?>

        <?php if (mysqli_num_rows($riwayat) > 0) { ?>

            <h3>Daftar Riwayat Pembelian</h3>

            <table>

                <tr>
                    <th>No</th>
                    <th>Nomor Transaksi</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Struk</th>
                </tr>

                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($riwayat)) {
                ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td>
                        <?php echo $data['id_transaksi']; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($data['nama_pelanggan']); ?>
                    </td>

                    <td>
                        <?php echo $data['tanggal_transaksi']; ?>
                    </td>

                    <td>
                        Rp <?php echo number_format(
                            $data['total_harga'],
                            0,
                            ',',
                            '.'
                        ); ?>
                    </td>

                    <td class="status">
                        <?php echo htmlspecialchars($data['status']); ?>
                    </td>

                    <td>
                        <a
                            class="tombol-struk"
                            href="struk.php?id=<?php echo $data['id_transaksi']; ?>"
                        >
                            Lihat Struk
                        </a>
                    </td>

                </tr>

                <?php } ?>

            </table>

        <?php } else { ?>

            <p class="pesan">
                Riwayat pembelian dengan nomor HP tersebut tidak ditemukan.
            </p>

        <?php } ?>

    <?php } ?>

    <center>
        <a href="toko.php" class="kembali">
            Kembali ke Toko
        </a>
    </center>

</div>

</body>
</html>
