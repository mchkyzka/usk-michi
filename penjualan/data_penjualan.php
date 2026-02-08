<?php
include '../config/koneksi.php';
$data = mysqli_query($koneksi, "SELECT p.*, m.nama_barang FROM penjualan p JOIN master_barang m ON p.kode_barang = m.kode_barang");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi Penjualan</title>
    <link rel="stylesheet" href="../css/penjualan/data_penjualan.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="main-container">
        <div class="header-section">
            <div class="header-text">
                <h1>Data Transaksi Penjualan</h1>
                <p>Riwayat transaksi penjualan barang</p>
            </div>
            <a href="index.php" class="btn-add">
                <span>+</span> Form Transaksi
            </a>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Faktur</th>
                            <th>No. Faktur</th>
                            <th>Nama Konsumen</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-right">Harga Satuan</th>
                            <th class="text-right">Harga Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        while ($row = mysqli_fetch_assoc($data)) { ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_faktur'])); ?></td>
                                <td class="font-bold"><?= $row['nomor_faktur']; ?></td>
                                <td><?= $row['nama_konsumen']; ?></td>
                                <td><?= $row['nama_barang']; ?></td>
                                <td class="text-center"><?= $row['jumlah']; ?></td>
                                <td class="text-right">Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
                                <td class="text-right font-bold color-success">Rp <?= number_format($row['harga_total'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>